<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the reports dashboard.
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | Date Range Filter
        |--------------------------------------------------------------------------
        */

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');


        /*
        |--------------------------------------------------------------------------
        | Financial Summary
        |--------------------------------------------------------------------------
        */

        $revenueQuery = Payment::where('status', 'completed');

        if ($fromDate) {
            $revenueQuery->whereDate('payment_date', '>=', $fromDate);
        }

        if ($toDate) {
            $revenueQuery->whereDate('payment_date', '<=', $toDate);
        }

        $totalRevenue = $revenueQuery->sum('amount');


        $expenseQuery = Expense::query();

        if ($fromDate) {
            $expenseQuery->whereDate('expense_date', '>=', $fromDate);
        }

        if ($toDate) {
            $expenseQuery->whereDate('expense_date', '<=', $toDate);
        }

        $totalExpenses = $expenseQuery->sum('amount');


        $netRevenue = $totalRevenue - $totalExpenses;


        /*
        |--------------------------------------------------------------------------
        | Outstanding Payments
        |--------------------------------------------------------------------------
        |
        | Outstanding invoice balances are current balances, so they are
        | not restricted by payment/expense date.
        |
        */

        $outstandingPayments = Invoice::sum('balance_due');


        /*
        |--------------------------------------------------------------------------
        | Booking Summary
        |--------------------------------------------------------------------------
        */

        $bookingQuery = Booking::query();

        if ($fromDate) {
            $bookingQuery->whereDate('start_date', '>=', $fromDate);
        }

        if ($toDate) {
            $bookingQuery->whereDate('start_date', '<=', $toDate);
        }

        $totalBookings = $bookingQuery->count();


        $confirmedBookings = (clone $bookingQuery)
            ->where('status', 'confirmed')
            ->count();


        $pendingBookings = (clone $bookingQuery)
            ->where('status', 'pending')
            ->count();


        $upcomingBookingsQuery = Booking::whereDate(
            'start_date',
            '>=',
            now()->toDateString()
        )
            ->whereIn('status', ['pending', 'confirmed']);


        if ($fromDate) {
            $upcomingBookingsQuery->whereDate('start_date', '>=', $fromDate);
        }

        if ($toDate) {
            $upcomingBookingsQuery->whereDate('start_date', '<=', $toDate);
        }

        $upcomingBookings = $upcomingBookingsQuery->count();


        /*
        |--------------------------------------------------------------------------
        | Event Type Analysis
        |--------------------------------------------------------------------------
        */

        $eventTypeQuery = Booking::query();

        if ($fromDate) {
            $eventTypeQuery->whereDate('start_date', '>=', $fromDate);
        }

        if ($toDate) {
            $eventTypeQuery->whereDate('start_date', '<=', $toDate);
        }

        $bookingsByEventType = $eventTypeQuery
            ->selectRaw(
                "COALESCE(event_type, 'Other') as event_type, COUNT(*) as total"
            )
            ->groupBy('event_type')
            ->orderByDesc('total')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Expense Category Analysis
        |--------------------------------------------------------------------------
        */

        $expenseCategoryQuery = Expense::query();

        if ($fromDate) {
            $expenseCategoryQuery->whereDate(
                'expense_date',
                '>=',
                $fromDate
            );
        }

        if ($toDate) {
            $expenseCategoryQuery->whereDate(
                'expense_date',
                '<=',
                $toDate
            );
        }

        $expensesByCategory = $expenseCategoryQuery
            ->selectRaw(
                "COALESCE(category, 'Other') as category, SUM(amount) as total"
            )
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Hall Performance
        |--------------------------------------------------------------------------
        */

        $hallQuery = Booking::with('hall');

        if ($fromDate) {
            $hallQuery->whereDate('start_date', '>=', $fromDate);
        }

        if ($toDate) {
            $hallQuery->whereDate('start_date', '<=', $toDate);
        }

        $bookingsByHall = $hallQuery
            ->selectRaw('hall_id, COUNT(*) as total')
            ->whereNotNull('hall_id')
            ->groupBy('hall_id')
            ->orderByDesc('total')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Monthly Revenue
        |--------------------------------------------------------------------------
        */

        $monthlyRevenueQuery = Payment::where(
            'status',
            'completed'
        );

        if ($fromDate) {
            $monthlyRevenueQuery->whereDate(
                'payment_date',
                '>=',
                $fromDate
            );
        }

        if ($toDate) {
            $monthlyRevenueQuery->whereDate(
                'payment_date',
                '<=',
                $toDate
            );
        }

        $monthlyRevenue = $monthlyRevenueQuery
            ->selectRaw(
                "DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount) as total"
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Monthly Expenses
        |--------------------------------------------------------------------------
        */

        $monthlyExpensesQuery = Expense::query();

        if ($fromDate) {
            $monthlyExpensesQuery->whereDate(
                'expense_date',
                '>=',
                $fromDate
            );
        }

        if ($toDate) {
            $monthlyExpensesQuery->whereDate(
                'expense_date',
                '<=',
                $toDate
            );
        }

        $monthlyExpenses = $monthlyExpensesQuery
            ->selectRaw(
                "DATE_FORMAT(expense_date, '%Y-%m') as month, SUM(amount) as total"
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Recent Payments
        |--------------------------------------------------------------------------
        */

        $recentPaymentsQuery = Payment::with([
            'customer',
            'booking'
        ])
            ->where('status', 'completed');

        if ($fromDate) {
            $recentPaymentsQuery->whereDate(
                'payment_date',
                '>=',
                $fromDate
            );
        }

        if ($toDate) {
            $recentPaymentsQuery->whereDate(
                'payment_date',
                '<=',
                $toDate
            );
        }

        $recentPayments = $recentPaymentsQuery
            ->latest('payment_date')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Recent Expenses
        |--------------------------------------------------------------------------
        */

        $recentExpensesQuery = Expense::with([
            'vendor',
            'booking'
        ]);

        if ($fromDate) {
            $recentExpensesQuery->whereDate(
                'expense_date',
                '>=',
                $fromDate
            );
        }

        if ($toDate) {
            $recentExpensesQuery->whereDate(
                'expense_date',
                '<=',
                $toDate
            );
        }

        $recentExpenses = $recentExpensesQuery
            ->latest('expense_date')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Return Report View
        |--------------------------------------------------------------------------
        */

        return view('reports.index', compact(
            'fromDate',
            'toDate',

            'totalRevenue',
            'totalExpenses',
            'netRevenue',
            'outstandingPayments',

            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'upcomingBookings',

            'bookingsByEventType',
            'expensesByCategory',
            'bookingsByHall',

            'monthlyRevenue',
            'monthlyExpenses',

            'recentPayments',
            'recentExpenses'
        ));
    }
}