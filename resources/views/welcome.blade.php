@extends('layouts.app')
@section('title', 'Welcome')
@section('content')
<div class="min-h-screen flex flex-col items-center justify-center relative overflow-hidden bg-gray-900">

    {{-- Background image overlay --}}
    <div class="absolute inset-0 bg-cover bg-center opacity-40"
         style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800')">
    </div>

    {{-- Content --}}
    <div class="relative z-10 text-center px-6">
        <h1 class="text-5xl font-bold text-primary mb-2">Chefly</h1>
        <p class="text-white text-lg mb-12">Tasty food for your family</p>

        <div class="bg-white rounded-3xl p-8 max-w-sm w-full mx-auto shadow-2xl">
            <h2 class="text-2xl font-bold text-gray-900 mb-1">Create an Account</h2>
            <p class="text-gray-500 text-sm mb-6">Get 3 cooking lesson for free every day!</p>

            <a href="{{ route('register.show') }}"
               class="flex items-center justify-center w-full bg-primary text-white py-3 rounded-full font-semibold mb-3 hover:bg-orange-600 transition">
                ✉ Continue with Email
            </a>

            <p class="text-sm text-gray-500 mt-4">
                Already have an account?
                <a href="{{ route('login.show') }}" class="text-primary font-semibold">Sign In</a>
            </p>
        </div>
    </div>
</div>
@endsection