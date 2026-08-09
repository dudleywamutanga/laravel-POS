<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);
    Route::post('products/{product}/stock-in', [ProductController::class, 'stockIn'])->name('products.stockIn');
    Route::post('products/{product}/stock-out', [ProductController::class, 'stockOut'])->name('products.stockOut');
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
});

require __DIR__.'/auth.php';
