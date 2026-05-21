<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RecipeController extends Controller
{
    private const API_BASE = 'https://www.themealdb.com/api/json/v1/1';

    // Ingredients to never mark as "missing" — basics everyone has
    private const IGNORE_WORDS = ['water', 'salt', 'pepper', 'oil', 'to taste', 'as needed', 'pinch', 'seasoning'];

    public function index()
    {
        return view('recipes.index');
    }

    /**
     * Check if a recipe ingredient name fuzzy-matches any user ingredient.
     */
    private function ingredientMatches(string $recipeIng, array $userIngredients): bool
    {
        $r = strtolower(trim($recipeIng));
        foreach ($userIngredients as $ui) {
            $u = strtolower(trim($ui));
            if ($u && (str_contains($r, $u) || str_contains($u, $r))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Build ingredient list with have/missing flags.
     */
    private function extractIngredients(array $meal, array $userIngredients = []): array
    {
        $list = [];
        for ($i = 1; $i <= 20; $i++) {
            $name    = trim($meal["strIngredient{$i}"] ?? '');
            $measure = trim($meal["strMeasure{$i}"] ?? '');
            if ($name === '') continue;

            // Check if this ingredient is a common basic (water, salt, etc.)
            $isIgnored = false;
            foreach (self::IGNORE_WORDS as $w) {
                if (str_contains(strtolower($name), $w)) { $isIgnored = true; break; }
            }

            $have = $isIgnored
                || empty($userIngredients)
                || $this->ingredientMatches($name, $userIngredients);

            $list[] = [
                'name'    => $name,
                'measure' => $measure ?: null,
                'have'    => $have,
                'ignored' => $isIgnored,
            ];
        }
        return $list;
    }

    public function search(Request $request)
    {
        $request->validate(['ingredients' => 'required|string|max:500']);

        $raw       = $request->input('ingredients');
        $filterTime = $request->input('filter_time', '');
        $onlyOwned  = $request->boolean('only_owned', false);

        $ingredients = array_filter(
            array_map('trim', explode(',', $raw)),
            fn($i) => strlen($i) >= 2
        );

        if (empty($ingredients)) {
            return view('recipes.index')->with('error', 'Please enter at least one ingredient.');
        }

        $ingredients = array_slice(array_values($ingredients), 0, 8);

        // Store for use on detail page
        session(['last_search_ingredients' => $ingredients]);

        try {
            $allResults = [];

            foreach ($ingredients as $ingredient) {
                $response = Http::timeout(8)->get(self::API_BASE . '/filter.php', ['i' => $ingredient]);
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['meals'])) {
                        foreach ($data['meals'] as $meal) {
                            $id = $meal['idMeal'];
                            if (!isset($allResults[$id])) {
                                $allResults[$id] = array_merge($meal, ['match_count' => 0]);
                            }
                            $allResults[$id]['match_count']++;
                        }
                    }
                }
            }

            if (empty($allResults)) {
                return view('recipes.index', [
                    'error'       => 'No recipes found for: ' . implode(', ', $ingredients) . '. Try other ingredients!',
                    'ingredients' => $ingredients,
                ]);
            }

            usort($allResults, fn($a, $b) => $b['match_count'] <=> $a['match_count']);

            $recipes = [];
            foreach (array_slice($allResults, 0, 18) as $meal) {
                $detail = $this->getMealDetail($meal['idMeal']);
                if (!$detail) continue;

                $wordCount = str_word_count($detail['strInstructions'] ?? '');
                $detail['estimated_minutes'] = max(10, min(120, intval($wordCount / 8)));

                $ingList = $this->extractIngredients($detail, $ingredients);
                $detail['ingredient_list'] = $ingList;
                $detail['missing_count']   = count(array_filter($ingList, fn($i) => !$i['have'] && !$i['ignored']));
                $detail['have_count']      = count(array_filter($ingList, fn($i) => $i['have'] && !$i['ignored']));

                $recipes[] = $detail;
            }

            // Filter: only recipes the user can make right now
            if ($onlyOwned) {
                $recipes = array_values(array_filter($recipes, fn($r) => $r['missing_count'] === 0));
            }

            // Filter by cooking time
            if ($filterTime) {
                $recipes = array_values(array_filter($recipes, function ($r) use ($filterTime) {
                    $mins = $r['estimated_minutes'];
                    return match ($filterTime) {
                        'quick'  => $mins <= 20,
                        'medium' => $mins > 20 && $mins <= 45,
                        'long'   => $mins > 45,
                        default  => true,
                    };
                }));
            }

            if (empty($recipes)) {
                $msg = $onlyOwned
                    ? 'No recipes found using only your ingredients. Uncheck "Only show recipes I can make" to see partial matches.'
                    : 'No recipes matched those filters. Try different options.';
                return view('recipes.index', [
                    'error'       => $msg,
                    'ingredients' => $ingredients,
                    'filterTime'  => $filterTime,
                    'onlyOwned'   => $onlyOwned,
                ]);
            }

            return view('recipes.index', compact('recipes', 'ingredients', 'filterTime', 'onlyOwned'));

        } catch (\Exception $e) {
            return view('recipes.index')->with('error', 'Could not connect to recipe service. Please try again later.');
        }
    }

    public function show(string $id)
    {
        // Pass user ingredients from session so we can highlight on detail page
        $userIngredients = session('last_search_ingredients', []);

        try {
            $recipe = $this->getMealDetail($id);
            if (!$recipe) abort(404, 'Recipe not found.');

            $ingredients = $this->extractIngredients($recipe, $userIngredients);

            $raw   = $recipe['strInstructions'] ?? '';
            $steps = array_filter(
                preg_split('/\r\n|\r|\n|(?<=\.)\s+(?=[A-Z])/', $raw),
                fn($s) => strlen(trim($s)) > 10
            );
            $steps = array_values($steps);

            $favorites  = session('favorites', []);
            $isFavorite = isset($favorites[$id]);

            return view('recipes.show', compact('recipe', 'ingredients', 'steps', 'isFavorite', 'userIngredients'));

        } catch (\Exception $e) {
            abort(503, 'Recipe service temporarily unavailable.');
        }
    }

    // ── Favorites ──────────────────────────────────────────────────

    public function toggleFavorite(Request $request, string $id)
    {
        $favorites = session('favorites', []);

        if (isset($favorites[$id])) {
            unset($favorites[$id]);
            $msg = 'Removed from favorites.';
        } else {
            $favorites[$id] = [
                'id'    => $id,
                'name'  => $request->input('name', 'Recipe'),
                'thumb' => $request->input('thumb', ''),
            ];
            $msg = 'Added to favorites! ❤️';
        }

        session(['favorites' => $favorites]);

        if ($request->wantsJson()) {
            return response()->json(['favorited' => isset($favorites[$id]), 'message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    public function favorites()
    {
        $favorites = session('favorites', []);
        return view('favorites.index', compact('favorites'));
    }

    // ── My Recipes ─────────────────────────────────────────────────

    public function createForm()
    {
        return view('my-recipes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'ingredients'  => 'required|string',
            'instructions' => 'required|string',
            'category'     => 'nullable|string|max:50',
            'time'         => 'nullable|integer|min:1|max:600',
        ]);

        $myRecipes = session('my_recipes', []);
        $id = 'custom_' . time() . '_' . rand(1000, 9999);

        $myRecipes[$id] = [
            'id'           => $id,
            'name'         => $request->name,
            'ingredients'  => $request->ingredients,
            'instructions' => $request->instructions,
            'category'     => $request->category ?? 'Custom',
            'time'         => $request->time ?? 30,
            'created_at'   => now()->format('Y-m-d'),
        ];

        session(['my_recipes' => $myRecipes]);

        return redirect()->route('my-recipes.index')->with('success', 'Recipe "' . $request->name . '" added! 🎉');
    }

    public function myRecipes()
    {
        $myRecipes = session('my_recipes', []);
        return view('my-recipes.index', compact('myRecipes'));
    }

    public function deleteMyRecipe(string $id)
    {
        $myRecipes = session('my_recipes', []);
        unset($myRecipes[$id]);
        session(['my_recipes' => $myRecipes]);
        return back()->with('success', 'Recipe deleted.');
    }

    private function getMealDetail(string $id): ?array
    {
        $response = Http::timeout(8)->get(self::API_BASE . '/lookup.php', ['i' => $id]);
        if ($response->successful()) {
            $data = $response->json();
            return $data['meals'][0] ?? null;
        }
        return null;
    }
}
