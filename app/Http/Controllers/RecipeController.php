<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RecipeController extends Controller
{
    private const API_BASE = 'https://www.themealdb.com/api/json/v1/1';

    /**
     * Show the recipe search form.
     */
    public function index()
    {
        return view('recipes.index');
    }

    /**
     * Search recipes by ingredients.
     * TheMealDB doesn't have a direct multi-ingredient endpoint,
     * so we search by each ingredient and find common recipes.
     */
    public function search(Request $request)
    {
        $request->validate([
            'ingredients' => 'required|string|max:500',
        ]);

        $raw = $request->input('ingredients');
        $ingredients = array_filter(
            array_map('trim', explode(',', $raw)),
            fn($i) => strlen($i) >= 2
        );

        if (empty($ingredients)) {
            return view('recipes.index')->with('error', 'Please enter at least one ingredient.');
        }

        // Limit to 5 ingredients for API performance
        $ingredients = array_slice(array_values($ingredients), 0, 5);

        try {
            $allResults = [];

            // Search by each ingredient
            foreach ($ingredients as $ingredient) {
                $response = Http::timeout(8)->get(self::API_BASE . '/filter.php', [
                    'i' => $ingredient,
                ]);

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

            // Sort by how many ingredients match (best match first)
            usort($allResults, fn($a, $b) => $b['match_count'] <=> $a['match_count']);

            // Fetch full details for top 12 meals to get category/area
            $recipes = [];
            foreach (array_slice($allResults, 0, 12) as $meal) {
                $detail = $this->getMealDetail($meal['idMeal']);
                if ($detail) {
                    $recipes[] = $detail;
                } else {
                    $recipes[] = $meal; // fall back to basic info
                }
            }

            return view('recipes.index', compact('recipes', 'ingredients'));

        } catch (\Exception $e) {
            return view('recipes.index')->with('error', 'Could not connect to recipe service. Please try again later.');
        }
    }

    /**
     * Show a single recipe's full details.
     */
    public function show(string $id)
    {
        try {
            $recipe = $this->getMealDetail($id);

            if (!$recipe) {
                abort(404, 'Recipe not found.');
            }

            // Extract ingredients + measures from TheMealDB's format
            $ingredients = [];
            for ($i = 1; $i <= 20; $i++) {
                $name    = trim($recipe["strIngredient{$i}"] ?? '');
                $measure = trim($recipe["strMeasure{$i}"] ?? '');

                if ($name !== '') {
                    $ingredients[] = [
                        'name'    => $name,
                        'measure' => $measure ?: null,
                    ];
                }
            }

            // Split instructions into steps
            $raw   = $recipe['strInstructions'] ?? '';
            $steps = array_filter(
                preg_split('/\r\n|\r|\n|(?<=\.)\s+(?=[A-Z])/', $raw),
                fn($s) => strlen(trim($s)) > 10
            );
            $steps = array_values($steps);

            return view('recipes.show', compact('recipe', 'ingredients', 'steps'));

        } catch (\Exception $e) {
            abort(503, 'Recipe service temporarily unavailable.');
        }
    }

    /**
     * Fetch full meal detail from TheMealDB.
     */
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
