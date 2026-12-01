<?php

use App\Http\Controllers\EmployeController;
use App\Http\Controllers\EquipeController;
use Illuminate\Support\Facades\Route;

// ROUTES GET

Route::get('/', function () {
    return view('home');
});

Route::get('/listerEmployes', [ EmployeController::class, 'listEmployes']);
Route::get('/ajoutEmploye', [EmployeController::class, 'addEmploye']);
Route::get('/editerEmploye/{id}', [EmployeController::class, 'editEmploye']);

// EQUIPES

Route::get('/listerEquipes', [EquipeController::class, 'listEquipes']);
Route::get('/ajoutEquipe', [EquipeController::class, 'ajoutEquipe']);
Route::get('/editerEquipe/{id}', [EquipeController::class, 'modifEquipe']);

// ROUTES POST

Route::post('/validerEmploye', [ EmployeController::class, 'validerEmploye']);

// EQUIPES

Route::post('validerEquipe', [ EquipeController::class, 'validerEquipe']);
