<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Booking;
use App\Models\Expense;
use App\Models\Vendor;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Notification service.
     */
    protected NotificationService $notificationService;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        NotificationService $notificationService
    ) {
        $this->notificationService = $notificationService;
    }


    /**
     * Display a listing of expenses.
     */
    public function index(): View
    {
        $expenses = Expense::with(['booking', 'vendor'])
            ->latest()
            ->paginate(10);

        return view('expenses.index', compact('expenses'));
    }


    /**
     * Show the form for creating a new expense.
     */
    public function create(): View
    {
        $bookings = Booking::latest()->get();
        $vendors = Vendor::orderBy('name')->get();

        return view(
            'expenses.create',
            compact('bookings', 'vendors')
        );
    }


    /**
     * Store a newly created expense.
     */
    public function store(
        StoreExpenseRequest $request
    ): RedirectResponse {
        $expense = Expense::create([
            ...$request->validated(),
            'expense_code' => $this->generateExpenseCode(),
        ]);

        /*
         * Create notification after successful creation.
         */
        $this->notificationService->sendToCurrentUser(
            'expense_created',
            'Expense Created',
            "Expense {$expense->expense_code} has been created successfully.",
            [
                'expense_id' => $expense->id,
                'expense_code' => $expense->expense_code,
                'booking_id' => $expense->booking_id,
                'vendor_id' => $expense->vendor_id,
                'amount' => $expense->amount,
            ]
        );

        return redirect()
            ->route('expenses.show', $expense)
            ->with('success', 'Expense created successfully.');
    }


    /**
     * Display the specified expense.
     */
    public function show(Expense $expense): View
    {
        $expense->load(['booking', 'vendor']);

        return view(
            'expenses.show',
            compact('expense')
        );
    }


    /**
     * Show the form for editing the specified expense.
     */
    public function edit(Expense $expense): View
    {
        $bookings = Booking::latest()->get();
        $vendors = Vendor::orderBy('name')->get();

        return view(
            'expenses.edit',
            compact('expense', 'bookings', 'vendors')
        );
    }


    /**
     * Update the specified expense.
     */
    public function update(
        UpdateExpenseRequest $request,
        Expense $expense
    ): RedirectResponse {
        $expense->update(
            $request->validated()
        );

        /*
         * Create notification after successful update.
         */
        $this->notificationService->sendToCurrentUser(
            'expense_updated',
            'Expense Updated',
            "Expense {$expense->expense_code} has been updated successfully.",
            [
                'expense_id' => $expense->id,
                'expense_code' => $expense->expense_code,
                'booking_id' => $expense->booking_id,
                'vendor_id' => $expense->vendor_id,
                'amount' => $expense->amount,
            ]
        );

        return redirect()
            ->route('expenses.show', $expense)
            ->with('success', 'Expense updated successfully.');
    }


    /**
     * Remove the specified expense.
     */
    public function destroy(
        Expense $expense
    ): RedirectResponse {
        /*
         * Store required information before deletion.
         */
        $expenseId = $expense->id;
        $expenseCode = $expense->expense_code;
        $bookingId = $expense->booking_id;
        $vendorId = $expense->vendor_id;
        $amount = $expense->amount;

        /*
         * Delete expense.
         */
        $expense->delete();

        /*
         * Create notification after successful deletion.
         */
        $this->notificationService->sendToCurrentUser(
            'expense_deleted',
            'Expense Deleted',
            "Expense {$expenseCode} has been deleted successfully.",
            [
                'expense_id' => $expenseId,
                'expense_code' => $expenseCode,
                'booking_id' => $bookingId,
                'vendor_id' => $vendorId,
                'amount' => $amount,
            ]
        );

        return redirect()
            ->route('expenses.index')
            ->with(
                'success',
                'Expense deleted successfully.'
            );
    }


    /**
     * Generate the next expense code.
     */
    private function generateExpenseCode(): string
    {
        $lastExpense = Expense::latest('id')->first();

        $nextNumber = $lastExpense
            ? $lastExpense->id + 1
            : 1;

        return 'EXP-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}