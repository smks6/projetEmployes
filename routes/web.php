<?php

use App\Http\Controllers\EmployeController;
use App\Http\Controllers\EquipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/listerEmployes',[EmployeController::class,'listEmployes']);

Route::get('/ajouterEmploye',[EmployeController::class,'addEmployes']);
Route::post('/validerEmploye',[EmployeController::class,'validEmploye']);
Route::get('/employes/{id}', [EmployeController::class, 'show'])->name('employes.show');
Route::get('/editerEmploye/{id}', [EmployeController::class, 'editEmploye']);


Route::get('/listerEquipe', [EquipeController::class, 'listEquip']);
Route::get('/ajouterEquipe', [EquipeController::class, 'addEquip']);
Route::post('/validerEquipe',  [EquipeController::class, 'validEquip']);
Route::get('/editerEquipe/{numEqu}', [EquipeController::class, 'editEquipe']);
