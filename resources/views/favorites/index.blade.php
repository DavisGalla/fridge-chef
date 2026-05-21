@extends('layouts.app')
@section('title', 'My Favorites')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-10">
        <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">❤️ My Favorites</h1>
        <p class="text-sage-600">Recipes you've saved for quick access</p>
    </div>

    @if(empty($favorites))
    <div class="text-center py-20">
        <div class="text-7xl mb-6">💔</div>
        <h3 class="font-display text-2xl text-sage-700 mb-3">No favorites yet</h3>
        <p class="text-sage-500 mb-6">Find a recipe you love and hit the ❤️ button!</p>
        <a href="{{ route('recipes.index') }}" class="btn-primary">Browse Recipes</a>
    </div>
    @else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($favorites as $fav)
        <div class="recipe-card group">
            <a href="{{ route('recipes.show', $fav['id']) }}">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ $fav['thumb'] }}" alt="{{ $fav['name'] }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    <span class="absolute top-3 right-3 text-xl">❤️</span>
                </div>
                <div class="p-5">
                    <h3 class="font-display font-semibold text-sage-900 text-lg mb-3 group-hover:text-sage-700 transition-colors">{{ $fav['name'] }}</h3>
                    <span class="text-sage-600 text-sm font-medium">View Recipe →</span>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
