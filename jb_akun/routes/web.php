<?php

use App\Http\Controllers\MarketplaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/akun/{gameAccount:slug}', [MarketplaceController::class, 'show'])->name('marketplace.show');
