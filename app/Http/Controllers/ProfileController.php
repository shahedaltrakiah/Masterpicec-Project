<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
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

    public function showUserRecipes()
    {
        return view ('profile.userRecipes');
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
}

