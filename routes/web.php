<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardGeneratorController;

// Route::get('/', function () {
//     return view('welcome');
// });

// ... your existing GET route ...
Route::get('/', [CardGeneratorController::class, 'show'])->name('card.generator');

// Add this new POST route for validation and generation
Route::post('/generate-card', [CardGeneratorController::class, 'generate'])->name('card.generate');
