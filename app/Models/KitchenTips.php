<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitchenTips extends Model
{
    use HasFactory;

    protected $table = 'kitchen_tips';

    protected $fillable = ['name','description','image'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
