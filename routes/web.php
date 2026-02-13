<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ClientController;

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', [ProduitController::class, 'index'])
    ->name('products');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/localisation', function () {
    return view('localisation');
})->name('localisation');

/*
|--------------------------------------------------------------------------
| Auth Admin
|--------------------------------------------------------------------------
*/
Route::get('admin/login', [AdminController::class, 'showLogin'])
    ->name('admin.login');

Route::post('admin/login', [AdminController::class, 'login']);

Route::get('admin/logout', [AdminController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('web')->group(function () {

    /* ===== Dashboard ===== */
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    /* ===== Produits ===== */
    Route::get('produits', [ProduitController::class, 'indexAdmin'])
        ->name('admin.produits.index');

    Route::get('produits/create', [ProduitController::class, 'create'])
        ->name('admin.produits.create');

    Route::post('produits', [ProduitController::class, 'store'])
        ->name('admin.produits.store');

    Route::get('produits/{id}/edit', [ProduitController::class, 'edit'])
        ->name('admin.produits.edit');

    Route::put('produits/{id}', [ProduitController::class, 'update'])
        ->name('admin.produits.update');

    Route::delete('produits/{id}', [ProduitController::class, 'destroy'])
        ->name('admin.produits.destroy');

    /* ===== Commandes ===== */
    Route::get('commandes', [CommandeController::class, 'index'])
        ->name('admin.commandes.index');

        Route::get('commandes/create', [CommandeController::class, 'create'])->name('admin.commandes.create');
    Route::post('commandes', [CommandeController::class, 'store'])->name('admin.commandes.store');

    Route::get('commandes/{id}', [CommandeController::class, 'show'])
        ->name('admin.commandes.show');

    Route::get('commandes/{id}/facture', [CommandeController::class, 'facture'])
        ->name('admin.commandes.facture');

    /* ===== Clients (Autocomplete AJAX) ===== */
    Route::get('clients/search', [ClientController::class, 'search'])
        ->name('admin.clients.search');
});