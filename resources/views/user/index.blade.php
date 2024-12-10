@extends('layouts.userNavigation')

@section('content')

    <div id="foodMoodCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <!-- First Slide -->
            <div class="carousel-item active">
                <div class="card rounded-16 overflow-hidden bg-primary-light border-0 mt-0 mt-md-4">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="p-4 p-md-5 d-flex flex-column justify-content-center h-100 position-relative">
                                <h4 class="mb-3">Good Food <br> Good Mood</h4>
                                <p class="big pr-0 pr-md-5 pb-3 pb-sm-5 pb-lg-0">Where Every Dish Tells a Story.</p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('user.recipes') }}">
                                        <button  class="btn btn-primary"
                                                 type="button">
                                            Explore Recipes
                                        </button>
                                    </a>
                                    <a href="{{ route('login') }}">
                                        <button class="btn btn-outline-primary "
                                                type="button">
                                            Share Your Recipe
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 hero-img">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Second Slide -->
            <div class="carousel-item">
                <div class="card rounded-16 overflow-hidden border-0 bg-primary-light mt-0 mt-md-4">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="p-4 p-md-5 d-flex flex-column justify-content-center h-100 position-relative">
                                <strong>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                        <rect width="20" height="20" fill="rgba(255,255,255,0)"/>
                                        <path
                                            d="M.244,11.423a.834.834,0,0,1,0-1.178L6.494,3.994a.834.834,0,0,1,1.178,0L11.25,7.571l5.9-5.9H14.167a.833.833,0,1,1,0-1.667h5A.833.833,0,0,1,20,.833v5a.834.834,0,0,1-1.667,0V2.845L11.839,9.339a.834.834,0,0,1-1.179,0L7.083,5.761l-5.66,5.661a.834.834,0,0,1-1.179,0Z"
                                            transform="translate(0 4.167)" fill="#ff642f"/>
                                    </svg>
                                    <span class="ml-2 caption font-weight-medium">85% would make this again</span>
                                </strong>
                                <h4 class="my-3">Korean Chicken</h4>
                                <p class="big pr-0 pr-md-5 pb-3 pb-sm-5 pb-lg-0">
                                    This sticky and crispy Korean chicken is packed with flavor. Perfect for every
                                    occasion.
                                </p>
                                <a href="{{ route('user.singleRecipes', 22) }}" class="circle circle-lg tstbite-arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="13.333"
                                         viewBox="0 0 13.333 13.333">
                                        <path
                                            d="M6.077,13.089a.833.833,0,0,1,0-1.178L10.488,7.5H.833a.833.833,0,0,1,0-1.667h9.655L6.077,1.423A.834.834,0,0,1,7.256.244l5.829,5.83a.833.833,0,0,1,0,1.186L7.256,13.089a.834.834,0,0,1-1.179,0Z"
                                            fill="#ff642f"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-7 hero-img-2">
                            <img src="{{ URL::asset('images/hero-2.jpg')}}" alt="Menu">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 90px;">
        <!-- Carousel controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#foodMoodCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#foodMoodCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

    </div>

    <!-- Top-Rated Recipes -->
    <section class="tstbite-components my-4 my-md-5">
        <h5 class="py-3 mb-0">Super Delicious</h5>
        <div class="row">
            @foreach ($topRecipes as $recipe)
                <div class="col-xl-4 col-lg-5 col-md-6">
                    <figure class="mt-2 row g-0 align-items-center tstbite-card">
                        <div class="col-4">
                            <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                               class="tstbite-animation stretched-link rounded-4">
                                <img src="{{ asset('images/' . $recipe->image) }}"
                                     class="w-100 top-recipes" alt="Menu">
                            </a>
                        </div>
                        <figcaption class="col-8">
                            <div class="pl-3">
                                <div class="w-100 float-left">
                                    <div class="float-left">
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
                                    </div>
                                </div>
                                <h6 class="inter-font f-size-20 font-weight-semibold">
                                    <a href="{{ route('user.singleRecipes', $recipe->id) }}" class="text-black">
                                        {{ $recipe->title }}
                                    </a>
                                </h6>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="tstbite-components my-4 my-md-5">
        <h5 class="py-3 mb-0">Popular Categories</h5>
        <div class="row popular-categories-row">
            @foreach ($categories as $category)
                <div class="col-lg-2 col-md-4 col-6">
                    <figure class="my-3 text-center tstbite-card">
                        <a href="{{ route('user.categories') }}"
                           class="tstbite-animation stretched-link rounded-circle">
                            <img src="{{ URL::asset('images/' . $category->image) }}" class="rounded-circle popular-category"
                                 alt="{{ $category->name }}">
                        </a>
                        <figcaption class="mt-2">
                            <a href="{{ route('user.categories') }}"
                               class="tstbite-category-title">{{ $category->type }}</a>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </section>

    </div>

    <!-- Subscribe -->
    <section id="subscribe" class="tstbite-components bg-primary-light my-5 py-5">
        <div class="container">
            <div class="row">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h6 class="mt-0 mt-md-3 mb-3 text-center text-lg-left">Daily Cooking tips and <br>recipes to
                            your inbox!</h6>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group custom-input-group pl-0 pl-lg-5">
                            <input type="email" class="form-control" placeholder="Email Address" id="emailInput" required>
                            <div class="input-group-append">
                                <button id="joinbtn" class="btn btn-primary" type="button">JOIN</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <!-- Latest Recipes -->
        <section class="tstbite-components my-4 my-md-5">
            <h5 class="py-3 mb-0">Latest Recipes</h5>
            <div id="latest-recipes" class="row">
                @foreach ($latestRecipes as $recipe)
                    <div class="col-lg-3 col-md-4 col-6">
                        <figure class="my-3 my-md-4 tstbite-card position-relative">
                            <!-- Heart Icon -->
                            <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <button type="submit" class="heart-icon" title="Add to Favorites">
                                    <img src="{{ URL::asset('images/icons/badge-heart.svg') }}" alt="Favorite Icon">
                                </button>
                            </form>

                            <a href="{{ route('user.singleRecipes', $recipe->id) }}" class="tstbite-animation stretched-link rounded-6">
                                <img src="{{ asset('images/' . $recipe->image) }}" class="w-100 recipe-img" alt="{{ $recipe->title }}">
                            </a>
                            <figcaption class="mt-2">
                                <a href="{{ route('user.singleRecipes', $recipe->id) }}" class="text-black d-block mt-1 font-weight-semibold big">
                                    {{ $recipe->title }}
                                </a>
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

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

    <script>
        document.getElementById('joinbtn').addEventListener('click', function () {
            const emailInput = document.querySelector('.form-control'); // Select the email input field
            const email = emailInput.value.trim(); // Get and trim the input value

            console.log('Trimmed email:', email); // Debug: Print the trimmed email

            // Email validation regex
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(email)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Email',
                    text: 'Please enter a valid email address!',
                    confirmButtonColor: '#FF672F',
                });
                return;
            }

            // If valid, show success message
            Swal.fire({
                icon: 'success',
                title: 'Subscribed!',
                text: 'Thank you for subscribing!',
                confirmButtonColor: '#FF672F',
            });

            // Clear the input field
            emailInput.value = '';
        });
    </script>


@endsection
