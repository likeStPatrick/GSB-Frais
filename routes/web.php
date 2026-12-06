<?php

use App\Http\Controllers\FraisController;
use App\Http\Controllers\FraisHFController;
use App\Http\Controllers\VisiteurController;



Route::get('/', function () {
    return view('home');
});
Route::get('/connecter', [VisiteurController::class, 'login']);
Route::post('/authentifier',[VisiteurController::class, 'auth']);
Route::get('/deconnecter',[VisiteurController::class, 'logout']);
Route::get('/listerFrais', [FraisController::class, 'listFrais']);
Route::get('/ajouterFrais', [FraisController::class, 'addFrais']);
Route::post('/validerFrais', [FraisController::class, 'validFrais']);
Route::get('/editerFrais/{id}', [FraisController::class, 'editFrais']);
Route::get('/supprimerFrais/{id}', [FraisController::class, 'removeFrais']);
Route::get('/listerFraisHF/{id}', [FraisHFController::class, 'listFraisHF']);
Route::get('/ajouterFraisHF/{id}', [FraisHFController::class, 'addFraisHF']);
Route::get('/editerFraisHF/{id}', [FraisHFController::class, 'editFraisHF']);
Route::post('/validerFraisHF', [FraisHFController::class, 'ValidFraisHF']);
