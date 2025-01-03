@extends('layouts.userNavigation')

@section('content')
    <section class="tstbite-components" style="margin-top: -40px;">
        <div class="row align-items-center pt-0 pt-md-5">
            <div class="col-lg-9 col-8">
                <h5 class="py-3 mb-0">
                    <img src="{{ URL::asset('images/icons/badge-heart.svg')}}" alt="Icon" class="mr-2">
                    Favorites
                </h5>
                <div class="mr-2 mr-md-3">
                    <small class="font-size-16">({{ $totalFavorites }} Recipes)</small>
                </div>
            </div>
        </div>
        <hr>
        <div id="favourite-container" class="row">
            @foreach ($favorites as $favorite)
                <div class="col-lg-3 col-md-4 col-6 mb-4">
                    <figure class="tstbite-card position-relative">

                        <form action="{{ route('wishlist.destroy', $favorite->id) }}" method="POST" id="delete-form-{{ $favorite->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="heart-icon" title="Remove from Favorites" style="background-color: #ea2323;" onclick="return confirmDelete({{ $favorite->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="14.666"
                                     viewBox="0 0 13.333 14.666">
                                    <path
                                        d="M3.333,14.666a2,2,0,0,1-2-1.882l0-.118V4H.667a.667.667,0,0,1,0-1.334H3.333V2A2,2,0,0,1,5.216,0l.118,0H8a2,2,0,0,1,2,1.882L10,2v.667h2.667a.667.667,0,0,1,0,1.334H12v8.666a2,2,0,0,1-1.883,2l-.118,0Zm-.667-2a.666.666,0,0,0,.589.662l.077,0H10a.666.666,0,0,0,.662-.589l0-.078V4h-8Zm6-10V2a.666.666,0,0,0-.589-.662L8,1.333H5.333a.667.667,0,0,0-.662.589l0,.077v.667Zm-1.333,8v-4a.667.667,0,0,1,1.333,0v4a.667.667,0,1,1-1.333,0Zm-2.666,0v-4A.667.667,0,1,1,6,6.667v4a.667.667,0,1,1-1.333,0Z"
                                        fill="#ffffff"/>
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
                                        document.getElementById('delete-form-' + id).submit();
                                    }
                                });
                                return false;
                            }
                        </script>


                        <!-- Link to the single recipe -->
                        <a href="{{ route('user.singleRecipes', $favorite->id) }}"
                           class="tstbite-animation stretched-link rounded-6">
                            <img src="{{ asset('images/' . $favorite->image) }}" class="w-100 recipe-img"
                                 alt="{{ $favorite->title }}">
                        </a>
                        <figcaption class="tstbite-delicious border-0">
                            <div class="text-black pt-3 mb-2 ">
                            <div class="d-flex flex-wrap w-100 align-items-center justify-content-between">
                                <!-- Star Ratings -->
                                <div class="fabrx-ratings has-rating rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio"
                                               id="radio{{ $favorite->id }}{{ $i }}"
                                               name="rate{{ $favorite->id }}"
                                               value="{{ $i }}"
                                            {{ $favorite->comments->count() > 0 && $i <= round($favorite->comments->avg('rating')) ? 'checked' : '' }}>
                                        <label for="radio{{ $favorite->id }}{{ $i }}" class="custom-starboxes"></label>
                                    @endfor
                                </div>
                            </div>
                                <!-- Recipe Title -->
                                <a href="{{ route('user.singleRecipes', $favorite->id) }}"
                                   class="text-black d-block mb-3 font-weight-semibold big">
                                    {{ $favorite->title }}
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
                    url: '{{ route("user.favourite") }}',
                    method: 'GET',
                    data: {
                        page: page,
                    },
                    success: function (data) {
                        if (data.html.trim() === '') {
                            $('#load-more').hide();
                        } else {
                            // Append new recipes
                            $('#favourite-container').append($(data.html).find('#favourite-container').html());
                        }
                    },
                    error: function () {
                        alert('Failed to load more recipes. Please try again later.');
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

@endsection
