@extends('profile.partials.profile-header')

@section('profileContent')

    <!-- My Recipes Tab -->
    <div class="user-recipes ">
        <div class="row" id="recipes-container">
            @foreach( $userRecipes as $recipe)
                <div class="col-lg-3 col-md-4 col-6">
                    <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">

                        <div class="icon-container d-flex justify-content-between p-2">

                            <!-- Edit Icon -->
                            <a href="javascript:void(0);" class="heart-icon" title="Edit this recipe"
                               onclick="showEditNav('{{ $recipe->id }}')">

                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19.122"
                                     viewBox="0 0 20 19.122">
                                    <path
                                        d="M.212,18.735a.994.994,0,0,1-.181-.857l1-4a1,1,0,0,1,.264-.464l12.5-12.5A3.12,3.12,0,0,1,16.606.059l.2.047L17,.163a3.122,3.122,0,0,1,1.211,5.166l-12.5,12.5a1,1,0,0,1-.464.264l-4,1A1.006,1.006,0,0,1,1,19.122,1,1,0,0,1,.212,18.735Zm15-16.407L2.9,14.632l-.529,2.115,2.115-.529,12.3-12.3a1.121,1.121,0,0,0-.5-1.876A1.172,1.172,0,0,0,16,2,1.114,1.114,0,0,0,15.208,2.328ZM10,19.121a1,1,0,1,1,0-2h9a1,1,0,0,1,0,2Z"
                                        fill="#ffffff" transform="translate(0 0)"></path>
                                </svg>

                            </a>

                            <script>
                                function showEditNav(recipeId) {
                                    const editUrl = `/editRecipe/${recipeId}`;
                                    window.location.href = editUrl;
                                }
                            </script>

                            <form action="{{ route('userRecipe.destroy', $recipe->id) }}" method="POST" class="mb-0" id="delete-form-{{ $recipe->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="heart-iconn" title="Remove from Favorites" style="background-color: #ea2323;" onclick="return confirmDelete({{ $recipe->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="14.666" viewBox="0 0 13.333 14.666">
                                        <path d="M3.333,14.666a2,2,0,0,1-2-1.882l0-.118V4H.667a.667.667,0,0,1,0-1.334H3.333V2A2,2,0,0,1,5.216,0l.118,0H8a2,2,0,0,1,2,1.882L10,2v.667h2.667a.667.667,0,0,1,0,1.334H12v8.666a2,2,0,0,1-1.883,2l-.118,0Zm-.667-2a.666.666,0,0,0,.589.662l.077,0H10a.666.666,0,0,0,.662-.589l0-.078V4h-8Zm6-10V2a.666.666,0,0,0-.589-.662L8,1.333H5.333a.667.667,0,0,0-.662.589l0,.077v.667Zm-1.333,8v-4a.667.667,0,0,1,1.333,0v4a.667.667,0,1,1-1.333,0Zm-2.666,0v-4A.667.667,0,1,1,6,6.667v4a.667.667,0,1,1-1.333,0Z" fill="#ffffff"/>
                                    </svg>
                                </button>
                            </form>

                            <script>
                                function confirmDelete(id) {
                                    Swal.fire({
                                        title: 'Are you sure?',
                                        text: "You won't be able to undo this!",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonText: 'Yes, delete it!',
                                        confirmButtonColor: 'red',
                                        cancelButtonText: 'No, cancel!',
                                        reverseButtons: true
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            // If confirmed, submit the form
                                            document.getElementById('delete-form-' + id).submit();
                                        }
                                    });
                                    // Prevent form submission until confirmed
                                    return false;
                                }
                            </script>


                        </div>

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

        <!-- Add jQuery for AJAX -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
            let page = 1; // Current page number
            $(document).ready(function () {
                // Load more button functionality
                $('#load-more').click(function () {
                    page++;
                    $.ajax({
                        url: '{{ route("profile.userRecipes") }}',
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

    </div>

@endsection
