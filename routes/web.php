
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProductController;

Route::get('/', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/produk/tambah', [ProductController::class, 'create'])
    ->name('products.create');

Route::post('/produk', [ProductController::class, 'store'])
    ->name('products.store');

Route::get('/produk/{product}', [CatalogController::class, 'show'])
    ->name('catalog.show');
