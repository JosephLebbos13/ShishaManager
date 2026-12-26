<?php

use App\Http\Controllers\DailyClosureController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FlavorController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\YearlyReportController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/orders/create', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
    ->name('orders.destroy');

Route::get('/flavors', [FlavorController::class, 'index'])
    ->name('flavors.index');

Route::post('/flavors', [FlavorController::class, 'store'])
    ->name('flavors.store');

Route::delete('/flavors/{flavor}', [FlavorController::class, 'destroy'])
    ->name('flavors.destroy');

Route::get('/pricing', [PricingController::class, 'index'])
    ->name('pricing.index');

Route::post('/pricing', [PricingController::class, 'update'])
    ->name('pricing.update');

Route::get('/orders/history', [OrderHistoryController::class, 'index'])
    ->name('orders.history');

Route::post('/orders/history/clear', [OrderHistoryController::class, 'clear'])
    ->name('orders.history.clear');

Route::get('/pickups', [PickupController::class, 'index'])
    ->name('pickups.index');

Route::get('/pickups/pdf', [PickupController::class, 'downloadPdf'])
    ->name('pickups.pdf');

Route::post('/pickups', [PickupController::class, 'store'])
    ->name('pickups.store');

Route::get('/reports/daily', [DailyReportController::class, 'index'])
    ->name('reports.daily');

Route::post('/reports/daily/income', [DailyReportController::class, 'updateIncome'])
    ->name('reports.daily.income');

Route::get('/expenses', [ExpenseController::class, 'index'])
    ->name('expenses.index');

Route::post('/expenses', [ExpenseController::class, 'store'])
    ->name('expenses.store');

Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
    ->name('expenses.destroy');

Route::get('/reports/monthly', [MonthlyReportController::class, 'index'])
    ->name('reports.monthly');

Route::get('/reports/yearly', [YearlyReportController::class, 'index'])
    ->name('reports.yearly');

Route::post('/daily-closure', [DailyClosureController::class, 'store'])
    ->name('daily-closure.store');

});

require __DIR__.'/auth.php';
