<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/a-propos', [PageController::class, 'aPropos'])->name('a-propos');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{id}', [PageController::class, 'article'])->name('article');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Pages supplémentaires pour atteindre 13.5 pages
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/mentions-legales', [PageController::class, 'mentionsLegales'])->name('mentions-legales');
Route::get('/politique-confidentialite', [PageController::class, 'politiqueConfidentialite'])->name('politique-confidentialite');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/temoignages', [PageController::class, 'temoignages'])->name('temoignages');
Route::get('/equipe', [PageController::class, 'equipe'])->name('equipe');
Route::get('/carrieres', [PageController::class, 'carrieres'])->name('carrieres');
Route::get('/presse', [PageController::class, 'presse'])->name('presse');