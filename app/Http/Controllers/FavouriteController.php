<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    // Display the user's favorite items
    public function favourite(Request $request)
    {
        $favorites = auth()->user()->wishlist()->paginate(8);

        $totalFavorites = auth()->user()->wishlist()->count();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('user.favourite', compact('favorites', 'totalFavorites'))->render(),
            ]);
        }

        return view('user.favourite', compact('favorites', 'totalFavorites'));
    }

    public function addToWishlist(Request $request, $id)
    {
        $user = auth()->user();
        $recipe = Recipe::findOrFail($id);

        if (!auth()->check()) {
            return redirect()->back()->with('error', 'You need to be logged in.');
        }

        if ($user->wishlist()->where('recipe_id', $id)->exists()) {
            return redirect()->back()->with('error', 'Already in wishlist.');
        }

        $user->wishlist()->attach($recipe->id);
        $user->save();

        return redirect()->back()->with('success', 'Recipe added to wishlist successfully!');

    }

    public function destroyWishlist($id)
    {
        $user = auth()->user();

        // Ensure the recipe exists in the user's wishlist
        $wishlistItem = $user->wishlist()->where('recipe_id', $id)->first();

        if (!$wishlistItem) {
            return redirect()->back()->with('error', 'Item not found in your wishlist.');
        }

        // Detach the recipe from the user's wishlist
        $user->wishlist()->detach($id);

        return redirect()->back()->with('success', 'Recipe removed from wishlist successfully!');
    }

}
