<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $fillable = ['user_id', 'cuisine_id', 'food_category_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cuisine()
    {
        return $this->belongsTo(Cuisine::class);
    }

    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class);
    }
}