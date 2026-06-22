<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// Placeholder routes — controllers added in later phases
Route::resource('customers', \App\Http\Controllers\CustomerController::class)
    ->only(['index', 'create', 'store']);

Route::resource('invoices', \App\Http\Controllers\InvoiceController::class)
    ->only(['index', 'create', 'store', 'show']);

Route::get('invoices/{invoice}/pdf', [\App\Http\Controllers\InvoiceController::class, 'pdf'])
    ->name('invoices.pdf');
