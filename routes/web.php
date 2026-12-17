<?php

use Illuminate\Http\Request; 

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/


Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/create', [ProductController::class, 'create'])->middleware(['auth', 'verified', 'can:create-product'])->name('product.create');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->middleware(['auth', 'verified', 'can:edit-product'])->whereNumber('id')->name('product.edit');
Route::get('/product/search', [ProductController::class, 'index'])->name('product.search');
Route::get('/product/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('product.show');
Route::post('/product', [ProductController::class, 'store'])->middleware(['auth', 'verified', 'can:create-product'])->name('product.store');
Route::put('/product/{id}', [ProductController::class, 'update'])->middleware(['auth', 'verified', 'can:edit-product'])->whereNumber('id')->name('product.update');
Route::delete('/product/{id}',[ProductController::class,'destroy'])->middleware(['auth', 'verified', 'can:delete-product'])->whereNumber('id')->name('product.destroy');


Route::get('/admin', [AdminController::class, 'index'])->middleware(['auth', 'verified', 'can:create-product'])->name('admin.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
