<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\ProfileController;

// ─── Public Routes ────────────────────────────────────────
Route::get('/', fn() => view('welcome'))->name('welcome');

// Register
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.show');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// Login
Route::get('/login', [LoginController::class, 'showForm'])->name('login.show');
Route::post('/login', [LoginController::class, 'login'])->name('login');

// OTP Verify
Route::get('/verify', [OtpController::class, 'showVerify'])->name('verify.show');
Route::post('/verify', [OtpController::class, 'verify'])->name('verify');
Route::post('/verify/resend', [OtpController::class, 'resend'])->name('verify.resend');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('forgot.show');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetOtp'])->name('forgot.send');
Route::get('/forgot-password/verify', [ForgotPasswordController::class, 'showResetVerify'])->name('reset.verify.show');
Route::post('/forgot-password/verify', [ForgotPasswordController::class, 'verifyResetOtp'])->name('reset.verify');
Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('reset.show');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('reset.password');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Profile
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');

// ─── Protected Routes ─────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Onboarding
    Route::get('/onboarding/cuisine', [OnboardingController::class, 'showCuisine'])->name('onboarding.cuisine');
    Route::post('/onboarding/cuisine', [OnboardingController::class, 'saveCuisine'])->name('onboarding.cuisine.save');
    Route::get('/onboarding/category', [OnboardingController::class, 'showCategory'])->name('onboarding.category');
    Route::post('/onboarding/category', [OnboardingController::class, 'saveCategory'])->name('onboarding.category.save');

    // Home
    Route::get('/home', [RecipeController::class, 'home'])->name('home');

    // Recipes
    Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

    // Reviews
    Route::post('/recipes/{id}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // Search
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    // Watchlist
    Route::get('/watchlist', [WatchlistController::class, 'index'])->name('watchlist');
    Route::post('/watchlist/{id}', [WatchlistController::class, 'store'])->name('watchlist.store');
    Route::delete('/watchlist/{id}', [WatchlistController::class, 'destroy'])->name('watchlist.destroy');
});