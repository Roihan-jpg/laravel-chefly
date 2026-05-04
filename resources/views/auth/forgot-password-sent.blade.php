@extends('layouts.app')
@section('title', 'Check Your Email')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8 text-center">
        <div class="text-6xl mb-4">📧</div>
        <h2 class="text-xl font-bold text-gray-900 mb-2">Check your email</h2>
        <p class="text-gray-500 text-sm mb-8">
            We've sent a password reset code to your email.<br>
            Check <code>storage/logs/laravel.log</code> for the OTP code.
        </p>
        <a href="{{ route('reset.verify.show') }}"
        class="w-full block bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
            Enter Reset Code
        </a>
    </div>
</div>
@endsection