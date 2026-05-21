@extends('layouts.app')
@section('title', 'Add My Recipe')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <a href="{{ route('my-recipes.index') }}" class="text-sage-500 hover:text-sage-900 text-sm mb-4 inline-block">← Back to My Recipes</a>
        <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">✏️ Add Your Recipe</h1>
        <p class="text-sage-600">Share your own creation!</p>
    </div>

    <div class="card p-8">
        <form action="{{ route('my-recipes.store') }}" method="POST" class="space-y-6">
            @csrf

            @if($errors->any())
            <div class="bg-red-50 border border-rust-300 rounded-xl p-4">
                <ul class="text-rust-600 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div>
                <label class="block text-sage-700 font-medium mb-2">Recipe Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. Grandma's Pasta"
                       class="input-field">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sage-700 font-medium mb-2">Category</label>
                    <select name="category" class="input-field">
                        <option value="">Select...</option>
                        @foreach(['Breakfast','Lunch','Dinner','Snack','Dessert','Soup','Salad','Vegetarian','Vegan','Other'] as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sage-700 font-medium mb-2">⏱️ Cooking Time (min)</label>
                    <input type="number" name="time" value="{{ old('time', 30) }}" min="1" max="600"
                           class="input-field">
                </div>
            </div>

            <div>
                <label class="block text-sage-700 font-medium mb-2">Ingredients *</label>
                <textarea name="ingredients" required rows="4"
                          placeholder="List your ingredients, e.g.&#10;2 cups flour&#10;1 egg&#10;100g butter"
                          class="input-field resize-y">{{ old('ingredients') }}</textarea>
            </div>

            <div>
                <label class="block text-sage-700 font-medium mb-2">Instructions *</label>
                <textarea name="instructions" required rows="6"
                          placeholder="Step by step instructions..."
                          class="input-field resize-y">{{ old('instructions') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 justify-center">🍳 Save Recipe</button>
                <a href="{{ route('my-recipes.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
