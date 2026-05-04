<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'title', 'description', 'thumbnail', 'video_url',
        'prep_time', 'cook_time', 'level', 'cuisine_id',
        'food_category_id', 'cooked_count',
    ];

    public function cuisine()
    {
        return $this->belongsTo(Cuisine::class);
    }

    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class);
    }

    public function ingredients()
    {
        return $this->hasMany(RecipeIngredient::class);
    }

    public function directions()
    {
        return $this->hasMany(RecipeDirection::class)->orderBy('step_number');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function getCookedCountFormattedAttribute(): string
    {
        if ($this->cooked_count >= 1000) {
            return round($this->cooked_count / 1000, 1) . 'K';
        }
        return (string) $this->cooked_count;
    }
}