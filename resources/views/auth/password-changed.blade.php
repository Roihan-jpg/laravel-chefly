@extends('layouts.app')
@section('title', 'Password Changed')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Password Changed</h2>
        <p class="text-gray-500 mb-8">
            Your new password is ready.<br>
            Let's use your new password. Happy cooking :)
        </p>
        <a href="{{ route('login.show') }}"
           class="w-full block bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
            Continue
        </a>
    </div>
</div>
@endsection