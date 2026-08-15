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
use App\Http\Controllers\NotificationController;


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
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Customer Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Booking Manager')->group(function () {

        Route::resource('customers', CustomerController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Hall Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Administrator')->group(function () {

        Route::resource('halls', HallController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Booking Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Administrator,Booking Manager')->group(function () {

        Route::resource('bookings', BookingController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Event Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Administrator')->group(function () {

        Route::resource('events', EventController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Vendor Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Administrator')->group(function () {

        Route::resource('vendors', VendorController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Payment Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Accountant')->group(function () {

        Route::get(
            '/payments/{payment}/pdf',
            [PaymentController::class, 'pdf']
        )->name('payments.pdf');

        Route::resource('payments', PaymentController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Invoice Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Accountant')->group(function () {

        Route::get(
            '/invoices/{invoice}/pdf',
            [InvoiceController::class, 'pdf']
        )->name('invoices.pdf');

        Route::resource('invoices', InvoiceController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Expense Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Administrator,Accountant')->group(function () {

        Route::resource('expenses', ExpenseController::class);

    });


    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Super Administrator,Administrator,Accountant')->group(function () {

        Route::get(
            '/reports',
            [ReportController::class, 'index']
        )->name('reports.index');

    });


    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    |
    | All authenticated management users can access notifications.
    |
    */

    Route::get(
        '/notifications',
        [NotificationController::class, 'index']
    )->name('notifications.index');

    Route::patch(
        '/notifications/{notification}/read',
        [NotificationController::class, 'markAsRead']
    )->name('notifications.read');

    Route::patch(
        '/notifications/read-all',
        [NotificationController::class, 'markAllAsRead']
    )->name('notifications.read-all');

    Route::delete(
        '/notifications/{notification}',
        [NotificationController::class, 'destroy']
    )->name('notifications.destroy');


    /*
    |--------------------------------------------------------------------------
    | Notification Test
    |--------------------------------------------------------------------------
    |
    | Temporary development route.
    | We will remove this after notification testing is complete.
    |
    */

    Route::get(
        '/notifications/test',
        [NotificationController::class, 'test']
    )->name('notifications.test');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';