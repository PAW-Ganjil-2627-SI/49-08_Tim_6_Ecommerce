<?php

use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PelangganController::class, 'index']);
Route::resource('pelanggan', PelangganController::class);

Route::get('/api/customers', [PelangganController::class, 'apiCustomers']);