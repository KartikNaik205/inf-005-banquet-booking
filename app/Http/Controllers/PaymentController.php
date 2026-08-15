<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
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
     * Display a listing of payments.
     */
    public function index(): View
    {
        $payments = Payment::with([
            'invoice',
            'booking',
            'customer',
        ])
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }


    /**
     * Show the form for creating a new payment.
     */
    public function create(): View
    {
        $invoices = Invoice::with([
            'booking',
            'customer',
        ])
            ->latest()
            ->get();

        /*
         * Prepare invoice information for the create form.
         * This keeps PHP logic out of the Blade @json() expression.
         */
        $invoiceData = $invoices->mapWithKeys(function ($invoice) {
            return [
                $invoice->id => [
                    'customer' => $invoice->customer?->name ?? 'N/A',

                    'booking' => $invoice->booking?->booking_code
                        ?? ('Booking #' . $invoice->booking_id),

                    'balance' => number_format(
                        (float) $invoice->balance_due,
                        2
                    ),
                ],
            ];
        });

        return view(
            'payments.create',
            compact('invoices', 'invoiceData')
        );
    }


    /**
     * Store a newly created payment.
     */
    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $invoice = Invoice::with([
            'booking',
            'customer',
        ])->findOrFail($data['invoice_id']);

        /*
         * Booking and customer are derived from the selected invoice.
         * This prevents mismatched payment records.
         */
        $data['booking_id'] = $invoice->booking_id;
        $data['customer_id'] = $invoice->customer_id;

        $data['payment_code'] = $this->generatePaymentCode();

        $payment = Payment::create($data);

        $this->syncInvoiceTotals($invoice);

        /*
         * Create payment notification.
         */
        if ($payment->payment_type === 'refund') {

            $this->notificationService->sendToCurrentUser(
                'payment_refunded',
                'Payment Refunded',
                "Refund payment {$payment->payment_code} has been recorded successfully.",
                [
                    'payment_id' => $payment->id,
                    'payment_code' => $payment->payment_code,
                    'invoice_id' => $payment->invoice_id,
                    'booking_id' => $payment->booking_id,
                    'amount' => $payment->amount,
                ]
            );

        } else {

            $this->notificationService->sendToCurrentUser(
                'payment_received',
                'Payment Received',
                "Payment {$payment->payment_code} has been recorded successfully.",
                [
                    'payment_id' => $payment->id,
                    'payment_code' => $payment->payment_code,
                    'invoice_id' => $payment->invoice_id,
                    'booking_id' => $payment->booking_id,
                    'amount' => $payment->amount,
                ]
            );
        }

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Payment created successfully.');
    }


    /**
     * Display the specified payment.
     */
    public function show(Payment $payment): View
    {
        $payment->load([
            'invoice',
            'booking',
            'customer',
        ]);

        return view('payments.show', compact('payment'));
    }


    /**
     * Generate and download the payment PDF.
     */
    public function pdf(Payment $payment): Response
    {
        $payment->load([
            'invoice',
            'booking',
            'customer',
        ]);

        $pdf = Pdf::loadView(
            'payments.pdf',
            compact('payment')
        );

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'Payment-' . $payment->payment_code . '.pdf'
        );
    }


    /**
     * Show the form for editing the specified payment.
     */
    public function edit(Payment $payment): View
    {
        $payment->load([
            'invoice',
            'booking',
            'customer',
        ]);

        $invoices = Invoice::with([
            'booking',
            'customer',
        ])
            ->latest()
            ->get();

        return view(
            'payments.edit',
            compact('payment', 'invoices')
        );
    }


    /**
     * Update the specified payment.
     */
    public function update(
        UpdatePaymentRequest $request,
        Payment $payment
    ): RedirectResponse {
        $oldInvoice = $payment->invoice;

        $data = $request->validated();

        $invoice = Invoice::with([
            'booking',
            'customer',
        ])->findOrFail($data['invoice_id']);

        /*
         * Booking and customer always follow the selected invoice.
         */
        $data['booking_id'] = $invoice->booking_id;
        $data['customer_id'] = $invoice->customer_id;

        $payment->update($data);

        /*
         * If the payment was moved from one invoice to another,
         * recalculate both invoices.
         */
        if ($oldInvoice && $oldInvoice->id !== $invoice->id) {
            $this->syncInvoiceTotals($oldInvoice);
        }

        $this->syncInvoiceTotals($invoice);

        /*
         * Create update notification.
         */
        if ($payment->payment_type === 'refund') {

            $this->notificationService->sendToCurrentUser(
                'payment_refund_updated',
                'Refund Updated',
                "Refund payment {$payment->payment_code} has been updated successfully.",
                [
                    'payment_id' => $payment->id,
                    'payment_code' => $payment->payment_code,
                    'invoice_id' => $payment->invoice_id,
                    'booking_id' => $payment->booking_id,
                    'amount' => $payment->amount,
                ]
            );

        } else {

            $this->notificationService->sendToCurrentUser(
                'payment_updated',
                'Payment Updated',
                "Payment {$payment->payment_code} has been updated successfully.",
                [
                    'payment_id' => $payment->id,
                    'payment_code' => $payment->payment_code,
                    'invoice_id' => $payment->invoice_id,
                    'booking_id' => $payment->booking_id,
                    'amount' => $payment->amount,
                ]
            );
        }

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Payment updated successfully.');
    }


    /**
     * Remove the specified payment.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        $invoice = $payment->invoice;

        /*
         * Store payment information before deletion.
         */
        $paymentCode = $payment->payment_code;
        $paymentId = $payment->id;
        $paymentType = $payment->payment_type;
        $amount = $payment->amount;
        $invoiceId = $payment->invoice_id;
        $bookingId = $payment->booking_id;

        $payment->delete();

        if ($invoice) {
            $this->syncInvoiceTotals($invoice);
        }

        /*
         * Create deletion notification.
         */
        $this->notificationService->sendToCurrentUser(
            'payment_deleted',
            'Payment Deleted',
            $paymentType === 'refund'
                ? "Refund payment {$paymentCode} has been deleted."
                : "Payment {$paymentCode} has been deleted.",
            [
                'payment_id' => $paymentId,
                'payment_code' => $paymentCode,
                'invoice_id' => $invoiceId,
                'booking_id' => $bookingId,
                'amount' => $amount,
                'payment_type' => $paymentType,
            ]
        );

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment deleted successfully.');
    }


    /**
     * Recalculate invoice payment totals from actual payment records.
     */
    private function syncInvoiceTotals(Invoice $invoice): void
    {
        $payments = $invoice->payments()
            ->whereIn('status', ['completed', 'refunded'])
            ->get();

        $amountPaid = 0;

        foreach ($payments as $payment) {

            /*
             * Normal completed payments increase the amount paid.
             * Refund payments reduce the amount paid.
             */
            if ($payment->payment_type === 'refund') {

                $amountPaid -= (float) $payment->amount;

            } elseif ($payment->status === 'completed') {

                $amountPaid += (float) $payment->amount;

            }
        }

        $amountPaid = max(0, $amountPaid);

        $balanceDue = max(
            0,
            (float) $invoice->total_amount - $amountPaid
        );

        if ($balanceDue <= 0) {

            $status = 'paid';

        } elseif ($amountPaid > 0) {

            $status = 'partially_paid';

        } else {

            $status = 'pending';
        }

        $invoice->update([
            'amount_paid' => $amountPaid,
            'balance_due' => $balanceDue,
            'status' => $status,
        ]);
    }


    /**
     * Generate the next payment code.
     */
    private function generatePaymentCode(): string
    {
        $lastPayment = Payment::latest('id')->first();

        $nextNumber = $lastPayment
            ? $lastPayment->id + 1
            : 1;

        return 'PAY-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}