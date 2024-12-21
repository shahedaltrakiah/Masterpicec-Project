@extends('profile.partials.profile-header')

@section('profileContent')

    <div class="edit-recipe mt-4">
        <form id="createRecipeForm" action="{{ route('user.recipes.update' , $recipe->id ) }}" method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- Recipe Title -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Recipe Name:</label>
                    <input name="title" id="title" type="text" class="form-control" value="{{ $recipe->title }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Total Time (minutes):</label>
                    <input id="time" name="time" type="number" class="form-control" value="{{ $recipe->time }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Category:</label>
                    <select name="category_id" class="form-control">
                        <option value="3" {{ $recipe->category_id == 3 ? 'selected' : '' }}>Appetizers</option>
                        <option value="4" {{ $recipe->category_id == 4 ? 'selected' : '' }}>Main Courses</option>
                        <option value="5" {{ $recipe->category_id == 5 ? 'selected' : '' }}>Desserts</option>
                        <option value="6" {{ $recipe->category_id == 6 ? 'selected' : '' }}>Snacks</option>
                        <option value="7" {{ $recipe->category_id == 7 ? 'selected' : '' }}>Beverages</option>
                        <option value="8" {{ $recipe->category_id == 8 ? 'selected' : '' }}>Breakfast</option>
                        <option value="9" {{ $recipe->category_id == 9 ? 'selected' : '' }}>Lunch</option>
                        <option value="10" {{ $recipe->category_id == 10 ? 'selected' : '' }}>Dinners</option>
                        <option value="11" {{ $recipe->category_id == 11 ? 'selected' : '' }}>Brunch</option>
                        <option value="12" {{ $recipe->category_id == 12 ? 'selected' : '' }}>Late-Night Snacks</option>
                        <option value="13" {{ $recipe->category_id == 13 ? 'selected' : '' }}>Vegetarian</option>
                        <option value="15" {{ $recipe->category_id == 15 ? 'selected' : '' }}>Gluten Free</option>
                        <option value="16" {{ $recipe->category_id == 16 ? 'selected' : '' }}>Low-Carb</option>
                        <option value="17" {{ $recipe->category_id == 17 ? 'selected' : '' }}>Keto</option>
                        <option value="18" {{ $recipe->category_id == 18 ? 'selected' : '' }}>Italian</option>
                        <option value="19" {{ $recipe->category_id == 19 ? 'selected' : '' }}>Mexican</option>
                        <option value="20" {{ $recipe->category_id == 20 ? 'selected' : '' }}>Indian</option>
                        <option value="21" {{ $recipe->category_id == 21 ? 'selected' : '' }}>Chinese</option>
                        <option value="22" {{ $recipe->category_id == 22 ? 'selected' : '' }}> Korean</option>
                        <option value="23" {{ $recipe->category_id == 23 ? 'selected' : '' }}> Arab Food</option>
                        <option value="24" {{ $recipe->category_id == 24 ? 'selected' : '' }}>Less than 30 min</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea name="description" id="description" class="form-control"
                          rows="3">{{ $recipe->description }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Number of Servings:</label>
                    <input type="number" class="form-control" name="service" value="{{ $recipe->service }}">
                </div>

                <!-- Image Upload -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Recipe Image:</label>
                    <input type="file" class="form-control" name="image" accept="image/*"
                           onchange="previewImage(event)">
                </div>

            </div>

            <!-- Ingredients Section -->
            <div class="mb-3">
                <label class="form-label">Ingredients</label>
                <div id="ingredientsContainer">
                    @foreach($recipe->ingredients as $ingredients)

                        <div class="ingredient-row d-flex mb-2">
                            <input type="text" class="form-control me-2" name="ingredients[]"
                                   placeholder="Ingredient" value="{{ $ingredients->name }}" required>
                            <label class="form-label">Quantity: </label>
                            <input type="text" class="form-control me-2" name="ingredientAmounts[]"
                                   placeholder="Amount" value="{{ $ingredients->quantity }}" required>
                            <label class="form-label">Unit: </label>
                            <input type="text" class="form-control me-2" name="unite[]"
                                   placeholder="Amount" value="{{ $ingredients->unit }}" required>
                            <button type="button" class="btn btn-link remove-btn" onclick="removeIngredient(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach

                </div>
                <!-- Add Ingredient Button -->
                <button type="button" class="btn btn-outline-primary mt-2" onclick="addIngredient()">
                    <i class="fas fa-plus"></i> Add Ingredient
                </button>
            </div>


            <!-- Instructions Section -->
            <div class="mb-3">
                <label class="form-label">Instructions</label>
                <div id="instructionsContainer">
                    @foreach($recipe->instructions as $instruction)
                        <div class="instruction-row d-flex mb-2">
                            <input type="text" class="form-control" name="instructions[]"
                                   value="{{ $instruction->step_number . ') ' . $instruction->description }}"
                                   placeholder="Instruction Step" required>
                            <button type="button" class="btn btn-link remove-btn" onclick="removeInstruction(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
                <!-- Add Step Button -->
                <button type="button" class="btn btn-outline-primary mt-2" onclick="addInstruction()">
                    <i class="fas fa-plus"></i> Add Step
                </button>
            </div>


            <!-- Nutrition Facts -->
            <div class="row">

                <div class="col-md-3 mb-3">
                    <label class="form-label">Calories (kcal):</label>
                    <input type="number" name="calories" class="form-control"
                           value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Calories')->first()->amount ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Protein (g):</label>
                    <input type="number" name="protein" class="form-control"
                           value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Protein')->first()->amount ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fat (g):</label>
                    <input type="number" name="fat" class="form-control"
                           value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Fat')->first()->amount ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Carbohydrates (g):</label>
                    <input type="number" name="carbohydrates" class="form-control"
                           value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Carbohydrates')->first()->amount ?? '' }}">
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>

    <script>
        // Add Instruction Step
        function addInstruction() {
            const container = document.getElementById('instructionsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'instruction-row d-flex mb-2';

            newRow.innerHTML = `
        <input type="text" class="form-control" name="instructions[]" placeholder="Instruction Step" required>
        <button type="button" class="btn btn-link remove-btn" onclick="removeInstruction(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
            container.appendChild(newRow);
        }

        function removeInstruction(button) {
            button.parentElement.remove();
        }
    </script>

    <script>
        function addIngredient() {
            // Get the ingredients container
            const container = document.getElementById('ingredientsContainer');

            // Create a new row
            const newRow = document.createElement('div');
            newRow.classList.add('ingredient-row', 'd-flex', 'mb-2');
            newRow.innerHTML = `
              <input type="text" class="form-control me-2" name="ingredients[]"
                               placeholder="Ingredient" required>
                        <label class="form-label">Quantity: </label>
                        <input type="text" class="form-control me-2" name="ingredientAmounts[]"
                               placeholder="Amount"  required>
                        <label class="form-label">Unit: </label>
                        <input type="text" class="form-control me-2" name="unite[]"
                               placeholder="Amount"required>
            <button type="button" class="btn btn-link remove-btn" onclick="removeIngredient(this)">
                <i class="fas fa-trash"></i>
            </button>
        `;

            // Append the new row to the container
            container.appendChild(newRow);
        }

        function removeIngredient(button) {
            // Remove the parent row when the remove button is clicked
            button.parentElement.remove();
        }
    </script>

@endsection
