@extends('profile.partials.profile-header')

@section('profileContent')

    <div class="create-recipes mt-4">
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
                               placeholder="Quantity"  required>
                        <input type="text" class="form-control me-2" name="unite[]"
                               placeholder="Amount like cup , ml , l" required>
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

    <script>
        // Add Ingredient Row
        function addIngredient() {
            const container = document.getElementById('ingredientsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'ingredient-row';
            newRow.innerHTML = `
        <input type="text" class="form-control me-2" name="ingredients[]"
                               placeholder="Ingredient" required>
                        <input type="text" class="form-control me-2" name="ingredientAmounts[]"
                               placeholder="Quantity"  required>
                        <input type="text" class="form-control me-2" name="unite[]"
                               placeholder="Amount" required>
            <button type="button" class="btn btn-link remove-btn" onclick="removeIngredient(this)">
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

    </script>

@endsection
