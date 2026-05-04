<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Watchlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WatchlistController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q', '');
        $user  = Auth::user();

        $watchlistQuery = Watchlist::with(['recipe.cuisine', 'recipe.reviews'])
            ->where('user_id', $user->id);

        if ($query) {
            $watchlistQuery->whereHas('recipe', fn($q) =>
                $q->where('title', 'like', "%{$query}%")
            );
        }

        $watchlists = $watchlistQuery->latest('created_at')->get();

        return view('watchlist.index', compact('watchlists', 'query'));
    }

    public function store($recipeId)
    {
        $recipe = Recipe::findOrFail($recipeId);

        Watchlist::firstOrCreate([
            'user_id'   => Auth::id(),
            'recipe_id' => $recipe->id,
        ], [
            'created_at' => now(),
        ]);

        return back()->with('success', 'Recipe added to watchlist!');
    }

    public function destroy($recipeId)
    {
        Watchlist::where('user_id', Auth::id())
            ->where('recipe_id', $recipeId)
            ->delete();

        return back()->with('success', 'Recipe removed from watchlist.');
    }
}