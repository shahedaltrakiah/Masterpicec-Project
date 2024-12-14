<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Messages;
use App\Models\Recipe;
use App\Models\Order;
use App\Models\Comment;
use App\Models\Wishlist;
use App\Models\KitchenTips;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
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

    // Display the categories page
    public function categories()
    {
        $categories = Category::all();

        return view('user.categories', compact('categories'));
    }

    // Display a specific category's page
    public function category($id, Request $request)
    {
        $category = Category::with('recipes')->findOrFail($id);
        $sortBy = $request->input('sort_by', 'latest');

        if ($sortBy == 'latest') {
            $recipes = $category->recipes()->orderBy('created_at', 'desc')->paginate(8);
        } elseif ($sortBy == 'top_rated') {
            $recipes = $category->recipes()->withAvg('comments', 'rating')->orderBy('comments_avg_rating', 'desc')->paginate(8);
        } else {
            $recipes = $category->recipes()->paginate(8);
        }

        if ($request->ajax()) {
            return response()->json([
                'html' => view('user.category', compact('category', 'recipes'))->render(),
            ]);
        }

        return view('user.category', compact('category', 'recipes'));
    }

    // Display all recipes with pagination
    public function recipes(Request $request)
    {
        $filter = $request->input('filter');

        $recipesQuery = Recipe::query();

        // Apply filter based on the selected category
        switch ($filter) {
            case 'Appetizers':
                $recipesQuery->where('category_id', 3);
                break;
            case 'Main Courses':
                $recipesQuery->where('category_id', 4);
                break;
            case 'Desserts':
                $recipesQuery->where('category_id', 5);
                break;
            case 'Snacks':
                $recipesQuery->where('category_id', 6);
                break;
            case 'Beverages':
                $recipesQuery->where('category_id', 7);
                break;
            case 'Breakfast':
                $recipesQuery->where('category_id', 8);
                break;
            case 'Lunch':
                $recipesQuery->where('category_id', 9);
                break;
            case 'Dinners':
                $recipesQuery->where('category_id', 10);
                break;
            case 'Brunch':
                $recipesQuery->where('category_id', 11);
                break;
            case 'Late-Night Snacks':
                $recipesQuery->where('category_id', 12);
                break;
            case 'Vegetarian':
                $recipesQuery->where('category_id', 13);
                break;
            case 'Gluten Free':
                $recipesQuery->where('category_id', 15);
                break;
            case 'Low-Carb':
                $recipesQuery->where('category_id', 16);
                break;
            case 'Keto':
                $recipesQuery->where('category_id', 17);
                break;
            case 'Arab Food':
                $recipesQuery->where('category_id', 18);
                break;
            case 'Chinese':
                $recipesQuery->where('category_id', 19);
                break;
            case 'Indian':
                $recipesQuery->where('category_id', 20);
                break;
            case 'Italian':
                $recipesQuery->where('category_id', 21);
                break;
            case 'Mexican':
                $recipesQuery->where('category_id', 22);
                break;
            case 'Korean':
                $recipesQuery->where('category_id', 23);
                break;
            case 'Less than 30 min':
                $recipesQuery->where('category_id', 24);
                break;
            default:
                // No filter applied, or handle default case
                break;
        }

        // Get the recipes with pagination
        $recipes = $recipesQuery->orderBy('category_id', 'desc')->paginate(12);

        // Handle AJAX request to return filtered HTML
        if ($request->ajax()) {
            return response()->json([
                'html' => view('user.recipes', compact('recipes'))->render(),
            ]);
        }

        // Return the view with the recipes
        return view('user.recipes', compact('recipes'));
    }


    public function recipe($id, Request $request)
    {
        $recipe = Recipe::findOrFail($id);

        $page = $request->get('page', 1);
        $commentsPerPage = 3; // You can set the number of comments per page here

        // Retrieve comments with pagination
        $comments = $recipe->comments()->paginate($commentsPerPage, ['*'], 'page', $page);

        // Check if there are more comments to load
        $hasMoreComments = $comments->hasMorePages();

        // Get related recipes based on the current recipe's category
        $relatedRecipes = Recipe::where('category_id', $recipe->category_id)
            ->where('id', '!=', $id)
            ->take(8)
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('user.singleRecipe', compact('recipe', 'comments', 'relatedRecipes'))->render(),
                'hasMoreComments' => $hasMoreComments
            ]);
        }

        return view('user.singleRecipe', compact('recipe', 'comments', 'relatedRecipes'));
    }

    public function saveComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        if (!auth()->check()) {
            return redirect()->back()->with('error', 'You need to be logged in to post a comment.');
        }

        $recipe = Recipe::findOrFail($id);

        $recipe->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment,
            'rating' => $request->rating, // Save the rating
        ]);

        return redirect()->back()->with('success', 'Comment and rating posted successfully!');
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


    public function whatToCook()
    {
        return view('user.whatToCook');
    }

    // Handle the contact form submission
    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'message' => 'required|string',
            ]);

            Messages::create([
                'sender_id' => Auth::check() ? Auth::id() : null,
                'receiver_id' => 1,
                'content' => $validated['message'],
            ]);

            return redirect()->route('user.contact')->with('success', 'Thank you for contacting us!');
        }

        return view('user.contact');
    }

    // Display the about page
    public function about()
    {
        return view('user.about');
    }

    // Display the blog page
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


    // Handle the cart form submission
    public function cart(Request $request)
    {
        // Assuming you're adding an item to the cart
        $validated = $request->validate([
            'item_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = new Cart($validated);
        $cart->user_id = auth()->id();
        $cart->save();

        return redirect()->route('user.cart')->with('success', 'Item added to cart!');
    }

    // Handle the checkout form submission
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        return redirect()->route('user.checkout')->with('success', 'Checkout successful!');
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

    // Search Page
    public function search()
    {
        return view ('user.search');
    }

}
