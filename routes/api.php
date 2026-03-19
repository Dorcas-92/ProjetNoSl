<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecetteController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\CommentaireController;
use App\Http\Controllers\Api\AuthController; // <--- CETTE LIGNE MANQUAIT

// --- ROUTES PUBLIQUES ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Permet à tout le monde de voir les recettes et catégories sans être connecté
Route::get('/recettes', [RecetteController::class, 'index']);
Route::get('/recettes/{id}', [RecetteController::class, 'show']);
Route::get('/categories', [CategorieController::class, 'index']);
Route::get('/categories/{id}', [CategorieController::class, 'show']);

// --- ROUTES PROTÉGÉES (Connexion requise) ---
Route::group(['middleware' => ['auth:sanctum']], function () {
    // Créer une recette ou un commentaire
    Route::post('/recettes', [RecetteController::class, 'store']);
    Route::post('/commentaires', [CommentaireController::class, 'store']);
    
    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Infos de l'utilisateur connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});