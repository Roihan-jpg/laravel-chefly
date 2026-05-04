@extends('layouts.app')
@section('title', 'Reset Password')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-6">Reset Password</h2>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4">
                @foreach ($errors->all() as $error)
                    <p class="text-red-500 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('reset.password') }}">
            @csrf
            <div class="mb-4">
                <label class="text-xs text-gray-500 mb-1 block">New Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full border @error('password') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-6">
                <label class="text-xs text-gray-500 mb-1 block">Confirm New Password</label>
                <input type="password" name="password_confirmation" placeholder="••••••••"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
            </div>
            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection