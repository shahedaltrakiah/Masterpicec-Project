@extends('layouts.userNavigation')

@section('content')

    <!-- Tstbite Components, My 4, My Md 5 -->
    <section class="tstbite-components my-4" style="margin-top: -20px;">
        <div class="row align-items-center">
            <!-- Image on the Left -->
            <div class="col-6">
                <div class="rounded-12 overflow-hidden">
                    <img src="{{ asset('images/' . $recipe->image) }}" class="w-100 single-recipes-image" alt="Menu">
                </div>
            </div>

            <!-- Details on the Right -->
            <div class="col-6" style="margin-top: -25px;">
                <div class="row">
                    <div class="col-10">
                        <h5 class="h2">{{$recipe->title}}</h5>
                    </div>
                    <div class="col-2">
                        <!-- SVG Section -->
                        <div class="tstbite-svg mb-2">
                            <div class="tstbite-feature pt-0 d-flex align-items-center">

                                <!-- Heart Icon -->
                                <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST"
                                      enctype="multipart/form-data" class="mr-2">
                                    @csrf
                                    <button type="submit" class="heart-iconn" title="Add to Favorites"
                                            style="background: none; border: none; padding: 0;">
                                        <img src="{{ URL::asset('images/icons/badge-heart.svg') }}" alt="Favorite Icon"
                                             style="max-width: 30px;">
                                    </button>
                                </form>

                                <!-- Share Icon -->
                                <a href="#shareModal" data-toggle="modal" class="d-inline-block mx-1">
                                    <svg class="share-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30"
                                         style="max-width: 30px;">
                                        <rect data-name="Bounding Box" width="25" height="25"
                                              fill="rgba(255,255,255,0)"/>
                                        <path
                                            d="M4,29.333a4,4,0,0,1-4-4V14.666a1.333,1.333,0,1,1,2.666,0V25.333A1.333,1.333,0,0,0,4,26.666H20a1.333,1.333,0,0,0,1.333-1.333V14.666a1.333,1.333,0,1,1,2.666,0V25.333a4,4,0,0,1-4,4Zm6.667-10.666V4.552L7.609,7.609A1.333,1.333,0,0,1,5.724,5.724L11.057.39a1.333,1.333,0,0,1,.307-.229h0l.025-.013.008,0,.018-.009.015-.007.011-.005.024-.011h0a1.338,1.338,0,0,1,1.062,0h0l.024.011.011,0,.016.008L12.6.143l.008,0,.025.013h0a1.333,1.333,0,0,1,.307.229l5.333,5.334a1.333,1.333,0,1,1-1.885,1.885L13.333,4.552V18.667a1.333,1.333,0,0,1-2.666,0Z"
                                            transform="translate(4 1.333)"/>
                                    </svg>
                                </a>

                            </div>
                        </div>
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

                <div class="d-flex flex-wrap">
                    <div class="my-2 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="14.666"
                             viewBox="0 0 13.333 14.666">
                            <path
                                d="M2,14.666a2,2,0,0,1-2-2V3.333a2,2,0,0,1,2-2H3.334V.667a.667.667,0,0,1,1.333,0v.667h4V.667A.667.667,0,0,1,10,.667v.667h1.333a2,2,0,0,1,2,2v9.334a2,2,0,0,1-2,2Zm-.667-2A.667.667,0,0,0,2,13.333h9.334A.667.667,0,0,0,12,12.667v-6H1.333ZM12,5.333v-2a.667.667,0,0,0-.667-.667H10v.667a.667.667,0,0,1-1.334,0V2.666h-4v.667a.667.667,0,1,1-1.333,0V2.666H2a.667.667,0,0,0-.667.667v2Z"/>
                        </svg>
                        <small>
                            @php
                                $createdAt = \Carbon\Carbon::parse($recipe->created_at);
                            @endphp
                            @if ($createdAt->isToday())
                                Today
                            @elseif ($createdAt->isYesterday())
                                Yesterday
                            @else
                                {{ $createdAt->format('M d, Y') }}
                            @endif
                        </small>
                    </div>
                    <div class="my-2 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="13.335"
                             viewBox="0 0 13.333 13.335">
                            <path
                                d="M.672,13.335a.687.687,0,0,1-.464-.183A.655.655,0,0,1,0,12.667V2A2,2,0,0,1,2,0h9.334a2,2,0,0,1,2,2V8.666a2,2,0,0,1-2,2H3.61L1.138,13.138A.657.657,0,0,1,.672,13.335ZM2,1.333A.667.667,0,0,0,1.333,2v9.058L2.862,9.529a.671.671,0,0,1,.472-.195h8A.668.668,0,0,0,12,8.666V2a.667.667,0,0,0-.667-.667Z"/>
                        </svg>
                        <small>{{$recipe->comments->count() }}</small>
                    </div>

                    <div class="my-2">
                        <div class="w-100 float-left">
                            <div class="float-left">
                                <div class="fabrx-ratings has-rating rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio"
                                            {{ $recipe->comments->count() > 0 && $i <= round($recipe->comments->avg('rating')) ? 'checked' : '' }}>
                                        <label for="radio{{ $recipe->id }}{{ $i }}"
                                               class="custom-starboxes"></label>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-2 mb-5">{{$recipe->description}}</p>

                <hr>
                <div class="mt-4">
                    <ul class="list-unstyled component-list tstbite-svg">
                        <li>
                            <i class="fas fa-clock" style="font-size: 2rem;"></i>  <!-- Icon for Prep Time -->
                            <small>Total Time</small>
                            <span class="text-primary">{{$recipe->time}} min</span>
                        </li>
                        <li>
                            <i class="fas fa-users" style="font-size: 2rem;"></i>  <!-- Icon for Servings -->
                            <small>Servings</small>
                            <span class="text-primary">{{$recipe->service}} people</span>
                        </li>
                    </ul>
                </div>

                <hr>

                <div class=" row align-items-center tstbite-svg">
                    <div class="col-10">
                        Created by:
                        <a href="#" class="hover-black">
                            <b class="text-primary"> {{$recipe->user->full_name}} </b>
                        </a>
                    </div>
                    <div class="col-2">
                        <a href="#0" class="icon-link" onclick="printPage()">
                            <svg data-name="feather-icon/printer" xmlns="http://www.w3.org/2000/svg" width="20"
                                 height="22.041" viewBox="0 0 20 22.041">
                                <rect data-name="Bounding Box" width="20" height="22.041" fill="rgba(255,255,255,0)"/>
                                <path
                                    d="M4.166,20.2a.88.88,0,0,1-.833-.918V16.531H2.5A2.636,2.636,0,0,1,0,13.776V9.184A2.636,2.636,0,0,1,2.5,6.429h.833V.918A.879.879,0,0,1,4.167,0h10A.878.878,0,0,1,15,.918v5.51h.833a2.636,2.636,0,0,1,2.5,2.755v4.592a2.636,2.636,0,0,1-2.5,2.755H15v2.755a.88.88,0,0,1-.834.918ZM5,18.367h8.333v-5.51H5v2.718c0,.012,0,.025,0,.038s0,.025,0,.037Zm10.834-3.673a.879.879,0,0,0,.833-.918V9.184a.878.878,0,0,0-.833-.918H2.5a.879.879,0,0,0-.833.918v4.592a.879.879,0,0,0,.833.918h.833V11.938a.88.88,0,0,1,.833-.918h10a.88.88,0,0,1,.834.918v2.756Zm-2.5-8.265V1.837H5V6.429Z"
                                    transform="translate(0.833 0.918)"/>
                            </svg>
                        </a>

                        <script>
                            function printPage() {
                                window.print();
                            }
                        </script>

                        <a href="#0" class="icon-link">
                            <svg width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path
                                    d="M8.99999998,19 C10.1045695,19 11,19.8954305 11,21 C11,22.1045695 10.1045695,23 8.99999998,23 C7.89543048,23 6.99999998,22.1045695 6.99999998,21 C6.99999998,19.8954305 7.89543048,19 8.99999998,19 Z M20,19 C21.1045695,19 22,19.8954305 22,21 C22,22.1045695 21.1045695,23 20,23 C18.8954305,23 18,22.1045695 18,21 C18,19.8954305 18.8954305,19 20,19 Z M4.99999995,-4.99998674e-08 C5.476627,-4.99998674e-08 5.8870111,0.336385165 5.98055248,0.803742993 L5.98055248,0.803742993 L6.8204303,4.99999995 L23,4.99999995 C23.6273967,4.99999995 24.0998261,5.57103708 23.9822976,6.18732728 L23.9822976,6.18732728 L22.3808398,14.5848164 C22.0977343,16.0101638 20.8337639,17.02766 19.4,17 L19.4,17 L9.69916027,16.9998164 C8.24623617,17.02766 6.98226571,16.0101638 6.69944748,14.586257 L6.69944748,14.586257 L4.18031613,1.99999995 L0.99999995,1.99999995 C0.447715202,1.99999995 -4.99999899e-08,1.55228471 -4.99999899e-08,0.99999995 C-4.99999899e-08,0.447715202 0.447715202,-4.99998674e-08 0.99999995,-4.99998674e-08 L0.99999995,-4.99998674e-08 Z M21.7912754,6.99999998 L7.22072887,6.99999998 L8.66083971,14.1951836 C8.75520819,14.6702994 9.17653168,15.0094648 9.67999999,15 L9.67999999,15 L19.4191603,15.0001836 C19.9034683,15.0094648 20.3247918,14.6702994 20.4177025,14.2026727 L20.4177025,14.2026727 L21.7912754,6.99999998 Z"
                                    fill="#000000"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="blog-detail">
            <div class="row mt-0 md-5">
                <div class="col-md-7">
                    <div class="mt-5">
                        <h6 class="text-primary">Instructions</h6>
                        <ul class="instruction-list list-unstyled">
                            <li>
                                <span>1</span>
                                To prepare crust add graham crackers to a food processor and process until you reach
                                fine crumbs. Add melted butter and pulse 3-4 times to coat crumbs with butter.
                            </li>
                            <li>
                                <span>2</span>
                                Pour mixture into a 20cm (8”) tart tin. Use the back of a spoon to firmly press the
                                mixture out across the bottom and sides of the tart tin. Chill for 30 min.
                            </li>
                            <li>
                                <span>3</span>
                                Begin by adding the marshmallows and melted butter into a microwave safe bowl. Microwave
                                for 30 seconds and mix to combine. Set aside.
                            </li>
                            <li>
                                <span>4</span>
                                Next, add the gelatine and water to a small mixing bowl and mix to combine. Microwave
                                for 30 seconds.
                            </li>
                            <li>
                                <span>5</span>
                                Add the cream cheese to the marshmallow mixture and use a hand mixer or stand mixer
                                fitted with a paddle attachment to mix until smooth.
                            </li>
                            <li>
                                <span>6</span>
                                Add the warm cream and melted gelatin mixture and mix until well combined.
                            </li>
                            <li>
                                <span>7</span>
                                Add 1/3 of the mixture to a mixing bowl, add purple food gel and mix until well
                                combined. Colour 1/3 of the mixture blue. Split the remaining mixture into two mixing
                                bowls, colour one pink and leave the other white.
                            </li>
                            <li>
                                <span>8</span>
                                Pour half the purple cheesecake mixture into the chill tart crust. Add half the blue and
                                then add the remaining purple and blue in the tart tin. Use a spoon to drizzle some pink
                                cheesecake on top. Use a skewer or the end of a spoon to swirl the pink. Add some small
                                dots of the plain cheesecake mixture to create stars and then sprinkle some more starts
                                on top before chilling for 2 hours.
                            </li>
                            <li>
                                <span>9</span>
                                Slice with a knife to serve.
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="mt-4 mt-md-5">
                        <h6 class="text-primary">Ingredients</h6>
                        <div class="checklist pb-2">
                            <strong>For the crust</strong>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="crackers" name="crackers" class="form-check-input">
                                <label class="form-check-label" for="crackers">400g graham crackers</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="unsalted" name="unsalted" class="form-check-input">
                                <label class="form-check-label" for="unsalted">150g unsalted butters, melted</label>
                            </div>
                        </div>
                        <div class="checklist pb-4">
                            <strong>For the cheescake</strong>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="marshmallows" name="marshmallows" class="form-check-input">
                                <label class="form-check-label" for="marshmallows">300g marshmallows</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="melted" name="melted" class="form-check-input">
                                <label class="form-check-label" for="melted">175g unsalted butter, melted</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="Philadelphia" name="Philadelphia" class="form-check-input">
                                <label class="form-check-label" for="Philadelphia">500g Philadelphia cream cheese,
                                    softened</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="thickened" name="thickened" class="form-check-input">
                                <label class="form-check-label" for="thickened">250ml thickened/whipping cream,
                                    warm</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="tbsppowdered" name="tbsppowdered" class="form-check-input">
                                <label class="form-check-label" for="tbsppowdered">3 tbsp powdered gelatin + 3 tbsp
                                    water</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="dropspurple" name="dropspurple" class="form-check-input">
                                <label class="form-check-label" for="dropspurple">5 drops purple food gel</label>
                            </div>
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="checkbox" id="dropsblue" name="dropsblue" class="form-check-input">
                                <label class="form-check-label" for="dropsblue">3 drops blue food gel</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4 g-0">
                        <div class="col-lg-12">
                            <div class="rounded-12 bg-lightest-gray p-4">
                                <h6>Nutrition Facts</h6>
                                <ul class="Nutrition-list list-unstyled">
                                    <li>
                                        <span>Calories</span>
                                        <span>219.9</span>
                                    </li>
                                    <li>
                                        <span>Total Fat</span>
                                        <span>10.7 g</span>
                                    </li>
                                    <li>
                                        <span>Saturated Fat</span>
                                        <span>2.2 g</span>
                                    </li>
                                    <li>
                                        <span>Cholesterol</span>
                                        <span>37.4 mg</span>
                                    </li>
                                    <li>
                                        <span>Sodium</span>
                                        <span>120.3 mg</span>
                                    </li>
                                    <li>
                                        <span>Potassium</span>
                                        <span>32.8 mg</span>
                                    </li>
                                    <li>
                                        <span>Total Carbohydrate</span>
                                        <span>22.3 g</span>
                                    </li>
                                    <li>
                                        <span>Sugars</span>
                                        <span>8.4 g</span>
                                    </li>
                                    <li>
                                        <span>Protein</span>
                                        <span>7.9 g</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="my-0 my-md-5">
            <h5 class="mb-3">Already made this?</h5>
            <div class="write-comment">
                <div class="d-sm-flex align-items-center flex-wrap">
                    <p class="text-primary"><b>Share your feedback</b></p>
                    <p class="mb-0 ml-auto">
                        @auth
                        @else
                            <a href="{{ route('login') }}" class="text-primary">Login</a> to post a comment
                        @endauth
                    </p>

                </div>
                <form method="POST" action="{{ route('recipe.comment', $recipe->id) }}"
                      class="bg-lightest-gray rounded-6 mt-3 d-flex flex-wrap p-4">
                    @csrf
                    <textarea name="comment" class="form-control" placeholder="Write your comment..."
                              required></textarea>

                    <div class="d-flex flex-wrap fabrx-ratings has-rating rating mt-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <input type="radio"
                                   id="rate{{ $i }}"
                                   name="rating"
                                   value="{{ $i }}"
                                   required>
                            <label for="rate{{ $i }}" class="custom-starboxes custom-rating-stars"
                                   style="height: 25px; width: 25px;"></label>
                        @endfor
                    </div>

                    <div class="mt-auto ml-auto">
                        <button type="submit" class="btn btn-primary px-5">Post comment</button>
                    </div>
                </form>

            </div>
            <hr class="orange hr-11">
        </div>
        <div class="my-5 pt-0 pt-md-3" style="margin-top: -20px;">
            <div class="border-bottom mb-4 pb-3">
                <h5 class="d-inline-block">Comments</h5>
                <span class="f-size-24">({{ $recipe->comments->count() }})</span>
            </div>

            @foreach($comments as $comment)
                <ul id="comments-container" class="tstbite-comments list-unstyled mb-0">
                    <li class="comment-item">
                        <div class="media">
                            <a href="#" class="tstbite-avatar align-self-start mr-3">
                                <img src="{{ asset('storage/' . $comment->user->profile_image) }}" alt="Avatar">
                            </a>
                            <div class="media-body">
                                <div class="pt-1 pb-3">
                                    <h6 class="big inter-font font-weight-semibold">{{ $comment->user->full_name }}</h6>
                                    <div class="text-gray-300"> @php
                                            $createdAt = \Carbon\Carbon::parse($comment->created_at);
                                        @endphp
                                        @if ($createdAt->isToday())
                                            Today
                                        @elseif ($createdAt->isYesterday())
                                            Yesterday
                                        @else
                                            {{ $createdAt->format('M d, Y') }}
                                        @endif
                                    </div>
                                </div>
                                <p>{{ $comment->comment }}</p>
                            </div>
                        </div>
                    </li>
                </ul>
            @endforeach

            <div class="text-center py-5">
                <button id="load-more" class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                    Load More
                </button>
            </div>

            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script>
                let page = 1; // Keep track of current page

                $(document).ready(function () {
                    $('#load-more').click(function () {
                        page++; // Increase the page number

                        let sortBy = $('#sort-by').val(); // Get the current sort option

                        $.ajax({
                            url: '{{ route("user.singleRecipes", $recipe->id) }}', // Use the correct route for the recipe page
                            method: 'GET',
                            data: {
                                page: page,
                                sort_by: sortBy
                            },
                            success: function (data) {
                                // Append the new comments to the container
                                if (data.html) {
                                    $('#comments-container').append($(data.html).find('#comments-container').html());
                                }

                                // Hide the "Load More" button if there are no more comments
                                if (!data.hasMoreComments) {
                                    $('#load-more').hide();
                                }
                            }
                        });
                    });
                });
            </script>
        </div>
    </section>

    <!-- Tstbite Components, My 4, My Md 5 -->
    <section class="tstbite-components my-4 my-md-5">
        <h5 class="py-3 mb-0">You might also like</h5>
        <div class="row">
            @foreach ($relatedRecipes as $related)

                <div class="col-lg-3 col-md-4 col-6">
                    <figure class="my-3 my-md-4 tstbite-card">

                        <!-- Heart Icon -->
                        <form action="{{ route('wishlist.add', $recipe->id) }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            <button type="submit" class="heart-icon" title="Add to Favorites">
                                <img src="{{ URL::asset('images/icons/badge-heart.svg') }}" alt="Favorite Icon">
                            </button>
                        </form>

                        <a href="{{ route('user.singleRecipes', $related->id) }}"
                           class="tstbite-animation stretched-link rounded-6">
                            <img src="{{ asset('images/' . $related->image) }}" class="w-100 recipe-img"
                                 alt="{{ $related->title }}">
                        </a>
                        <figcaption class="mt-2">
                            <a href="{{ route('user.singleRecipes', $related->id) }}"
                               class="text-black d-block mt-1 font-weight-semibold big">
                                {{ $related->title }}
                            </a>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>

    </section>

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
