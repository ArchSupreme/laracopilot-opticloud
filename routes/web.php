<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;

// Main website routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin panel routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/inventory', [AdminController::class, 'inventory'])->name('admin.inventory');
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');
Route::get('/admin/suppliers', [AdminController::class, 'suppliers'])->name('admin.suppliers');
Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/branches', [AdminController::class, 'branches'])->name('admin.branches');
Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
Route::get('/admin/barcode', [AdminController::class, 'barcode'])->name('admin.barcode');
Route::get('/admin/wholesale', [AdminController::class, 'wholesale'])->name('admin.wholesale');
Route::get('/admin/discounts', [AdminController::class, 'discounts'])->name('admin.discounts');
Route::get('/admin/pos', [AdminController::class, 'pos'])->name('admin.pos');