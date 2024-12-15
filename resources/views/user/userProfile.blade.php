@extends('layouts.userNavigation')

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')

    <!-- Profile Header -->

    <div class="profile-header rounded-2">
        <img
            src="{{ $user->profile_image ? URL::asset('images/' . $user->profile_image) : URL::asset('images/user.png') }}"
            alt="Profile Picture" class="profile-image">
        <h5 class="text-black">{{ $user->full_name }}</h5>

        <p id="chef-bio" class="text-muted">
            {{ $user->bio ?? 'No bio available' }}
        </p>

        <div class="profile-stats">
            <div class="stat-item">
                <strong>{{ $user->recipes->count() }}</strong> Recipes
            </div>
            <div class="stat-item">
                <strong>{{ $user->followers->count() }}</strong> Followers
            </div>
            <div class="stat-item">
                <strong>{{ $user->following->count() }}</strong> Following
            </div>
        </div>

        @if(Auth::id() !== $user->id)
            <form action="{{ route('user.follow', $user->id) }}" method="POST">
                @csrf
                <button class="btn btn-primary follow-btn" id="follow-btn">
                    <i class="fas fa-user-plus"></i>
                    {{ Auth::user()->isFollowing($user) ? 'Unfollow' : 'Follow' }}
                </button>
            </form>
        @endif
    </div>

    <!-- Latest Recipes Section -->
    <div class="container mt-4">
        <h6 class="mb-4">Latest Recipes</h6>
        <div class="row" id="recipes-container">
            @foreach($recipes as $recipe)
                <div class="col-lg-3 col-md-4 col-6">
                    <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">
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
                                        <img src="{{ asset('images/icons/time.svg') }}" alt="Time Icon" style="max-width: 18px;">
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
            <button id="load-more"
                    class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                Load More
            </button>
        </div>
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
                    url: '{{ route("user.profile", $user->id) }}',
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
