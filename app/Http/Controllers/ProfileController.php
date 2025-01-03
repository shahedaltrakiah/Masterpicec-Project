<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\KitchenTips;
use App\Models\MealPlanner;
use App\Models\Messages;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.userInfo', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Validate and fill the user data
        $user = $request->user();
        $user->fill($request->validated());

        // Check if email has changed, and reset email verification
        if ($request->user()->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Save the user
        $user->save();

        // Redirect with success message
        return redirect()->route('profile.userInfo')->with('success', 'Profile Updated Successfully');
    }


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function showUserRecipes(Request $request)
    {
        $userId = Auth::id();

        $userRecipes = Recipe::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('profile.userRecipes', compact('userRecipes'))->render(),
            ]);
        }

        return view('profile.userRecipes', compact('userRecipes'));
    }


    public function editUserRecipe($id)
    {
        $recipe = Recipe::findOrFail($id);

        return view('profile.userEditRecipe', compact('recipe'));
    }

    public function createUserRecipe()
    {
        return view ('profile.userCreateRecipe');
    }

    public function showUserOrders()
    {
        return view ('profile.userOrders');
    }
    public function showUserSettings()
    {
        return view ('profile.userSettings');
    }

    public function showUserMessages()
    {
        $userId = Auth::id(); // Get the authenticated user's ID
        $sentMessages = \DB::table('messages')
            ->where('sender_id', $userId)
            ->get();

        return view('profile.userMessages', compact('sentMessages'));
    }

    public function deleteMessage($id)
    {
        $message = Messages::findOrFail($id);
        $message->delete();
        return redirect()->back()->with('success', 'Message deleted successfully.');
    }

    public function showUserKitchenTip()
    {
        return view ('profile.userKitchenTip');
    }

    public function editUserKitchenTip(Request $request, $id)
    {
        $tip = KitchenTips::findOrFail($id);

        $tip->title = $request->input('title');
        $tip->description = $request->input('description');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = strtolower(str_replace(' ', '_', $tip->title)) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/tips'), $fileName);
            $tip->image = 'tips/' . $fileName;
        }

        $tip->save();

        return redirect()->back()->with('success', 'Kitchen Tip updated successfully');
    }

    public function createUserKitchenTip(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:191',
            'description' => 'nullable|string|max:191',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $kitchenTip = new KitchenTips();
        $kitchenTip->user_id = Auth::id();
        $kitchenTip->title = $validatedData['title'];
        $kitchenTip->description = $validatedData['description'];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = strtolower(str_replace(' ', '_', $kitchenTip->title)) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/tips'), $fileName);
            $kitchenTip->image = 'tips/' . $fileName;
        }

        $kitchenTip->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Kitchen Tip created successfully!']);
        }

        return redirect()->route('profile.userKitchenTip')->with('success', 'Kitchen Tip created successfully!');
    }

    public function destroyKitchenTip($id)
    {
        $tip = KitchenTips::findOrFail($id);
        $tip->delete();
        return redirect()->back()->with('success', 'Tip deleted successfully.');
    }


}

