@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-lg-5 h4 border-bottom border-gray-200">Recipes</h5>
        <div class="row" style="margin-top: -10px;">
            <div class="col-3">
                <div class="sticky-sidebar" data-uk-sticky="offset: 100; bottom: true; media: @m;">
                    <div class="filter-section">
                        <!-- Dish Type Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Dish Type <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="javascript:void(0)" onclick="filterResults('dish_type', 'Appetizers')">Appetizers</a></li>
                            <li><a href="javascript:void(0)" onclick="filterResults('dish_type', 'Main Courses')">Main Courses</a></li>
                            <li><a href="javascript:void(0)" onclick="filterResults('dish_type', 'Desserts')">Desserts</a></li>
                            <li><a href="javascript:void(0)"  onclick="filterResults('dish_type', 'Snacks')">Snacks</a></li>
                            <li><a href="javascript:void(0)"  onclick="filterResults('dish_type', 'Beverages')">Beverages</a></li>
                        </ul>

                        <!-- Meal Type Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Meal Type <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="javascript:void(0)" onclick="filterResults('meal_type', 'Breakfast')">Breakfast</a></li>
                            <li><a href="#" onclick="filterResults('meal_type', 'Lunch')">Lunch</a></li>
                            <li><a href="#" onclick="filterResults('meal_type', 'Dinners')">Dinners</a></li>
                            <li><a href="#" onclick="filterResults('meal_type', 'Brunch')">Brunch</a></li>
                            <li><a href="#" onclick="filterResults('meal_type', 'Late-Night Snacks')">Late-Night
                                    Snacks</a></li>
                        </ul>

                        <!-- Diet and Health Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Diet and Health <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#" onclick="filterResults('diet_health', 'Vegetarian')">Vegetarian</a></li>
                            <li><a href="#" onclick="filterResults('diet_health', 'Gluten Free')">Gluten Free</a></li>
                            <li><a href="#" onclick="filterResults('diet_health', 'Low-Carb')">Low-Carb</a></li>
                            <li><a href="#" onclick="filterResults('diet_health', 'Keto')">Keto</a></li>
                        </ul>

                        <!-- World Cuisine Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            World Cuisine <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#" onclick="filterResults('world_cuisine', 'Arab Food')">Arab Food</a></li>
                            <li><a href="#" onclick="filterResults('world_cuisine', 'Chinese')">Chinese</a></li>
                            <li><a href="#" onclick="filterResults('world_cuisine', 'Indian')">Indian</a></li>
                            <li><a href="#" onclick="filterResults('world_cuisine', 'Italian')">Italian</a></li>
                            <li><a href="#" onclick="filterResults('world_cuisine', 'Mexican')">Mexican</a></li>
                            <li><a href="#" onclick="filterResults('world_cuisine', 'Korean')">Korean</a></li>
                        </ul>

                        <!-- Seasonal Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Quick <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#" onclick="filterResults('quick', 'Less than 30 min')">Less than 30 min</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-9">

                <div class="recipe-component search">
                    <div class="input-group custom-input-group">
                        <form action="{{ route('recipe.search') }}" method="GET">
                            <input type="text" class="form-control border" placeholder="Search Recipe" name="search"
                                   value="{{ request()->input('search') }}">
                        </form>
                    </div>
                </div>


                @if($recipes->isEmpty())
                    <div class="mt-4 text-center mb-5">
                        <h6>No recipes found. Try searching for something else!</h6>
                        <img src="{{ asset('images/no-results.png') }}" style="max-width: 200px;" >
                    </div>
                @else

                <div class="row" id="recipes-container">
                    @foreach($recipes as $recipe)
                        <div class="col-lg-4 col-md-4 col-6 recipe-item">
                            <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">
                                <!-- Heart Icon -->
                                <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <button type="submit" class="heart-icon" title="Add to Favorites">
                                        <img src="{{ URL::asset('images/icons/badge-heart.svg') }}" alt="Favorite Icon">
                                    </button>
                                </form>

                                <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                   class="tstbite-animation stretched-link rounded-6">
                                    <img src="{{ asset('images/' . $recipe->image) }}" class="w-100 recipe-img"
                                         alt="{{ $recipe->title }}">
                                </a>
                                <figcaption class="tstbite-delicious border-0">
                                    <div class="text-black pt-3 mb-2 px-3">
                                        <div class="d-flex flex-wrap w-100 align-items-center justify-content-between">
                                            <!-- Star Ratings -->
                                            <div class="fabrx-ratings has-rating rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <input type="radio"
                                                           id="radio{{ $recipe->id }}{{ $i }}"
                                                           name="rate{{ $recipe->id }}"
                                                           value="{{ $i }}"
                                                        {{ $recipe->comments->count() > 0 && $i <= round($recipe->comments->avg('rating')) ? 'checked' : '' }}>
                                                    <label for="radio{{ $recipe->id }}{{ $i }}"
                                                           class="custom-starboxes"></label>
                                                @endfor
                                            </div>

                                            <!-- Time -->
                                            <div class="text-gray-300 d-flex align-items-center">
                                                <img src="{{ asset('images/icons/time.svg') }}" alt="Time Icon"
                                                     style="max-width: 18px;">
                                                <small class="text-primary">{{$recipe->time}} min</small>
                                            </div>
                                        </div>

                                        <!-- Recipe Title -->
                                        <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                           class="text-black d-block mt-1 mb-3 font-weight-semibold big">
                                            {{ $recipe->title }}
                                        </a>
                                    </div>
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>

                <div class="text-center py-5">
                    <button id="load-more"
                            class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                        Load More
                    </button>
                </div>
                @endif
            </div>
        </div>

    </section>

    <!-- Add jQuery for AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        let page = 1; // Current page number
        $(document).ready(function () {
            // Load more button functionality
            $('#load-more').click(function () {
                page++;
                $.ajax({
                    url: '{{ route("user.recipes") }}',
                    method: 'GET',
                    data: {
                        page: page,
                    },
                    success: function (data) {
                        if (data.html.trim() === '') {
                            $('#load-more').hide();
                        } else {
                            // Append new recipes
                            $('#recipes-container').append($(data.html).find('#recipes-container').html());
                        }
                    },
                    error: function () {
                        alert('Failed to load more recipes. Please try again later.');
                    }
                });
            });
        });
    </script>

    <script>
        function toggleList(titleElement) {
            const list = titleElement.nextElementSibling;
            const icon = titleElement.querySelector('.icon');

            // Toggle visibility of the list
            if (list.style.display === "none" || list.style.display === "") {
                list.style.display = "block";
                icon.textContent = "-"; // Change icon to minus
            } else {
                list.style.display = "none";
                icon.textContent = "+"; // Change icon to plus
            }
        }

        function filterResults(filterType, filterValue) {
            const currentUrl = new URL(window.location.href);
            const existingFilter = currentUrl.searchParams.get(filterType);

            if (existingFilter) {
                const newFilterValue = existingFilter + ',' + filterValue;
                currentUrl.searchParams.set(filterType, newFilterValue);
            } else {
                currentUrl.searchParams.set(filterType, filterValue);
            }

            window.location.href = currentUrl.toString();
        }

    </script>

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
