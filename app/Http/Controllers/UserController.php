<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ingredients;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\KitchenTips;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class UserController extends Controller
{
    // Home Page
    public function index(Request $request)
    {
        $user = auth()->user();
        $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

        $topRecipes = Recipe::with('comments')
            ->get()
            ->sortByDesc(function ($recipe) {
                return $recipe->comments->avg('rating') ?? 0;
            })
            ->take(12);

        $categories = Category::withCount('recipes')
            ->orderByDesc('recipes_count')
            ->take(6)
            ->get();

        $latestRecipes = Recipe::latest()->paginate(16);

        $topRecipe = $topRecipes->first();

        return view('user.index', compact('topRecipes', 'categories', 'latestRecipes', 'wishlist', 'topRecipe'));
    }


    // What to cook? Page
    public function whatToCook()
    {
        $popularIngredients = DB::table('ingredients')
            ->select('name', DB::raw('COUNT(*) as count'))
            ->groupBy('name')
            ->orderByDesc('count')
            ->limit(5)
            ->pluck('name');

        return view('user.whatToCook', compact('popularIngredients'));
    }

    public function searchRecipes(Request $request)
    {
        $query = $request->input('search', '');

        $terms = array_filter(array_map('trim', preg_split('/[,-]/', $query)));

        if (!empty($terms)) {

            $recipes = Recipe::whereHas('ingredients', function ($queryBuilder) use ($terms) {
                $queryBuilder->where(function ($subQuery) use ($terms) {
                    foreach ($terms as $term) {
                        $subQuery->orWhere('name', 'like', "%{$term}%");
                    }
                });
            })->get();
        } else {

            $recipes = Recipe::latest()->paginate(16);
        }

        return view('user.whatToCook', compact('recipes'));
    }


    // Display the about page
    public function about()
    {
        // Existing data
        $data = [
            'totalUsers' => User::count(),
            'totalRating' => 4.5,
            'totalRecipes' => Recipe::count(),
            'totalComment' => Comment::count(),
        ];

        return view('user.about', [
            'data' => $data,
        ]);
    }

    // Display the Kitchen Tips page
    public function kitchenTip($id)
    {
        $kitchenTip = kitchenTips::findOrFail($id);
        $latestKitchenTip = kitchenTips::latest()->paginate(8);
        return view('user.kitchenTip' , compact('latestKitchenTip' , 'kitchenTip'));
    }

    public function kitchenTips(Request $request)
    {
        $kitchenTips = KitchenTips::latest()->paginate(12);
        $hasMoreTips = $kitchenTips->hasMorePages();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('user.kitchenTips', compact('kitchenTips'))->render(),
                'hasMoreTips' => $hasMoreTips,
            ]);
        }

        return view('user.kitchenTips', compact('kitchenTips'));
    }

    // Terms Page
    public function terms()
    {
        return view('user.termsOfService');
    }

    // Privacy Page
    public function privacy(){
        return view('user.privacyPolicy');
    }

    // FQA Page
    public function fqa()
    {
        return view ('user.fqa');
    }

    public function userProfileView($id, Request $request)
    {
        $user = User::with('followers', 'following')->findOrFail($id);

        $recipes = Recipe::where('user_id', $id)->paginate(12);

        if ($request->ajax()) {

            return response()->json([
                'html' => view('user.profile', compact('recipes'))->render(),
            ]);
        }


        return view('user.userProfile', compact('user', 'recipes'));
    }

    public function followUser($id)
    {
        $userToFollow = User::findOrFail($id);
        $authUser = Auth::user();

        if ($authUser->isFollowing($userToFollow)) {
            $authUser->following()->detach($userToFollow);
            return back()->with('success', 'You unfollowed ' . $userToFollow->full_name);
        }

        $authUser->following()->attach($userToFollow);
        return back()->with('success', 'You followed ' . $userToFollow->full_name);
    }

    public function subscribe()
    {
        return view ('user.subscribe');
    }

    public function userFollowing(Request $request)
    {
        $followingIds = auth()->user()->following()->pluck('users.id');
        $user = auth()->user();
        $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

        $recipes = Recipe::whereIn('user_id', $followingIds)
            ->where('is_active', 1)
            ->paginate(15);

        foreach ($recipes as $recipe) {
            $recipe->total_comments = $recipe->comments()->count();
            $recipe->average_rating = $recipe->comments()->avg('rating');
            $recipe->total_likes = $recipe->wishlist()->count();
        }

        if ($request->ajax()) {

            $user = auth()->user();
            $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

            return response()->json([
                'html' => view('user.userFollowing', compact('recipes','wishlist'))->render(),
            ]);
        }

        return view('user.userFollowing', compact('recipes','wishlist'));
    }

}
