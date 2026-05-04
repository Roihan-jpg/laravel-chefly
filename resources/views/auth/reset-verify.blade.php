@extends('layouts.app')
@section('title', 'Enter Reset Code')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8 text-center">

        <h2 class="text-xl font-bold text-gray-900 mb-2">Forgot Password</h2>
        <p class="text-gray-500 text-sm mb-6">
            Enter the 6-digit code we sent to your email.
        </p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4 text-left">
                @foreach ($errors->all() as $error)
                    <p class="text-red-500 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-3 mb-4">
                <p class="text-green-600 text-sm">{{ session('success') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('reset.verify') }}">
            @csrf
            <div class="flex justify-center mb-2">
                <input type="text" name="otp" maxlength="6"
                       class="w-48 text-center text-2xl font-bold tracking-widest border-2
                              @error('otp') border-red-400 @else border-gray-200 @enderror
                              rounded-xl py-3 focus:outline-none focus:border-primary"
                       placeholder="• • • • • •"
                       autocomplete="off">
            </div>
            @error('otp')
                <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
            @enderror

            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold mt-4 hover:bg-orange-600 transition">
                Verify Code
            </button>
        </form>
    </div>
</div>
@endsection