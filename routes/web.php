<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ProductController as StaffProductController;
use App\Http\Controllers\Staff\TransactionController as StaffTransactionController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {
    // Dashboard redirect based on role
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('staff.dashboard');
    })->name('dashboard');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Products Management
        Route::resource('products', AdminProductController::class);

        // Users Management
        Route::resource('users', AdminUserController::class);

        // Transactions Management
        Route::resource('transactions', AdminTransactionController::class)
            ->except(['create', 'store', 'edit', 'update']);

        Route::get('transactions/{transaction}/print', [AdminTransactionController::class, 'printReceipt'])
            ->name('transactions.print');
    });

    // Staff Routes
    Route::middleware(['role:staff'])->prefix('staff')->name('staff.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])
            ->name('dashboard');

        // Products (read-only)
        Route::get('/products', [StaffProductController::class, 'index'])
            ->name('products.index');

        // Transactions routes
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [StaffTransactionController::class, 'index'])->name('index');
            Route::get('create', [StaffTransactionController::class, 'create'])->name('create');
            Route::get('export', [StaffTransactionController::class, 'export'])->name('export');
            Route::get('search', [StaffTransactionController::class, 'search'])->name('search');
            Route::post('cart/add', [StaffTransactionController::class, 'addToCart'])->name('cart.add');
            Route::delete('cart/remove', [StaffTransactionController::class, 'removeFromCart'])->name('cart.remove');
            Route::post('checkout', [StaffTransactionController::class, 'store'])->name('store');
            Route::post('store', [StaffTransactionController::class, 'store'])->name('store');
            Route::get('member/check', [StaffTransactionController::class, 'checkMember'])->name('member.check');
            Route::post('member/store', [StaffTransactionController::class, 'storeMember'])->name('member.store');
            Route::get('{transaction}', [StaffTransactionController::class, 'show'])->name('show');
            Route::get('/{transaction}/print', [StaffTransactionController::class, 'printReceipt'])
                ->name('print');
        });
    });
});

// Authentication Routes
require __DIR__.'/auth.php';
