@extends('layouts.app')
@section('title', 'Find Recipes')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-10">
        <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">Find Recipes</h1>
        <p class="text-sage-600">Enter what's in your fridge and discover what you can cook</p>
    </div>

    {{-- Search Form --}}
    <div class="card p-6 mb-6">
        <form action="{{ route('recipes.search') }}" method="POST" id="recipe-form">
            @csrf
            <div class="mb-4">
                <label class="block text-sage-700 font-medium mb-2">Your Ingredients</label>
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
                <input type="hidden" name="ingredients" id="ingredients-hidden" value="{{ isset($ingredients) ? implode(',', $ingredients) : '' }}">
                <div class="flex gap-2">
                    <input type="text" id="ingredient-input" placeholder="Type an ingredient and press Enter..." class="input-field flex-1">
                    <button type="button" onclick="addIngredient()" class="btn-secondary whitespace-nowrap">+ Add</button>
                </div>
            </div>

            {{-- Quick add --}}
            <div class="mb-5">
                <p class="text-sage-500 text-sm mb-2">Quick add:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Chicken','Beef','Eggs','Milk','Cheese','Pasta','Rice','Tomato','Onion','Garlic','Potato','Carrot','Salmon','Bread'] as $item)
                    <button type="button" onclick="addIngredientByName('{{ $item }}')"
                            class="text-xs px-3 py-1.5 bg-sage-50 border border-sage-200 text-sage-700 rounded-full hover:bg-sage-100 transition-colors">
                        {{ $item }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Filters row --}}
            <div class="flex flex-wrap items-end gap-6 mb-5">
                {{-- Time filter --}}
                <div>
                    <label class="block text-sage-700 font-medium mb-2">⏱️ Cooking Time</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['' => 'Any', 'quick' => 'Quick ≤20m', 'medium' => '20–45m', 'long' => '45m+'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="filter_time" value="{{ $val }}" class="sr-only peer"
                                   {{ (isset($filterTime) ? $filterTime : '') === $val ? 'checked' : '' }}>
                            <span class="px-3 py-2 rounded-full border text-sm font-medium transition-all block
                                         border-sage-200 text-sage-600 peer-checked:bg-sage-600 peer-checked:text-white peer-checked:border-sage-600 hover:bg-sage-50">
                                {{ $label }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Only owned toggle --}}
                <div>
                    <label class="block text-sage-700 font-medium mb-2">🧺 Ingredient Filter</label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="only_owned" value="1" id="only-owned-toggle" class="sr-only peer"
                                   {{ isset($onlyOwned) && $onlyOwned ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-sage-200 rounded-full peer peer-checked:bg-sage-600 transition-colors duration-200"></div>
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200 peer-checked:translate-x-5"></div>
                        </div>
                        <span class="text-sage-700 text-sm font-medium">Only recipes I can make now</span>
                    </label>
                    <p class="text-sage-400 text-xs mt-1">Excludes water, salt & basics</p>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">🔍 Find Recipes</button>
                <button type="button" onclick="clearAll()" class="btn-secondary">✕ Clear All</button>
            </div>
        </form>
    </div>

    {{-- Error --}}
    @if(isset($error))
    <div class="card border-l-4 border-rust-400 bg-red-50 p-6 mb-8 flex items-start gap-4">
        <div class="text-3xl">😕</div>
        <div>
            <h3 class="font-semibold text-rust-600 mb-1">No Recipes Found</h3>
            <p class="text-sage-600">{{ $error }}</p>
        </div>
    </div>
    @endif

    {{-- Results --}}
    @if(isset($recipes) && count($recipes) > 0)
    <div>
        <div class="flex items-center justify-between mb-6 flex-wrap gap-2">
            <h2 class="font-display text-2xl font-bold text-sage-900">
                {{ count($recipes) }} Recipe{{ count($recipes) !== 1 ? 's' : '' }} Found
            </h2>
            <div class="flex gap-2 flex-wrap">
                @if(isset($onlyOwned) && $onlyOwned)
                <span class="tag bg-sage-600 text-white">✅ Can make now</span>
                @endif
                @if(isset($filterTime) && $filterTime)
                <span class="tag">⏱️ {{ ['quick'=>'Quick','medium'=>'Medium','long'=>'Long'][$filterTime] ?? '' }}</span>
                @endif
            </div>
        </div>

        {{-- Legend --}}
        @if(isset($ingredients) && count($ingredients) > 0)
        <div class="flex items-center gap-4 mb-4 text-sm text-sage-500">
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-sage-500 inline-block"></span> You have it</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span> Missing</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-gray-300 inline-block"></span> Basic (water/salt)</span>
        </div>
        @endif

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recipes as $recipe)
            <article class="recipe-card group">
                <a href="{{ route('recipes.show', $recipe['idMeal']) }}">
                    <div class="relative overflow-hidden h-44">
                        <img src="{{ $recipe['strMealThumb'] }}" alt="{{ $recipe['strMeal'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>

                        {{-- Category badge --}}
                        @if(isset($recipe['strCategory']))
                        <span class="absolute top-2 right-2 px-2 py-0.5 bg-white/90 text-sage-700 text-xs font-medium rounded-full">
                            {{ $recipe['strCategory'] }}
                        </span>
                        @endif

                        {{-- Missing / have count badge --}}
                        @if(isset($recipe['missing_count']))
                        @if($recipe['missing_count'] === 0)
                        <span class="absolute top-2 left-2 px-2 py-0.5 bg-sage-600 text-white text-xs font-bold rounded-full">✅ Ready to cook!</span>
                        @else
                        <span class="absolute top-2 left-2 px-2 py-0.5 bg-red-500/90 text-white text-xs font-bold rounded-full">
                            Missing {{ $recipe['missing_count'] }}
                        </span>
                        @endif
                        @endif

                        {{-- Time badge --}}
                        @if(isset($recipe['estimated_minutes']))
                        <span class="absolute bottom-2 left-2 px-2 py-0.5 bg-black/60 text-white text-xs font-medium rounded-full">
                            ⏱️ ~{{ $recipe['estimated_minutes'] }}m
                        </span>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-display font-semibold text-sage-900 text-base mb-2 line-clamp-1 group-hover:text-sage-700 transition-colors">
                            {{ $recipe['strMeal'] }}
                        </h3>

                        {{-- Ingredient dots --}}
                        @if(isset($recipe['ingredient_list']) && count($recipe['ingredient_list']) > 0 && isset($ingredients) && count($ingredients) > 0)
                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach($recipe['ingredient_list'] as $ing)
                            @php
                                if ($ing['ignored']) $dot = 'bg-gray-300 title="Basic (ignored)"';
                                elseif ($ing['have'])  $dot = 'bg-sage-500';
                                else                   $dot = 'bg-red-400';
                            @endphp
                            <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full border
                                {{ $ing['ignored'] ? 'bg-gray-50 border-gray-200 text-gray-400' : ($ing['have'] ? 'bg-sage-50 border-sage-200 text-sage-700' : 'bg-red-50 border-red-200 text-red-700') }}"
                                  title="{{ $ing['name'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $ing['ignored'] ? 'bg-gray-300' : ($ing['have'] ? 'bg-sage-500' : 'bg-red-400') }}"></span>
                                {{ Str::limit($ing['name'], 12) }}
                            </span>
                            @endforeach
                        </div>
                        @endif

                        <span class="text-sage-600 text-sm font-medium group-hover:underline">View full recipe →</span>
                    </div>
                </a>
            </article>
            @endforeach
        </div>
    </div>

    @elseif(!isset($error))
    <div class="text-center py-16 text-sage-400">
        <div class="text-7xl mb-6">🥗</div>
        <h3 class="font-display text-2xl text-sage-700 mb-3">Add ingredients to start</h3>
        <p class="text-sage-500 max-w-sm mx-auto">Tell us what you have in the fridge and we'll find matching recipes.</p>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
const chips = {};
document.querySelectorAll('[data-ingredient]').forEach(chip => {
    chips[chip.dataset.ingredient.toLowerCase()] = true;
});

function addIngredient() {
    const input = document.getElementById('ingredient-input');
    const raw = input.value.trim();
    if (!raw) return;
    raw.split(',').map(s => s.trim()).filter(Boolean).forEach(addIngredientByName);
    input.value = '';
}

function addIngredientByName(name) {
    const key = name.toLowerCase().trim();
    if (!key || chips[key]) return;
    chips[key] = true;

    const chip = document.createElement('span');
    chip.className = 'ingredient-chip';
    chip.dataset.ingredient = key;
    chip.innerHTML = `${name.charAt(0).toUpperCase()+name.slice(1)} <button type="button" class="remove-ingredient text-sage-500 hover:text-rust-500 ml-1 font-bold">×</button>`;
    chip.querySelector('.remove-ingredient').addEventListener('click', () => {
        delete chips[key]; chip.remove(); syncHidden();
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

document.getElementById('ingredient-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); addIngredient(); }
});

document.getElementById('recipe-form').addEventListener('submit', e => {
    if (!document.getElementById('ingredients-hidden').value) {
        e.preventDefault();
        alert('Please add at least one ingredient!');
    }
});
</script>
@endpush
