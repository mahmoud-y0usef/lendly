<?php

use App\Http\Controllers\LendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LendController::class, 'index'])->name('items.index');
Route::post('/items', [LendController::class, 'storeItem'])->name('items.store');
Route::get('/items/{item}', [LendController::class, 'show'])->name('items.show');
Route::post('/items/{item}/lend', [LendController::class, 'lend'])->name('items.lend');
Route::post('/items/{item}/return', [LendController::class, 'giveBack'])->name('items.return');
