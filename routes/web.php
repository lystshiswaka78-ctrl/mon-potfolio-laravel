<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;

// 1. LA PAGE D'ACCUEIL (Ton Portfolio)
// On utilise la fonction 'portfolio' de ton contrôleur et on la nomme 'maison'
Route::get('/', [ProjectController::class, 'portfolio'])->name('maison');

// 2. L'ADMINISTRATION DES PROJETS
// Cette ligne crée TOUTES les routes (index, create, store, edit, update, destroy) d'un coup
Route::resource('projects', ProjectController::class);

// 3. LA GESTION DES CONTACTS
Route::post('/contact/envoyer', [ContactController::class, 'store'])->name('contact.store');
Route::get('/admin/messages', [ContactController::class, 'index'])->name('contact.index');
Route::delete('/admin/messages/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');