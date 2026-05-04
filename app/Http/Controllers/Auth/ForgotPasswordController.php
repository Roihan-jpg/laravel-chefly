<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email address is required.',
            'email.email'    => 'Enter valid email format i.e email@email.com',
            'email.exists'   => 'Enter valid email format i.e email@email.com',
        ]);

        $user = User::where('email', $request->email)->first();

        // Hapus OTP reset lama
        OtpToken::where('user_id', $user->id)
            ->where('type', 'reset')
            ->whereNull('used_at')
            ->delete();

        $token = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpToken::create([
            'user_id'    => $user->id,
            'token'      => $token,
            'type'       => 'reset',
            'expired_at' => now()->addMinutes(10),
        ]);

        Log::info("OTP [reset] for {$user->email}: {$token}");

        session(['reset_user_id' => $user->id]);

        return view('auth.forgot-password-sent');
    }

    public function showResetForm()
    {
        if (!session('reset_user_id') || !session('reset_otp_verified')) {
            return redirect()->route('forgot.show');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required'  => 'Password is required.',
            'password.min'       => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        $userId = session('reset_user_id');
        $user   = User::findOrFail($userId);

        $user->update(['password' => Hash::make($request->password)]);

        session()->forget('reset_user_id');

        return view('auth.password-changed');
    }

    public function showResetVerify()
    {
        if (!session('reset_user_id')) {
            return redirect()->route('forgot.show');
        }
        return view('auth.reset-verify');
    }

    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'Please enter the OTP code.',
            'otp.size'     => 'OTP must be 6 digits.',
        ]);

        $userId = session('reset_user_id');
        $user   = User::findOrFail($userId);

        $otpRecord = OtpToken::where('user_id', $userId)
            ->where('token', $request->otp)
            ->where('type', 'reset')
            ->whereNull('used_at')
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Enter a valid code and try again.']);
        }

        if ($otpRecord->isExpired()) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        // Tandai OTP terpakai
        $otpRecord->update(['used_at' => now()]);

        // Simpan flag bahwa OTP sudah diverifikasi
        session(['reset_otp_verified' => true]);

        return redirect()->route('reset.show');
    }
}
