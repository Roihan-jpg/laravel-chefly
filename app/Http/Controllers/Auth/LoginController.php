<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Enter valid email format i.e email@email.com',
            'password.required' => 'Password is required.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Kalau belum verifikasi, arahkan ke OTP dulu
            if (!$user->is_verified) {
                session(['otp_user_id' => $user->id]);
                return redirect()->route('verify.show')
                    ->with('info', 'Please verify your email first.');
            }

            // Kalau belum isi preferensi, arahkan ke onboarding
            if ($user->preferences()->count() === 0) {
                return redirect()->route('onboarding.cuisine');
            }

            return redirect()->route('home');
        }

        return back()->withErrors([
            'password' => 'Try again, or choose another sign in option.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome');
    }
}