@extends('layouts.main')
@section('title', 'Search')
@section('content')

<div class="px-4 pt-6 pb-4">

    {{-- Header --}}
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Search</h1>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('search') }}" id="search-form">
        <div class="relative mb-5">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" name="q" id="search-input"
                   value="{{ $query }}"
                   placeholder="Hi, search your fav recipes here..."
                   autocomplete="off"
                   class="w-full pl-10 pr-4 py-3 bg-gray-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </form>

    {{-- State: Belum search — tampilkan rekomendasi --}}
    @if (!$query)
        <div>
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Recommendation</h3>
            <div class="space-y-2 mb-6">
                @foreach ($suggestions as $suggestion)
                    <a href="{{ route('search', ['q' => $suggestion->title]) }}"
                       class="block text-sm text-gray-600 py-1 hover:text-primary transition">
                        {{ $suggestion->title }}
                    </a>
                @endforeach
            </div>

            {{-- Daftar resep populer --}}
            <div class="space-y-3">
                @foreach ($suggestions as $recipe)
                    <a href="{{ route('recipes.show', $recipe) }}"
                       class="flex items-center bg-white rounded-2xl p-3 shadow-sm hover:shadow-md transition">
                        <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-gray-200">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=200"
                                 alt="{{ $recipe->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-xs text-gray-400">{{ $recipe->cuisine->name ?? '' }} Food</p>
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $recipe->title }}</h3>
                            <p class="text-xs text-gray-400">{{ $recipe->level }} Cooking</p>
                            <div class="flex mt-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-3 h-3 {{ $i <= round($recipe->average_rating) ? 'text-yellow-400' : 'text-gray-200' }}"
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <div class="text-right ml-2">
                            <p class="text-sm font-bold text-gray-700">{{ $recipe->cooked_count_formatted }}</p>
                            <p class="text-xs text-gray-400">Cooked</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    {{-- State: Tidak ditemukan --}}
    @elseif ($notFound)
        <div class="text-center py-16">
            <div class="text-5xl mb-4">🔍</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">No results found</h3>
            <p class="text-gray-400 text-sm">Try different keywords or remove search filters</p>
        </div>

    {{-- State: Ada hasil pencarian --}}
    @else
        <div class="space-y-3">
            @foreach ($recipes as $recipe)
                <a href="{{ route('recipes.show', $recipe) }}"
                   class="flex items-center bg-white rounded-2xl p-3 shadow-sm hover:shadow-md transition">
                    <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=200"
                             alt="{{ $recipe->title }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-xs text-gray-400">{{ $recipe->cuisine->name ?? '' }} Food</p>
                        <h3 class="font-semibold text-gray-900 text-sm">{{ $recipe->title }}</h3>
                        <p class="text-xs text-gray-400">{{ $recipe->level }} Cooking</p>
                        <div class="flex mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-3 h-3 {{ $i <= round($recipe->average_rating) ? 'text-yellow-400' : 'text-gray-200' }}"
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <div class="text-right ml-2">
                        <p class="text-sm font-bold text-gray-700">{{ $recipe->cooked_count_formatted }}</p>
                        <p class="text-xs text-gray-400">Cooked</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

</div>

{{-- Auto submit saat mengetik --}}
<script>
    let timer;
    document.getElementById('search-input').addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(function() {
            document.getElementById('search-form').submit();
        }, 500);
    });
</script>
@endsection