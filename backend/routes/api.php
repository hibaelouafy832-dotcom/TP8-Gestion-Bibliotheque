<?php

use App\Http\Controllers\Api\LivreApiController;
use Illuminate\Support\Facades\Route;

// Exercice 3
Route::get('/livres', [LivreApiController::class, 'index']);
Route::get('/livres/{id}', [LivreApiController::class, 'show']);
Route::post('/livres', [LivreApiController::class, 'store']);

// Exercice 4
Route::put('/livres/{id}', [LivreApiController::class, 'update']);
Route::patch('/livres/{id}', [LivreApiController::class, 'partialUpdate']);
Route::delete('/livres/{id}', [LivreApiController::class, 'destroy']);