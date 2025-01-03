@extends('layouts.adminNavigation')

@section('page-title', 'Manage Recipes')

@section('content')

    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title">{{ $recipe->title }}</h4>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="viewAuthor" class="form-label">Author</label>
                    <input type="text" class="form-control" id="viewAuthor" value="{{ $recipe->user->full_name }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="viewCategory" class="form-label">Category</label>
                    <input type="text" class="form-control" id="viewCategory" value="{{ $recipe->category->name }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="viewTitle" class="form-label">Title</label>
                    <input type="text" class="form-control" id="viewTitle" value="{{ $recipe->title }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="viewDescription" class="form-label">Description</label>
                    <textarea class="form-control" id="viewDescription" rows="3" readonly>{{ $recipe->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="viewTime" class="form-label">Time</label>
                    <input type="text" class="form-control" id="viewTime" value="{{ $recipe->time }}" readonly>
                </div>

                <div class="mb-3">
                    <label for="viewIngredients" class="form-label">Ingredients</label>
                    <div id="ingredientsContainer">
                        @foreach($recipe->ingredients as $ingredients)

                            <div class="ingredient-row d-flex mb-2">
                                <input type="text" class="form-control me-2" name="ingredients[]"
                                       placeholder="Ingredient" value="{{ $ingredients->name }}" readonly>
                                <label class="form-label">Quantity: </label>
                                <input type="text" class="form-control me-2" name="ingredientAmounts[]"
                                       placeholder="Amount" value="{{ $ingredients->quantity }}" readonly>
                                <label class="form-label">Unit: </label>
                                <input type="text" class="form-control me-2" name="unite[]"
                                       placeholder="Amount" value="{{ $ingredients->unit }}" readonly>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="mb-3">
                    <label for="viewInstructions" class="form-label">Instructions</label>
                    <div id="instructionsContainer">
                        @foreach($recipe->instructions as $instruction)
                            <div class="instruction-row d-flex mb-2">
                                <input type="text" class="form-control" name="instructions[]"
                                       value="{{ $instruction->step_number . ') ' . $instruction->description }}"
                                       placeholder="Instruction Step" readonly>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Calories (kcal):</label>
                            <input type="number" name="calories" class="form-control" readonly
                                   value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Calories')->first()->amount ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Protein (g):</label>
                            <input type="number" name="protein" class="form-control" readonly
                                   value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Protein')->first()->amount ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Fat (g):</label>
                            <input type="number" name="fat" class="form-control" readonly
                                   value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Fat')->first()->amount ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Carbohydrates (g):</label>
                            <input type="number" name="carbohydrates" class="form-control" readonly
                                   value="{{ $recipe->nutritionFacts->where('nutrient_name', 'Carbohydrates')->first()->amount ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
