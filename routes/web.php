<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
|
| Dashboard data is now handled by DashboardController.
|
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware([
        'auth',
        'role:Super Administrator,Administrator,Booking Manager,Accountant'
    ])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
     * Profile
     */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
     * Customers
     */
    Route::resource('customers', CustomerController::class);


    /*
     * Halls
     */
    Route::resource('halls', HallController::class);


    /*
     * Bookings
     */
    Route::resource('bookings', BookingController::class);


    /*
     * Events
     */
    Route::resource('events', EventController::class);


    /*
     * Vendors
     */
    Route::resource('vendors', VendorController::class);


    /*
     * Payments
     */
    Route::resource('payments', PaymentController::class);


    /*
     * Invoices
     */
    Route::resource('invoices', InvoiceController::class);


    /*
     * Expenses
     */
    Route::resource('expenses', ExpenseController::class);


    /*
     * Reports
     */
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';