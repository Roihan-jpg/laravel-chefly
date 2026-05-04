<?php

namespace App\Http\Controllers;

use App\Models\Cuisine;
use App\Models\FoodCategory;
use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function showCuisine()
    {
        // Kalau sudah punya preferensi, langsung ke home
        if (Auth::user()->preferences()->count() > 0) {
            return redirect()->route('home');
        }

        $cuisines = Cuisine::all();
        return view('onboarding.cuisine', compact('cuisines'));
    }

    public function saveCuisine(Request $request)
    {
        $request->validate([
            'cuisines' => 'required|array|min:1',
            'cuisines.*' => 'exists:cuisines,id',
        ], [
            'cuisines.required' => 'Please select at least one cuisine.',
            'cuisines.min'      => 'Please select at least one cuisine.',
        ]);

        // Simpan ke session dulu, nanti disimpan bareng kategori
        session(['selected_cuisines' => $request->cuisines]);

        return redirect()->route('onboarding.category');
    }

    public function showCategory()
    {
        if (!session('selected_cuisines')) {
            return redirect()->route('onboarding.cuisine');
        }

        $categories = FoodCategory::all();
        return view('onboarding.category', compact('categories'));
    }

    public function saveCategory(Request $request)
    {
        $request->validate([
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:food_categories,id',
        ], [
            'categories.required' => 'Please select at least one category.',
            'categories.min'      => 'Please select at least one category.',
        ]);

        $user            = Auth::user();
        $selectedCuisines    = session('selected_cuisines', []);
        $selectedCategories  = $request->categories;

        // Simpan semua kombinasi preferensi
        foreach ($selectedCuisines as $cuisineId) {
            foreach ($selectedCategories as $categoryId) {
                UserPreference::firstOrCreate([
                    'user_id'          => $user->id,
                    'cuisine_id'       => $cuisineId,
                    'food_category_id' => $categoryId,
                ]);
            }
        }

        session()->forget('selected_cuisines');

        return redirect()->route('home');
    }
}