<?php

use App\Http\Controllers\KitchenTipController;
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
use App\Http\Controllers\CartController;
use App\Http\Controllers\MealPlannerController;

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
        Route::put('/manageUser/toggle-status/{id}', [AdminController::class, 'toggleStatus'])->name('manageUser.toggleStatus');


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

        // Kitchen Tip
        Route::get('/manageKitchenTip', [KitchenTipController::class, 'manageKitchenTip'])->name('manageKitchenTip');
        Route::post('/manageKitchenTip/store', [KitchenTipController::class, 'storeKitchenTip'])->name('manageKitchenTip.store');
        Route::put('/manageKitchenTip/update/{id}', [KitchenTipController::class, 'updateKitchenTip'])->name('manageKitchenTip.update');
        Route::delete('/manageKitchenTip/destroy/{id}', [KitchenTipController::class, 'destroyKitchenTip'])->name('manageKitchenTip.destroy');
        Route::put('/manageKitchenTip/toggle-status/{id}', [KitchenTipController::class, 'toggleKitchenTipStatus'])->name('manageKitchenTip.toggleStatus');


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
Route::post('/recipes/store', [RecipeController::class, 'storeUserRecipe'])->name('user.recipe.store');
Route::put('/editRecipe/{id}', [RecipeController::class, 'updateUserRecipe'])->name('user.recipes.update');
Route::get('/recipes/search', [RecipeController::class, 'search'])->name('recipe.search');
Route::delete('/recipes/destroy/{id}', [RecipeController::class, 'destroyUserRecipe'])->name('userRecipe.destroy');


Route::get('/user/profile/{id}', [UserController::class, 'userProfileView'])->name('user.profile');
Route::post('/user/follow/{id}', [UserController::class, 'followUser'])->name('user.follow');

// User What to cook
Route::get('/whatToCook', [UserController::class, 'whatToCook'])->name('user.whatToCook');
Route::get('/whatToCook/recipes/search', [UserController::class, 'searchRecipes'])->name('whatToCook.search');


// User Favourite
Route::get('/favourite', [FavouriteController::class, 'favourite'])->name('user.favourite');
Route::post('/favourite/add/{id}', [FavouriteController::class, 'addToWishlist'])->name('wishlist.add');
Route::delete('/favourite/destroy/{id}', [FavouriteController::class, 'destroyWishlist'])->name('wishlist.destroy');

// User Kitchen Tips
Route::get('/kitchenTip/{id}', [UserController::class, 'kitchenTip'])->name('user.kitchenTip');
Route::get('/kitchenTips', [UserController::class, 'kitchenTips'])->name('user.kitchenTips');


Route::get('/userFollowing', [UserController::class, 'userFollowing'])->name('user.userFollowing');


// User Other Pages
Route::match(['get', 'post'], '/contact', [MessageController::class, 'contact'])->name('user.contact');

Route::get('/about', [UserController::class, 'about'])->name('user.about');
Route::get('/fqa', [UserController::class, 'fqa'])->name('user.fqa');
Route::get('/privacyPolicy', [UserController::class, 'privacy'])->name('user.privacyPolicy');
Route::get('/termsOfService', [UserController::class, 'terms'])->name('user.termsOfService');
Route::match(['get', 'post'], '/subscribe', [UserController::class, 'subscribe'])->name('user.subscribe');

// User Checkout
Route::get('/checkout', [OrderController::class, 'showCheckout'])->name('checkout.show');
Route::post ( '/checkout', [OrderController::class, 'submitOrder'])->name('user.checkout');
Route::put('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');

// User Cart

Route::get('/cart', [CartController::class, 'showCart'])->name('user.cart');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');


// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.userInfo');

    Route::get('/userRecipes' , [ProfileController::class, 'showUserRecipes'])->name('profile.userRecipes');
    Route::get('/editRecipe/{id}' , [ProfileController::class, 'editUserRecipe'])->name('profile.editRecipe');
    Route::get('/createRecipe' , [ProfileController::class, 'createUserRecipe'])->name('profile.createRecipe');

    Route::get('/userKitchenTip' , [ProfileController::class, 'showUserKitchenTip'])->name('profile.userKitchenTip');
    Route::match(['post', 'put'], '/editKitchenTip/{id}' , [ProfileController::class, 'editUserKitchenTip'])->name('profile.editKitchenTip');
    Route::post('/createKitchenTip' , [ProfileController::class, 'createUserKitchenTip'])->name('profile.createKitchenTip');
    Route::delete('/userKitchenTip/destroy/{id}', [ProfileController::class, 'destroyKitchenTip'])->name('userKitchenTip.destroy');

    Route::get('/userOrders' , [ProfileController::class, 'showUserOrders'])->name('profile.userOrders');

    Route::get('/userMealPlanner' , [MealPlannerController::class, 'showUserMealPlanner'])->name('profile.userMealPlanner');
    Route::post('/userMealPlanner', [MealPlannerController::class, 'store'])->name('userMealPlanner.store');
    Route::get('/userMealPlanner/recipes/search', [MealPlannerController::class, 'searchRecipes'])->name('userMealPlanner.search');
    Route::delete('/userMealPlanner/destroy/{id}', [MealPlannerController::class, 'destroyMealPlanner'])->name('userMealPlanner.destroy');

    Route::get('/userMessages' , [ProfileController::class, 'showUserMessages'])->name('profile.userMessages');
    Route::delete('/userMessages/{id}', [ProfileController::class, 'deleteMessage'])->name('profile.userMessages.delete');

    Route::get('/userSettings' , [ProfileController::class, 'showUserSettings'])->name('profile.userSettings');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authentication Routes
require __DIR__ . '/auth.php';
