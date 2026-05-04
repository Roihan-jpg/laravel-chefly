@extends('layouts.app')
@section('title', 'Choose Cuisine')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-1">Choose Your Favourite</h2>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Cuisine</h3>
            <p class="text-gray-400 text-sm">3 of 5</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4 text-center">
                <p class="text-red-500 text-sm">{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('onboarding.cuisine.save') }}">
            @csrf

            {{-- Cuisine Pills --}}
            <div class="flex flex-wrap gap-3 justify-center mb-8" id="cuisine-container">
                @foreach ($cuisines as $cuisine)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="cuisines[]"
                               value="{{ $cuisine->id }}"
                               class="hidden cuisine-checkbox"
                               {{ in_array($cuisine->id, old('cuisines', [])) ? 'checked' : '' }}>
                        <span class="cuisine-pill inline-block px-5 py-2 rounded-full border-2 border-gray-200
                                     text-gray-600 text-sm font-medium transition-all duration-200
                                     hover:border-primary hover:text-primary select-none">
                            {{ $cuisine->flag_emoji }} {{ $cuisine->name }}
                        </span>
                    </label>
                @endforeach
            </div>

            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Continue
            </button>
        </form>

        {{-- Skip --}}
        <div class="text-center mt-4">
            <a href="{{ route('onboarding.category') }}" class="text-gray-400 text-sm hover:text-gray-600">
                Skip for now
            </a>
        </div>
    </div>
</div>

<style>
    .cuisine-checkbox:checked + .cuisine-pill {
        background-color: #F4623A;
        border-color: #F4623A;
        color: white;
    }
</style>

<script>
    // Toggle visual saat checkbox diklik
    document.querySelectorAll('.cuisine-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const pill = this.nextElementSibling;
            if (this.checked) {
                pill.style.backgroundColor = '#F4623A';
                pill.style.borderColor = '#F4623A';
                pill.style.color = 'white';
            } else {
                pill.style.backgroundColor = '';
                pill.style.borderColor = '';
                pill.style.color = '';
            }
        });
    });
</script>
@endsection