@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -20px;">
        <h6 class="py-3 mb-3 mb-lg-5 h6 border-bottom border-gray-200">What to Cook?</h6>

        <div class="recipe-component search mb-5" style="margin-top: -20px;">

            <p class="text-primary" style="font-size: 20px; font-weight: 400;">
                Transform Your Ingredients Into Amazing Meals!
                We've got the perfect recipe for you!
            </p>

            <div class="input-group custom-input-group">
                <form action="{{ route('whatToCook.search') }}" method="GET">
                    <input
                        type="text"
                        class="form-control border"
                        placeholder="Enter ingredients (comma-separated)"
                        name="search"
                        value="{{ request()->input('search') }}">
                </form>

            </div>
        </div>

        @if(!isset($recipes))
            @if(!request()->input('search'))
                <div class="text-center mb-4">
                    <h6>Popular Ingredients</h6>
                    <p class="text-muted">Click on an ingredient to start cooking</p>
                </div>

                <div class="row justify-content-center mb-5">
                    @foreach($popularIngredients as $ingredient)
                        <div class="col-auto mb-3">
                            <a href="{{ route('whatToCook.search', ['search' => $ingredient]) }}"
                               class="btn btn-outline-primary rounded-pill px-4">
                                {{ $ingredient }}
                            </a>
                        </div>
                    @endforeach
                </div>

            @endif
        @endisset

        @isset($recipes)

            @if($recipes->isEmpty())
                <div class="mt-4 text-center mb-5">
                    <h6>No recipes found. Try searching for something else!</h6>
                    <img src="{{ asset('images/no-results.png') }}" style="max-width: 200px;">
                </div>
            @else
                <div class="row" id="recipes-container">
                    @foreach($recipes as $recipe)
                        <div class="col-lg-3 col-md-4 col-6 recipe-item">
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
                    <a href="{{ route ('user.recipes')}}" id="load-more"
                            class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                        Load More
                    </a>
                </div>

            @endif
        @endisset
    </section>

@endsection
