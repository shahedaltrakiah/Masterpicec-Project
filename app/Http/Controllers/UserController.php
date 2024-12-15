<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\KitchenTips;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Home Page
    public function index(Request $request)
    {
        $topRecipes = Recipe::with('comments')
            ->get()
            ->sortByDesc(function ($recipe) {
                return $recipe->comments->avg('rating') ?? 0;
            })
            ->take(12);

        $categories = Category::withCount('recipes')
            ->orderByDesc('recipes_count')  // Sort by the number of recipes
            ->take(5)  // Get the top 5 popular categories
            ->get();

        $latestRecipes = Recipe::latest()->paginate(16);


        return view('user.index', compact('topRecipes', 'categories', 'latestRecipes'));
    }

    // What to cook? Page
    public function whatToCook()
    {
        return view('user.whatToCook');
    }

    // Display the about page
    public function about()
    {
        return view('user.about');
    }

    // Display the Kitchen Tips page
    public function kitchenTip($id)
    {
        $kitchenTip = kitchenTips::findOrFail($id);
        $latestKitchenTip = kitchenTips::latest()->paginate(8);
        return view('user.kitchenTip' , compact('latestKitchenTip' , 'kitchenTip'));
    }

    public function kitchenTips()
    {
        $kitchenTips = kitchenTips::all();
        return view('user.kitchenTips' , compact('kitchenTips'));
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

        if ($request->ajax()) { return response()->json([
                'html' => view('user.userProfile', compact('recipes'))->render(),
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

}
