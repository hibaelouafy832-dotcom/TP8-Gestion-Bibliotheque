<?php

use App\Http\Controllers\Api\LivreApiController;
use Illuminate\Support\Facades\Route;

Route::get('/livres', [LivreApiController::class, 'index']);

Route::get('/livres/{id}', [LivreApiController::class, 'show']);

Route::post('/livres', [LivreApiController::class, 'store']);
