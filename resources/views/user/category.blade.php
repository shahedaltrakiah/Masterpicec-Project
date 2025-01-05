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
                        <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            <button type="submit" class="heart-icon" title="Add to Favorites">
                                @if (in_array($recipe->id, $wishlist))
                                    <!-- Filled Heart -->
                                    <svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12,4.25578642 L12.3527273,3.90305917 C13.5718013,2.68341272 15.2255642,1.99817434 16.95,1.99817434 C18.6744359,1.99817434 20.3281987,2.68341272 21.5469408,3.90272724 C22.7665873,5.1218013 23.4518257,6.77556413 23.4518257,8.49999999 C23.4518257,10.2244358 22.7665873,11.8781987 21.5471068,13.0971068 L12.7071068,21.9371068 C12.3165825,22.3276311 11.6834175,22.3276311 11.2928932,21.9371068 L2.45289317,13.0971068 C-0.0860187461,10.5581948 -0.0860187154,6.4418052 2.45289324,3.90289324 C4.99180519,1.36398129 9.10819478,1.36398126 11.6471068,3.90289319 L12,4.25578642 Z" fill="white"></path>
                                    </svg>
                                @else
                                    <!-- Outlined Heart -->
                                    <svg width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12,4.25578642 L12.3527273,3.90305917 C13.5718013,2.68341272 15.2255642,1.99817434 16.95,1.99817434 C18.6744359,1.99817434 20.3281987,2.68341272 21.5469408,3.90272724 C22.7665873,5.1218013 23.4518257,6.77556413 23.4518257,8.49999999 C23.4518257,10.2244358 22.7665873,11.8781987 21.5471068,13.0971068 L12.7071068,21.9371068 C12.3165825,22.3276311 11.6834175,22.3276311 11.2928932,21.9371068 L2.45289317,13.0971068 C-0.0860187461,10.5581948 -0.0860187154,6.4418052 2.45289324,3.90289324 C4.99180519,1.36398129 9.10819478,1.36398126 11.6471068,3.90289319 L12,4.25578642 Z M20.1330592,11.6827273 C20.9774299,10.8387529 21.4518257,9.69384019 21.4518257,8.49999999 C21.4518257,7.30615978 20.9774299,6.16124705 20.1327273,5.31694077 C19.288753,4.47257015 18.1438402,3.99817435 16.95,3.99817435 C15.7561598,3.99817435 14.6112471,4.47257015 13.7671068,5.31710675 L12.7071068,6.37710676 C12.3165825,6.76763105 11.6834175,6.76763105 11.2928932,6.37710676 L10.2328932,5.31710676 C8.47502982,3.55924342 5.62497018,3.55924344 3.86710681,5.31710681 C2.10924343,7.07497019 2.10924341,9.92502983 3.86710675,11.6828932 L12,19.8157865 L20.1330592,11.6827273 Z"
                                            fill="white"></path>
                                    </svg>
                                @endif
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

        @if ($recipes->hasMorePages())
            <!-- Only show this button if there are more pages -->
            <div class="text-center py-3 mb-4">
                <button id="load-more"
                        class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                    Load More
                </button>
            </div>
        @endif

        <!-- Add jQuery for AJAX -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
            $(document).ready(function () {
                let page = 1; // Keep track of current page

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

                            // Hide the button if no more pages are available
                            if (!data.hasMorePages) {
                                $('#load-more').hide();
                            }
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
