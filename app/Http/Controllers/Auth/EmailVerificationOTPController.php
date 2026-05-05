<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class EmailVerificationOTPController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        $record = DB::table('email_verification_otps')
            ->where('email', $user->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record || now()->greaterThan($record->expires_at)) {
            return back()->withErrors(['otp' => 'The provided security code is invalid or has expired.']);
        }

        // Mark email as verified
        $user->markEmailAsVerified();

        // Delete the OTP record
        DB::table('email_verification_otps')->where('email', $user->email)->delete();

        return redirect()->intended(config('fortify.home').'?verified=1');
    }

    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(config('fortify.home'));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
