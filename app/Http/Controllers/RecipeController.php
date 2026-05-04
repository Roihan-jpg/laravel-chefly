<?php

namespace App\Http\Controllers;

use App\Models\FoodCategory;
use App\Models\Recipe;
use App\Models\Watchlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    public function home(Request $request)
    {
        $user       = Auth::user();
        $activeTab  = $request->get('tab', 'Popular');

        $tabs = ['Popular', 'New Recipe', 'Lunch', 'Dinner'];

        // Featured recipe (paling banyak dimasak)
        $featured = Recipe::with('cuisine')->orderBy('cooked_count', 'desc')->first();

        // Daftar resep berdasarkan tab
        $query = Recipe::with(['cuisine', 'foodCategory', 'reviews']);

        if ($activeTab === 'Popular') {
            $query->orderBy('cooked_count', 'desc');
        } elseif ($activeTab === 'New Recipe') {
            $query->orderBy('created_at', 'desc');
        } elseif ($activeTab === 'Lunch') {
            $query->whereHas('foodCategory', fn($q) => $q->whereIn('name', ['Rice', 'Noodle', 'Pasta']));
        } elseif ($activeTab === 'Dinner') {
            $query->whereHas('foodCategory', fn($q) => $q->whereIn('name', ['Steak', 'Pizza', 'Burger']));
        }

        $recipes = $query->get();

        // ID resep yang ada di watchlist user
        $watchlistIds = Watchlist::where('user_id', $user->id)
            ->pluck('recipe_id')
            ->toArray();

        return view('recipes.home', compact(
            'featured', 'recipes', 'tabs', 'activeTab', 'watchlistIds'
        ));
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'directions', 'reviews.user', 'cuisine', 'foodCategory']);

        $user = Auth::user();

        $isInWatchlist = Watchlist::where('user_id', $user->id)
            ->where('recipe_id', $recipe->id)
            ->exists();

        $userReview = $recipe->reviews->where('user_id', $user->id)->first();

        $activeTab = request()->get('tab', 'Ingredients');

        return view('recipes.show', compact(
            'recipe', 'isInWatchlist', 'userReview', 'activeTab'
        ));
    }
}