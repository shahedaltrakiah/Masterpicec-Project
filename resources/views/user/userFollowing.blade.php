@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -40px;">
        <h6 class="py-3 mb-lg-5 border-bottom border-gray-200">Recipe Social</h6>

        <div class="recipe-grid mb-5">
            @foreach($recipes as $recipe)
                <article class="recipe-card">
                    <!-- Heart Icon (Wishlist) -->
                    <form method="POST" action="{{ route('wishlist.add', $recipe->id) }}" enctype="multipart/form-data">
                        @csrf
                        <button type="submit" class="save-button" title="Add to Favorites">
                            <img src="{{ URL::asset('images/icons/badge-heart.svg') }}" alt="Favorite Icon">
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
                                <div style="font-weight: 500" class="username">{{ $recipe->user->full_name }}</div>
                            </div>
                        </div>

                        <a href="{{ route('user.singleRecipes', $recipe->id) }}">
                            <h1 class="recipe-title text-primary">{{ $recipe->title }}</h1>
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
                    <div id="shareModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel"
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
    </section>

@endsection
