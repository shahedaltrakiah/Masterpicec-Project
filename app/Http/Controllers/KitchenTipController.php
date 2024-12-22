<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\KitchenTips;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KitchenTipController extends Controller
{
    public function manageKitchenTip()
    {
        $kitchenTips = KitchenTips::all();
        return view('admin.manage-tips', compact('kitchenTips'));
    }

    // Store a new category
    public function storeKitchenTip(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|max:1024',
        ]);

        $tip = new KitchenTips();
        $tip->user_id = Auth::user()->id;
        $tip->title = $request->title;
        $tip->description = $request->description;

        if ($request->hasFile('image')) {
            $fileName =  Str::slug($tip->name) . '.' . $request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->storeAs('tips', $fileName, 'public');
            $tip->image = $path;
        }

        $tip->save();
        return redirect()->back()->with('success', 'Kitchen Tip created successfully.');
    }

    // Update category details
    public function updateKitchenTip(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|max:1024',
        ]);

        $tip = KitchenTips::findOrFail($id);
        $tip->user_id = Auth::user()->id;
        $tip->title = $request->title;
        $tip->description = $request->description;

        if ($request->hasFile('image')) {
            $fileName =  Str::slug($tip->name) . '.' . $request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->storeAs('tips', $fileName, 'public');
            $tip->image = $path;
        }

        $tip->save();

        return redirect()->back()->with('success', 'Kitchen Tip updated successfully.');
    }

    // Delete a category
    public function destroyKitchenTip($id)
    {
        $tip = KitchenTips::findOrFail($id);
        $tip->delete();

        return redirect()->back()->with('success', 'Kitchen Tip deleted successfully.');
    }

    // Mange View category from the user page
    public function toggleKitchenTipStatus(Request $request, $id)
    {
        $tip = KitchenTips::findOrFail($id);

        // Update the is_active status
        $tip->is_active = $request->is_active;
        $tip->save();

        return response()->json(['success' => true]);
    }

}
