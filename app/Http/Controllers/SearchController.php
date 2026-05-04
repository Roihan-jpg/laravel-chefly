<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query       = $request->get('q', '');
        $recipes     = collect();
        $suggestions = collect();
        $notFound    = false;

        if ($query) {
            // Cari resep berdasarkan judul
            $recipes = Recipe::with(['cuisine', 'reviews'])
                ->where('title', 'like', "%{$query}%")
                ->orWhereHas('cuisine', fn($q) => $q->where('name', 'like', "%{$query}%"))
                ->orWhereHas('foodCategory', fn($q) => $q->where('name', 'like', "%{$query}%"))
                ->get();

            $notFound = $recipes->isEmpty();
        } else {
            // Rekomendasi saat belum search — tampilkan resep populer
            $suggestions = Recipe::with(['cuisine', 'reviews'])
                ->orderBy('cooked_count', 'desc')
                ->take(4)
                ->get();
        }

        return view('recipes.search', compact('query', 'recipes', 'suggestions', 'notFound'));
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'directions', 'reviews.user', 'cuisine', 'foodCategory']);
        return view('recipes.show', [
            'recipe'        => $recipe,
            'isInWatchlist' => false,
            'userReview'    => null,
            'activeTab'     => 'Ingredients',
        ]);
    }
}