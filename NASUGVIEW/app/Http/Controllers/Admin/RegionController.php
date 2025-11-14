<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\NegosyoCenter;
use App\Models\Signup;
use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\NegosyoCenterCredentialsMail;

class RegionController extends Controller
{
    /** GET /admin/systemconfig */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $regions = Region::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('region_name', 'like', "%{$q}%")
                        ->orWhere('region_description', 'like', "%{$q}%");
                });
            })
            ->orderBy('region_id')
            ->paginate(6)
            ->withQueryString();

        return view('admin.systemconfig', compact('regions', 'q'));
    }

    /** POST /admin/negosyo-centers */
    public function store(Request $request)
    {
        $data = $request->validate([
            'municipality_id' => 'required|exists:table_municipality,municipality_id',
            'center_name'     => 'required|string|max:255',
            'address'         => 'required|string|max:255',
            'contact_person'  => 'required|string|max:255', // -> username
            'contact_number'  => 'nullable|string|max:255',
            // optional lang (pang-email ng credentials kung may nilagay)
            'email_address'   => 'nullable|email|max:255',
        ]);

        DB::beginTransaction();
        try {
            // 1) Save Negosyo Center record
            $center = NegosyoCenter::create($data);

            // 2) Build credentials for SIGNUP/LOGIN
            $username       = trim($data['contact_person']);  // saved as username in signup
            $emailLocalPart = $this->toGmailLocalPart($data['center_name']);
            $genEmail       = $emailLocalPart . '@gmail.com'; // this is the login email
            $plainPassword  = Str::random(6); // 6 chars

            // Ensure unique username & email within SIGNUP table
            $username = $this->ensureUniqueSignup('username', $username);
            $genEmail = $this->ensureUniqueSignup('email', $genEmail);

            // 3) Insert into SIGNUP
            $signup = Signup::create([
                'email'       => $genEmail,
                'username'    => $username,
                'password'    => bcrypt($plainPassword),
                'role'        => 'negosyo',
                'profile_pic' => 'default.png',
            ]);

            // 4) Insert into LOGIN (link to signup)
            Login::create([
                'signup_id' => $signup->signup_id,
            ]);

            // 5) Optional: send credentials to provided contact email
            if (!empty($data['email_address'])) {
                Mail::to($data['email_address'])->send(new NegosyoCenterCredentialsMail(
                    appName: 'Nasugview Online Services',
                    loginUrl: url('/login'),
                    recipientName: $data['contact_person'] ?: $data['center_name'],
                    email: $genEmail,                 // ✅ send EMAIL (not username)
                    passwordPlain: $plainPassword,
                ));
            }

            DB::commit();

            return back()->with('success',
                "Negosyo Center saved. Account created in signup/login.\n".
                "Login Email: {$genEmail}"
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withErrors('Save failed. '.$e->getMessage())->withInput();
        }
    }

    /** Convert Center Name → safe gmail local-part (lowercase, alnum only) */
    private function toGmailLocalPart(string $centerName): string
    {
        $s = strtolower($centerName);
        $s = preg_replace('~[^a-z0-9]+~', '', $s);
        return $s !== '' ? $s : 'negosyocenter';
    }

    /** Ensure uniqueness in SIGNUP table for a column by adding numeric suffix */
    private function ensureUniqueSignup(string $column, string $base): string
    {
        $candidate = $base;
        $i = 1;
        while (DB::table('signup')->where($column, $candidate)->exists()) {
            $i++;
            $candidate = $base . $i;
        }
        return $candidate;
    }
}
