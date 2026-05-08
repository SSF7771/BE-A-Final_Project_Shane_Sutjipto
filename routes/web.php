<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
Route::get('/items', [AdminController::class, 'index'])->name('items.index');
    Route::post('/cart/add', [InvoiceController::class, 'addToCart'])->name('cart.add');
    Route::get('/invoice', [InvoiceController::class, 'show'])->name('invoice.show');
    Route::post('/invoice/checkout', [InvoiceController::class, 'checkout'])->name('invoice.checkout');
});

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'adminIndex'])->name('admin.index');

    Route::get('/items/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/items', [AdminController::class, 'store'])->name('admin.store');

    Route::get('/items/{item}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/items/{item}', [AdminController::class, 'update'])->name('admin.update');

    Route::delete('/items/{item}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

// require __DIR__.'/auth.php';
