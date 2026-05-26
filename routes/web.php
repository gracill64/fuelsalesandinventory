<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FuelTypeController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\StockReceiptController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\SaleController as StaffSaleController;
use App\Http\Controllers\Staff\InventoryController as StaffInventoryController;
use App\Http\Controllers\Staff\ProfileController;


// ═══════════════════════════════════════════════════
// AUTH ROUTES (Guest Only)
// ═══════════════════════════════════════════════════
Route::middleware(['guest'])->group(function () {
 Route::get('/forgot-password', function () {
 return view('auth.forgot-password');
 })->name('password.request');
 Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
 Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
 Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
 Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
 Route::post('/password/email', function () {
 return response()->json([
 'success' => true,
 'message' => 'If that email exists, a reset link has been sent.'
 ]);
 })->name('password.email');
 Route::get('/', function () {
 return redirect('/login');
 });
});

// ═══════════════════════════════════════════════════
// LOGOUT
// ═══════════════════════════════════════════════════
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// ═══════════════════════════════════════════════════
// ADMIN ROUTES
// ═══════════════════════════════════════════════════
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
 Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

 // Fuel Types
 Route::get('/fuel-types', [FuelTypeController::class, 'index'])->name('fuel-types.index');
 Route::post('/fuel-types', [FuelTypeController::class, 'store'])->name('fuel-types.store');
 Route::put('/fuel-types/{id}', [FuelTypeController::class, 'update'])->name('fuel-types.update');
 Route::delete('/fuel-types/{id}', [FuelTypeController::class, 'destroy'])->name('fuel-types.destroy');

 // Inventory
 Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

 // Stock Receipts
 Route::get('/stock-receipts', [StockReceiptController::class, 'index'])->name('stock-receipts.index');
 Route::post('/stock-receipts', [StockReceiptController::class, 'store'])->name('stock-receipts.store');
 Route::put('/stock-receipts/{id}', [StockReceiptController::class, 'update'])->name('stock-receipts.update');
 Route::delete('/stock-receipts/{id}', [StockReceiptController::class, 'destroy'])->name('stock-receipts.destroy');

 // Sales
 Route::get('/sales', [AdminSaleController::class, 'index'])->name('sales.index');
 Route::delete('/sales/{id}', [AdminSaleController::class, 'destroy'])->name('sales.destroy');



 // User Management
 // To this:
Route::get('/staff', [UserManagementController::class, 'index'])->name('users.index');
Route::post('/staff', [UserManagementController::class, 'store'])->name('users.store');
Route::put('/staff/{id}', [UserManagementController::class, 'update'])->name('users.update');
Route::delete('/staff/{id}', [UserManagementController::class, 'destroy'])->name('users.destroy');

 // Activity Logs
Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
});

// ═══════════════════════════════════════════════════
// STAFF ROUTES
// ═══════════════════════════════════════════════════
Route::middleware(['staff'])->prefix('staff')->name('staff.')->group(function () {
 Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
 Route::get('/point-of-sale', [StaffSaleController::class, 'index'])->name('point-of-sale');
 Route::post('/sales', [StaffSaleController::class, 'store'])->name('sales.store');
 Route::get('/sales-history', [StaffSaleController::class, 'salesHistory'])->name('sales-history');
 Route::get('/inventory', [StaffInventoryController::class, 'index'])->name('inventory.index');
 Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
 Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
 Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Staff Registration
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.submit');