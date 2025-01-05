<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Models\NutritionFacts;
use App\Models\Ingredients;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Instructions;
use Illuminate\Support\Facades\Log;

class RecipeController extends Controller
{
    // -------------- Mange Recipes Admin ------------------

    // Display all recipes
    public function manageRecipes()
    {
        $recipes = Recipe::with(['category', 'user'])->get();
        $categories = Category::all();
        return view('admin.manage-recipes', compact('recipes', 'categories'));

    }

    // View Recipe details
    public function viewRecipe($id)
    {
        $recipe = Recipe::with(['category', 'user'])->findOrFail($id);

        return view('admin.view-recipes', compact('recipe'));
    }

    // Store a new recipe
    public function storeRecipe(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:recipes|max:255',
            'description' => 'required',
            'type' => 'required|exists:categories,id',
            'time' => 'required',
            'recipe_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $recipe = new Recipe();
        $recipe->user_id = auth()->user()->id;
        $recipe->title = $request->title;
        $recipe->description = $request->description;
        $recipe->category_id = $request->type;
        $recipe->time = $request->time;

        if ($request->hasFile('recipe_image')) {
            $fileName = Str::slug($recipe->title) . '.' . $request->file('recipe_image')->getClientOriginalExtension();
            $path = $request->file('recipe_image')->storeAs('recipes', $fileName, 'public');
            $recipe->image = $path;
        }

        $recipe->save();

        return redirect()->back()->with('success', 'Recipe created successfully.');
    }

    // Update recipe details
    public function updateRecipe(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|unique:recipes,title,' . $id . '|max:255',
            'description' => 'required',
            'type' => 'required|exists:categories,id',
            'time' => 'required',
            'recipe_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $recipe = Recipe::findOrFail($id);
        $recipe->title = $request->title;
        $recipe->description = $request->description;
        $recipe->category_id = $request->type;
        $recipe->time = $request->time;

        if ($request->hasFile('recipe_image')) {
            $fileName = Str::slug($recipe->title) . '.' . $request->file('recipe_image')->getClientOriginalExtension();
            $path = $request->file('recipe_image')->storeAs('recipes', $fileName, 'public');
            $recipe->image = $path;
        }

        $recipe->save();

        return redirect()->back()->with('success', 'Recipe updated successfully.');
    }

    // Delete a recipe
    public function destroyRecipe($id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->delete();

        return redirect()->back()->with('success', 'Recipe deleted successfully.');
    }

    // Mange View Recipe from the user page
    public function toggleRecipeStatus(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $recipe->is_active = $request->is_active;
        $recipe->save();

        return response()->json(['success' => true]);
    }

    // -------------- Mange Recipes User ------------------


    // Display all recipes with pagination
    public function recipes(Request $request)
    {
        $filter = $request->input('filter');

        $recipesQuery = Recipe::query()
            ->where('is_active', 1)
            ->whereHas('category', function ($query) {
                $query->where('is_active', 1);
            });

        if ($request->has('dish_type')) {
            switch ($request->input('dish_type')) {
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
            }
        }

        if ($request->has('quick')) {
            switch ($request->input('quick')) {
                case 'Less than 30 min':
                    $recipesQuery->where('category_id', 24);
                    break;
            }
        }

        if ($request->has('meal_type')) {
            switch ($request->input('meal_type')) {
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
            }
        }

        if ($request->has('diet_health')) {
            switch ($request->input('diet_health')) {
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
            }
        }

        if ($request->has('world_cuisine')) {
            switch ($request->input('world_cuisine')) {
                case 'Arab Food':
                    $recipesQuery->where('category_id', 23);
                    break;
                case 'Chinese':
                    $recipesQuery->where('category_id', 21);
                    break;
                case 'Indian':
                    $recipesQuery->where('category_id', 20);
                    break;
                case 'Italian':
                    $recipesQuery->where('category_id', 18);
                    break;
                case 'Mexican':
                    $recipesQuery->where('category_id', 19);
                    break;
                case 'Korean':
                    $recipesQuery->where('category_id', 22);
                    break;
            }
        }

        $recipes = $recipesQuery->orderBy('created_at', 'desc')->paginate(12);

        if ($request->ajax()) {
            $user = auth()->user();
            $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

            return response()->json([
                'html' => view('user.recipes', compact('recipes', 'wishlist'))->render(),
            ]);
        }

        $user = auth()->user();
        $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

        return view('user.recipes', compact('recipes', 'wishlist'));
    }


    public function search(Request $request)
    {
        $query = $request->input('search');

        $recipes = Recipe::where('title', 'like', "%$query%")
            ->orWhereHas('category', function($q) use ($query) {
                $q->where('name', 'like', "%$query%"); }) ->get();

        $user = auth()->user();
        $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

        return view('user.recipes', compact('recipes' ,'wishlist'));
    }

