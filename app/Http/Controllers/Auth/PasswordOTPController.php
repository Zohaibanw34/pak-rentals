<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordOTP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordOTPController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOTP(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $email = $request->email;
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_otps')->updateOrInsert(
            ['email' => $email],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
                'created_at' => Carbon::now(),
            ]
        );

        Notification::route('mail', $email)->notify(new ResetPasswordOTP($otp));

        return redirect()->route('password.otp.verify.form', ['email' => $email])
            ->with('status', 'We have emailed your password reset OTP!');
    }

    public function showVerifyForm(Request $request)
    {
        return view('auth.verify-otp', ['email' => $request->email]);
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
        ]);

        $record = DB::table('password_reset_otps')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        // OTP is valid, redirect to actual reset form with a secure session flag or temporary token
        // For simplicity, we'll just pass the email and a hash of the OTP as a verification proof
        $token = bin2hex(random_bytes(32));
        session(['otp_verified_email' => $request->email, 'otp_token' => $token]);

        return redirect()->route('password.reset', ['token' => $token]);
    }

    public function showResetForm($token)
    {
        if (session('otp_token') !== $token) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => session('otp_verified_email')
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (session('otp_token') !== $request->token || session('otp_verified_email') !== $request->email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Session expired. Please try again.']);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Clean up
        DB::table('password_reset_otps')->where('email', $request->email)->delete();
        session()->forget(['otp_verified_email', 'otp_token']);

        return redirect()->route('login')->with('status', 'Password has been reset successfully!');
    }
}
