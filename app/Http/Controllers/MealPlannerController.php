<?php

namespace App\Http\Controllers;

use App\Models\Ingredients;
use App\Models\MealPlanner;
use App\Models\NutritionFacts;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlannerController extends Controller
{
    public function showUserMealPlanner()
    {
        $mealPlans = MealPlanner::where('user_id', auth()->id())
            ->with('recipe')->get();

        $recipes = Recipe::latest()->paginate(18);

        // Initialize the structure for each day's meals
        $mealsForDays = [
            'Sunday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
            'Monday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
            'Tuesday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
            'Wednesday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
            'Thursday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
            'Friday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
            'Saturday' => ['Breakfast' => null, 'Lunch' => null, 'Dinner' => null],
        ];


        foreach ($mealPlans as $mealPlan) {

            $mealsForDays[$mealPlan->day][$mealPlan->meal_type] = $mealPlan->recipe;
        }

        return view('profile.userMealPlanner', compact('mealPlans', 'recipes', 'mealsForDays'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'meal_type' => 'required|in:Breakfast,Lunch,Dinner',
            'recipe_id' => 'required|exists:recipes,id',
        ]);

        $mealPlanner = new MealPlanner();
        $mealPlanner->user_id = auth()->id();
        $mealPlanner->day = $validated['day'];
        $mealPlanner->meal_type = $validated['meal_type'];
        $mealPlanner->recipe_id = $validated['recipe_id'];
        $mealPlanner->save();


        return redirect()->back()->with('success', 'Meal added successfully!');
    }

    public function searchRecipes(Request $request)
    {
        $query = $request->input('search', '');
        $recipes = Recipe::where('title', 'like', "%{$query}%")->get();

        return view('profile.userMealPlanner', compact('recipes'));
    }

    public function destroyMealPlanner($id)
    {
        $userId = Auth::id();

        $mealPlan = MealPlanner::where('id', $id)->where('user_id', $userId);

        if (!$mealPlan) {
            return redirect()->back()->with('error', 'Meal not found or access denied!');
        }

        $mealPlan->delete();

        return redirect()->back()->with('success', 'Meal deleted successfully!');

    }


}
