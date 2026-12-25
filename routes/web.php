<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Katalog / Startseite (optional mit ?genre=slug Filter)
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

//Einzelansicht eines Releases (Über Slug per Route Model Binding)
Route::get('/releases/{release:slug}', [CatalogController::class, 'show'])->name('catalog.show');
