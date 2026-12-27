<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\EmploiTempsController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
    return redirect('/login');
});

// Connexion et déconnexion
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
Route::post('/logout', [AuthController::class, 'logout']);

// Pages protégées
Route::middleware(['verifier.parent'])->group(function () {

    Route::get('/parents', [ParentController::class, 'index']);
    Route::get('/eleves', [EleveController::class, 'index']);
    Route::get('/notes', [NoteController::class, 'index']);
    Route::get('/absences', [AbsenceController::class, 'index']);
    Route::get('/emploi-temps', [EmploiTempsController::class, 'index']);
    Route::get('/annonces', [AnnonceController::class, 'index']);
    Route::get('/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store'])->middleware('throttle:30,1');

});