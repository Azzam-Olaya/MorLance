<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/', function () {
    return response()->json(['status' => 'L’API MorLance est opérationnelle']);
});

// 👇 Voici les lignes qui manquent pour que Sanctum protège vos routes 👇
Route::middleware('auth:sanctum')->group(function () {
    
    // Route pour récupérer les infos de l'utilisateur connecté
    Route::get('/user', [AuthController::class, 'fetchUser'])->name('user');

    // Route pour se déconnecter
    Route::post('/logout', [AuthController::class, 'logout']);
    
});
