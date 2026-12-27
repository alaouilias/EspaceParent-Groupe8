<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ParentApiController;
use App\Http\Middleware\VerifierParentApi;
use Illuminate\Support\Facades\Route;

// Connexion : seule route publique de l'API.
Route::post('/login', [ApiAuthController::class, 'login'])
    ->middleware('throttle:8,1');

Route::middleware(['auth:sanctum', VerifierParentApi::class, 'throttle:60,1'])
    ->group(function () {
        Route::post('/logout', [ApiAuthController::class, 'logout']);
        Route::get('/profil', [ParentApiController::class, 'profil']);
        Route::get('/eleves', [ParentApiController::class, 'eleves']);
        Route::get('/eleves/{id}', [ParentApiController::class, 'eleve'])->whereNumber('id');
        Route::get('/eleves/{id}/notes', [ParentApiController::class, 'notes'])->whereNumber('id');
        Route::get('/eleves/{id}/absences', [ParentApiController::class, 'absences'])->whereNumber('id');
        Route::get('/eleves/{id}/emploi-temps', [ParentApiController::class, 'emploiTemps'])->whereNumber('id');
        Route::get('/annonces', [ParentApiController::class, 'annonces']);
        Route::get('/enseignants', [ParentApiController::class, 'enseignants']);
        Route::get('/messages', [ParentApiController::class, 'messages']);
        Route::post('/messages', [ParentApiController::class, 'envoyerMessage']);
    });
