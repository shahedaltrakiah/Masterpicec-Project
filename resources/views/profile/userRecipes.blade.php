@extends('profile.partials.profile-header')

@section('profileContent')

    <!-- My Recipes Tab -->
    <div class="user-recipes ">
        <div class="row" id="recipes-container">
            @foreach(Auth::user()->recipes as $recipe)
                <div class="col-lg-3 col-md-4 col-6">
                    <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">

                        <!-- Edit Icon -->
                        <a href="javascript:void(0);" class="heart-icon" title="Edit this recipe" onclick="showEditNav('{{ $recipe->id }}')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22.333" height="25.666" viewBox="0 0 22.333 25.666">
                                <path
                                    d="M3,22.121a3,3,0,0,1-3-3v-14a3,3,0,0,1,3-3h7a1,1,0,1,1,0,2H3a1,1,0,0,0-1,1v14a1,1,0,0,0,1,1H17a1,1,0,0,0,1-1v-7a1,1,0,1,1,2,0v7a3,3,0,0,1-3,3Zm3.211-6.386a.989.989,0,0,1-.181-.857l1-4a1,1,0,0,1,.264-.465l9.5-9.5A3.121,3.121,0,0,1,21.064.779l.144.135.135.144a3.126,3.126,0,0,1-.135,4.27l-9.5,9.5a1,1,0,0,1-.464.263l-4,1A1.013,1.013,0,0,1,7,16.122.991.991,0,0,1,6.211,15.736Zm12-13.407-9.3,9.3-.529,2.114,2.115-.528,9.3-9.3a1.121,1.121,0,1,0-1.586-1.586Z"></path>
                            </svg>
                        </a>

                        <script>
                            function showEditNav(recipeId) {
                                const editUrl = `/editRecipe/${recipeId}`;
                                window.location.href = editUrl;
                            }
                        </script>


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
                                            <input type="radio" id="radio{{ $recipe->id }}{{ $i }}"
                                                   name="rate{{ $recipe->id }}"
                                                   value="{{ $i }}" {{ $recipe->comments->count() > 0 && $i <= round($recipe->comments->avg('rating')) ? 'checked' : '' }}>
                                            <label for="radio{{ $recipe->id }}{{ $i }}"
                                                   class="custom-starboxes"></label>
                                        @endfor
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
    </div>

@endsection
