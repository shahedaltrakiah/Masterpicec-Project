<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MessageController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        //Tasks
        Route::put('/manageTasks/{id}/status', [TaskController::class, 'updateStatus'])->name('manageTasks.updateStatus');
        Route::post('/manageTasks/store', [TaskController::class, 'storeTask'])->name('manageTasks.store');
        Route::delete('/manageTasks/destroy/{id}', [TaskController::class, 'destroyTask'])->name('manageTasks.destroy');
        Route::put('/manageTasks/update/{id}', [TaskController::class, 'updateTask'])->name('manageTasks.update');


        // Admin Profile
        Route::get('/adminProfile', [AdminController::class, 'adminProfile'])->name('adminProfile');
        Route::get('/adminProfile', [AdminController::class, 'adminProfile'])->name('adminProfile');
        Route::put('/adminProfile/update', [AdminController::class, 'updateAdminProfile'])->name('adminProfile.update');


        // User Management
        Route::get('/manageUser', [AdminController::class, 'manageUser'])->name('manageUser');
        Route::post('/manageUser/store', [AdminController::class, 'storeUser'])->name('manageUser.store');
        Route::put('/manageUser/update/{id}', [AdminController::class, 'update'])->name('manageUser.update');
        Route::delete('/manageUser/destroy/{id}', [AdminController::class, 'destroyUser'])->name('manageUser.destroy');


        // Categories
        Route::get('/manageCategory', [CategoryController::class, 'manageCategory'])->name('manageCategory');
        Route::post('/manageCategory/store', [CategoryController::class, 'storeCategory'])->name('manageCategory.store');
        Route::put('/manageCategory/update/{id}', [CategoryController::class, 'updateCategory'])->name('manageCategory.update');
        Route::delete('/manageCategory/destroy/{id}', [CategoryController::class, 'destroyCategory'])->name('manageCategory.destroy');
        Route::put('/manageCategory/toggle-status/{id}', [CategoryController::class, 'toggleStatus'])->name('manageCategory.toggleStatus');

        // Recipes
        Route::get('/manageRecipes', [RecipeController::class, 'manageRecipes'])->name('manageRecipes');
        Route::post('/manageRecipes/store', [RecipeController::class, 'storeRecipe'])->name('manageRecipes.store');
        Route::get('/manageRecipes/view/{id}', [RecipeController::class, 'viewRecipe'])->name('manageRecipes.view');
        Route::put('/manageRecipes/update/{id}', [RecipeController::class, 'updateRecipe'])->name('manageRecipes.update');
        Route::delete('/manageRecipes/destroy/{id}', [RecipeController::class, 'destroyRecipe'])->name('manageRecipes.destroy');
        Route::put('/manageRecipes/toggle-status/{id}', [RecipeController::class, 'toggleRecipeStatus'])->name('manageRecipes.toggleRecipeStatus');

        // Orders
        Route::get('/manageOrders', [OrderController::class, 'manageOrders'])->name('manageOrders');
        Route::put('/manageOrders/update/{id}', [OrderController::class, 'updateOrder'])->name('manageOrders.update');

        // Comments
        Route::get('/manageComments', [CommentController::class, 'manageComments'])->name('manageComments');
        Route::put('/manageComments/update/{id}', [CommentController::class, 'updateComments'])->name('manageComments.update');

        //Messages
        Route::get('/manageMessages', [MessageController::class, 'manageMessages'])->name('manageMessages');
        Route::put('/manageMessages/{id}/status', [MessageController::class, 'messagesStatus'])->name('manageMessages.messagesStatus');
        Route::post('/manageMessages/reply', [MessageController::class, 'replyMessage'])->name('manageMessages.replyMessage');

        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    });
});


// User Routes
Route::get('/', [UserController::class, 'index'])->name('user.index');

// User Category
Route::get('/categories', [CategoryController::class, 'categories'])->name('user.categories');
Route::get('/categories/{id}', [CategoryController::class, 'category'])->name('user.category');

// User Recipes
Route::get('/recipes', [RecipeController::class, 'recipes'])->name('user.recipes');
Route::get('/recipe/{id}', [RecipeController::class, 'recipe'])->name('user.singleRecipes');
Route::post('/recipe/{id}/comment', [CommentController::class, 'saveComment'])->name('recipe.comment');
Route::post ('/recipes/store', [RecipeController::class, 'storeUserRecipe'])->name('user.recipe.store');
Route::get('/profile/{id}', [RecipeController::class, 'editUserRecipe'])->name('user.recipes.edit');
Route::put('/profile/{id}', [RecipeController::class, 'updateUserRecipe'])->name('user.recipes.update');
Route::get('/recipes/search', [RecipeController::class, 'search'])->name('recipe.search');


Route::get('/user/profile/{id}', [UserController::class, 'userProfileView'])->name('user.profile');
Route::post('/user/follow/{id}', [UserController::class, 'followUser'])->name('user.follow');

// User What to cook
Route::get('/whatToCook', [UserController::class, 'whatToCook'])->name('user.whatToCook');

// User Favourite
Route::get('/favourite', [FavouriteController::class, 'favourite'])->name('user.favourite');
Route::post('/favourite/add/{id}', [FavouriteController::class, 'addToWishlist'])->name('wishlist.add');
Route::delete('/favourite/destroy/{id}', [FavouriteController::class, 'destroyWishlist'])->name('wishlist.destroy');

// User Kitchen Tips
Route::get('/kitchenTip/{id}', [UserController::class, 'kitchenTip'])->name('user.kitchenTip');
Route::get('/kitchenTips', [UserController::class, 'kitchenTips'])->name('user.kitchenTips');

// User Other Pages
Route::match(['get', 'post'], '/contact', [MessageController::class, 'contact'])->name('user.contact');

Route::get('/about', [UserController::class, 'about'])->name('user.about');
Route::get('/fqa', [UserController::class, 'fqa'])->name('user.fqa');
Route::get('/privacyPolicy', [UserController::class, 'privacy'])->name('user.privacyPolicy');
Route::get('/termsOfService', [UserController::class, 'terms'])->name('user.termsOfService');
Route::post('/subscribe', [UserController::class, 'subscribe'])->name('user.subscribe');

// User Cart & Checkout
Route::match(['get', 'post'], '/cart', [OrderController::class, 'cart'])->name('user.cart');
Route::match(['get', 'post'], '/checkout', [OrderController::class, 'checkout'])->name('user.checkout');
Route::put('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');


// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Authentication Routes
require __DIR__ . '/auth.php';
