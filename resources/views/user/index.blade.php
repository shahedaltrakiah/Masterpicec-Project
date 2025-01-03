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
                                        <button class="btn btn-primary" type="button">
                                            Explore Recipes
                                        </button>
                                    </a>
                                    @if(auth()->check())
                                        <a href="{{ route('profile.createRecipe') }}">
                                            <button class="btn btn-outline-primary" type="button">
                                                Share Your Recipe
                                            </button>
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}">
                                            <button class="btn btn-outline-primary" type="button">
                                                Share Your Recipe
                                            </button>
                                        </a>
                                    @endif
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
                                <h4 class="my-3">Sweet and Sour Chicken</h4>
                                <p class="big pr-0 pr-md-5 pb-3 pb-sm-5 pb-lg-0">
                                    This sticky and crispy Korean chicken is packed with flavor. Perfect for every
                                    occasion.
                                </p>
                                <a href="{{ route('user.singleRecipes', 90) }}" class="circle circle-lg tstbite-arrow">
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

        <!-- Carousel Dots Navigation (Under the Carousel) -->
        <div style="margin-top: 30px;" class="carousel-indicators">
            <button type="button" data-bs-target="#foodMoodCarousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#foodMoodCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
    </div>


    {{--    <div style="margin-top: 90px;">--}}
    {{--        <!-- Carousel controls -->--}}
    {{--        <button class="carousel-control-prev" type="button" data-bs-target="#foodMoodCarousel" data-bs-slide="prev">--}}
    {{--            <span class="carousel-control-prev-icon" aria-hidden="true"></span>--}}
    {{--            <span class="visually-hidden">Previous</span>--}}
    {{--        </button>--}}
    {{--        <button class="carousel-control-next" type="button" data-bs-target="#foodMoodCarousel" data-bs-slide="next">--}}
    {{--            <span class="carousel-control-next-icon" aria-hidden="true"></span>--}}
    {{--            <span class="visually-hidden">Next</span>--}}
    {{--        </button>--}}

    {{--    </div>--}}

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
                                        <!-- Star Ratings -->
                                        <div class="fabrx-ratings has-rating rating">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <input type="radio"
                                                       id="radio{{ $recipe->id }}{{ $i }}"
                                                       name="rate{{ $recipe->id }}"
                                                       value="{{ $i }}"
                                                       disabled
                                                    {{ $i >= ($recipe->comments->avg('rating') ?? 0) && $recipe->comments->avg('rating') > 0 ? 'checked' : '' }}>
                                                <label for="radio{{ $recipe->id }}{{ $i }}" class="custom-starboxes"></label>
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
        <div class="row">
            @foreach ($categories as $category)
                <div class="col-lg-2 col-md-4 col-4">
                    <figure class="my-3 text-center tstbite-card">
                        <a href="{{ route('user.category' , $category->id) }}"
                           class="tstbite-animation stretched-link rounded-circle">
                            <img src="{{ URL::asset('images/' . $category->image) }}"
                                 class="rounded-circle popular-category"
                                 alt="{{ $category->name }}">
                        </a>
                        <figcaption class="mt-2">
                            <a href="{{ route('user.categories') }}"
                               class="tstbite-category-title">{{ $category->name }}</a>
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
            <div class="row align-items-center">
                <!-- Text Section -->
                <div class="col-lg-8 text-center text-lg-left">
                    @auth
                        <h3 class="mb-3" style="color: #FD7C43; font-weight: bold;">Start and Share Your Recipes!</h3>
                        <p class="mb-4">Share your delicious recipes with the community and inspire others!</p>
                        <a href="{{ route('profile.createRecipe') }}" class="btn btn-primary">Start Sharing</a>
                    @else
                        <h3 class="mb-3" style="color: #FD7C43; font-weight: bold;">Join Our Community!</h3>
                        <p class="mb-4">Get exclusive cooking tips and delicious recipes. Sign in to unlock a world of
                            flavor and inspiration!</p>
                        <a href="{{ route('login') }}" class="btn btn-primary">Join Now</a>
                    @endauth
                </div>
                <!-- Chef Image Section -->
                <div class="col-lg-4 text-center">
                    <img src="{{URL::asset('images/chef.png')}}" alt="Chef Illustration" style="max-width: 170px;">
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

                            <script>
                                document.addEventListener('DOMContentLoaded', () => {
                                    const wishlistForms = document.querySelectorAll('.wishlist-form');

                                    wishlistForms.forEach((form) => {
                                        form.addEventListener('submit', (event) => {
                                            event.preventDefault(); // Prevent default form submission

                                            const recipeId = form.getAttribute('data-recipe-id');
                                            const csrfToken = form.querySelector('input[name="_token"]').value;

                                            fetch(`/wishlist/add/${recipeId}`, {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': csrfToken,
                                                },
                                                body: JSON.stringify({}),
                                            })
                                                .then((response) => response.json())
                                                .then((data) => {
                                                    if (data.success) {
                                                        // Update heart icon to filled
                                                        const heartSvg = document.getElementById(`heart-svg-${recipeId}`);
                                                        heartSvg.innerHTML = `<path d="M12,4.25578642 L12.3527273,3.90305917 C13.5718013,2.68341272 15.2255642,1.99817434 16.95,1.99817434 C18.6744359,1.99817434 20.3281987,2.68341272 21.5469408,3.90272724 C22.7665873,5.1218013 23.4518257,6.77556413 23.4518257,8.49999999 C23.4518257,10.2244358 22.7665873,11.8781987 21.5471068,13.0971068 L12.7071068,21.9371068 C12.3165825,22.3276311 11.6834175,22.3276311 11.2928932,21.9371068 L2.45289317,13.0971068 C-0.0860187461,10.5581948 -0.0860187154,6.4418052 2.45289324,3.90289324 C4.99180519,1.36398129 9.10819478,1.36398126 11.6471068,3.90289319 L12,4.25578642 Z" fill="red"></path>`;
                                                    } else {
                                                        alert('Error adding to wishlist!');
                                                    }
                                                })
                                                .catch((error) => {
                                                    console.error('Error:', error);
                                                });
                                        });
                                    });
                                });

                            </script>

                            <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                               class="tstbite-animation stretched-link rounded-6">
                                <img src="{{ asset('images/' . $recipe->image) }}" class="w-100 recipe-img"
                                     alt="{{ $recipe->title }}">
                            </a>
                            <figcaption class="mt-2">
                                <a href="{{ route('user.singleRecipes', $recipe->id) }}"
                                   class="text-black d-block mt-1 font-weight-semibold big">
                                    {{ $recipe->title }}
                                </a>
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>

            <div class="text-center py-4 mt-3">
                <a id="load-more" href="{{route('user.recipes')}}"
                   class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                    Show More
                </a>
            </div>

        </section>

        <section class="partners-section">
            <div class="slider-container">
                <div class="slider">
                    <div class="slide-track">
                        <!-- Double the logos for seamless loop -->
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-4.jpg')}}" alt="Brand 1">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-1.jpg')}}" alt="Brand 2">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-2.png')}}" alt="Brand 3">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-3.png')}}" alt="Brand 4">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-5.png')}}" alt="Brand 5">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-6.png')}}" alt="Brand 6">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-7.png')}}" alt="Brand 7">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-8.png')}}" alt="Brand 8">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-9.png')}}" alt="Brand 9">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-10.jpg')}}" alt="Brand 10">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-11.png')}}" alt="Brand 11">
                        </div>
                        <div class="partner">
                            <img class="rounded" src="{{ URL::asset('images/brand-12.png')}}" alt="Brand 12">
                        </div>
                    </div>
                </div>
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

@endsection
