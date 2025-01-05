<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\Messages;
use App\Models\User;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\Order;
use App\Models\Comment;
use App\Models\Task;

class AdminController extends Controller
{
    // View login Page
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password!');
        }
    }


    public function dashboard()
    {
        // Existing data
        $data = [
            'totalUsers' => User::count(),
            'totalCategories' => Category::count(),
            'totalRecipes' => Recipe::count(),
            'totalOrders' => Order::count(),
            'recentRecipes' => Recipe::latest()->take(5)->get(),
        ];

        // Retrieve tasks
        $tasks = Task::all();

        // Return the view with the data
        return view('admin.dashboard', [
            'data' => $data,
            'tasks' => $tasks,
        ]);
    }

    // Logout
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    // View Admin Profile
    public function adminProfile()
    {
        $admin = Auth::user();
        return view('admin.admin-profile', compact('admin'));
    }

    // Update Admin Profile
    public function updateAdminProfile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'current_password' => 'required_with:new_password|min:6',
            'new_password' => 'nullable|confirmed',
        ]);

        // Update password (if new password is provided)
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (Hash::check($request->current_password, $admin->password)) {
                $admin->password = Hash::make($request->new_password);
            } else {
                return withErrors(['current_password' => 'The current password is incorrect.']);
            }
        }

        $admin->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    // -------------- Mange User ------------------

    // Display all users
    public function manageUser()
    {
        $users = User::all();
        return view('admin.manage-users', compact('users'));
    }

    // Store a new user
    public function storeUser(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = new User();
        $user->full_name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);

        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $imagePath;
        }

        $user->save();

        return redirect()->back()->with('success', 'User added successfully!');
    }

    // Update user details
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user->full_name = $request->full_name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $imagePath;
        }

        $user->save();

        return redirect()->back()->with('success', 'User updated successfully!');
    }

    // Delete a user
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->is_active = $request->is_active;
        $user->save();

        return redirect()->back()->with('success' , 'Status updated successfully!');
    }


}

