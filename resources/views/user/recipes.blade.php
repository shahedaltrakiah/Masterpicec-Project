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
                            <li><a href="#">Appetizers</a></li>
                            <li><a href="#">Main Courses</a></li>
                            <li><a href="#">Desserts</a></li>
                            <li><a href="#">Snacks</a></li>
                            <li><a href="#">Beverages</a></li>
                        </ul>

                        <!-- Meal Type Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Meal Type <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#">Breakfast</a></li>
                            <li><a href="#">Lunch</a></li>
                            <li><a href="#">Dinners</a></li>
                            <li><a href="#">Brunch</a></li>
                            <li><a href="#">Late-Night Snacks</a></li>
                        </ul>

                        <!-- Diet and Health Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Diet and Health <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#">Vegetarian</a></li>
                            <li><a href="#">Gluten Free</a></li>
                            <li><a href="#">Low-Carb</a></li>
                            <li><a href="#">Keto</a></li>
                        </ul>

                        <!-- World Cuisine Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            World Cuisine <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#">Arab Food</a></li>
                            <li><a href="#">Chinese</a></li>
                            <li><a href="#">Indian</a></li>
                            <li><a href="#">Italian</a></li>
                            <li><a href="#">Mexican</a></li>
                            <li><a href="#">Korean</a></li>
                        </ul>

                        <!-- Seasonal Filter -->
                        <h6 class="filter-title" onclick="toggleList(this)">
                            Seasonal <span class="icon">+</span>
                        </h6>
                        <ul class="filter-list">
                            <li><a href="#">Spring</a></li>
                            <li><a href="#">Summer</a></li>
                            <li><a href="#">Autumn</a></li>
                            <li><a href="#">Winter</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-9">

                <div class=" d-flex search-box" style="margin-top: -20px;">
                    <input type="text" name="Search" placeholder=" Search"
                           class="form-control search-input" id="Search2">
                </div>

                <div class="row" id="recipes-container">
                    @foreach($recipes as $recipe)
                        <div class="col-lg-4 col-md-4 col-6">
                            <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">
                                <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                   class="tstbite-animation stretched-link rounded-6">
                                    <img src="{{ asset('images/' . $recipe->image) }}" class="w-100 recipe-img"
                                         alt="{{ $recipe->title }}">
                                </a>
                                <figcaption class="tstbite-delicious border-0">
                                    <div class="text-black pt-3 mb-2 px-3">
                                        <div class="w-100 float-left">
                                            <div class="float-left">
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
                                            </div>
                                        </div>
                                        <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                           class="text-black d-block mt-1 font-weight-semibold big">
                                            {{ $recipe->title }}
                                        </a>
                                    </div>
                                </figcaption>
                                <div class="d-flex flex-wrap justify-content-end">
                                    <div class="text-gray-300 mb-2 px-3">
                                        <img src="{{ asset('images/icons/calendar.svg') }}" alt="Icon">
                                        <small>{{$recipe->time}}min</small>
                                    </div>
                                </div>
                            </figure>
                        </div>
                    @endforeach
                </div>

                <div class="text-center py-5">
                    <a href="#0" class="btn btn-outline-dark px-4 px-md-5 py-1
                    py-md-2 big font-weight-medium">
                        Load More
                    </a>
                </div>
            </div>
        </div>

    </section>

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

        // Hide all lists initially
        document.querySelectorAll('.filter-list').forEach(list => {
            list.style.display = "none";
        });
    </script>

@endsection
