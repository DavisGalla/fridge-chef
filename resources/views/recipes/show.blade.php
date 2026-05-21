@extends('layouts.app')
@section('title', $recipe['strMeal'] ?? 'Recipe')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <nav class="mb-6 flex items-center gap-2 text-sm text-sage-500">
        <a href="{{ route('home') }}" class="hover:text-sage-900">Home</a>
        <span>/</span>
        <a href="{{ route('recipes.index') }}" class="hover:text-sage-900">Recipes</a>
        <span>/</span>
        <span class="text-sage-700 font-medium truncate">{{ $recipe['strMeal'] }}</span>
    </nav>

    <div class="grid lg:grid-cols-5 gap-10">

        {{-- Left column --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card overflow-hidden">
                <img src="{{ $recipe['strMealThumb'] }}" alt="{{ $recipe['strMeal'] }}" class="w-full aspect-square object-cover">
            </div>

            <div class="card p-5 space-y-3">
                <h3 class="font-semibold text-sage-800 mb-4">Recipe Info</h3>
                @if($recipe['strCategory'])
                <div class="flex items-center gap-3">
                    <span class="text-xl">🏷️</span>
                    <div><p class="text-xs text-sage-400 uppercase tracking-wide">Category</p><p class="text-sage-800 font-medium">{{ $recipe['strCategory'] }}</p></div>
                </div>
                @endif
                @if($recipe['strArea'])
                <div class="flex items-center gap-3">
                    <span class="text-xl">🌍</span>
                    <div><p class="text-xs text-sage-400 uppercase tracking-wide">Cuisine</p><p class="text-sage-800 font-medium">{{ $recipe['strArea'] }}</p></div>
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
                   class="flex items-center gap-3 text-rust-500 hover:text-rust-600 transition-colors">
                    <span class="text-xl">▶️</span>
                    <span class="font-medium hover:underline">Watch on YouTube</span>
                </a>
                @endif
            </div>

            {{-- Favorite button --}}
            <form action="{{ route('recipes.favorite', $recipe['idMeal']) }}" method="POST">
                @csrf
                <input type="hidden" name="name" value="{{ $recipe['strMeal'] }}">
                <input type="hidden" name="thumb" value="{{ $recipe['strMealThumb'] }}">
                <button type="submit" class="w-full {{ $isFavorite ? 'btn-danger' : 'btn-secondary' }} justify-center">
                    {{ $isFavorite ? '💔 Remove from Favorites' : '❤️ Add to Favorites' }}
                </button>
            </form>

            <div class="card bg-sage-700 text-white p-5 text-center">
                <p class="text-sage-200 text-sm mb-3">Play while you cook!</p>
                <a href="{{ route('game.index') }}" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200 w-full justify-center">🎮 Raining Food!</a>
            </div>
        </div>

        {{-- Right column --}}
        <div class="lg:col-span-3 space-y-8">
            <h1 class="font-display text-4xl font-bold text-sage-900 leading-tight">{{ $recipe['strMeal'] }}</h1>

            {{-- Ingredients --}}
            <div class="card p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-display text-2xl font-semibold text-sage-900">
                        🛒 Ingredients
                        <span class="text-base font-mono text-sage-500 font-normal">({{ count($ingredients) }} items)</span>
                    </h2>
                    @if(!empty($userIngredients))
                    {{-- Summary counts --}}
                    @php
                        $haveCount    = count(array_filter($ingredients, fn($i) => $i['have'] && !$i['ignored']));
                        $missingCount = count(array_filter($ingredients, fn($i) => !$i['have'] && !$i['ignored']));
                    @endphp
                    <div class="flex gap-3 text-sm">
                        <span class="flex items-center gap-1 text-sage-600"><span class="w-2 h-2 bg-sage-500 rounded-full"></span>{{ $haveCount }} have</span>
                        @if($missingCount > 0)
                        <span class="flex items-center gap-1 text-red-600"><span class="w-2 h-2 bg-red-400 rounded-full"></span>{{ $missingCount }} missing</span>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- Legend (only when user searched) --}}
                @if(!empty($userIngredients))
                <div class="flex flex-wrap gap-3 mb-4 text-xs text-sage-500">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sage-500"></span>You have it</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>Missing — need to buy</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-gray-300"></span>Basic (water/salt — assumed)</span>
                </div>
                @endif

                <ul class="grid sm:grid-cols-2 gap-2">
                    @foreach($ingredients as $ing)
                    @php
                        if (!empty($userIngredients)) {
                            if ($ing['ignored']) {
                                $rowClass  = 'bg-gray-50 border-gray-200';
                                $dotClass  = 'bg-gray-300';
                                $nameClass = 'text-gray-500';
                                $badge     = '<span class="ml-auto text-xs text-gray-400 italic">basic</span>';
                            } elseif ($ing['have']) {
                                $rowClass  = 'bg-sage-50 border-sage-200';
                                $dotClass  = 'bg-sage-500';
                                $nameClass = 'text-sage-800';
                                $badge     = '<span class="ml-auto text-xs text-sage-500">✓</span>';
                            } else {
                                $rowClass  = 'bg-red-50 border-red-200';
                                $dotClass  = 'bg-red-400';
                                $nameClass = 'text-red-800 font-semibold';
                                $badge     = '<span class="ml-auto text-xs text-red-500 font-medium">need to buy</span>';
                            }
                        } else {
                            $rowClass  = 'bg-cream-50 border-cream-200';
                            $dotClass  = 'bg-sage-400';
                            $nameClass = 'text-sage-800';
                            $badge     = '';
                        }
                    @endphp
                    <li class="flex items-center gap-3 p-3 rounded-xl border {{ $rowClass }}">
                        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0 {{ $dotClass }}"></span>
                        <div class="min-w-0 flex-1 flex items-center gap-2">
                            <span class="font-medium {{ $nameClass }}">{{ $ing['name'] }}</span>
                            @if($ing['measure'])
                            <span class="text-sage-500 text-sm">— {{ $ing['measure'] }}</span>
                            @endif
                            {!! $badge !!}
                        </div>
                    </li>
                    @endforeach
                </ul>

                {{-- Missing ingredients shopping note --}}
                @if(!empty($userIngredients))
                @php $missing = array_filter($ingredients, fn($i) => !$i['have'] && !$i['ignored']); @endphp
                @if(count($missing) > 0)
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-xl">
                    <p class="text-red-700 text-sm font-medium mb-1">🛍️ Shopping list:</p>
                    <p class="text-red-600 text-sm">{{ implode(', ', array_column(array_values($missing), 'name')) }}</p>
                </div>
                @else
                <div class="mt-4 p-3 bg-sage-50 border border-sage-200 rounded-xl">
                    <p class="text-sage-700 text-sm font-medium">✅ You have everything you need! Let's cook!</p>
                </div>
                @endif
                @endif
            </div>

            {{-- Instructions --}}
            <div class="card p-6">
                <h2 class="font-display text-2xl font-semibold text-sage-900 mb-5">👨‍🍳 Instructions</h2>
                <div class="space-y-4">
                    @foreach($steps as $i => $step)
                    @if(trim($step))
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-8 h-8 bg-sage-600 text-white rounded-full flex items-center justify-center text-sm font-bold font-mono">{{ $i + 1 }}</div>
                        <p class="text-sage-700 leading-relaxed pt-1">{{ trim($step) }}</p>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10">
        <a href="{{ route('recipes.index') }}" class="btn-secondary">← Back to Recipes</a>
    </div>
</div>
@endsection