    public function recipe($id, Request $request)
    {
        $recipe = Recipe::findOrFail($id);

        $commentsPerPage = 3;
        $comments = $recipe->comments()->where('comment_status', 'accepted')->paginate($commentsPerPage);

        $hasMoreComments = $comments->hasMorePages();

        $relatedRecipes = Recipe::where('category_id', $recipe->category_id)
            ->where('id', '!=', $id)
            ->take(8)
            ->get();

        $user = auth()->user();
        $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

        if ($request->ajax()) {

            $user = auth()->user();
            $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

            return response()->json([
                'html' => view('user.singleRecipe', compact('recipe', 'comments', 'relatedRecipes','wishlist'))->render(),
                'hasMoreComments' => $hasMoreComments
            ]);
        }

        return view('user.singleRecipe', compact('recipe', 'wishlist' , 'comments', 'relatedRecipes'));
    }


    public function storeUserRecipe(Request $request)
    {
        // Validate the input data
        $validatedData = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'time' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|integer|exists:categories,id',
            'service' => 'required|integer|min:1',
            'ingredients' => 'required|array',
            'ingredients.*' => 'required|string',
            'ingredientAmounts' => 'required|array',
            'ingredientAmounts.*' => 'required|numeric|min:0',
            'unite' => 'required|array',
            'unite.*' => 'required|string',
            'instructions' => 'required|array',
            'instructions.*' => 'required|string',
        ]);

        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->back()->withErrors('User not authenticated.');
        }

        // Create the new recipe
        $recipe = new Recipe();
        $recipe->user_id = auth()->id();
        $recipe->title = $validatedData['title'];
        $recipe->description = $validatedData['description'];
        $recipe->time = $validatedData['time'];
        $recipe->service = $validatedData['service'];
        $recipe->category_id = $validatedData['category_id'];

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid() . '_' . strtolower(str_replace(' ', '_', $recipe->title)) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/recipes'), $imageName);
            $recipe->image = 'recipes/' . $imageName;
        }

        // Begin database transaction
        DB::transaction(function () use ($recipe, $validatedData) {
            // Save the recipe
            $recipe->save();

            // Fetch and calculate nutrition data
            $nutritionData = [];
            foreach ($validatedData['ingredients'] as $index => $ingredient) {
                $quantity = $validatedData['ingredientAmounts'][$index] ?? 1;
                $ingredientQuery = $quantity . ' ' . $ingredient; // prepend quantity to ingredient

                // Make API request to get nutritional data
                $response = Http::withHeaders([
                    'X-Api-Key' => env('API_KEY'),
                ])->withoutVerifying()
                    ->get('https://api.calorieninjas.com/v1/nutrition', ['query' => $ingredientQuery]);

                // Check if the response is valid
                if ($response->ok()) {
                    // Log the JSON data returned
                    $jsonResponse = $response->json();

                    // Check if the 'items' array exists
                    if (isset($jsonResponse['items']) && count($jsonResponse['items']) > 0) {
                        $data = $jsonResponse['items'][0]; // Get the first item

                        $nutritionData[] = [
                            'calories' => ($data['calories'] ?? 0) * $quantity,
                            'protein' => ($data['protein_g'] ?? 0) * $quantity,
                            'fat' => ($data['fat_total_g'] ?? 0) * $quantity,
                            'carbohydrates' => ($data['carbohydrates_total_g'] ?? 0) * $quantity,
                        ];
                    } else {
                        // Add default values if no data
                        $nutritionData[] = [
                            'calories' => 0,
                            'protein' => 0,
                            'fat' => 0,
                            'carbohydrates' => 0,
                        ];
                    }
                } else {
                    $nutritionData[] = [
                        'calories' => 0,
                        'protein' => 0,
                        'fat' => 0,
                        'carbohydrates' => 0,
                    ];
                }
            }

            // Sum all nutrition data
            $totalNutrition = collect($nutritionData)->reduce(function ($carry, $item) {
                return [
                    'calories' => $carry['calories'] + $item['calories'],
                    'protein' => $carry['protein'] + $item['protein'],
                    'fat' => $carry['fat'] + $item['fat'],
                    'carbohydrates' => $carry['carbohydrates'] + $item['carbohydrates'],
                ];
            }, ['calories' => 0, 'protein' => 0, 'fat' => 0, 'carbohydrates' => 0]);

            // Save nutrition facts
            $nutritionFacts = [];
            foreach ($totalNutrition as $nutrient => $amount) {
                $unit = $nutrient === 'calories' ? 'kcal' : 'g';
                $nutritionFacts[] = [
                    'recipe_id' => $recipe->id,
                    'nutrient_name' => ucfirst($nutrient),
                    'amount' => $amount,
                    'unit' => $unit,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            NutritionFacts::insert($nutritionFacts);

            // Save ingredients
            $ingredients = [];
            foreach ($validatedData['ingredients'] as $index => $ingredient) {
                $ingredients[] = [
                    'recipe_id' => $recipe->id,
                    'name' => $ingredient,
                    'quantity' => $validatedData['ingredientAmounts'][$index],
                    'unit' => $validatedData['unite'][$index],
                    'price' => $validatedData['ingredientPrices'][$index] ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Ingredients::insert($ingredients);

            // Save instructions
            $instructions = [];
            foreach ($validatedData['instructions'] as $index => $instruction) {
                $instructions[] = [
                    'recipe_id' => $recipe->id,
                    'step_number' => $index + 1,
                    'description' => $instruction,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Instructions::insert($instructions);
        });

        return redirect()->back()->with('success', 'Recipe created successfully!');
    }

    public function updateUserRecipe(Request $request, $id)
    {
        // Find the recipe
        $recipe = Recipe::findOrFail($id);

        // Validate inputs
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'time' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|integer|exists:categories,id',
            'service' => 'required|integer|min:1',
            'ingredients' => 'required|array',
            'ingredients.*' => 'required|string',
            'ingredientAmounts' => 'required|array',
            'ingredientAmounts.*' => 'required|string',
            'unite' => 'required|array',
            'unite.*' => 'required|string',
            'instructions' => 'required|array',
            'instructions.*' => 'required|string',
            'calories' => 'nullable|numeric',
            'protein' => 'nullable|numeric',
            'fat' => 'nullable|numeric',
            'carbohydrates' => 'nullable|numeric',
            'ingredientPrices' => 'nullable|array', // Validate ingredient prices
            'ingredientPrices.*' => 'nullable|numeric', // If prices are present, they should be numeric
        ]);

        // Update the base recipe details
        $recipe->update([
            'title' => $validated['title'],
            'time' => $validated['time'],
            'description' => $validated['description'],
            'service' => $validated['service'],
            'category_id' => $validated['category_id'],
        ]);

        // Handle image upload if present
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = strtolower(str_replace(' ', '_', $recipe->title)) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/recipes'), $imageName);
            $recipe->image = 'recipes/' . $imageName;
        }

        // Save recipe updates
        $recipe->save();

        // Delete existing related ingredients, instructions, and nutrition facts
        Ingredients::where('recipe_id', $recipe->id)->delete();
        Instructions::where('recipe_id', $recipe->id)->delete();
        NutritionFacts::where('recipe_id', $recipe->id)->delete();

        // Save nutrition facts
        $nutritionFacts = [];

        $nutritionFields = [
            'calories' => 'Calories',
            'protein' => 'Protein',
            'fat' => 'Fat',
            'carbohydrates' => 'Carbohydrates'
        ];

        foreach ($nutritionFields as $field => $nutrient) {
            // Only save if the value exists in the validated data
            if (isset($validated[$field]) && $validated[$field] !== null) {
                // For calories, set unit to kcal, for others to g
                $unit = ($field === 'calories') ? 'kcal' : 'g';

                $nutritionFacts[] = [
                    'recipe_id' => $recipe->id,
                    'nutrient_name' => $nutrient,
                    'amount' => $validated[$field],
                    'unit' => $unit,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        NutritionFacts::insert($nutritionFacts);

        // Save ingredients
        $ingredients = [];
        foreach ($validated['ingredients'] as $index => $ingredient) {
            $ingredients[] = [
                'recipe_id' => $recipe->id,
                'name' => $ingredient,
                'quantity' => $validated['ingredientAmounts'][$index],
                'unit' => $validated['unite'][$index],
                'price' => $validated['ingredientPrices'][$index] ?? 0, // Default price to 0 if not provided
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        Ingredients::insert($ingredients); // Insert ingredients data

        // Save instructions
        $instructions = [];
        foreach ($validated['instructions'] as $index => $instruction) {
            $instructions[] = [
                'recipe_id' => $recipe->id,
                'step_number' => $index + 1,
                'description' => $instruction,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        Instructions::insert($instructions);

        return redirect()->route('profile.userRecipes', ['id' => $recipe->id])
            ->with('success', 'Recipe updated successfully!');
    }

    public function destroyUserRecipe($id)
    {
        $recipe = Recipe::findOrFail($id);

        Ingredients::where('recipe_id', $recipe->id)->delete();
        Instructions::where('recipe_id', $recipe->id)->delete();
        NutritionFacts::where('recipe_id', $recipe->id)->delete();

        $recipe->delete();

        return redirect()->back()->with('success', 'Recipe and related records deleted successfully.');
    }

}
