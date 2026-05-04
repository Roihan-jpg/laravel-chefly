@extends('layouts.main')
@section('title', $recipe->title)
@section('content')

{{-- Hero Image --}}
<div class="relative h-64 bg-gray-800">
    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600"
         alt="{{ $recipe->title }}"
         class="w-full h-full object-cover opacity-90">

    {{-- Back button --}}
    <a href="{{ route('home') }}"
       class="absolute top-4 left-4 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center shadow">
        ‹
    </a>

    {{-- Watchlist button --}}
    <form method="POST"
          action="{{ $isInWatchlist ? route('watchlist.destroy', $recipe->id) : route('watchlist.store', $recipe->id) }}"
          class="absolute top-4 right-4">
        @csrf
        @if ($isInWatchlist)
            @method('DELETE')
        @endif
        <button type="submit"
                class="w-9 h-9 bg-white/80 rounded-full flex items-center justify-center shadow">
            @if ($isInWatchlist)
                <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            @else
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            @endif
        </button>
    </form>
</div>

{{-- Content --}}
<div class="bg-white rounded-t-3xl -mt-6 relative px-5 pt-6 pb-24">

    {{-- Title & Rating --}}
    <h1 class="text-xl font-bold text-gray-900 mb-1">{{ $recipe->title }}</h1>
    <div class="flex items-center gap-2 mb-4">
        <div class="flex">
            @for ($i = 1; $i <= 5; $i++)
                <svg class="w-4 h-4 {{ $i <= round($recipe->average_rating) ? 'text-yellow-400' : 'text-gray-200' }}"
                     fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
        </div>
        <span class="text-xs text-gray-400">{{ number_format($recipe->review_count) }} reviews</span>
        <span class="ml-auto text-xs text-primary cursor-pointer">♥ Favorite</span>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-2 bg-gray-50 rounded-2xl p-3 mb-5">
        <div class="text-center">
            <p class="text-xs text-gray-400">Prep Time</p>
            <p class="text-sm font-bold text-gray-800">{{ $recipe->prep_time }} min</p>
        </div>
        <div class="text-center border-l border-gray-200">
            <p class="text-xs text-gray-400">Cook Time</p>
            <p class="text-sm font-bold text-gray-800">{{ $recipe->cook_time }} min</p>
        </div>
        <div class="text-center border-l border-gray-200">
            <p class="text-xs text-gray-400">Cooked</p>
            <p class="text-sm font-bold text-gray-800">{{ $recipe->cooked_count_formatted }}</p>
        </div>
        <div class="text-center border-l border-gray-200">
            <p class="text-xs text-gray-400">Level</p>
            <p class="text-sm font-bold text-gray-800">{{ $recipe->level }}</p>
        </div>
    </div>

    {{-- Tab Navigation --}}
    <div class="flex border-b border-gray-100 mb-5">
        @foreach (['Ingredients', 'Directions', 'Reviews'] as $tab)
            <a href="{{ route('recipes.show', ['recipe' => $recipe->id, 'tab' => $tab]) }}"
               class="flex-1 text-center py-2 text-sm font-medium transition border-b-2
                      {{ $activeTab === $tab
                          ? 'border-primary text-primary'
                          : 'border-transparent text-gray-400' }}">
                {{ $tab }}
            </a>
        @endforeach
    </div>

    {{-- Tab Content --}}
    @if ($activeTab === 'Ingredients')
        <div class="space-y-3">
            @foreach ($recipe->ingredients as $ingredient)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xs font-bold">
                        {{ $loop->iteration }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $ingredient->name }}</p>
                        <p class="text-xs text-gray-400">{{ $ingredient->quantity }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    @elseif ($activeTab === 'Directions')
        <div class="space-y-4">
            @foreach ($recipe->directions as $direction)
                <div class="flex gap-3">
                    <div class="flex-shrink-0 w-7 h-7 bg-primary rounded-full flex items-center justify-center text-white text-xs font-bold">
                        {{ $direction->step_number }}
                    </div>
                    <p class="text-sm text-gray-700 leading-relaxed pt-0.5">
                        {{ $direction->instruction }}
                    </p>
                </div>
            @endforeach
        </div>

    @elseif ($activeTab === 'Reviews')
        {{-- Review Form --}}
        @if (!$userReview)
            <div class="bg-orange-50 border border-orange-100 rounded-2xl p-4 mb-5">
                <p class="text-sm font-semibold text-gray-800 mb-3">Do you like this recipe?</p>
                <form method="POST" action="{{ route('reviews.store', $recipe->id) }}">
                    @csrf
                    {{-- Star Rating --}}
                    <div class="flex gap-2 mb-3" id="star-container">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button" onclick="setRating({{ $i }})"
                                    class="star-btn text-2xl text-gray-300 transition" data-star="{{ $i }}">★</button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="rating-input" value="">

                    <textarea name="comment" rows="3"
                              placeholder="Type your review here..."
                              class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-primary mb-3">{{ old('comment') }}</textarea>

                    @if ($errors->any())
                        <p class="text-red-500 text-xs mb-2">{{ $errors->first() }}</p>
                    @endif

                    <button type="submit"
                            class="w-full bg-primary text-white py-2.5 rounded-full text-sm font-semibold hover:bg-orange-600 transition">
                        Give Review
                    </button>
                </form>
            </div>
        @endif

        {{-- Reviews List --}}
        <div class="space-y-4">
            @forelse ($recipe->reviews as $review)
                <div class="flex gap-3">
                    <div class="w-9 h-9 bg-primary/20 rounded-full flex items-center justify-center text-primary font-bold text-sm flex-shrink-0">
                        {{ strtoupper(substr($review->user->first_name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $review->user->first_name }} {{ $review->user->last_name }}
                            </p>
                            <div class="flex">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}"
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mb-1">{{ $review->created_at->diffForHumans() }}</p>
                        @if ($review->comment)
                            <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-400 text-sm py-4">No reviews yet. Be the first!</p>
            @endforelse
        </div>
    @endif

    {{-- Cooking Now Button --}}
    <div class="fixed bottom-16 left-1/2 -translate-x-1/2 w-full max-w-md px-5">
        <button class="w-full bg-primary text-white py-3.5 rounded-full font-semibold shadow-lg hover:bg-orange-600 transition">
            Cooking Now 🍳
        </button>
    </div>

</div>

<script>
function setRating(value) {
    document.getElementById('rating-input').value = value;
    document.querySelectorAll('.star-btn').forEach(function(btn) {
        if (parseInt(btn.dataset.star) <= value) {
            btn.classList.remove('text-gray-300');
            btn.classList.add('text-yellow-400');
        } else {
            btn.classList.remove('text-yellow-400');
            btn.classList.add('text-gray-300');
        }
    });
}
</script>
@endsection