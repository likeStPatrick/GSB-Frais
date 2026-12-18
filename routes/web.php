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
Route::post('/validerFrais', [FraisController::class, 'validFrais'])->name('validFrais');
Route::get('/editerFrais/{idHF}', [FraisController::class, 'editFrais'])->name('editerFrais');
Route::get('/supprimerFrais/{id}', [FraisController::class, 'removeFrais'])->name('suppression');
Route::get('/listerFraisHF/{id}', [FraisHFController::class, 'listFraisHF']);
Route::get('/addFraisHF/{id}', [FraisHFController::class, 'addFraisHF']);
Route::get('/editerFraisHF/{id}', [FraisHFController::class, 'editFraisHF'])->name('editFraisHF');;
Route::post('/validFraisHF', [FraisHFController::class, 'validFraisHF'])->name('validFraisHF');
Route::get('/supprimerFraisHF/{idHF}', [FraisHFController::class, 'removeFraisHF'])->name('suppression');
