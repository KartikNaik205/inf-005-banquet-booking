<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the application dashboard.
     */
    public function index(): View
    {
        /*
         * =========================================================
         * BASIC STATISTICS
         * =========================================================
         */

        $totalBookings = Booking::count();

        $totalCustomers = Customer::count();


        /*
         * Upcoming bookings are determined automatically
         * from the booking start date.
         *
         * Today and future bookings are considered upcoming.
         */

        $upcomingBookings = Booking::whereDate(
            'start_date',
            '>=',
            now()->toDateString()
        )->count();


        /*
         * For the dashboard, upcoming events are based on
         * actual banquet bookings rather than requiring a
         * separate manual dashboard selection.
         */

        $upcomingEvents = Booking::whereDate(
            'start_date',
            '>=',
            now()->toDateString()
        )
            ->whereNotIn('status', [
                'cancelled',
                'rejected',
            ])
            ->count();


        /*
         * =========================================================
         * FINANCIAL STATISTICS
         * =========================================================
         */

        /*
         * Revenue is based on completed payments.
         */

        $totalRevenue = Payment::where(
            'status',
            'completed'
        )->sum('amount');


        /*
         * Pending payments are calculated from outstanding
         * invoice balances.
         */

        $pendingPayments = Invoice::whereIn('status', [
            'pending',
            'partially_paid',
            'overdue',
        ])->sum('balance_due');


        /*
         * Cancelled expenses should not affect financial
         * calculations.
         */

        $totalExpenses = Expense::where(
            'status',
            '!=',
            'cancelled'
        )->sum('amount');


        /*
         * Net revenue.
         */

        $netRevenue = $totalRevenue - $totalExpenses;


        /*
         * =========================================================
         * RECENT BOOKINGS
         * =========================================================
         */

        $recentBookings = Booking::with([
            'customer',
            'hall',
        ])
            ->latest()
            ->take(5)
            ->get();


        /*
         * =========================================================
         * UPCOMING EVENTS
         * =========================================================
         *
         * The booking table is the operational source for
         * banquet events.
         *
         * No manual "show on dashboard" selection is required.
         *
         * The system automatically finds the next five
         * non-cancelled bookings based on start_date.
         */

        $upcomingEventList = Booking::with([
            'customer',
            'hall',
        ])
            ->whereDate(
                'start_date',
                '>=',
                now()->toDateString()
            )
            ->whereNotIn('status', [
                'cancelled',
                'rejected',
            ])
            ->orderBy('start_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();


        /*
         * =========================================================
         * RECENT PAYMENTS
         * =========================================================
         */

        $recentPayments = Payment::with([
            'customer',
            'booking',
            'invoice',
        ])
            ->latest('payment_date')
            ->take(5)
            ->get();


        /*
         * =========================================================
         * RETURN DASHBOARD
         * =========================================================
         */

        return view('dashboard', compact(
            'totalBookings',
            'totalCustomers',
            'upcomingBookings',
            'upcomingEvents',
            'totalRevenue',
            'pendingPayments',
            'totalExpenses',
            'netRevenue',
            'recentBookings',
            'upcomingEventList',
            'recentPayments'
        ));
    }
}