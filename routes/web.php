<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntrepriseAuthController;
use App\Http\Controllers\EtudiantAuthController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\EtudiantController;

//Toutes les pages
Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/carte', [PageController::class, 'carte'])->name('carte');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');

//Authentification étudiant et entreprise
Route::get('/connexion', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

//Inscription entreprise
Route::get('/entreprise/inscription', [EntrepriseAuthController::class, 'showRegisterForm'])->name('entreprise.inscription');
Route::post('/entreprise/inscription', [EntrepriseAuthController::class, 'register'])->name('entreprise.register');

//Inscription étudiant
Route::get('/etudiant/inscription', [EtudiantAuthController::class, 'showRegisterForm'])->name('etudiant.inscription');
Route::post('/etudiant/inscription', [EtudiantAuthController::class, 'register'])->name('etudiant.register');

//Espace étudiant
Route::prefix('entreprise')->group(function () {
    Route::get('/dashboard', [EntrepriseController::class, 'dashboard'])->name('entreprise.dashboard');
    Route::get('/carte', [EntrepriseController::class, 'showCarteForm'])->name('entreprise.carte');
    Route::post('/carte', [EntrepriseController::class, 'storePoint'])->name('entreprise.carte.store');
    Route::delete('/carte/{idPoint}', [EntrepriseController::class, 'destroyPoint'])->name('entreprise.carte.destroy');
    Route::get('/candidatures', [EntrepriseController::class, 'listCandidatures'])->name('entreprise.candidatures');
    Route::get('/candidatures/{idCandidature}/cv', [EntrepriseController::class, 'voirCv'])->name('entreprise.candidatures.cv');
});

//Espace étudiant
Route::get('/etudiant/dashboard', function () {
    return view('etudiant.dashboard');
})->name('etudiant.dashboard');

Route::get('/etudiant/postuler/{idEntreprise}', [EtudiantController::class, 'showPostulerForm'])->name('etudiant.postuler.form');
Route::post('/etudiant/postuler/{idEntreprise}', [EtudiantController::class, 'storeCandidature'])->name('etudiant.postuler.store');