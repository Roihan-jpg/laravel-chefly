@extends('layouts.app')
@section('title', 'Sign Up')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">

        <a href="{{ route('welcome') }}" class="text-sm text-gray-500 mb-6 inline-block">‹ Back</a>
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-1">Sign Up</h2>
        <p class="text-center text-gray-500 text-sm mb-6">Cooking with 49.000+ Users</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4">
                @foreach ($errors->all() as $error)
                    <p class="text-red-500 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="flex gap-3 mb-4">
                <div class="flex-1">
                    <label class="text-xs text-gray-500 mb-1 block">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}"
                           placeholder="Grishma"
                           class="w-full border @error('first_name') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                </div>
                <div class="flex-1">
                    <label class="text-xs text-gray-500 mb-1 block">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}"
                           placeholder="Musk"
                           class="w-full border @error('last_name') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                </div>
            </div>

            <div class="mb-4">
                <label class="text-xs text-gray-500 mb-1 block">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="uluxseju@gmail.com"
                       class="w-full border @error('email') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="text-xs text-gray-500 mb-1 block">Password</label>
                <input type="password" name="password"
                       placeholder="••••••••••••"
                       class="w-full border @error('password') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="text-xs text-gray-500 mb-1 block">Re-enter Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="••••••••••••"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
            </div>

            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Sign Up
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-4">
            Already have an account?
            <a href="{{ route('login.show') }}" class="text-primary font-semibold">Sign In</a>
        </p>
    </div>
</div>
@endsection