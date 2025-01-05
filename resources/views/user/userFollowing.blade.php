@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-lg-5 border-bottom border-gray-200">Recipe Social</h5>

        <div id="recipes-container" class="recipe-grid mb-5">
            @foreach($recipes as $recipe)
                <article class="recipe-card">

                    <!-- Heart Icon -->
                    <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        <button type="submit" class="heart-icon" title="Add to Favorites">
                            @if (in_array($recipe->id, $wishlist))
                                <!-- Filled Heart -->
                                <svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12,4.25578642 L12.3527273,3.90305917 C13.5718013,2.68341272 15.2255642,1.99817434 16.95,1.99817434 C18.6744359,1.99817434 20.3281987,2.68341272 21.5469408,3.90272724 C22.7665873,5.1218013 23.4518257,6.77556413 23.4518257,8.49999999 C23.4518257,10.2244358 22.7665873,11.8781987 21.5471068,13.0971068 L12.7071068,21.9371068 C12.3165825,22.3276311 11.6834175,22.3276311 11.2928932,21.9371068 L2.45289317,13.0971068 C-0.0860187461,10.5581948 -0.0860187154,6.4418052 2.45289324,3.90289324 C4.99180519,1.36398129 9.10819478,1.36398126 11.6471068,3.90289319 L12,4.25578642 Z"
                                        fill="white"></path>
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

                    <a href="{{ route('user.singleRecipes', $recipe->id) }}">
                        <img src="{{ asset('images/' . $recipe->image) }}" alt="Recipe Image" class="recipe-image">

                    </a>
                    <div class="recipe-content">
                        <div class="recipe-author">
                            <div class="author-avatar">
                                <img src="{{ URL::asset('images/user.png') }}">
                            </div>
                            <div>
                                <div style="font-weight: 500" class="username">
{{--                                    {{ $recipe->user->full_name }}--}}
                                    <a href="{{ route('user.profile', $recipe->user->id) }}" class="hover-black ">
                                        <b class="uerNamee-text"> {{$recipe->user->full_name}} </b>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('user.singleRecipes', $recipe->id) }}">
                            <h1 class="recipe-title uerName-text text-primary">{{ $recipe->title }}</h1>
                        </a>

                        <div class="recipe-stats">
                            <span>⏱️ {{ $recipe->time }} mins</span>
                            <span>👥 4 servings</span>
                            <span>⭐ {{ number_format($recipe->average_rating, 1) }}</span>
                        </div>

                        <div style="margin-bottom: 1rem">
                            @if ($recipe->category)
                                <span class="recipe-tag">{{ $recipe->category->name }}</span>
                                <span class="recipe-tag">{{ $recipe->category->type }}</span>
                            @else
                                <span class="recipe-tag">No category available</span>
                            @endif
                        </div>

                        <div style="display: flex; justify-content: space-between">
                            <span class="action-button">❤️ {{ $recipe->total_likes }}</span>
                            <span class="action-button">💬 {{ $recipe->total_comments }}</span>
                            <a href="#shareModal" data-toggle="modal" class="action-buttonn">📤 Share</a>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div id="shareModal" class="modal fade" tabindex="-1" role="dialog"
                         aria-labelledby="shareModalLabel"
                         aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="shareModalLabel">Share Recipe</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true" style="font-size: 30px;">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body d-flex justify-content-between text-center">
                                    <!-- Facebook -->
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('user.singleRecipes', $recipe->id)) }}"
                                       target="_blank" class="btn btn-facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>

                                    <!-- Twitter -->
                                    <a href="https://twitter.com/intent/tweet?text={{ urlencode('Check out this recipe: ' . $recipe->title) }}&url={{ urlencode(route('user.singleRecipes', $recipe->id)) }}"
                                       target="_blank" class="btn btn-twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>

                                    <!-- WhatsApp -->
                                    <a href="https://wa.me/?text={{ urlencode('Check out this recipe: ' . route('user.singleRecipes', $recipe->id)) }}"
                                       target="_blank" class="btn btn-whatsapp">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>

                                    <!-- Email -->
                                    <a href="mailto:?subject=Check out this recipe&body={{ urlencode(route('user.singleRecipes', $recipe->id)) }}"
                                       target="_blank" class="btn btn-email">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </article>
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
            let page = 1; // Current page number
            $(document).ready(function () {
                // Load more button functionality
                $('#load-more').click(function () {
                    page++;
                    $.ajax({
                        url: '{{ route("user.userFollowing") }}',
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

    </section>

@endsection
