<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|confirmed',
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required'  => 'Last name is required.',
            'email.required'      => 'Email address is required.',
            'email.email'         => 'Enter valid email format i.e email@email.com',
            'email.unique'        => 'This email is already registered.',
            'password.required'   => 'Password is required.',
            'password.min'        => 'Password must be at least 8 characters.',
            'password.confirmed'  => 'Re-enter your password and try again.',
        ]);

        $user = User::create([
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'is_verified' => false,
        ]);

        $this->sendOtp($user, 'verify');

        session(['otp_user_id' => $user->id]);

        return redirect()->route('verify.show')
            ->with('success', 'Account created! Please check your email for the OTP code.');
    }

    public function sendOtp(User $user, string $type): void
    {
        // Hapus OTP lama yang belum dipakai
        OtpToken::where('user_id', $user->id)
            ->where('type', $type)
            ->whereNull('used_at')
            ->delete();

        $token = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpToken::create([
            'user_id'    => $user->id,
            'token'      => $token,
            'type'       => $type,
            'expired_at' => now()->addMinutes(10),
        ]);

        // Log OTP ke storage/logs/laravel.log (untuk development)
        Log::info("OTP [{$type}] for {$user->email}: {$token}");
    }
}