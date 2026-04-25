<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EmployeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/employes', [EmployeController::class,"index"])->name("index");

Route::get('/employes/{id}', [EmployeController::class,"show"])->name("show");

Route::get('/articles/search',[ArticleController::class,"searchForm"])->name('articles.searchForm');

Route::get('/articles/find',[ArticleController::class,"find"])->name('articles.find');

Route::get('/utilisateur/inscrire',[ArticleController::class,"inscrire"])->name('utilisateur.inscription');
Route::post('/utilisateur',[ArticleController::class,"storeInscription"])->name('utilisateur.store');


Route::get('/utilisateur/reserver',[ArticleController::class,"reserver"])->name('utilisateur.reserver');
Route::post('/reservation',[ArticleController::class,"storeReservation"])->name('utilisateur.storeReservation');


Route::resource('articles', ArticleController::class);



