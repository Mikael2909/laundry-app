<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('lang/{locale}', function (string $locale) {
    if (!in_array($locale, ['id', 'en'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);
    return redirect()->back();
})->name('lang.switch');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('permission:order.create')->group(function () {
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    });

    Route::middleware('permission:order.view')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    });

    Route::middleware('permission:order.update-weight')->group(function () {
        Route::put('/orders/{order}/weight', [OrderController::class, 'updateWeight'])->name('orders.update-weight');
    });

    Route::middleware('permission:order.update-status')->group(function () {
        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    });

    Route::middleware('permission:order.print-receipt')->group(function () {
        Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
        Route::get('/orders/{order}/print-58', [OrderController::class, 'print58'])->name('orders.print-58');
    });

    Route::middleware('permission:customer.create')->group(function () {
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    });

    Route::middleware('permission:customer.view')->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    });

    Route::middleware('permission:customer.edit')->group(function () {
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    });

    Route::middleware('permission:customer.manage-member')->group(function () {
        Route::post('/customers/{customer}/toggle-member', [CustomerController::class, 'toggleMember'])->name('customers.toggle-member');
    });

    Route::get('/customers/search/json', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('/customers/search-by-phone', [CustomerController::class, 'searchByPhone'])->name('customers.search-by-phone');

    Route::middleware('permission:inventory.view')->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{inventoryItem}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{inventoryItem}', [InventoryController::class, 'update'])->name('inventory.update');
    });

    Route::middleware('permission:inventory.stock-in')->group(function () {
        Route::post('/inventory/stock-in', [InventoryController::class, 'stockIn'])->name('inventory.stock-in');
    });

    Route::middleware('permission:inventory.stock-out')->group(function () {
        Route::post('/inventory/stock-out', [InventoryController::class, 'stockOut'])->name('inventory.stock-out');
    });

    Route::middleware('permission:settings.manage-users')->group(function () {
        Route::get('/settings/users', [SettingsController::class, 'usersIndex'])->name('settings.users.index');
        Route::get('/settings/users/create', [SettingsController::class, 'usersCreate'])->name('settings.users.create');
        Route::post('/settings/users', [SettingsController::class, 'usersStore'])->name('settings.users.store');
        Route::get('/settings/users/{user}/edit', [SettingsController::class, 'usersEdit'])->name('settings.users.edit');
        Route::put('/settings/users/{user}', [SettingsController::class, 'usersUpdate'])->name('settings.users.update');
        Route::delete('/settings/users/{user}', [SettingsController::class, 'usersDestroy'])->name('settings.users.destroy');
    });

    Route::middleware('permission:settings.manage-roles')->group(function () {
        Route::get('/settings/roles', [SettingsController::class, 'rolesIndex'])->name('settings.roles.index');
        Route::put('/settings/roles/{role}', [SettingsController::class, 'rolesUpdate'])->name('settings.roles.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
