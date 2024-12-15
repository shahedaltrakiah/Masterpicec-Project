<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredients extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipe_id',
        'name',
        'quantity',
        'price',
        'unit'
    ];

    // Relationship with Recipe
    public function recipe()
    {
        return $this->belongsTo(Recipe::class , 'recipe_id');
    }

    public function order_items()
    {
        return $this->hasMany(OrderItems::class);
    }

}
