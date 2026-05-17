@extends('layouts.app')
@section('title', $recipe['strMeal'] ?? 'Recipe')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="mb-6 flex items-center gap-2 text-sm text-sage-500">
        <a href="{{ route('home') }}" class="hover:text-sage-900 transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route('recipes.index') }}" class="hover:text-sage-900 transition-colors">Recipes</a>
        <span>/</span>
        <span class="text-sage-700 font-medium truncate">{{ $recipe['strMeal'] }}</span>
    </nav>

    <div class="grid lg:grid-cols-5 gap-10">

        {{-- Left column: Image + meta --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Image --}}
            <div class="card overflow-hidden">
                <img src="{{ $recipe['strMealThumb'] }}"
                     alt="{{ $recipe['strMeal'] }}"
                     class="w-full aspect-square object-cover">
            </div>

            {{-- Meta info --}}
            <div class="card p-5 space-y-3">
                <h3 class="font-semibold text-sage-800 mb-4">Recipe Info</h3>
                @if($recipe['strCategory'])
                <div class="flex items-center gap-3">
                    <span class="text-xl">🏷️</span>
                    <div>
                        <p class="text-xs text-sage-400 uppercase tracking-wide">Category</p>
                        <p class="text-sage-800 font-medium">{{ $recipe['strCategory'] }}</p>
                    </div>
                </div>
                @endif
                @if($recipe['strArea'])
                <div class="flex items-center gap-3">
                    <span class="text-xl">🌍</span>
                    <div>
                        <p class="text-xs text-sage-400 uppercase tracking-wide">Cuisine</p>
                        <p class="text-sage-800 font-medium">{{ $recipe['strArea'] }}</p>
                    </div>
                </div>
                @endif
                @if($recipe['strTags'])
                <div class="flex items-start gap-3">
                    <span class="text-xl">🔖</span>
                    <div>
                        <p class="text-xs text-sage-400 uppercase tracking-wide mb-2">Tags</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach(explode(',', $recipe['strTags']) as $tag)
                            <span class="tag text-xs">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
                @if($recipe['strYoutube'])
                <a href="{{ $recipe['strYoutube'] }}" target="_blank" rel="noopener"
                   class="flex items-center gap-3 text-rust-500 hover:text-rust-600 transition-colors group">
                    <span class="text-xl">▶️</span>
                    <span class="font-medium group-hover:underline">Watch on YouTube</span>
                </a>
                @endif
            </div>

            {{-- Play mini game CTA --}}
            <div class="card bg-sage-700 text-white p-5 text-center">
                <p class="text-sage-200 text-sm mb-3">While you cook, play our mini game!</p>
                <a href="{{ route('game.index') }}" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200 w-full justify-center">
                    🎮 Raining Food!
                </a>
            </div>
        </div>

        {{-- Right column: Title, ingredients, instructions --}}
        <div class="lg:col-span-3 space-y-8">

            {{-- Title --}}
            <div>
                <h1 class="font-display text-4xl font-bold text-sage-900 leading-tight mb-2">
                    {{ $recipe['strMeal'] }}
                </h1>
            </div>

            {{-- Ingredients --}}
            <div class="card p-6">
                <h2 class="font-display text-2xl font-semibold text-sage-900 mb-5 flex items-center gap-2">
                    🛒 Ingredients
                    <span class="text-base font-mono text-sage-500 font-normal">({{ count($ingredients) }} items)</span>
                </h2>
                <ul class="grid sm:grid-cols-2 gap-2">
                    @foreach($ingredients as $ingredient)
                    <li class="flex items-center gap-3 p-3 bg-cream-50 rounded-xl border border-cream-200">
                        <span class="w-2 h-2 bg-sage-400 rounded-full flex-shrink-0"></span>
                        <div class="min-w-0">
                            <span class="text-sage-800 font-medium">{{ $ingredient['name'] }}</span>
                            @if($ingredient['measure'])
                            <span class="text-sage-500 text-sm ml-1">— {{ $ingredient['measure'] }}</span>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Instructions --}}
            <div class="card p-6">
                <h2 class="font-display text-2xl font-semibold text-sage-900 mb-5 flex items-center gap-2">
                    👨‍🍳 Instructions
                </h2>
                <div class="space-y-4">
                    @foreach($steps as $i => $step)
                    @if(trim($step))
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-8 h-8 bg-sage-600 text-white rounded-full flex items-center
                                    justify-center text-sm font-bold font-mono">
                            {{ $i + 1 }}
                        </div>
                        <p class="text-sage-700 leading-relaxed pt-1">{{ trim($step) }}</p>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    {{-- Back button --}}
    <div class="mt-10">
        <a href="{{ route('recipes.index') }}" class="btn-secondary">
            ← Back to Recipes
        </a>
    </div>
</div>
@endsection
