@extends('layouts.app')
@section('title', 'My Recipes')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">✏️ My Recipes</h1>
            <p class="text-sage-600">Recipes you've created</p>
        </div>
        <a href="{{ route('my-recipes.create') }}" class="btn-primary">+ Add Recipe</a>
    </div>

    @if(empty($myRecipes))
    <div class="text-center py-20">
        <div class="text-7xl mb-6">📝</div>
        <h3 class="font-display text-2xl text-sage-700 mb-3">No recipes yet</h3>
        <p class="text-sage-500 mb-6">Share your own recipe with the world!</p>
        <a href="{{ route('my-recipes.create') }}" class="btn-primary">Create First Recipe</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($myRecipes as $recipe)
        <div class="card p-6 flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <h3 class="font-display text-xl font-semibold text-sage-900">{{ $recipe['name'] }}</h3>
                    <span class="tag text-xs">{{ $recipe['category'] }}</span>
                    <span class="tag text-xs">⏱️ {{ $recipe['time'] }} min</span>
                </div>
                <p class="text-sage-600 text-sm mb-3 line-clamp-2">{{ $recipe['ingredients'] }}</p>
                <p class="text-sage-400 text-xs">Added on {{ $recipe['created_at'] }}</p>
            </div>
            <form action="{{ route('my-recipes.delete', $recipe['id']) }}" method="POST"
                  onsubmit="return confirm('Delete this recipe?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-rust-500 hover:text-rust-700 font-medium text-sm transition-colors">
                    🗑️ Delete
                </button>
            </form>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
