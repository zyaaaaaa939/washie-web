<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\OrderCreateController as CustomerOrderCreateController;
use App\Http\Controllers\Customer\TrackController as CustomerTrackController;
use App\Http\Controllers\Customer\TransactionController as CustomerTransactionController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::patch(
            '/transaction/{transaction}/status',
            [TransactionController::class, 'updateStatus']
        )->name('transactions.updateStatus');

        Route::patch(
            '/transaction/{transaction}/payment',
            [TransactionController::class, 'updatePayment']
        )->name('transactions.updatePayment');

        Route::get(
            '/transaction/{transaction}/invoice',
            [TransactionController::class, 'invoice']
        )->name('transactions.invoice');

        Route::resource('services', ServicesController::class);

        Route::resource('customers', CustomersController::class);

        Route::resource('transaction', TransactionController::class);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

});

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/home', [CustomerHomeController::class, 'index'])->name('home');
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders');
        Route::get('/orders/create', [CustomerOrderCreateController::class, 'create'])->name('order.create');
        Route::post('/orders/create', [CustomerOrderCreateController::class, 'store'])->name('order.store');
        Route::get('/track', [CustomerTrackController::class, 'index'])->name('track');
        Route::get('/transactions', [CustomerTransactionController::class, 'index'])->name('transactions');
        Route::get('/profile', [CustomerProfileController::class, 'index'])->name('profile');

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';