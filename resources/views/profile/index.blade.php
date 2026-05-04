@extends('layouts.main')
@section('title', 'Profile')
@section('content')

<div class="px-4 pt-6 pb-4">

    {{-- Header --}}
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Profile</h1>

    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 mb-4">
            <p class="text-green-600 text-sm">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Avatar & Stats --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-4 text-center">
        <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-3">
            {{ strtoupper(substr($user->first_name, 0, 1)) }}
        </div>
        <h2 class="text-xl font-bold text-gray-900">{{ $user->full_name }}</h2>
        <p class="text-gray-400 text-sm mb-4">{{ $user->email }}</p>

        <div class="flex justify-center gap-8">
            <div class="text-center">
                <p class="text-2xl font-bold text-primary">{{ $totalReviews }}</p>
                <p class="text-xs text-gray-400">Reviews</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-primary">{{ $totalWatchlist }}</p>
                <p class="text-xs text-gray-400">Watchlist</p>
            </div>
        </div>
    </div>

    {{-- Edit Profile --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
        <h3 class="text-base font-bold text-gray-800 mb-4">Edit Profile</h3>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            <div class="flex gap-3 mb-3">
                <div class="flex-1">
                    <label class="text-xs text-gray-500 mb-1 block">First Name</label>
                    <input type="text" name="first_name" value="{{ $user->first_name }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary">
                </div>
                <div class="flex-1">
                    <label class="text-xs text-gray-500 mb-1 block">Last Name</label>
                    <input type="text" name="last_name" value="{{ $user->last_name }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary">
                </div>
            </div>
            <div class="mb-4">
                <label class="text-xs text-gray-500 mb-1 block">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full border border-gray-100 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-400">
            </div>
            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Save Changes
            </button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
        <h3 class="text-base font-bold text-gray-800 mb-4">Change Password</h3>

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            <div class="mb-3">
                <label class="text-xs text-gray-500 mb-1 block">Current Password</label>
                <input type="password" name="current_password"
                       placeholder="••••••••"
                       class="w-full border @error('current_password') border-red-400 @else border-gray-200 @enderror rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary">
                @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label class="text-xs text-gray-500 mb-1 block">New Password</label>
                <input type="password" name="password"
                       placeholder="••••••••"
                       class="w-full border @error('password') border-red-400 @else border-gray-200 @enderror rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="text-xs text-gray-500 mb-1 block">Confirm New Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="••••••••"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary">
            </div>
            <button type="submit"
                    class="w-full bg-gray-800 text-white py-3 rounded-full font-semibold hover:bg-gray-900 transition">
                Change Password
            </button>
        </form>
    </div>

    {{-- Logout --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full border-2 border-red-400 text-red-400 py-3 rounded-full font-semibold hover:bg-red-50 transition">
                Logout
            </button>
        </form>
    </div>

</div>
@endsection