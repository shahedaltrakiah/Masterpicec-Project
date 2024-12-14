@extends('layouts.userNavigation')

@section('content')
    <section class="tstbite-components desserts-box" style="margin-top: -60px;">
        <div class="row align-items-end mb-0 mb-md-4 pt-0 pt-md-5">
            <div class="col-lg-9 col-md-8">
                <h5 class="py-3 mb-0">
                    {{ $category->name }}
                    <sup>({{ $category->recipes->count() }} Recipes)</sup>
                </h5>
                <p>{{ $category->description ?? 'No description available.' }}</p>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="sort-filter">
                    <select id="sort-by" class="form-control">
                        <option value="latest">Sort by: Latest</option>
                        <option value="top_rated">Sort by: Top Rated</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row" id="recipes-container">
            @foreach($recipes as $recipe)
                <div class="col-lg-3 col-md-4 col-6">
                    <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">
                        <!-- Heart Icon -->
                        <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST" enctype="multipart/form-data">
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
                                            <label for="radio{{ $recipe->id }}{{ $i }}" class="custom-starboxes"></label>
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
            <button id="load-more" class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                Load More
            </button>
        </div>

        <!-- Add jQuery for AJAX -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
            let page = 1; // Keep track of current page
            $(document).ready(function () {
                // Trigger AJAX when sorting option changes
                $('#sort-by').change(function () {
                    let sortBy = $(this).val();
                    $.ajax({
                        url: '{{ route("user.category", $category->id) }}',
                        method: 'GET',
                        data: {
                            page: page,
                            sort_by: sortBy
                        },
                        success: function (data) {
                            // Replace the recipes container with new data
                            $('#recipes-container').html($(data.html).find('#recipes-container').html());
                        }
                    });
                });

                // Load more button functionality
                $('#load-more').click(function () {
                    page++;
                    let sortBy = $('#sort-by').val(); // Get the current sort option
                    $.ajax({
                        url: '{{ route("user.category", $category->id) }}',
                        method: 'GET',
                        data: {
                            page: page,
                            sort_by: sortBy
                        },
                        success: function (data) {
                            // Append new recipes
                            $('#recipes-container').append($(data.html).find('#recipes-container').html());
                        }
                    });
                });
            });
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

    </section>
@endsection
