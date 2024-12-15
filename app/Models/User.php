<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'password',
        'full_name',
        'phone_number',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationship with Recipes
    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    // Relationship with Comments and Reviews
    public function commentsReviews()
    {
        return $this->hasMany(Comment::class);
    }


    public function followers(): BelongsToMany
    {
        return $this->belongsToMany( User::class, 'followers', 'followed_id',  'follower_id' );
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany( User::class, 'followers', 'follower_id', 'followed_id');
    }

    public function isFollowing($user)
    {
        return $this->following()->where('followed_id', $user->id)->exists();
    }

    // Relationship with Wishlist
    public function wishlist()
    {
        return $this->belongsToMany(Recipe::class, 'wishlist', 'user_id', 'recipe_id');
    }

    // Relationship with Orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    // Relationship with Messages (Sender)
    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }
}
