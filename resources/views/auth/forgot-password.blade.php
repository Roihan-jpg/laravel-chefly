@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-2">Forgot Password</h2>
        <p class="text-center text-gray-500 text-sm mb-6">
            Enter the email address associated with your account and we'll send you a link to reset your password.
        </p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4">
                @foreach ($errors->all() as $error)
                    <p class="text-red-500 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('forgot.send') }}">
            @csrf
            <div class="mb-6">
                <label class="text-xs text-gray-500 mb-1 block">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="uluxseju@gmail.com"
                       class="w-full border @error('email') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Continue
            </button>
        </form>
    </div>
</div>
@endsection