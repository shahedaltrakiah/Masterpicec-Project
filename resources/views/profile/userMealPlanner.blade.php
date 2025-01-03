@extends('profile.partials.profile-header')

@section('profileContent')

    <div class="user-mealPlanner">
        <div class="days-row mt-4 row">
            @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $index => $day)
                <div class="day-card col-md-3 col-6 mb-4">
                    <h2>{{ $day }}</h2>

                    @foreach(['Breakfast', 'Lunch', 'Dinner'] as $mealType)
                        <div class="meal-slot">
                            <div class="d-flex align-items-center justify-content-between">
                                <h3>{{ $mealType }}</h3>

                                @if(isset($mealsForDays[$day][$mealType]))
                                    <form
                                        action="{{ route('userMealPlanner.destroy', $mealsForDays[$day][$mealType]->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="heart-iconn" title="Remove from Favorites"
                                                style="background-color: #ea2323;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="14.666"
                                                 viewBox="0 0 13.333 14.666">
                                                <path
                                                    d="M3.333,14.666a2,2,0,0,1-2-1.882l0-.118V4H.667a.667.667,0,0,1,0-1.334H3.333V2A2,2,0,0,1,5.216,0l.118,0H8a2,2,0,0,1,2,1.882L10,2v.667h2.667a.667.667,0,0,1,0,1.334H12v8.666a2,2,0,0,1-1.883,2l-.118,0Zm-.667-2a.666.666,0,0,0,.589.662l.077,0H10a.666.666,0,0,0,.662-.589l0-.078V4h-8Zm6-10V2a.666.666,0,0,0-.589-.662L8,1.333H5.333a.667.667,0,0,0-.662.589l0,.077v.667Zm-1.333,8v-4a.667.667,0,0,1,1.333,0v4a.667.667,0,1,1-1.333,0Zm-2.666,0v-4A.667.667,0,1,1,6,6.667v4a.667.667,0,1,1-1.333,0Z"
                                                    fill="#ffffff"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                            </div>
                            @if(isset($mealsForDays[$day][$mealType]))
                                <div class="col-xl-4 col-lg-5 col-md-6">
                                    <figure class="mt-2 row g-0 align-items-center tstbite-card">
                                        <div class="col-11">
                                            <a href="{{ route('user.singleRecipes', $mealsForDays[$day][$mealType]->id) }}"
                                               class="tstbite-animation stretched-link rounded-4">
                                                <img
                                                    src="{{ asset('images/' . $mealsForDays[$day][$mealType]->image) }}"
                                                    class="w-100 top-recipes" alt="Menu">
                                            </a>
                                        </div>
                                        <figcaption class="col-1">
                                            <div class="pl-3">
                                                <p class="inter-font font-weight-semibold">
                                                    <a href="{{ route('user.singleRecipes', $mealsForDays[$day][$mealType]->id) }}"
                                                       class="text-black">
                                                        {{ $mealsForDays[$day][$mealType]->title }}                                                    </a>
                                                </p>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </div>

                            @else
                                <button class="add-meal-btn" data-day="{{ $day }}" data-meal-type="{{ $mealType }}">+
                                    Add Meal
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Add Meal Modal -->
        <div id="meal-modal" class="modal" style="display: none;">
            <div class="modal-content">
                <h6 class="section-title">Select a Meal</h6>
                <div class="recipe-component search">
                    <div class="input-group custom-input-group">
                        <form action="{{ route('userMealPlanner.search') }}" method="GET">
                            <input type="text" class="form-control border" placeholder="Search Recipe" name="search"
                                   value="{{ request()->input('search') }}">
                        </form>
                    </div>
                </div>
                <div id="latest-recipes" class="row">
                    @foreach($recipes as $recipe)
                        <div class="col-xl-4 col-lg-3 col-md-4 col-sm-5">
                            <figure class="my-3 text-center tstbite-card bg-lightest-gray rounded">
                                <form action="{{ route('userMealPlanner.store') }}" method="POST"
                                      enctype="multipart/form-data" class="meal-form">
                                    @csrf
                                    <input type="hidden" name="day" class="selected-day">
                                    <input type="hidden" name="meal_type" class="selected-meal-type">
                                    <input type="hidden" name="recipe_id" value="{{$recipe->id}}"
                                           class="selected-recipe-id">
                                    <button type="submit" class="heart-icon" title="Add to Planner"
                                            style="background-color: white !important; margin-right: -5px; margin-top: -5px;">
                                        <img src="{{ URL::asset('images/icons/checked.svg') }}" alt="Favorite Icon">
                                    </button>
                                </form>

                                <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                   class="tstbite-animation stretched-link">
                                    <img src="{{ asset('images/' . $recipe->image) }}"
                                         class="w-100 rounded-6 recipe-img-2"
                                         alt="{{ $recipe->title }}">
                                </a>

                                <figcaption class="p-2">
                                    <h6 class="font-weight-semibold inter-font small mb-0">
                                        <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                           class="text-black d-block mt-1 mb-3 font-weight-semibold big">
                                            {{ $recipe->title }}
                                        </a>
                                    </h6>
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <script>
            let selectedDay = '';
            let selectedMealType = '';

            document.addEventListener('DOMContentLoaded', () => {
                // Add click event to each meal add button
                document.querySelectorAll('.add-meal-btn').forEach(button => {
                    button.addEventListener('click', (e) => {
                        // Capture the day and meal type from the clicked button
                        selectedDay = e.target.dataset.day;
                        selectedMealType = e.target.dataset.mealType;

                        // Set the values in all forms in the modal
                        document.querySelectorAll('.meal-form .selected-day').forEach(input => {
                            input.value = selectedDay;
                        });
                        document.querySelectorAll('.meal-form .selected-meal-type').forEach(input => {
                            input.value = selectedMealType;
                        });

                        // Show the modal to select a recipe
                        document.getElementById('meal-modal').style.display = 'flex';
                    });
                });

            });

        </script>

    </div>

@endsection
