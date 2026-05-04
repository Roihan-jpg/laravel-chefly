@extends('layouts.app')
@section('title', 'Verified!')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Verification Success</h2>
        <p class="text-gray-500 mb-8">Your account is ready.<br>Happy cooking :)</p>
        <a href="{{ route('login.show') }}"
           class="w-full block bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
            Continue
        </a>
    </div>
</div>
@endsection