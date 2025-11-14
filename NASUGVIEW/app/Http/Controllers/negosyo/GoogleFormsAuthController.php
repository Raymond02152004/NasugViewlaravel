<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use App\Services\GoogleFormsService;
use Illuminate\Http\Request;

class GoogleFormsAuthController extends Controller
{
    /** Get current signup_id from session or auth */
    private function currentSignupId(): ?int
    {
        return session('signup_id') ?? (auth()->user()->signup_id ?? null);
    }

    /**
     * Redirect to Google consent screen.
     * Add ?global=1 to connect a GLOBAL token (signup_id = null).
     */
    public function redirect(Request $request, GoogleFormsService $svc)
    {
        $isGlobal = $request->boolean('global');

        if ($isGlobal) {
            // Save as GLOBAL
            session(['oauth_signup_id' => null]);
        } else {
            $signupId = $this->currentSignupId();
            if (!$signupId) {
                return redirect()->route('negosyo.dashboard')->with('error', 'No current signup_id found.');
            }
            // Save as per-center
            session(['oauth_signup_id' => (int) $signupId]);
        }

        return redirect()->away($svc->getAuthUrl());
    }

    /**
     * OAuth callback from Google (stores token either per-center or global).
     */
    public function callback(Request $request, GoogleFormsService $svc)
    {
        if ($request->filled('code')) {
            $svc->exchangeCodeForToken($request->string('code'));
            return redirect()->route('negosyo.events.index')->with('success', 'Google connected!');
        }

        return redirect()->route('negosyo.events.index')->with('error', 'Authorization failed.');
    }
}
