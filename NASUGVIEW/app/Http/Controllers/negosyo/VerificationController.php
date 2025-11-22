<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use App\Models\BusinessOwnerAccount;
use App\Models\Signup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class VerificationController extends Controller
{
    /**
     * Display the verification page with pending businesses.
     */
    public function index()
    {
        $loginId = Session::get('login_id');

        // Find the Signup record using login relation
        $signup = Signup::whereHas('login', function ($q) use ($loginId) {
            $q->where('login_id', $loginId);
        })->first();

        if (!$signup) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Save details in session for use in layout
        Session::put('signup_id',  $signup->signup_id);
        Session::put('username',   $signup->username);
        Session::put('profile_pic', $signup->profile_pic);

                // Get all businesses with pending (or null) status across the system
                // Note: BusinessOwnerAccount.signup_id is not tied to Negosyo Center (often null on import)
                $businesses = BusinessOwnerAccount::where(function ($q) {
                                $q->whereNull('status')
                                    ->orWhereRaw('LOWER(status) = ?', ['pending']);
                        })
                        ->orderBy('business_id', 'desc')
                        ->get();

        // Attach latest permit image (if any) as a document_url for preview/download
        if ($businesses->isNotEmpty()) {
            $businessIds = $businesses->pluck('business_id')->filter()->all();
            $signupIds   = $businesses->pluck('signup_id')->filter()->all();

            // Prefer submitted_documents table if it exists (as requested),
            // otherwise fall back to the permits table.
            if (Schema::hasTable('submitted_documents')) {
                $docsQuery = DB::table('submitted_documents')
                    ->where(function ($q) use ($businessIds, $signupIds) {
                        if (!empty($businessIds)) {
                            $q->whereIn('business_id', $businessIds);
                        }
                        if (!empty($signupIds)) {
                            $q->orWhereIn('signup_id', $signupIds);
                        }
                    })
                    // Only consider rows that actually have an image
                    ->whereNotNull('permit_image');

                // If table has an auto-incrementing id, prefer the latest row
                if (Schema::hasColumn('submitted_documents', 'id')) {
                    $docsQuery->orderByDesc('id');
                } elseif (Schema::hasColumn('submitted_documents', 'created_at')) {
                    $docsQuery->orderByDesc('created_at');
                }

                $docs = $docsQuery
                    ->select('business_id', 'signup_id', 'permit_image')
                    ->get();

                // Keep only one (latest) doc per business / signup
                $docsByBusiness = [];
                $docsBySignup   = [];
                foreach ($docs as $doc) {
                    if (!is_null($doc->business_id) && !isset($docsByBusiness[$doc->business_id])) {
                        $docsByBusiness[$doc->business_id] = $doc;
                    }
                    if (!is_null($doc->signup_id) && !isset($docsBySignup[$doc->signup_id])) {
                        $docsBySignup[$doc->signup_id] = $doc;
                    }
                }

                foreach ($businesses as $b) {
                    $doc = null;
                    if ($b->business_id && isset($docsByBusiness[$b->business_id])) {
                        $doc = $docsByBusiness[$b->business_id];
                    } elseif ($b->signup_id && isset($docsBySignup[$b->signup_id])) {
                        $doc = $docsBySignup[$b->signup_id];
                    }

                    // Only attach a URL if we know there is an image row
                    $b->document_url = $doc
                        ? route('negosyo.permit.image', ['businessId' => $b->business_id])
                        : null;
                }
            } else {
                $permitsQuery = \App\Models\Permit::query();

                if (!empty($businessIds)) {
                    $permitsQuery->whereIn('business_id', $businessIds);
                }
                if (!empty($signupIds)) {
                    $permitsQuery->orWhereIn('signup_id', $signupIds);
                }

                $permits = $permitsQuery
                    ->select('business_id', 'signup_id')
                    ->orderBy('permit_id') // keep latest per key when keyBy
                    ->get();

                $permitsByBusiness = $permits->whereNotNull('business_id')->keyBy('business_id');
                $permitsBySignup   = $permits->whereNotNull('signup_id')->keyBy('signup_id');

                foreach ($businesses as $b) {
                    $hasPermit = ($b->business_id && $permitsByBusiness->has($b->business_id))
                        || ($b->signup_id && $permitsBySignup->has($b->signup_id));

                    $b->document_url = $hasPermit
                        ? route('negosyo.permit.image', ['businessId' => $b->business_id])
                        : null;
                }
            }
        }

        Log::info('Verification#index pending count: ' . $businesses->count());
        return view('negosyo.verification', compact('businesses'));
    }

    /**
     * Stream the latest permit image for a given business as an inline JPEG.
     */
    public function permitImage($businessId)
    {
        $loginId = Session::get('login_id');

        // Ensure the user is logged in (same guard as other Negosyo pages)
        $signup = Signup::whereHas('login', function ($q) use ($loginId) {
            $q->where('login_id', $loginId);
        })->first();

        if (!$signup) {
            abort(403);
        }

        // Resolve the business to get related keys
        $business = BusinessOwnerAccount::find($businessId);
        $signupId = $business?->signup_id;

        // First try to read from submitted_documents table if it exists
        if (Schema::hasTable('submitted_documents')) {
            $docQuery = DB::table('submitted_documents')
                ->where(function ($q) use ($businessId, $signupId) {
                    $q->where('business_id', $businessId);
                    if ($signupId) {
                        $q->orWhere('signup_id', $signupId);
                    }
                })
                ->whereNotNull('permit_image');

            if (Schema::hasColumn('submitted_documents', 'id')) {
                $docQuery->orderByDesc('id');
            } elseif (Schema::hasColumn('submitted_documents', 'created_at')) {
                $docQuery->orderByDesc('created_at');
            }

            $doc = $docQuery->first();

            if ($doc && !empty($doc->permit_image)) {
                return $this->buildPermitImageResponse($doc->permit_image);
            }
        }

        // Fallback to permits table
        $permitQuery = \App\Models\Permit::query()
            ->where('business_id', $businessId);

        if ($signupId) {
            $permitQuery->orWhere('signup_id', $signupId);
        }

        $permit = $permitQuery
            ->orderByDesc('permit_id')
            ->first();

        if ($permit && $permit->permit_image) {
            return $this->buildPermitImageResponse($permit->permit_image);
        }

        abort(404);
    }

    /**
     * Normalize different possible formats of the permit_image column and
     * return a proper image HTTP response.
     *
     * - Raw binary blob  -> streamed as-is
     * - data:image/*;base64,... -> decoded and streamed
     * - Relative path (e.g. img/business_permits/...) -> served from public path
     */
    protected function buildPermitImageResponse($rawImage)
    {
        if (empty($rawImage)) {
            abort(404);
        }

        // If it's already a data URL, decode base64
        if (is_string($rawImage) && str_starts_with($rawImage, 'data:image')) {
            $parts = explode(',', $rawImage, 2);
            $meta = $parts[0] ?? '';
            $data = $parts[1] ?? '';

            if (str_contains($meta, ';base64') && $data !== '') {
                $binary = base64_decode($data, true);
                if ($binary !== false) {
                    $mime = 'image/jpeg';
                    if (preg_match('#data:(image/[^;]+);base64#', $meta, $m)) {
                        $mime = $m[1];
                    }
                    return response($binary)->header('Content-Type', $mime);
                }
            }
        }

        // If it looks like a relative file path, try to serve the file
        if (is_string($rawImage) && !preg_match('/[\\x00-\\x08\\x0B\\x0C\\x0E-\\x1F]/', $rawImage)) {
            $trimmed = trim($rawImage);
            if (preg_match('#\\.(jpe?g|png|gif|webp)$#i', $trimmed)) {
                $path = public_path($trimmed);
                if (File::exists($path)) {
                    $mime = File::mimeType($path) ?: 'image/jpeg';
                    return response()->file($path, ['Content-Type' => $mime]);
                }
            }
        }

        // Default: treat as raw JPEG/PNG binary blob
        return response($rawImage)
            ->header('Content-Type', 'image/jpeg');
    }

    /**
     * Show details of a specific business for verification.
     */
    public function show($id)
    {
        $loginId = Session::get('login_id');

        // Find the signup for the current user
        $signup = Signup::whereHas('login', function ($q) use ($loginId) {
            $q->where('login_id', $loginId);
        })->first();

        if (!$signup) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $business = BusinessOwnerAccount::where('business_id', $id)
            ->where('signup_id', $signup->signup_id)
            ->first();

        if (!$business) {
            return redirect()->back()->with('error', 'Business not found.');
        }

        return view('negosyo.verification-details', compact('business'));
    }

    /**
     * Approve a business application.
     */
    public function approve(Request $request)
    {
        $businessId = $request->input('business_id');
        $loginId = Session::get('login_id');

        // Find the signup for current user
        $signup = Signup::whereHas('login', function ($q) use ($loginId) {
            $q->where('login_id', $loginId);
        })->first();

        if (!$signup) {
            return response()->json(['success' => false, 'message' => 'Unauthorized']);
        }

        // Update business status to verified (pending or null). No signup_id filter.
        $business = BusinessOwnerAccount::where('business_id', $businessId)
            ->where(function ($q) {
                $q->whereNull('status')
                  ->orWhereRaw('LOWER(status) = ?', ['pending']);
            })
            ->first();

        if ($business) {
            $business->status = 'verified';
            $business->save();
            return response()->json(['success' => true, 'message' => 'Business approved successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Business not found or already processed']);
    }

    /**
     * Reject a business application.
     */
    public function reject(Request $request)
    {
        $businessId = $request->input('business_id');
        $loginId = Session::get('login_id');

        // Find the signup for current user
        $signup = Signup::whereHas('login', function ($q) use ($loginId) {
            $q->where('login_id', $loginId);
        })->first();

        if (!$signup) {
            return response()->json(['success' => false, 'message' => 'Unauthorized']);
        }

        // Update business status to rejected (pending or null). No signup_id filter.
        $business = BusinessOwnerAccount::where('business_id', $businessId)
            ->where(function ($q) {
                $q->whereNull('status')
                  ->orWhereRaw('LOWER(status) = ?', ['pending']);
            })
            ->first();

        if ($business) {
            $business->status = 'rejected';
            $business->save();
            return response()->json(['success' => true, 'message' => 'Business rejected successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Business not found or already processed']);
    }
}
