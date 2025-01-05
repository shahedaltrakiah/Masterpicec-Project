@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">About Us</h5>
        <!-- Our Story Section -->
        <section class="our-story">
            <div class="container">
                <div class="story-wrapper">
                    <!-- Left Side - Story Text -->
                    <div class="story-text">
                        <h3 class="text-primary">Story About What We Do</h3>
                        <p>
                            Welcome to our recipe world! We are passionate about bringing families and friends together
                            through the joy of cooking. Our mission is to inspire everyone to create delicious meals,
                            explore new cuisines, and share moments filled with love and flavor.
                        </p>
                        <p>
                            Whether you're a seasoned chef or just starting your culinary journey, we’re here to guide
                            you with step-by-step recipes, helpful tips, and inspiration for every occasion. Let's make
                            every meal a masterpiece!
                        </p>
                    </div>

                    <!-- Right Side - Cards -->
                    <div class="story-cards">
                        <div class="card-about">
                            <h3 class="text-primary mt-5">Bring Families Together</h3>
                            <p>Explore recipes that connect generations and create lasting memories around the dinner
                                table.</p>
                        </div>
                        <div class="card-about">
                            <h3 class="text-primary mt-5">Healthy Recipes</h3>
                            <p>Discover nutritious and delicious meals that nourish your body and soul.</p>
                        </div>
                        <div class="card-about">

                            <h3 class="text-primary mt-4">Global Flavors</h3>
                            <p>Travel the world from your kitchen with recipes inspired by diverse cultures and
                                traditions.</p>
                        </div>
                        <div class="card-about">

                            <h3 class="text-primary mt-4">Quick & Easy</h3>
                            <p>Short on time? Whip up something tasty in no time with our quick and easy recipes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Counters Section -->
        <section class="counters">
            <div class="container">
                <div class="counters-row">
                    <div class="counter">
                        <span class="emoji">👨‍🍳</span>
                        <h3 class="counter-number" data-target="{{ $data['totalRecipes'] }}">0</h3>
                        <p>Amazing Recipes</p>
                    </div>
                    <div class="counter">
                        <span class="emoji">😊</span>
                        <h3 class="counter-number" data-target={{ $data['totalUsers'] }}>0</h3>
                        <p>Happy Users</p>
                    </div>
                    <div class="counter">
                        <span class="emoji">🌟</span>
                        <h3 class="counter-number" data-target="{{ $data['totalRating'] }}">0</h3>
                        <p> Recipe Rating</p>
                    </div>
                    <div class="counter">
                        <span class="emoji">💬</span>
                        <h3 class="counter-number" data-target="{{ $data['totalComment'] }}">0</h3>
                        <p>Positive Reviews</p>
                    </div>
                </div>
            </div>
        </section>


        <!-- Trusted By Section -->
        <section class="partners-section">
            <div class="slider-container">
                <h5 class="text-primary  text-center mb-4 mt-5">Trusted By </h5>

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

    </section>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll(".counter-number");

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute("data-target");
                    const current = +counter.innerText;

                    // Increment value
                    const increment = target / 200; // Adjust speed by changing 200

                    if (current < target) {
                        counter.innerText = Math.ceil(current + increment);
                        setTimeout(updateCount, 10); // Adjust delay for smoother/faster animation
                    } else {
                        counter.innerText = target.toLocaleString(); // Add commas for large numbers
                    }
                };

                updateCount();
            });
        });

    </script>
@endsection
