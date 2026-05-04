@extends('layouts.main')
@section('title', 'Watchlist')
@section('content')

<div class="px-4 pt-6 pb-4">

    {{-- Header --}}
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Watchlist</h1>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('watchlist') }}">
        <div class="relative mb-5">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" name="q" value="{{ $query }}"
                   placeholder="Hi, search your fav recipes here..."
                   class="w-full pl-10 pr-4 py-3 bg-gray-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </form>

    {{-- Flash message --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 mb-4">
            <p class="text-green-600 text-sm">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Watchlist Items --}}
    <div class="space-y-3" id="watchlist-container">
        @forelse ($watchlists as $item)
            <div class="watchlist-item relative flex items-center bg-white rounded-2xl shadow-sm overflow-hidden"
                 id="item-{{ $item->recipe_id }}">

                {{-- Swipeable content --}}
                <div class="flex items-center p-3 flex-1 min-w-0">
                    <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=200"
                             alt="{{ $item->recipe->title }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 text-sm truncate">
                            {{ $item->recipe->title }}
                        </h3>
                        <p class="text-xs text-gray-400">{{ $item->recipe->level }} Cooking</p>
                        <div class="flex mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-3 h-3 {{ $i <= round($item->recipe->average_rating) ? 'text-yellow-400' : 'text-gray-200' }}"
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <a href="{{ route('recipes.show', $item->recipe_id) }}"
                       class="text-xs text-primary font-semibold ml-2 flex-shrink-0">
                        ▶ Watch
                    </a>
                </div>

                {{-- Delete Button --}}
                <button onclick="confirmDelete({{ $item->recipe_id }}, '{{ addslashes($item->recipe->title) }}')"
                        class="bg-red-500 text-white px-4 h-full flex items-center justify-center flex-shrink-0 self-stretch">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                    </svg>
                </button>
            </div>
        @empty
            <div class="text-center py-16">
                <div class="text-5xl mb-4">❤️</div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    {{ $query ? 'No results found' : 'Your watchlist is empty' }}
                </h3>
                <p class="text-gray-400 text-sm mb-6">
                    {{ $query ? 'Try different keywords' : 'Start adding recipes you love!' }}
                </p>
                <a href="{{ route('home') }}"
                   class="bg-primary text-white px-6 py-2.5 rounded-full text-sm font-semibold">
                    Browse Recipes
                </a>
            </div>
        @endforelse
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal" class="hidden fixed inset-0 bg-black/50 z-[9999] flex items-end justify-center">
    <div class="bg-white rounded-t-3xl w-full max-w-md p-6 text-center">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Are you sure to delete this from your watchlist?</h3>
        <p class="text-gray-500 text-sm mb-6">
            Once you delete this from watchlist you can't see this video in watchlist page,
            don't worry you can add more video again.
        </p>

        <form id="delete-form" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="w-full bg-primary text-white py-3 rounded-full font-semibold mb-3 hover:bg-orange-600 transition">
                No, Cancel
            </button>
        </form>

        <button onclick="cancelDelete()"
                class="w-full text-gray-400 text-sm py-2">
            Yes, Delete
        </button>
    </div>
</div>

<script>
    let pendingDeleteId = null;

    function confirmDelete(recipeId, title) {
        pendingDeleteId = recipeId;
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    function cancelDelete() {
        // "Yes, Delete" — lakukan hapus
        if (pendingDeleteId) {
            const form = document.getElementById('delete-form');
            form.action = '/watchlist/' + pendingDeleteId;
            form.submit();
        }
    }

    // "No, Cancel" — tutup modal saja
    document.getElementById('delete-form').addEventListener('submit', function(e) {
        e.preventDefault();
        document.getElementById('delete-modal').classList.add('hidden');
        pendingDeleteId = null;
    });
</script>
@endsection