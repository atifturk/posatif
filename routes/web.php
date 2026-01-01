<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentAccountController;
use App\Http\Controllers\ReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('products', ProductController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('customers', CustomerController::class);
Route::resource('categories', \App\Http\Controllers\CategoryController::class);
Route::resource('sales', SaleController::class);
Route::resource('payment-accounts', PaymentAccountController::class);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/{slug}', [ReportController::class, 'show'])->name('reports.show');
Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
Route::get('/pos', [SaleController::class, 'index'])->name('pos.index');

// Expenses
use App\Http\Controllers\ExpenseController;
Route::resource('expenses', ExpenseController::class);
Route::post('/pos/sale', [SaleController::class, 'store'])->name('pos.store');
Route::get('/pos/add-sale', [SaleController::class, 'create'])->name('pos.add-sale');
// Isi tarah baqi routes bhi add karein...