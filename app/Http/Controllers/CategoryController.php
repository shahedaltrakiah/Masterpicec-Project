<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // -------------- Mange Category Admin ------------------

    // Display all categories
    public function manageCategory()
    {
        $categories = Category::all();
        return view('admin.manage-categories', compact('categories'));
    }

    // Store a new category
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'category_image' => 'nullable|image|max:1024',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->type = $request->type;

        if ($request->hasFile('category_image')) {
            $fileName =  Str::slug($category->name) . '.' . $request->file('category_image')->getClientOriginalExtension();
            $path = $request->file('category_image')->storeAs('categories', $fileName, 'public');
            $category->image = $path;
        }

        $category->save();
        return redirect()->back()->with('success', 'Category created successfully.');
    }

    // Update category details
    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'category_image' => 'nullable|image|max:1024',
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->type = $request->type;

        if ($request->hasFile('category_image')) {
            $fileName =  Str::slug($category->name) . '.' . $request->file('category_image')->getClientOriginalExtension();
            $path = $request->file('category_image')->storeAs('categories', $fileName, 'public');
            $category->image = $path;
        }


        $category->save();

        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    // Delete a category
    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }

    // Mange View category from the user page
    public function toggleStatus(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        // Update the is_active status
        $category->is_active = $request->is_active;
        $category->save();

        return response()->json(['success' => true]);
    }

    // -------------- Mange Category User ------------------

    // Display the categories page
    public function categories()
    {
        $categories = Category::where('is_active', 1)->get();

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

        // Check if there are more pages
        $hasMoreRecipes = $recipes->hasMorePages();

        if ($request->ajax()) {
            $user = auth()->user();
            $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

            return response()->json([
                'html' => view('user.category', compact('category', 'recipes', 'wishlist'))->render(),
                'hasMoreRecipes' => $hasMoreRecipes,
            ]);
        }

        $user = auth()->user();
        $wishlist = $user ? $user->wishlist->pluck('id')->toArray() : [];

        return view('user.category', compact('category', 'recipes', 'wishlist'));
    }


}
