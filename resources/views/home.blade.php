@extends('layouts.app')
@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section class="relative overflow-hidden bg-gradient-to-br from-sage-800 via-sage-700 to-sage-600 text-white">
    {{-- Background texture --}}
    <div class="absolute inset-0 opacity-10"
         style="background-image: url('data:image/svg+xml,<svg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"><circle cx=\"30\" cy=\"30\" r=\"2\" fill=\"white\"/></svg>');"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-slide-up">
                <span class="inline-flex items-center gap-2 px-3 py-1 bg-sage-500/50 border border-sage-400/50
                             text-sage-100 text-sm font-medium rounded-full mb-6">
                    🌱 Zero waste cooking
                </span>
                <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    What's in your<br>
                    <span class="text-cream-300 italic">fridge</span> tonight?
                </h1>
                <p class="text-sage-200 text-lg leading-relaxed mb-8 max-w-md">
                    Enter the ingredients you have on hand and we'll find the perfect recipes — no food wasted, no store trip needed.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('recipes.index') }}" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200">
                        🍳 Find Recipes
                    </a>
                    <a href="{{ route('game.index') }}" class="btn-secondary border-sage-400 text-white hover:bg-sage-600">
                        🎮 Play Mini Game
                    </a>
                </div>
            </div>
            {{-- Hero illustration --}}
            <div class="hidden lg:flex justify-center items-center">
                <div class="relative w-72 h-72">
                    <div class="absolute inset-0 bg-cream-200/20 rounded-full blur-3xl"></div>
                    <div class="relative text-9xl flex items-center justify-center h-full animate-pulse-soft">🧑‍🍳</div>
                    <div class="absolute top-0 right-0 text-4xl animate-bounce">🥕</div>
                    <div class="absolute bottom-4 left-0 text-4xl" style="animation: bounce 2s 0.5s infinite">🧀</div>
                    <div class="absolute top-12 left-0 text-3xl" style="animation: bounce 2s 1s infinite">🍅</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Features Section --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="font-display text-3xl font-bold text-sage-900 mb-3">How FridgeChef Works</h2>
        <p class="text-sage-600 max-w-xl mx-auto">Three simple steps from fridge to plate</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        @foreach([
            ['🧅', 'Add Your Ingredients', 'Type in what you have — milk, eggs, pasta, chicken, whatever is left in your fridge.', '01'],
            ['🔍', 'We Find Recipes', 'Our system searches thousands of recipes to match exactly what you have on hand.', '02'],
            ['🍽️', 'Cook & Enjoy', 'Get full instructions, ingredient lists, and cook a delicious meal with no waste.', '03'],
        ] as [$icon, $title, $desc, $num])
        <div class="card p-6 text-center group hover:shadow-md transition-all duration-300">
            <div class="w-14 h-14 bg-sage-100 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4
                        group-hover:bg-sage-600 group-hover:scale-110 transition-all duration-300">
                {{ $icon }}
            </div>
            <div class="font-mono text-xs text-sage-400 mb-2">STEP {{ $num }}</div>
            <h3 class="font-display font-semibold text-sage-900 text-lg mb-2">{{ $title }}</h3>
            <p class="text-sage-600 text-sm leading-relaxed">{{ $desc }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- Quick Search Section --}}
<section class="bg-cream-50 border-y border-cream-300 py-16">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl font-bold text-sage-900 mb-3">Quick Search</h2>
        <p class="text-sage-600 mb-8">Enter ingredients below to get started instantly</p>

        <form action="{{ route('recipes.search') }}" method="POST" class="space-y-4">
            @csrf
            <div class="relative">
                <input type="text"
                       name="ingredients"
                       placeholder="e.g. chicken, pasta, tomato, garlic..."
                       class="input-field text-center text-lg py-4 pr-36"
                       required>
                <button type="submit"
                        class="absolute right-2 top-1/2 -translate-y-1/2 btn-primary py-2 px-4 text-sm">
                    Search 🔍
                </button>
            </div>
            <p class="text-sage-400 text-sm">Separate ingredients with commas</p>
        </form>

        {{-- Popular ingredients --}}
        <div class="mt-8">
            <p class="text-sage-500 text-sm mb-3">Popular ingredients:</p>
            <div class="flex flex-wrap gap-2 justify-center">
                @foreach(['🍗 Chicken', '🥩 Beef', '🐟 Salmon', '🥚 Eggs', '🧀 Cheese', '🍝 Pasta', '🍅 Tomato', '🥕 Carrot'] as $item)
                <button onclick="addQuickIngredient(this)"
                        data-ingredient="{{ Str::after($item, ' ') }}"
                        class="tag hover:bg-sage-200 cursor-pointer transition-colors duration-200">
                    {{ $item }}
                </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Mini Game Promo --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="card bg-gradient-to-r from-sage-700 to-sage-600 text-white p-8 lg:p-12">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-sm font-medium mb-4">🎮 Mini Game</span>
                <h2 class="font-display text-3xl font-bold mb-3">Raining Food!</h2>
                <p class="text-sage-200 mb-6 leading-relaxed">
                    While your recipe is cooking, play our fun mini game! Catch falling food items but avoid the junk food — one wrong click and it's game over!
                </p>
                <a href="{{ route('game.index') }}" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200">
                    Play Now 🕹️
                </a>
            </div>
            <div class="text-center text-6xl space-x-4 hidden lg:block">
                <span class="inline-block animate-bounce" style="animation-delay: 0s">🍎</span>
                <span class="inline-block animate-bounce" style="animation-delay: 0.3s">🥦</span>
                <span class="inline-block animate-bounce" style="animation-delay: 0.6s">🍕</span>
                <span class="inline-block animate-bounce" style="animation-delay: 0.9s">🍌</span>
                <div class="mt-4 text-4xl">
                    <span class="inline-block animate-bounce" style="animation-delay: 0.2s">🥕</span>
                    <span class="inline-block animate-bounce text-red-300" style="animation-delay: 0.7s">🍬</span>
                    <span class="inline-block animate-bounce" style="animation-delay: 1.1s">🫐</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function addQuickIngredient(btn) {
    const ing = btn.dataset.ingredient;
    const input = document.querySelector('input[name="ingredients"]');
    if (input) {
        const current = input.value.trim();
        input.value = current ? current + ', ' + ing : ing;
        input.focus();
    }
}
</script>
@endpush
