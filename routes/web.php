<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;

// Page de bienvenue (page d'accueil)
Route::get('/', [TestController::class,'showWelcome'])->name('welcome');
Route::get('/w', [TestController::class,'showWelcome']);
Route::get('/signup', [TestController::class,'showWelcome']); // Signup affiche aussi la page de bienvenue

// Routes Login (accessible avant l'interface)
Route::get('/login', [LoginController::class,'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class,'login'])->name('login.submit');
Route::post('/logout', [LoginController::class,'logout'])->name('logout');

// Routes Signup (accessible avant l'interface)
Route::get('/signup/create', [SignupController::class,'create'])->name('signup.create'); // Page complète d'inscription
Route::post('/signup', [SignupController::class,'store'])->name('signup.store');

// Routes Dashboard (Administrateur) - Redirigé vers utilisateurs
Route::get('/dashboard', function () {
    return redirect()->route('admin.utilisateurs');
})->name('dashboard.index');

// Routes Administration (Accès réservé aux administrateurs)
Route::prefix('admin')->group(function () {
    // Gestion des utilisateurs/professeurs
    Route::get('/utilisateurs', [AdminController::class, 'utilisateurs'])->name('admin.utilisateurs');
    Route::get('/utilisateurs/create', [AdminController::class, 'createUtilisateur'])->name('admin.utilisateurs.create');
    Route::post('/utilisateurs', [AdminController::class, 'storeUtilisateur'])->name('admin.utilisateurs.store');
    Route::get('/utilisateurs/{id}/edit', [AdminController::class, 'editUtilisateur'])->name('admin.utilisateurs.edit');
    Route::put('/utilisateurs/{id}', [AdminController::class, 'updateUtilisateur'])->name('admin.utilisateurs.update');
    Route::delete('/utilisateurs/{id}', [AdminController::class, 'destroyUtilisateur'])->name('admin.utilisateurs.destroy');
    
    // Gestion des équipes
    Route::get('/equipes', [AdminController::class, 'equipes'])->name('admin.equipes');
    Route::get('/equipes/create', [AdminController::class, 'createEquipe'])->name('admin.equipes.create');
    Route::post('/equipes', [AdminController::class, 'storeEquipe'])->name('admin.equipes.store');
    Route::get('/equipes/{id}/edit', [AdminController::class, 'editEquipe'])->name('admin.equipes.edit');
    Route::put('/equipes/{id}', [AdminController::class, 'updateEquipe'])->name('admin.equipes.update');
    Route::delete('/equipes/{id}', [AdminController::class, 'destroyEquipe'])->name('admin.equipes.destroy');
    
    // Statistiques des équipes
    Route::get('/statistiques-equipes', [AdminController::class, 'statistiquesEquipes'])->name('admin.statistiques-equipes');
    
    // Gestion des types de publications
    Route::get('/types-publications', [AdminController::class, 'typesPublications'])->name('admin.types-publications');
    Route::get('/types-publications/create', [AdminController::class, 'createTypePublication'])->name('admin.types-publications.create');
    Route::post('/types-publications', [AdminController::class, 'storeTypePublication'])->name('admin.types-publications.store');
    Route::get('/types-publications/{id}/edit', [AdminController::class, 'editTypePublication'])->name('admin.types-publications.edit');
    Route::put('/types-publications/{id}', [AdminController::class, 'updateTypePublication'])->name('admin.types-publications.update');
    Route::delete('/types-publications/{id}', [AdminController::class, 'destroyTypePublication'])->name('admin.types-publications.destroy');
});







