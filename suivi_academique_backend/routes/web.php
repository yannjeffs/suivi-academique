<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EcController;
use App\Http\Controllers\EnseigneController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\NiveauController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\ProgrammationController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\UeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::apiResource('niveaux', NiveauController::class);
Route::apiResource('personnels', PersonnelController::class);
Route::apiResource('filieres', FiliereController::class);
Route::apiResource('ues', UeController::class);
Route::apiResource('ecs', EcController::class);
Route::apiResource('enseignes', EnseigneController::class);
Route::apiResource('programmations', ProgrammationController::class);
Route::apiResource('salles', SalleController::class);
Route::get('salles/pdf/download', [SalleController::class, 'downloadPdf']);
Route::get('salles/pdf/view', [SalleController::class, 'viewPdf']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
