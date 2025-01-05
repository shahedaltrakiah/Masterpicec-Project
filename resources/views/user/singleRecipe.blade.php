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
                                      enctype="multipart/form-data">
                                    @csrf
                                    <button type="submit" class="heart-iconn" title="Add to Favorites">
                                        @if (in_array($recipe->id, $wishlist))
                                            <!-- Filled Heart -->
                                            <svg width="24px" height="24px" viewBox="0 0 24 24"
                                                 xmlns="http://www.w3.org/2000/svg">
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
                    </div>
                </div>

                <p class="mt-2 mb-5">{{$recipe->description}}</p>

                <hr>
                <div class="mt-4">
                    <ul class="list-unstyled component-list tstbite-svg">
                        <li>
                            <i class="fas fa-clock" style="font-size: 2rem;"></i>
                            <small>Total Time</small>
                            <span class="text-primary">{{$recipe->time}} </span> <span> min</span>
                        </li>
                        <li>
                            <i class="fas fa-users" style="font-size: 2rem;"></i>
                            <small>Servings</small>
                            <span class="text-primary">{{$recipe->service}} </span> <span>people </span>
                        </li>
                    </ul>
                </div>

                <hr>

                <div class=" row align-items-center tstbite-svg">
                    <div class="col-11">
                        Created by:
                        <a href="{{ route('user.profile', $recipe->user->id) }}" class="hover-black ">
                            <b class="text-primary uerName-text"> {{$recipe->user->full_name}} </b>
                        </a>
                        ( <span class="text-primary">{{ $recipe->user->recipes->count() }}</span> Recipes )
                    </div>
                    <div class="col-1">
                        <a href="#0" class="icon-link" onclick="printPage()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22" viewBox="0 0 20 22">
                                <path d="M4.166,20.2a.88.88,0,0,1-.833-.918V16.531H2.5A2.636,2.636,0,0,1,0,13.776V9.184A2.636,2.636,0,0,1,2.5,6.429h.833V.918A.879.879,0,0,1,4.167,0h10A.878.878,0,0,1,15,.918v5.51h.833a2.636,2.636,0,0,1,2.5,2.755v4.592a2.636,2.636,0,0,1-2.5,2.755H15v2.755a.88.88,0,0,1-.834.918ZM5,18.367h8.333v-5.51H5v2.718Zm10.834-3.673a.879.879,0,0,0,.833-.918V9.184a.878.878,0,0,0-.833-.918H2.5a.879.879,0,0,0-.833.918v4.592a.879.879,0,0,0,.833.918h.833V11.938a.88.88,0,0,1,.833-.918h10a.88.88,0,0,1,.834.918v2.756Zm-2.5-8.265V1.837H5V6.429Z"/>
                            </svg>
                        </a>

                        <script>
                            function printPage() {
                                window.print();
                            }
                        </script>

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
                            @foreach($recipe->instructions as $instruction)
                                <li>
                                    <span>{{ $instruction->step_number }}</span>
                                    {{ $instruction->description }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="mt-4 mt-md-5">
                        <div class=" row align-items-center mb-2">
                            <div class="col-10">
                                <h6 class="text-primary">Ingredients</h6>
                            </div>
                            <div class="col-2 d-flex justify-content-between">

                                <!-- Add to Cart Icon -->
                                <a href="#0" class="icon-link" id="add-cart-icon">
                                    <img src="{{ URL::asset('images/add-cartt.png')}}"
                                         style="max-width: 26px;" alt="Icon">
                                </a>

                                <!-- View Cart Icon -->
                                <a href="{{ route('user.cart') }}" class="icon-link" id="view-cart-icon">
                                    <svg width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                         xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <path
                                            d="M8.99999998,19 C10.1045695,19 11,19.8954305 11,21 C11,22.1045695 10.1045695,23 8.99999998,23 C7.89543048,23 6.99999998,22.1045695 6.99999998,21 C6.99999998,19.8954305 7.89543048,19 8.99999998,19 Z M20,19 C21.1045695,19 22,19.8954305 22,21 C22,22.1045695 21.1045695,23 20,23 C18.8954305,23 18,22.1045695 18,21 C18,19.8954305 18.8954305,19 20,19 Z M4.99999995,-4.99998674e-08 C5.476627,-4.99998674e-08 5.8870111,0.336385165 5.98055248,0.803742993 L5.98055248,0.803742993 L6.8204303,4.99999995 L23,4.99999995 C23.6273967,4.99999995 24.0998261,5.57103708 23.9822976,6.18732728 L23.9822976,6.18732728 L22.3808398,14.5848164 C22.0977343,16.0101638 20.8337639,17.02766 19.4,17 L19.4,17 L9.69916027,16.9998164 C8.24623617,17.02766 6.98226571,16.0101638 6.69944748,14.586257 L6.69944748,14.586257 L4.18031613,1.99999995 L0.99999995,1.99999995 C0.447715202,1.99999995 -4.99999899e-08,1.55228471 -4.99999899e-08,0.99999995 C-4.99999899e-08,0.447715202 0.447715202,-4.99998674e-08 0.99999995,-4.99998674e-08 L0.99999995,-4.99998674e-08 Z M21.7912754,6.99999998 L7.22072887,6.99999998 L8.66083971,14.1951836 C8.75520819,14.6702994 9.17653168,15.0094648 9.67999999,15 L9.67999999,15 L19.4191603,15.0001836 C19.9034683,15.0094648 20.3247918,14.6702994 20.4177025,14.2026727 L20.4177025,14.2026727 L21.7912754,6.99999998 Z"
                                            fill="#000000"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Note for User -->
                        <small class="mt-4 bg-primary-light">
                            <strong>Note:</strong>
                            You can add missing ingredients to your cart by clicking the add-to-cart icon.
                        </small>

                        <!-- Ingredients Checkbox List -->
                        @foreach($recipe->ingredients as $ingredient)
                            <div class="form-check form-check-rounded recipe-checkbox">
                                <input type="hidden" value="{{$ingredient->id}}">
                                <input type="checkbox" id="{{ $ingredient->name }}" name="{{ $ingredient->name }}"
                                       class="form-check-input ingredient-checkbox" value="{{ $ingredient->name }}">
                                <label class="form-check-label" for="{{ $ingredient->name }}">
                                    {{ $ingredient->quantity }} {{ $ingredient->unit }} {{ $ingredient->name }}
                                </label>
                                <input type="hidden" value="{{$ingredient->price}}">
                                <input id="imageInput" type="hidden" value="{{$ingredient->image}}">
                            </div>
                        @endforeach

                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="cartConfirmationModal" tabindex="-1" aria-labelledby="cartModalLabel"
                         aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="cartModalLabel">Add to Cart</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    These ingredients will be added to your cart. Do you want to proceed?
                                    <ul id="confirmation-list"></ul>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel
                                    </button>
                                    <button type="button" class="btn btn-primary" id="confirm-add">Yes, Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        // Function to get the cart from cookies
                        function getCartFromCookies() {
                            const cart = document.cookie.split('; ').find(row => row.startsWith('cart='));
                            if (cart) {
                                return JSON.parse(decodeURIComponent(cart.split('=')[1]));
                            }
                            return [];
                        }

                        // Function to save the cart to cookies
                        function saveToCart(cartItems) {
                            const existingCart = getCartFromCookies();
                            const updatedCart = [...existingCart, ...cartItems];
                            document.cookie = "cart=" + encodeURIComponent(JSON.stringify(updatedCart)) + ";path=/;max-age=31536000"; // 1 year expiration
                        }

                        // Event listener for adding items to the cart
                        document.getElementById('add-cart-icon').addEventListener('click', function () {
                            const uncheckedIngredients = [];
                            const confirmationList = document.getElementById('confirmation-list');
                            confirmationList.innerHTML = '';

                            document.querySelectorAll('.ingredient-checkbox:not(:checked)').forEach((checkbox) => {
                                const ingredientName = checkbox.getAttribute('name');
                                const ingredientId = checkbox.closest('.form-check').querySelector('input[type="hidden"]').value;
                                const ingredientPrice = checkbox.closest('.form-check').querySelectorAll('input[type="hidden"]')[1].value;
                                const ingredientImage = checkbox.closest('.form-check').querySelector('#imageInput').value;

                                uncheckedIngredients.push({
                                    id: ingredientId,
                                    name: ingredientName,
                                    price: ingredientPrice,
                                    image: ingredientImage
                                });

                                // Add the ingredient to the modal list
                                const listItem = document.createElement('li');
                                listItem.textContent = ingredientName;
                                confirmationList.appendChild(listItem);
                            });

                            if (uncheckedIngredients.length === 0) {
                                Swal.fire({
                                    title: 'No Items!',
                                    text: 'All ingredients are already checked.',
                                    icon: 'info',
                                    confirmButtonColor: '#FF642F',
                                });
                                return;
                            }

                            const modal = new bootstrap.Modal(document.getElementById('cartConfirmationModal'));
                            modal.show();

                            // Handle 'confirm' action in the modal
                            document.getElementById('confirm-add').addEventListener('click', function () {
                                // Check if items are already in the cart
                                const existingCart = getCartFromCookies();
                                const itemsToAdd = uncheckedIngredients.filter(item =>
                                    !existingCart.some(cartItem => cartItem.id === item.id)
                                );

                                if (itemsToAdd.length > 0) {
                                    saveToCart(itemsToAdd); // Save to cart
                                    Swal.fire({
                                        title: 'Added to Cart!',
                                        text: 'Your ingredients have been added to the cart.',
                                        icon: 'success',
                                        confirmButtonColor: '#FF642F',
                                    });

                                    // Mark the items as checked
                                    uncheckedIngredients.forEach(item => {
                                        const checkbox = document.querySelector(`input[type="checkbox"][name="${item.name}"]`);
                                        if (checkbox) {
                                            checkbox.checked = true;
                                        }
                                    });

                                } else {
                                    Swal.fire({
                                        title: 'Already in Cart!',
                                        text: 'These ingredients are already in your cart.',
                                        icon: 'info',
                                        confirmButtonColor: '#FF642F',
                                    });
                                }

                                modal.hide();
                            });
                        });
                    </script>

                    <div class="row mt-4 g-0">
                        <div class="col-lg-12">
                            <div class="rounded-12 bg-lightest-gray p-4">
                                <h6>Nutrition Facts</h6>
                                <ul class="Nutrition-list list-unstyled">
                                    @foreach($recipe->nutritionFacts as $nutrition)
                                        <li>
                                            <span>{{ $nutrition->nutrient_name }}</span>
                                            <span>{{ $nutrition->amount }} {{ $nutrition->unit }}</span>
                                        </li>
                                    @endforeach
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
                <span class="f-size-24">
                    ({{ $recipe->comments()->where('comment_status', 'accepted')->count() }})
                </span>
            </div>

            @if($recipe->comments->count() > 0)
                <div id="comments-container">
                    @foreach($comments as $comment)
                        <ul class="tstbite-comments list-unstyled mb-0">
                            <li class="comment-item">
                                <div class="media">
                                    <a href="#" class="tstbite-avatar align-self-start mr-3">
                                        <img
                                            src="{{ Auth::user()?->profile_image ? URL::asset('/images/' . Auth::user()->profile_image) : URL::asset('images/user.png') }}"
                                            alt="Avatar">
                                    </a>
                                    <div class="media-body">
                                        <div class="pt-1 pb-3">
                                            <h6 class="big inter-font font-weight-semibold">{{ $comment->user->full_name }}</h6>
                                            <div class="text-gray-300">
                                                @php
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
                </div>

                @if ($comments->hasMorePages())
                    <!-- Only show this button if there are more comments -->
                    <div class="text-center py-3">
                        <button id="load-more"
                                class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                            Load More
                        </button>
                    </div>
                @endif
            @else
                <p class="text-center">No comments yet</p>
            @endif
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
            let page = 1; // Track the current page

            $(document).ready(function () {
                $('#load-more').click(function () {
                    page++; // Increase the page number

                    $.ajax({
                        url: '{{ route("user.singleRecipes", $recipe->id) }}',
                        method: 'GET',
                        data: {
                            page: page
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
                                @if (in_array($recipe->id, $wishlist))
                                    <!-- Filled Heart -->
                                    <svg width="24px" height="24px" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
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
