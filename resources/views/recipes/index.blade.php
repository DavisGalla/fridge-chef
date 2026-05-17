@extends('layouts.app')
@section('title', 'Find Recipes')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Page Header --}}
    <div class="mb-10">
        <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">Find Recipes</h1>
        <p class="text-sage-600">Enter what's in your fridge and discover what you can cook</p>
    </div>

    {{-- Search Form --}}
    <div class="card p-6 mb-10">
        <form action="{{ route('recipes.search') }}" method="POST" id="recipe-form">
            @csrf
            <div class="mb-4">
                <label class="block text-sage-700 font-medium mb-2">Your Ingredients</label>

                {{-- Chip area --}}
                <div id="chips-container" class="flex flex-wrap gap-2 mb-3 min-h-10">
                    @if(isset($ingredients))
                        @foreach($ingredients as $ing)
                        <span class="ingredient-chip" data-ingredient="{{ $ing }}">
                            {{ ucfirst($ing) }}
                            <button type="button" class="remove-ingredient text-sage-500 hover:text-rust-500 ml-1 font-bold">×</button>
                        </span>
                        @endforeach
                    @endif
                </div>

                {{-- Hidden input stores comma-separated list --}}
                <input type="hidden" name="ingredients" id="ingredients-hidden"
                       value="{{ isset($ingredients) ? implode(',', $ingredients) : '' }}">

                {{-- Text input to add new ingredients --}}
                <div class="flex gap-2">
                    <input type="text"
                           id="ingredient-input"
                           placeholder="Type an ingredient and press Enter or click Add..."
                           class="input-field flex-1">
                    <button type="button" onclick="addIngredient()" class="btn-secondary whitespace-nowrap">
                        + Add
                    </button>
                </div>
            </div>

            {{-- Common ingredients --}}
            <div class="mb-5">
                <p class="text-sage-500 text-sm mb-2">Quick add:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Chicken','Beef','Eggs','Milk','Cheese','Pasta','Rice','Tomato','Onion','Garlic','Potato','Carrot','Salmon','Bread'] as $item)
                    <button type="button"
                            onclick="addIngredientByName('{{ $item }}')"
                            class="text-xs px-3 py-1.5 bg-sage-50 border border-sage-200 text-sage-700
                                   rounded-full hover:bg-sage-100 transition-colors duration-200">
                        {{ $item }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">
                    🔍 Find Recipes
                </button>
                <button type="button" onclick="clearAll()" class="btn-secondary">
                    ✕ Clear All
                </button>
            </div>
        </form>
    </div>

    {{-- Error --}}
    @if(isset($error))
    <div class="card border-rust-400 bg-red-50 p-6 mb-8 flex items-start gap-4">
        <div class="text-3xl">😕</div>
        <div>
            <h3 class="font-semibold text-rust-600 mb-1">No Recipes Found</h3>
            <p class="text-sage-600">{{ $error }}</p>
            <p class="text-sage-500 text-sm mt-2">Try adding more common ingredients like chicken, pasta, eggs, or tomato.</p>
        </div>
    </div>
    @endif

    {{-- Results --}}
    @if(isset($recipes) && count($recipes) > 0)
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-display text-2xl font-bold text-sage-900">
                {{ count($recipes) }} Recipe{{ count($recipes) !== 1 ? 's' : '' }} Found
            </h2>
            @if(isset($ingredients))
            <p class="text-sage-500 text-sm">
                Matching: {{ implode(', ', array_map('ucfirst', $ingredients)) }}
            </p>
            @endif
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recipes as $recipe)
            <article class="recipe-card group">
                <a href="{{ route('recipes.show', $recipe['idMeal']) }}">
                    <div class="relative overflow-hidden h-48">
                        <img src="{{ $recipe['strMealThumb'] }}"
                             alt="{{ $recipe['strMeal'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        @if(isset($recipe['strCategory']))
                        <span class="absolute top-3 right-3 px-2 py-1 bg-white/90 text-sage-700 text-xs font-medium rounded-full">
                            {{ $recipe['strCategory'] }}
                        </span>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-display font-semibold text-sage-900 text-lg mb-1 line-clamp-2 group-hover:text-sage-700 transition-colors">
                            {{ $recipe['strMeal'] }}
                        </h3>
                        @if(isset($recipe['strArea']))
                        <p class="text-sage-500 text-sm mb-3">🌍 {{ $recipe['strArea'] }} cuisine</p>
                        @endif
                        <span class="inline-flex items-center gap-1 text-sage-600 text-sm font-medium
                                     group-hover:gap-2 transition-all duration-200">
                            View Recipe →
                        </span>
                    </div>
                </a>
            </article>
            @endforeach
        </div>
    </div>
    @elseif(!isset($error) && request()->isMethod('post'))
    <div class="text-center py-16 text-sage-400">
        <div class="text-6xl mb-4">🍽️</div>
        <p class="text-lg">No results yet — search above to get started!</p>
    </div>
    @endif

    {{-- Empty state (no search yet) --}}
    @if(!isset($recipes) && !isset($error))
    <div class="text-center py-16 text-sage-400">
        <div class="text-7xl mb-6">🥗</div>
        <h3 class="font-display text-2xl text-sage-700 mb-3">Add ingredients to start</h3>
        <p class="text-sage-500 max-w-sm mx-auto">Tell us what you have in the fridge and we'll find matching recipes for you.</p>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
const chips = {};

// Pre-populate from server-rendered chips
document.querySelectorAll('[data-ingredient]').forEach(chip => {
    chips[chip.dataset.ingredient.toLowerCase()] = true;
});

function addIngredient() {
    const input = document.getElementById('ingredient-input');
    const raw = input.value.trim();
    if (!raw) return;

    raw.split(',').map(s => s.trim()).filter(Boolean).forEach(name => {
        addIngredientByName(name);
    });
    input.value = '';
}

function addIngredientByName(name) {
    const key = name.toLowerCase().trim();
    if (!key || chips[key]) return;
    chips[key] = true;

    const chip = document.createElement('span');
    chip.className = 'ingredient-chip';
    chip.dataset.ingredient = key;
    chip.innerHTML = `${name.charAt(0).toUpperCase() + name.slice(1)}
        <button type="button" class="remove-ingredient text-sage-500 hover:text-rust-500 ml-1 font-bold">×</button>`;
    chip.querySelector('.remove-ingredient').addEventListener('click', () => {
        delete chips[key];
        chip.remove();
        syncHidden();
    });

    document.getElementById('chips-container').appendChild(chip);
    syncHidden();
}

function syncHidden() {
    document.getElementById('ingredients-hidden').value = Object.keys(chips).join(',');
}

function clearAll() {
    Object.keys(chips).forEach(k => delete chips[k]);
    document.getElementById('chips-container').innerHTML = '';
    syncHidden();
}

// Enter key to add
document.getElementById('ingredient-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); addIngredient(); }
});

// Validate before submit
document.getElementById('recipe-form').addEventListener('submit', e => {
    if (!document.getElementById('ingredients-hidden').value) {
        e.preventDefault();
        showToast('Please add at least one ingredient!', 'error');
    }
});
</script>
@endpush
