<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use App\Models\BusinessOwnerAccount;
use App\Models\Signup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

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
            $businessIds = $businesses->pluck('business_id')->all();

            // Fetch latest permit per business (by highest permit_id)
            $permits = \App\Models\Permit::whereIn('business_id', $businessIds)
                ->select('business_id', 'permit_image')
                ->orderByDesc('permit_id')
                ->get()
                ->keyBy('business_id');

            foreach ($businesses as $b) {
                $permit = $permits->get($b->business_id);
                $b->document_url = $permit && $permit->permit_image
                    ? asset('storage/' . ltrim($permit->permit_image, '/'))
                    : null;
            }
        }

        Log::info('Verification#index pending count: ' . $businesses->count());
        return view('negosyo.verification', compact('businesses'));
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
