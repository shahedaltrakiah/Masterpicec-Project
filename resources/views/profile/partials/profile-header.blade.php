@extends('layouts.userNavigation')

{{--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">--}}

@section('content')

    <div class="profile-header rounded-2">
        <img
            src="{{ Auth::user()->profile_image ? URL::asset('/images/' .Auth::user()->profile_image) : URL::asset('images/user.png') }}"
            alt="Profile Picture" class="profile-image">
        <h5 class="text-black">{{Auth::user()->full_name}}</h5>
        <div class="profile-stats">
            <div class="stat-item">
                <strong>{{Auth::user()->recipes->count()}}</strong>
                Recipes
            </div>
            <div class="stat-item">
                <strong>{{Auth::user()->followers->count()}}</strong>
                Followers
            </div>
            <div class="stat-item">
                <strong>{{Auth::user()->following->count()}}</strong>
                Following
            </div>
        </div>
    </div>

    <div class="profile-tabs mb-5">
        <ul class="nav nav-tabs" id="profileTabs" role="tablist">

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userInfo') }}"
                   class="nav-link {{ Route::is('profile.userInfo') ? 'active' : '' }}">
                    <i class="fas fa-user"></i>  Info
                </a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userRecipes') }}"
                   class="nav-link {{ Route::is('profile.userRecipes') ? 'active' : '' }}">
                    <i class="fas fa-utensils"></i> My Recipes
                </a>
            </li>

            <!-- (Initially hidden) -->
            <li class="nav-item" style="{{ Route::is('profile.editRecipe') && isset($recipe) ? 'display: block;' : 'display: none;' }}">
                @if (isset($recipe))
                    <a href="{{ route('profile.editRecipe', ['id' => $recipe->id]) }}" class="nav-link {{ Route::is('profile.editRecipe') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle"></i> Edit Recipe
                    </a>
                @endif
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.createRecipe') }}"
                   class="nav-link {{ Route::is('profile.createRecipe') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> Create Recipe
                </a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userKitchenTip') }}"
                   class="nav-link {{ Route::is('profile.userKitchenTip') ? 'active' : '' }}">
                    <i class="fa-regular fa-lightbulb"></i> Tips
                </a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userOrders') }}"
                   class="nav-link {{ Route::is('profile.userOrders') ? 'active' : '' }}">
                    <i class="fas fa-shopping-basket"></i> My Orders
                </a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userMealPlanner') }}"
                   class="nav-link {{ Route::is('profile.userMealPlanner') ? 'active' : '' }}">
                    <i class="fas fa-calendar-week"></i> Meal Planner
                </a>
            </li>

            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userMessages') }}"
                   class="nav-link {{ Route::is('profile.userMessages') ? 'active' : '' }}">
                    <i class="fa-solid fa-message"></i> Messages
                </a>
            </li>


            <li class="nav-item" role="presentation">
                <a href="{{ route('profile.userSettings') }}"
                   class="nav-link {{ Route::is('profile.userSettings') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
        </ul>

        <div class="content">

            @yield('profileContent')


        </div>

    </div>

    <!-- Bootstrap JS and Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <!-- Success Message -->
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff672f',
            });
        </script>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff672f',
            });
        </script>
    @endif

@endsection

