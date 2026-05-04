@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">

        <a href="{{ route('welcome') }}" class="text-sm text-gray-500 mb-6 inline-block">‹ Back</a>
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-6">Sign In</h2>

        {{-- Ilustrasi --}}
        <div class="flex justify-center mb-6">
            <div class="w-32 h-32 bg-orange-100 rounded-full flex items-center justify-center text-6xl">
                🧑‍🍳
            </div>
        </div>

        <h3 class="text-xl font-bold text-center mb-6">Let's Cook Again</h3>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4">
                @foreach ($errors->all() as $error)
                    <p class="text-red-500 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('info'))
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 mb-4">
                <p class="text-blue-600 text-sm">{{ session('info') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label class="text-xs text-gray-500 mb-1 block">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="uluxseju@gmail.com"
                       class="w-full border @error('email') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="text-xs text-gray-500 mb-1 block">Password</label>
                <input type="password" name="password"
                       placeholder="••••••••••••"
                       class="w-full border @error('password') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Sign In
            </button>
        </form>

        <div class="text-center mt-4 space-y-1">
            <a href="{{ route('forgot.show') }}" class="text-primary text-sm block">Forgot Password?</a>
            <p class="text-sm text-gray-500">
                Don't have an account?
                <a href="{{ route('register.show') }}" class="text-primary font-semibold">Sign Up</a>
            </p>
        </div>
    </div>
</div>
@endsection