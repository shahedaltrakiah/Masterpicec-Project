@extends('layouts.userNavigation')

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')

    <div class="profile-header rounded-2">
        <img
            src="{{ Auth::user()->profile_image ? URL::asset('/images/' .Auth::user()->profile_image) : URL::asset('images/user.png') }}"
            alt="Profile Picture" class="profile-image">
        <h5 class="text-black">{{Auth::user()->full_name}}</h5>
        <div class="profile-stats">
            <div class="stat-item">
                <strong>{{Auth::user()->recipes->count()}}</strong>
                Recipes
            </div>
            <div class="stat-item">
                <strong>{{Auth::user()->followers->count()}}</strong>
                Followers
            </div>
            <div class="stat-item">
                <strong>{{Auth::user()->following->count()}}</strong>
                Following
            </div>
        </div>
    </div>

    <div class="profile-tabs mb-5">
        <ul class="nav nav-tabs" id="profileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal"
                        type="button" role="tab">
                    <i class="fas fa-user"></i> Personal Info
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="recipes-tab" data-bs-toggle="tab" data-bs-target="#recipes" type="button"
                        role="tab">
                    <i class="fas fa-utensils"></i> My Recipes
                </button>
            </li>

            <!-- Tab Item (Initially hidden) -->
            <li class="nav-item" role="presentation" id="create-recipe-tab-item" style="display: none;">
                <button class="nav-link" id="create-recipe-tab" data-bs-toggle="tab" data-bs-target="#create-recipe"
                        type="button" role="tab">
                    <i class="fas fa-plus-circle"></i> Edite Recipe
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="create-recipe-tab" data-bs-toggle="tab" data-bs-target="#create-recipe"
                        type="button" role="tab">
                    <i class="fas fa-plus-circle"></i> Create Recipe
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button"
                        role="tab">
                    <i class="fas fa-shopping-basket"></i> My Orders
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button"
                        role="tab">
                    <i class="fas fa-cog"></i> Settings
                </button>
            </li>
        </ul>

        <div class="tab-content" id="profileTabsContent">
            <!-- Personal Info Tab -->
            <div class="tab-pane fade show active mt-3" id="personal" role="tabpanel">
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="full_name">Full Name</label>
                            <input id="name" name="full_name" type="text" class="form-control"
                                   value="{{ Auth::user()->full_name }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control"
                                   value="{{ Auth::user()->email }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="phone_number">Phone Number</label>
                            <input type="tel" id="phone_number" name="phone_number" class="form-control"
                                   value="{{ Auth::user()->phone_number }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="address">Address</label>
                            <input type="text" id="address" name="address" class="form-control"
                                   value="{{ Auth::user()->address }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="bio">Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="3">{{ Auth::user()->bio }}</textarea>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>

            <!-- My Recipes Tab -->
            <div class="tab-pane fade" id="recipes" role="tabpanel">
                <div class="row" id="recipes-container">
                    @foreach(Auth::user()->recipes as $recipe)
                        <div class="col-lg-3 col-md-4 col-6">
                            <figure class="my-3 my-md-4 tstbite-card border rounded-6 overflow-hidden">

                                <!-- Edit Icon -->
                                <a href="#" class="heart-icon" title="Edit this recipe" id="edit-recipe-icon"
                                   data-recipe-id="{{ $recipe->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22.333" height="25.666"
                                         viewBox="0 0 22.333 25.666">
                                        <path
                                            d="M3,22.121a3,3,0,0,1-3-3v-14a3,3,0,0,1,3-3h7a1,1,0,1,1,0,2H3a1,1,0,0,0-1,1v14a1,1,0,0,0,1,1H17a1,1,0,0,0,1-1v-7a1,1,0,1,1,2,0v7a3,3,0,0,1-3,3Zm3.211-6.386a.989.989,0,0,1-.181-.857l1-4a1,1,0,0,1,.264-.465l9.5-9.5A3.121,3.121,0,0,1,21.064.779l.144.135.135.144a3.126,3.126,0,0,1-.135,4.27l-9.5,9.5a1,1,0,0,1-.464.263l-4,1A1.013,1.013,0,0,1,7,16.122.991.991,0,0,1,6.211,15.736Zm12-13.407-9.3,9.3-.529,2.114,2.115-.528,9.3-9.3a1.121,1.121,0,1,0-1.586-1.586Z"></path>
                                    </svg>
                                </a>

                                <!-- JavaScript to toggle visibility and pass recipe ID -->
                                <script>
                                    document.getElementById('edit-recipe-icon').addEventListener('click', function (event) {
                                        event.preventDefault(); // Prevent page refresh

                                        // Get the recipe ID from the data attribute
                                        const recipeId = this.getAttribute('data-recipe-id');

                                        // Construct the URL with the recipe ID (replace this with the actual URL you want to pass it to)
                                        const url = "{{ route('user.recipes.edit', ':id') }}".replace(':id', recipeId);

                                        // Redirect to the new URL (with the recipe ID)
                                        window.location.href = url;

                                        // Show the "Create Recipe" tab
                                        document.getElementById('create-recipe-tab-item').style.display = 'block';
                                    });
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

            <div class="tab-pane fade mt-3" id="create-recipe" role="tabpanel">
                <form id="createRecipeForm" action="{{ route('user.recipe.store') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <!-- Recipe Title -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Recipe Name:</label>
                            <input name="title" id="title" type="text" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Total Time (minutes):</label>
                            <input id="time" name="time" type="number" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Category:</label>
                            <select name="category_id" class="form-control">
                                <option value="3">Appetizers</option>
                                <option value="4">Main Courses</option>
                                <option value="5">Desserts</option>
                                <option value="6">Snacks</option>
                                <option value="7">Beverages</option>
                                <option value="8">Breakfast</option>
                                <option value="9">Lunch</option>
                                <option value="10">Dinners</option>
                                <option value="11">Brunch</option>
                                <option value="12">Late-Night Snacks</option>
                                <option value="13">Vegetarian</option>
                                <option value="15">Gluten Free</option>
                                <option value="16">Low-Carb</option>
                                <option value="17">Keto</option>
                                <option value="18">Arab Food</option>
                                <option value="19">Chinese</option>
                                <option value="20">Indian</option>
                                <option value="21">Italian</option>
                                <option value="22">Mexican</option>
                                <option value="23">Korean</option>
                                <option value="24">Less than 30 min</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description:</label>
                        <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Number of Servings:</label>
                            <input type="number" class="form-control" name="service" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Upload Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                    </div>

                    <!-- Ingredients Section -->
                    <div class="mb-3">
                        <label class="form-label">Ingredients</label>
                        <div id="ingredientsContainer">
                            <div class="ingredient-row">
                                <input type="text" class="form-control me-2" name="ingredients[]"
                                       placeholder="Ingredient" required>
                                <input type="text" class="form-control me-2" name="ingredientAmounts[]"
                                       placeholder="Amount" required>
                                <select type="text" class="form-control" name="unite[]" required>
                                    <option value="">Unit</option>
                                    <option value="Cups">Cups</option>
                                    <option value="Teaspoon">Teaspoon</option>
                                    <option value="L">L</option>
                                    <option value="Ml">Ml</option>
                                    <option value="Large">Large</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Small">Small</option>
                                </select>
                                <button type="button" class="btn btn-link remove-btn" onclick="removeIngredient(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary mt-2" onclick="addIngredient()">
                            <i class="fas fa-plus"></i> Add Ingredient
                        </button>
                    </div>

                    <!-- Instructions Section -->
                    <div class="mb-3">
                        <label class="form-label">Instructions</label>
                        <div id="instructionsContainer">
                            <div class="instruction-row">
                                <input type="text" class="form-control" name="instructions[]"
                                       placeholder="Instruction Step" required>
                                <button type="button" class="btn btn-link remove-btn" onclick="removeInstruction(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary mt-2" onclick="addInstruction()">
                            <i class="fas fa-plus"></i> Add Step
                        </button>
                    </div>

                    <div class="row">
                        <label class="form-label">Nutrition Facts:</label>

                        <div class="col-md-3 mb-3">
                            <input type="number" name="calories" class="form-control" placeholder="Calories (kcal)">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="number" name="protein" class="form-control" placeholder="Protein (g)">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="number" name="fat" class="form-control" placeholder="Fat (g)">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="number" name="carbohydrates" class="form-control" placeholder="Carbohydrates (g)">
                        </div>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">Create Recipe</button>
                    </div>
                </form>
            </div>

            <!-- My Orders Tab -->
            <div class="tab-pane fade" id="orders" role="tabpanel">
                <div class="table-responsive">
                    <table class="table order-table text-center">
                        <thead class="bg-primary-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach(Auth::user()->orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->created_at }}</td>
                                <td>{{ $order->total_amount }} JD</td>
                                <td>{{ $order->delivery_address }}</td>
                                <td>
                            <span class="badge bg-{{ $order->order_status === 'completed' ? 'success' :
                                                      ($order->order_status === 'canceled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                                </td>
                                <td>
                                    <button
                                        data-bs-toggle="modal"
                                        data-bs-target="#orderDetailsModal-{{ $order->id }}"
                                        class="btn btn-sm btn-outline-primary">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Order Details Modal for Each Order -->
            @foreach(Auth::user()->orders as $order)
                <div class="modal fade" id="orderDetailsModal-{{ $order->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title">Order {{ $order->id }} Details</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table text-center">
                                    <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($order->order_items as $item)
                                        <tr>
                                            <td>{{ $item->ingredient->name ?? 'N/A' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->price }} JD</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class=" mt-3 text-right">
                                <!-- Cancel Button: Show only if order is pending and within 1 hour -->
                                @if($order->order_status === 'pending' && $order->created_at->diffInHours(now()) < 1)
                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-outline-danger">
                                            Cancel Order
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach


            <!-- Settings Tab -->
            <div class="tab-pane fade" id="settings" role="tabpanel">
                <div class="mb-3 mt-3">
                    <h6>Change Password</h6>
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3 mt-4">
                            <label class="form-label" for="update_password_current_password">Current Password</label>
                            <input id="update_password_current_password" name="current_password" type="password"
                                   class="form-control">
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2"/>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="update_password_password">New Password</label>
                            <input id="update_password_password" name="password" type="password" class="form-control">
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2"/>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="update_password_password_confirmation">Confirm New
                                Password</label>
                            <input id="update_password_password_confirmation" name="password_confirmation"
                                   type="password" class="form-control">
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')"
                                           class="mt-2"/>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Change Password</button>
                        </div>
                    </form>
                </div>
                <hr>
                <div class="row">
                    <div class="col-9">
                        <h6 class="text-danger">Danger Zone</h6>
                    </div>
                    <div class=" col-3 mb-3 text-right">
                        <button class="btn btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteAccountModal">
                            <i class="fas fa-trash"></i> Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1">
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title text-danger">Delete Account</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Confirm by typing DELETE</label>
                                <input type="text" class="form-control">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger">Delete Account</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS and Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        // Add Ingredient Row
        function addIngredient() {
            const container = document.getElementById('ingredientsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'ingredient-row';
            newRow.innerHTML = `
        <input type="text" class="form-control me-2" name="ingredients[]" placeholder="Ingredient" required>
        <input type="text" class="form-control me-2" name="ingredientAmounts[]" placeholder="Amount" required>
        <select type="text" class="form-control" name="unite[]" required>
            <option value="">Unit</option>
            <option value="Cups">Cups</option>
            <option value="Teaspoon">Teaspoon</option>
            <option value="L">L</option>
            <option value="Ml">Ml</option>
            <option value="Large">Large</option>
            <option value="Medium">Medium</option>
            <option value="Small">Small</option>
        </select>
        <button type="button" class="btn btn-link remove-btn">
            <i class="fas fa-trash"></i>
        </button>
    `;

            container.appendChild(newRow);
            // Add event listener after appending the row
            newRow.querySelector('.remove-btn').addEventListener('click', function () {
                removeIngredient(this);
            });
        }

        function removeIngredient(btn) {
            if (document.querySelectorAll('.ingredient-row').length > 1) {
                btn.closest('.ingredient-row').remove();
            }
        }

        // Add Instruction Row
        function addInstruction() {
            const container = document.getElementById('instructionsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'instruction-row';
            newRow.innerHTML = `
        <input type="text" class="form-control" name="instructions[]" placeholder="Instruction Step" required>
        <button type="button" class="btn btn-link remove-btn" onclick="removeInstruction(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
            container.appendChild(newRow);
        }

        // Remove Instruction Row
        function removeInstruction(btn) {
            if (document.querySelectorAll('.instruction-row').length > 1) {
                btn.closest('.instruction-row').remove();
            }
        }

        // Optional: Add custom JavaScript for additional interactivity
        document.addEventListener('DOMContentLoaded', function () {
            // Example: Validate delete account input
            const deleteAccountModal = document.getElementById('deleteAccountModal');
            const deleteConfirmInput = deleteAccountModal.querySelector('input');
            const deleteButton = deleteAccountModal.querySelector('.btn-danger');

            deleteConfirmInput.addEventListener('input', function () {
                deleteButton.disabled = this.value.toUpperCase() !== 'DELETE';
            });
        });
    </script>

    <!-- Success Message -->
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

    <!-- Error Message -->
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

