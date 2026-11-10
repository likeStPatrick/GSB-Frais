<?php

use App\Http\Controllers\VisiteurController;

Route::get('/', function () {
    return view('home');
});
Route::get('/connecter', [VisiteurController::class, 'login']);
Route::post('/authentifier',[VisiteurController::class, 'auth']);
Route::get('/deconnecter', function () {
    return view('');
});

?>
