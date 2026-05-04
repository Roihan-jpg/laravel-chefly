@extends('layouts.main')
@section('title', 'Home')
@section('content')

<div class="px-4 pt-6 pb-4">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-gray-400 text-sm">Hello, {{ Auth::user()->first_name }} 👋</p>
            <h1 class="text-2xl font-bold text-gray-900">What are you<br>cooking today?</h1>
        </div>
        <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">
            {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
        </div>
    </div>

    {{-- Featured Recipe --}}
    @if ($featured)
    <a href="{{ route('recipes.show', $featured) }}"
       class="block relative rounded-2xl overflow-hidden mb-6 h-48 shadow-lg">
        <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=600"
             alt="{{ $featured->title }}"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
        <div class="absolute bottom-0 left-0 p-4 text-white">
            <span class="text-xs bg-primary px-2 py-1 rounded-full mb-2 inline-block">
                {{ $featured->foodCategory->name ?? 'Featured' }}
            </span>
            <h2 class="text-lg font-bold">{{ $featured->title }}</h2>
        </div>
    </a>
    @endif

    {{-- Tab Filter --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-4 scrollbar-hide">
        @foreach ($tabs as $tab)
            <a href="{{ route('home', ['tab' => $tab]) }}"
               class="whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium transition
                      {{ $activeTab === $tab
                          ? 'bg-primary text-white'
                          : 'bg-white text-gray-500 border border-gray-200' }}">
                {{ $tab }}
            </a>
        @endforeach
    </div>

    {{-- Recipe List --}}
    <div class="space-y-3">
        @forelse ($recipes as $recipe)
        <a href="{{ route('recipes.show', $recipe) }}"
           class="flex items-center bg-white rounded-2xl p-3 shadow-sm hover:shadow-md transition">

            {{-- Thumbnail --}}
            <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-200">
                <img src="{{ $loop->index % 3 === 0
                    ? 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=200'
                    : ($loop->index % 3 === 1
                        ? 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=200'
                        : 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=200') }}"
                     alt="{{ $recipe->title }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- Info --}}
            <div class="ml-3 flex-1">
                <p class="text-xs text-gray-400">{{ $recipe->cuisine->name ?? '' }} Food</p>
                <h3 class="font-semibold text-gray-900 text-sm leading-tight">{{ $recipe->title }}</h3>
                <p class="text-xs text-gray-400 mt-1">{{ $recipe->level }} Cooking</p>

                {{-- Rating --}}
                <div class="flex items-center gap-1 mt-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="w-3 h-3 {{ $i <= round($recipe->average_rating) ? 'text-yellow-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
            </div>

            {{-- Cooked count --}}
            <div class="text-right ml-2">
                <p class="text-sm font-bold text-gray-700">{{ $recipe->cooked_count_formatted }}</p>
                <p class="text-xs text-gray-400">Cooked</p>

                {{-- Watchlist icon --}}
                <div class="mt-2">
                    @if (in_array($recipe->id, $watchlistIds))
                        <svg class="w-5 h-5 text-primary mx-auto" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    @else
                        <svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    @endif
                </div>
            </div>
        </a>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-400">No recipes found.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection