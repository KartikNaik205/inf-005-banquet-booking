<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-gray-900">
                Create Payment
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Record a payment against an invoice.
            </p>
        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Main Form Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Form Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Payment Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Enter the payment details and associate it with an existing invoice.
                    </p>

                </div>


                {{-- Validation Errors --}}
                @if ($errors->any())

                    <div class="mx-6 mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                        <p class="font-semibold">
                            Please correct the following errors:
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif


                {{-- Payment Form --}}
                <form
                    method="POST"
                    action="{{ route('payments.store') }}"
                >

                    @csrf

                    <div class="space-y-6 p-6">


                        {{-- =====================================================
                             INVOICE INFORMATION
                        ====================================================== --}}

                        <div>

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Invoice Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Select the invoice against which this payment is being recorded.
                            </p>

                        </div>


                        {{-- Invoice --}}
                        <div>

                            <label
                                for="invoice_id"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Invoice <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="invoice_id"
                                name="invoice_id"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                            >

                                <option value="">
                                    Select Invoice
                                </option>

                                @foreach ($invoices as $invoice)

                                    <option
                                        value="{{ $invoice->id }}"
                                        {{ old('invoice_id') == $invoice->id ? 'selected' : '' }}
                                    >
                                        {{ $invoice->invoice_code }}
                                        — {{ $invoice->customer?->name ?? 'Unknown Customer' }}
                                        — ₹{{ number_format($invoice->total_amount, 2) }}
                                    </option>

                                @endforeach

                            </select>

                            <p class="mt-1 text-xs text-gray-500">
                                Booking and customer information will be taken automatically from the selected invoice.
                            </p>

                            @error('invoice_id')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- Selected Invoice Information --}}
                        <div
                            id="invoice-details"
                            class="hidden rounded-lg border border-gray-200 bg-gray-50 p-5"
                        >

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Selected Invoice
                            </h4>

                            <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-3">

                                {{-- Customer --}}
                                <div>

                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                        Customer
                                    </p>

                                    <p
                                        id="invoice-customer"
                                        class="mt-1 text-sm font-medium text-gray-900"
                                    >
                                        —
                                    </p>

                                </div>


                                {{-- Booking --}}
                                <div>

                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                        Booking
                                    </p>

                                    <p
                                        id="invoice-booking"
                                        class="mt-1 text-sm font-medium text-gray-900"
                                    >
                                        —
                                    </p>

                                </div>


                                {{-- Balance --}}
                                <div>

                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                        Balance Due
                                    </p>

                                    <p
                                        id="invoice-balance"
                                        class="mt-1 text-sm font-semibold text-gray-900"
                                    >
                                        —
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- =====================================================
                             PAYMENT DETAILS
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Payment Details
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Enter the amount, payment type, method, and date.
                            </p>

                        </div>


                        {{-- Payment Fields --}}
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                            {{-- Amount --}}
                            <div>

                                <label
                                    for="amount"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Amount <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="amount"
                                    name="amount"
                                    value="{{ old('amount') }}"
                                    step="0.01"
                                    min="0.01"
                                    required
                                    placeholder="Enter payment amount"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('amount')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Payment Type --}}
                            <div>

                                <label
                                    for="payment_type"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Payment Type <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="payment_type"
                                    name="payment_type"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                    <option value="">
                                        Select Payment Type
                                    </option>

                                    <option
                                        value="advance"
                                        {{ old('payment_type') === 'advance' ? 'selected' : '' }}
                                    >
                                        Advance
                                    </option>

                                    <option
                                        value="installment"
                                        {{ old('payment_type') === 'installment' ? 'selected' : '' }}
                                    >
                                        Installment
                                    </option>

                                    <option
                                        value="final"
                                        {{ old('payment_type') === 'final' ? 'selected' : '' }}
                                    >
                                        Final Payment
                                    </option>

                                    <option
                                        value="refund"
                                        {{ old('payment_type') === 'refund' ? 'selected' : '' }}
                                    >
                                        Refund
                                    </option>

                                </select>

                                @error('payment_type')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Payment Method --}}
                            <div>

                                <label
                                    for="payment_method"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Payment Method <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="payment_method"
                                    name="payment_method"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                    <option value="">
                                        Select Payment Method
                                    </option>

                                    <option
                                        value="cash"
                                        {{ old('payment_method') === 'cash' ? 'selected' : '' }}
                                    >
                                        Cash
                                    </option>

                                    <option
                                        value="card"
                                        {{ old('payment_method') === 'card' ? 'selected' : '' }}
                                    >
                                        Card
                                    </option>

                                    <option
                                        value="bank_transfer"
                                        {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}
                                    >
                                        Bank Transfer
                                    </option>

                                    <option
                                        value="upi"
                                        {{ old('payment_method') === 'upi' ? 'selected' : '' }}
                                    >
                                        UPI
                                    </option>

                                    <option
                                        value="online"
                                        {{ old('payment_method') === 'online' ? 'selected' : '' }}
                                    >
                                        Online
                                    </option>

                                </select>

                                @error('payment_method')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Payment Date --}}
                            <div>

                                <label
                                    for="payment_date"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Payment Date <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="payment_date"
                                    name="payment_date"
                                    value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('payment_date')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Status --}}
                            <div>

                                <label
                                    for="status"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Status <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                    <option
                                        value="completed"
                                        {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}
                                    >
                                        Completed
                                    </option>

                                    <option
                                        value="pending"
                                        {{ old('status') === 'pending' ? 'selected' : '' }}
                                    >
                                        Pending
                                    </option>

                                    <option
                                        value="failed"
                                        {{ old('status') === 'failed' ? 'selected' : '' }}
                                    >
                                        Failed
                                    </option>

                                    <option
                                        value="refunded"
                                        {{ old('status') === 'refunded' ? 'selected' : '' }}
                                    >
                                        Refunded
                                    </option>

                                </select>

                                @error('status')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Transaction Reference --}}
                            <div>

                                <label
                                    for="transaction_reference"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Transaction Reference
                                </label>

                                <input
                                    type="text"
                                    id="transaction_reference"
                                    name="transaction_reference"
                                    value="{{ old('transaction_reference') }}"
                                    maxlength="255"
                                    placeholder="Optional transaction or receipt reference"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('transaction_reference')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- =====================================================
                             ADDITIONAL INFORMATION
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Additional Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Add any additional notes related to this payment.
                            </p>

                        </div>


                        {{-- Notes --}}
                        <div>

                            <label
                                for="notes"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Notes
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="4"
                                placeholder="Additional payment notes..."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>


                    {{-- =====================================================
                         FORM ACTIONS
                    ====================================================== --}}

                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">

                        <a
                            href="{{ route('payments.index') }}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Record Payment
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- Prepare invoice data for JavaScript --}}
    @php

        $invoiceData = [];

        foreach ($invoices as $invoice) {

            $invoiceData[$invoice->id] = [
                'customer' => $invoice->customer?->name ?? 'N/A',

                'booking' => $invoice->booking?->booking_code
                    ?? ('Booking #' . $invoice->booking_id),

                'balance' => number_format(
                    (float) $invoice->balance_due,
                    2
                ),
            ];

        }

    @endphp


    {{-- Invoice Details Script --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const invoiceSelect =
                document.getElementById('invoice_id');

            const invoiceDetails =
                document.getElementById('invoice-details');

            const invoiceCustomer =
                document.getElementById('invoice-customer');

            const invoiceBooking =
                document.getElementById('invoice-booking');

            const invoiceBalance =
                document.getElementById('invoice-balance');


            const invoices = @json($invoiceData);


            function updateInvoiceDetails() {

                const invoiceId = invoiceSelect.value;


                if (!invoiceId || !invoices[invoiceId]) {

                    invoiceDetails.classList.add('hidden');

                    invoiceCustomer.textContent = '—';

                    invoiceBooking.textContent = '—';

                    invoiceBalance.textContent = '—';

                    return;
                }


                const invoice = invoices[invoiceId];


                invoiceCustomer.textContent =
                    invoice.customer;

                invoiceBooking.textContent =
                    invoice.booking;

                invoiceBalance.textContent =
                    '₹' + invoice.balance;


                invoiceDetails.classList.remove('hidden');

            }


            invoiceSelect.addEventListener(
                'change',
                updateInvoiceDetails
            );


            updateInvoiceDetails();

        });

    </script>

</x-app-layout>