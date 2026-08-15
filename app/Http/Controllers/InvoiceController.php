<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Booking;
use App\Models\Invoice;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvoiceController extends Controller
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
     * Display a listing of invoices.
     */
    public function index(): View
    {
        $invoices = Invoice::with([
            'booking',
            'customer',
        ])
            ->withExists([
                'payments as has_completed_payment' => function ($query) {
                    $query->where('status', 'completed');
                }
            ])
            ->latest()
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }


    /**
     * Show the form for creating a new invoice.
     */
    public function create(): View
    {
        /*
         * Customer is derived from the selected booking.
         */
        $bookings = Booking::with('customer')
            ->latest()
            ->get();

        return view(
            'invoices.create',
            compact('bookings')
        );
    }


    /**
     * Store a newly created invoice.
     */
    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        /*
         * Get the selected booking together with its customer.
         */
        $booking = Booking::with('customer')
            ->findOrFail($data['booking_id']);

        /*
         * The booking is the source of truth for the customer.
         */
        $data['customer_id'] = $booking->customer_id;

        /*
         * Generate invoice code.
         */
        $data['invoice_code'] = $this->generateInvoiceCode();

        /*
         * Default monetary values.
         */
        $data['tax_amount'] = $data['tax_amount'] ?? 0;
        $data['discount_amount'] = $data['discount_amount'] ?? 0;
        $data['amount_paid'] = $data['amount_paid'] ?? 0;

        /*
         * Calculate total amount on the server.
         *
         * Total = Subtotal + Tax - Discount
         */
        $data['total_amount'] =
            (float) $data['subtotal']
            + (float) $data['tax_amount']
            - (float) $data['discount_amount'];

        $data['total_amount'] = max(
            0,
            $data['total_amount']
        );

        /*
         * Calculate balance due.
         */
        $data['balance_due'] = max(
            0,
            $data['total_amount']
            - (float) $data['amount_paid']
        );

        /*
         * Automatically determine invoice status.
         *
         * Cancelled remains cancelled.
         */
        if ($data['status'] !== 'cancelled') {

            if ($data['balance_due'] <= 0) {

                $data['status'] = 'paid';

            } elseif ((float) $data['amount_paid'] > 0) {

                $data['status'] = 'partially_paid';
            }
        }

        /*
         * Create invoice.
         */
        $invoice = Invoice::create($data);

        /*
         * Create notification.
         */
        $this->notificationService->sendToCurrentUser(
            'invoice_created',
            'Invoice Created',
            "Invoice {$invoice->invoice_code} has been created successfully.",
            [
                'invoice_id' => $invoice->id,
                'invoice_code' => $invoice->invoice_code,
                'booking_id' => $invoice->booking_id,
                'customer_id' => $invoice->customer_id,
                'total_amount' => $invoice->total_amount,
                'balance_due' => $invoice->balance_due,
                'status' => $invoice->status,
            ]
        );

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice created successfully.');
    }


    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load([
            'booking',
            'customer',
        ]);

        /*
         * Check whether this invoice has any completed payment.
         */
        $invoice->loadExists([
            'payments as has_completed_payment' => function ($query) {
                $query->where('status', 'completed');
            }
        ]);

        return view(
            'invoices.show',
            compact('invoice')
        );
    }


    /**
     * Generate and download the invoice PDF.
     */
    public function pdf(Invoice $invoice): Response
    {
        /*
         * Load all information required by the PDF.
         */
        $invoice->load([
            'booking',
            'customer',
        ]);

        /*
         * Generate the PDF from the invoice PDF Blade view.
         */
        $pdf = Pdf::loadView(
            'invoices.pdf',
            compact('invoice')
        );

        /*
         * Use A4 portrait format.
         */
        $pdf->setPaper('a4', 'portrait');

        /*
         * Download the generated PDF.
         */
        return $pdf->download(
            $invoice->invoice_code . '.pdf'
        );
    }


    /**
     * Show the form for editing the specified invoice.
     */
    public function edit(Invoice $invoice): View
    {
        /*
         * Load bookings together with their customers.
         */
        $bookings = Booking::with('customer')
            ->latest()
            ->get();

        return view(
            'invoices.edit',
            compact('invoice', 'bookings')
        );
    }


    /**
     * Update the specified invoice.
     */
    public function update(
        UpdateInvoiceRequest $request,
        Invoice $invoice
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Get the selected booking together with its customer.
         */
        $booking = Booking::with('customer')
            ->findOrFail($data['booking_id']);

        /*
         * Always derive customer from booking.
         */
        $data['customer_id'] = $booking->customer_id;

        /*
         * Default monetary values.
         */
        $data['tax_amount'] = $data['tax_amount'] ?? 0;
        $data['discount_amount'] = $data['discount_amount'] ?? 0;
        $data['amount_paid'] = $data['amount_paid'] ?? 0;

        /*
         * Recalculate total amount on the server.
         */
        $data['total_amount'] =
            (float) $data['subtotal']
            + (float) $data['tax_amount']
            - (float) $data['discount_amount'];

        $data['total_amount'] = max(
            0,
            $data['total_amount']
        );

        /*
         * Recalculate balance due.
         */
        $data['balance_due'] = max(
            0,
            $data['total_amount']
            - (float) $data['amount_paid']
        );

        /*
         * Automatically determine status unless
         * the invoice is cancelled.
         */
        if ($data['status'] !== 'cancelled') {

            if ($data['balance_due'] <= 0) {

                $data['status'] = 'paid';

            } elseif ((float) $data['amount_paid'] > 0) {

                $data['status'] = 'partially_paid';
            }
        }

        /*
         * Update invoice.
         */
        $invoice->update($data);

        /*
         * Create notification.
         */
        $this->notificationService->sendToCurrentUser(
            'invoice_updated',
            'Invoice Updated',
            "Invoice {$invoice->invoice_code} has been updated successfully.",
            [
                'invoice_id' => $invoice->id,
                'invoice_code' => $invoice->invoice_code,
                'booking_id' => $invoice->booking_id,
                'customer_id' => $invoice->customer_id,
                'total_amount' => $invoice->total_amount,
                'balance_due' => $invoice->balance_due,
                'status' => $invoice->status,
            ]
        );

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }


    /**
     * Remove the specified invoice.
     */
    public function destroy(Invoice $invoice): RedirectResponse
    {
        /*
         * Prevent deletion if any completed payment exists.
         */
        $hasCompletedPayment = $invoice->payments()
            ->where('status', 'completed')
            ->exists();

        if ($hasCompletedPayment) {

            return redirect()
                ->route('invoices.index')
                ->with(
                    'error',
                    'This invoice cannot be deleted because payments have already been recorded against it.'
                );
        }

        /*
         * Store information before deletion.
         */
        $invoiceId = $invoice->id;
        $invoiceCode = $invoice->invoice_code;
        $bookingId = $invoice->booking_id;
        $customerId = $invoice->customer_id;
        $totalAmount = $invoice->total_amount;

        /*
         * No completed payments exist, so deletion is allowed.
         */
        $invoice->delete();

        /*
         * Create notification.
         */
        $this->notificationService->sendToCurrentUser(
            'invoice_deleted',
            'Invoice Deleted',
            "Invoice {$invoiceCode} has been deleted successfully.",
            [
                'invoice_id' => $invoiceId,
                'invoice_code' => $invoiceCode,
                'booking_id' => $bookingId,
                'customer_id' => $customerId,
                'total_amount' => $totalAmount,
            ]
        );

        return redirect()
            ->route('invoices.index')
            ->with(
                'success',
                'Invoice deleted successfully.'
            );
    }


    /**
     * Generate the next invoice code.
     */
    private function generateInvoiceCode(): string
    {
        $lastInvoice = Invoice::latest('id')->first();

        $nextNumber = $lastInvoice
            ? $lastInvoice->id + 1
            : 1;

        return 'INV-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}