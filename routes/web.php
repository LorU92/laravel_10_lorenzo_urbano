<?php

use App\Http\Controllers\aboutusController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homepageController;
use App\Http\Controllers\newsController;
use App\Http\Controllers\contactController;
use App\Http\Controllers\articleController;

// ROTTE NOMINALI
Route::get('/', [homepageController::class, 'homepage'])->name('homepage');
Route::get('/aboutus', [aboutusController::class, 'aboutus'])->name('aboutus');
Route::get('/contattaci', [contactController::class, 'contattaci'])->name('contattaci');
Route::get('/create.articles', [articleController::class, 'createArticles'])->name('create.articles')->Middleware('auth');
Route::get('/articles', [articleController::class, 'articlespage'])->name('articles');

// ROTTA THANK YOU CONTATTI
Route::get('/thank-you', [contactController::class, 'thankYou'])->name('thankyou.page');
// ROTTA DI RICHIESTA UTENTE POST
Route::post('/contattaci', [contactController::class, 'submit'])->name('contact.submit');
// ROTTA DI RICHIESTA ARTICOLO POST
Route::post('/articles', [articleController::class, 'submitArticle'])->name('article.submit')->Middleware('auth');

// ROTTE PARAMETRICHE
Route::get('/aboutus/{_idPersona}', [aboutusController::class, 'chisiamoPersone'])->name('chisiamoPersona');
Route::get('/{_idEventi}', [homepageController::class, 'eventiCompleti'])->name('eventiDettaglio');



