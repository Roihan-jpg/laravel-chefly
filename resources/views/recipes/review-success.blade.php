@extends('layouts.main')
@section('title', 'Review Sent!')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8 text-center">

        <div class="text-6xl mb-4">⭐</div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Review Succeed</h2>
        <p class="text-gray-500 mb-8">
            Thank you for review Chefly video.<br>
            Your review means a lot to us!<br>
            Happy cooking :)
        </p>

        <a href="{{ route('recipes.show', ['recipe' => $recipe->id, 'tab' => 'Reviews']) }}"
           class="w-full block bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
            Continue
        </a>
    </div>
</div>
@endsection