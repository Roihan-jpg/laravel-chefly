<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $recipeId)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Please select a star rating.',
            'rating.min'      => 'Rating must be at least 1 star.',
            'rating.max'      => 'Rating cannot exceed 5 stars.',
        ]);

        $recipe = Recipe::findOrFail($recipeId);

        // Cek apakah user sudah pernah review resep ini
        $existing = Review::where('user_id', Auth::id())
            ->where('recipe_id', $recipe->id)
            ->first();

        if ($existing) {
            return redirect()->route('recipes.show', ['recipe' => $recipe->id, 'tab' => 'Reviews'])
                ->with('error', 'You have already reviewed this recipe.');
        }

        Review::create([
            'user_id'   => Auth::id(),
            'recipe_id' => $recipe->id,
            'rating'    => $request->rating,
            'comment'   => $request->comment,
        ]);

        return view('recipes.review-success', compact('recipe'));
    }
}