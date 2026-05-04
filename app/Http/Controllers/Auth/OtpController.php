<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpToken;
use App\Models\User;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function showVerify()
    {
        if (!session('otp_user_id')) {
            return redirect()->route('login.show');
        }
        return view('auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'Please enter the OTP code.',
            'otp.size'     => 'OTP must be 6 digits.',
        ]);

        $userId = session('otp_user_id');
        $user   = User::findOrFail($userId);

        $otpRecord = OtpToken::where('user_id', $userId)
            ->where('token', $request->otp)
            ->where('type', 'verify')
            ->whereNull('used_at')
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Enter a valid code and try again.']);
        }

        if ($otpRecord->isExpired()) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new code.']);
        }

        // Tandai OTP sebagai terpakai
        $otpRecord->update(['used_at' => now()]);

        // Verifikasi user
        $user->update(['is_verified' => true]);

        session()->forget('otp_user_id');

        return view('auth.verify-success');
    }

    public function resend()
    {
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login.show');
        }

        $user = User::findOrFail($userId);
        $registerController = new RegisterController();
        $registerController->sendOtp($user, 'verify');

        return back()->with('success', 'A new OTP code has been sent.');
    }
}