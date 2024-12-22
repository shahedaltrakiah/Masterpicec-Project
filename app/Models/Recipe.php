<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $table = 'recipes';

    protected $fillable = ['user_id', 'category_name', 'title', 'description', 'time', 'image','is_active'];


    public function wishlist()
    {
        return $this->hasMany(Wishlist::class, 'recipe_id');
    }

    // Relationship with Ingredients
    public function ingredients()
    {
        return $this->hasMany(Ingredients::class);
    }

    public function instructions()
    {
        return $this->hasMany(Instructions::class);
    }

    // Relationship with Nutrition Facts
    public function nutritionFacts()
    {
        return $this->hasMany(NutritionFacts::class , 'recipe_id');
    }

    // Relationship with Comments & Reviews
    public function comments()
    {
        return $this->hasMany(Comment::class, 'recipe_id'); // Explicitly specifying foreign key
    }

    // Relationship with Orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'recipe_id');
    }

    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class , 'category_id');
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'wishlist', 'recipe_id', 'user_id');
    }

}
