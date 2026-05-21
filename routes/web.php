<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\GameController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Recipes
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::post('/recipes/search', [RecipeController::class, 'search'])->name('recipes.search');
Route::get('/recipes/{id}', [RecipeController::class, 'show'])->name('recipes.show');

// Favorites
Route::post('/recipes/{id}/favorite', [RecipeController::class, 'toggleFavorite'])->name('recipes.favorite');
Route::get('/favorites', [RecipeController::class, 'favorites'])->name('favorites.index');

// My Recipes
Route::get('/my-recipes', [RecipeController::class, 'myRecipes'])->name('my-recipes.index');
Route::get('/my-recipes/create', [RecipeController::class, 'createForm'])->name('my-recipes.create');
Route::post('/my-recipes', [RecipeController::class, 'store'])->name('my-recipes.store');
Route::delete('/my-recipes/{id}', [RecipeController::class, 'deleteMyRecipe'])->name('my-recipes.delete');

// Game
Route::get('/game', [GameController::class, 'index'])->name('game.index');
