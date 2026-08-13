<x-app-layout>

<x-slot name="header">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Create Invoice
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Generate an invoice for a banquet booking.
            </p>
        </div>

        <a
            href="{{ route('invoices.index') }}"
            class="rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
        >
            Back to Invoices
        </a>
    </div>
</x-slot>

<div class="py-8">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl bg-white p-6 shadow-sm">

            <form
                method="POST"
                action="{{ route('invoices.store') }}"
                class="space-y-6"
            >
                @csrf

                {{-- =====================================================
                     BOOKING AND CUSTOMER
                ====================================================== --}}

                <div class="grid gap-6 md:grid-cols-2">

                    {{-- Booking --}}
                    <div>
                        <label
                            for="booking_id"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Booking
                        </label>

                        <select
                            id="booking_id"
                            name="booking_id"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >
                            <option value="">
                                Select Booking
                            </option>

                            @foreach ($bookings as $booking)
                                <option
                                    value="{{ $booking->id }}"
                                    data-booking-code="{{ $booking->booking_code ?? 'Booking #' . $booking->id }}"
                                    data-customer-id="{{ $booking->customer_id ?? '' }}"
                                    data-customer-name="{{ $booking->customer?->name ?? 'N/A' }}"
                                    data-booking-date="{{ $booking->booking_date ?? 'N/A' }}"
                                    {{ old('booking_id') == $booking->id ? 'selected' : '' }}
                                >
                                    {{ $booking->booking_code ?? 'Booking #' . $booking->id }}
                                </option>
                            @endforeach
                        </select>

                        @error('booking_id')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-500">
                            Customer is automatically determined from the selected booking.
                        </p>
                    </div>

                    {{-- Customer --}}
                    <div>
                        <label
                            for="customer_display"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Customer
                        </label>

                        <input
                            type="text"
                            id="customer_display"
                            value=""
                            readonly
                            placeholder="Select a booking first"
                            class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-gray-700 shadow-sm"
                        >

                        {{-- Actual customer ID submitted to Laravel --}}
                        <input
                            type="hidden"
                            id="customer_id"
                            name="customer_id"
                            value="{{ old('customer_id') }}"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Customer is automatically linked to the selected booking.
                        </p>

                        @error('customer_id')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>


                {{-- =====================================================
                     SELECTED BOOKING INFORMATION
                ====================================================== --}}

                <div
                    id="booking-details"
                    class="hidden rounded-lg border border-slate-200 bg-slate-50 p-5"
                >
                    <h3 class="text-sm font-semibold text-slate-900">
                        Booking Information
                    </h3>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">

                        <div>
                            <p class="text-xs text-gray-500">
                                Booking
                            </p>

                            <p
                                id="booking-code-display"
                                class="mt-1 text-sm font-medium text-gray-900"
                            >
                                —
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">
                                Customer
                            </p>

                            <p
                                id="booking-customer-display"
                                class="mt-1 text-sm font-medium text-gray-900"
                            >
                                —
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">
                                Booking Date
                            </p>

                            <p
                                id="booking-date-display"
                                class="mt-1 text-sm font-medium text-gray-900"
                            >
                                —
                            </p>
                        </div>

                    </div>
                </div>


                {{-- =====================================================
                     DATES
                ====================================================== --}}

                <div class="grid gap-6 md:grid-cols-2">

                    <div>
                        <label
                            for="invoice_date"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Invoice Date
                        </label>

                        <input
                            type="date"
                            id="invoice_date"
                            name="invoice_date"
                            value="{{ old('invoice_date', now()->format('Y-m-d')) }}"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >

                        @error('invoice_date')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label
                            for="due_date"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Due Date
                        </label>

                        <input
                            type="date"
                            id="due_date"
                            name="due_date"
                            value="{{ old('due_date') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >

                        @error('due_date')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>


                {{-- =====================================================
                     AMOUNTS
                ====================================================== --}}

                <div class="grid gap-6 md:grid-cols-2">

                    {{-- Subtotal --}}
                    <div>
                        <label
                            for="subtotal"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Subtotal
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="subtotal"
                            name="subtotal"
                            value="{{ old('subtotal', 0) }}"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >

                        @error('subtotal')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Tax --}}
                    <div>
                        <label
                            for="tax_amount"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Tax Amount
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="tax_amount"
                            name="tax_amount"
                            value="{{ old('tax_amount', 0) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >

                        @error('tax_amount')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Discount --}}
                    <div>
                        <label
                            for="discount_amount"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Discount Amount
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="discount_amount"
                            name="discount_amount"
                            value="{{ old('discount_amount', 0) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >

                        @error('discount_amount')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Amount Paid --}}
                    <div>
                        <label
                            for="amount_paid"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Amount Paid
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="amount_paid"
                            name="amount_paid"
                            value="{{ old('amount_paid', 0) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >

                        @error('amount_paid')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>


                {{-- =====================================================
                     TOTAL AMOUNT
                ====================================================== --}}

                <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Total Invoice Amount
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Subtotal + Tax − Discount
                            </p>
                        </div>

                        <div class="text-right">
                            <div class="text-2xl font-bold text-slate-900">
                                ₹<span id="total_amount_display">0.00</span>
                            </div>
                        </div>

                    </div>

                    <input
                        type="hidden"
                        id="total_amount"
                        name="total_amount"
                        value="{{ old('total_amount', 0) }}"
                    >

                </div>


                {{-- =====================================================
                     BALANCE DUE
                ====================================================== --}}

                <div class="rounded-lg border border-gray-200 bg-white p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Balance Due
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Total Amount − Amount Paid
                            </p>
                        </div>

                        <div class="text-right">
                            <div class="text-xl font-semibold text-gray-900">
                                ₹<span id="balance_due_display">0.00</span>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     STATUS
                ====================================================== --}}

                <div>
                    <label
                        for="status"
                        class="block text-sm font-medium text-gray-700"
                    >
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                    >

                        @foreach ([
                            'draft' => 'Draft',
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'partially_paid' => 'Partially Paid',
                            'overdue' => 'Overdue',
                            'cancelled' => 'Cancelled',
                        ] as $value => $label)

                            <option
                                value="{{ $value }}"
                                {{ old('status', 'pending') === $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-500">
                        Paid and partially paid statuses are automatically adjusted based on the payment amount.
                    </p>
                </div>


                {{-- =====================================================
                     NOTES
                ====================================================== --}}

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
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        placeholder="Optional invoice notes..."
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- =====================================================
                     ACTIONS
                ====================================================== --}}

                <div class="flex items-center justify-end gap-3 border-t pt-6">

                    <a
                        href="{{ route('invoices.index') }}"
                        class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-md bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800"
                    >
                        Create Invoice
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


{{-- =============================================================
     BOOKING / CUSTOMER / AMOUNT JAVASCRIPT
============================================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {

        /*
         * =========================================================
         * BOOKING -> CUSTOMER
         * =========================================================
         */

        const bookingSelect =
            document.getElementById('booking_id');

        const customerDisplay =
            document.getElementById('customer_display');

        const customerId =
            document.getElementById('customer_id');

        const bookingDetails =
            document.getElementById('booking-details');

        const bookingCodeDisplay =
            document.getElementById('booking-code-display');

        const bookingCustomerDisplay =
            document.getElementById('booking-customer-display');

        const bookingDateDisplay =
            document.getElementById('booking-date-display');


        function updateBookingDetails() {

            const selectedOption =
                bookingSelect.options[bookingSelect.selectedIndex];


            /*
             * No booking selected.
             */
            if (
                !bookingSelect.value ||
                !selectedOption
            ) {

                customerDisplay.value = '';
                customerDisplay.placeholder =
                    'Select a booking first';

                customerId.value = '';

                bookingDetails.classList.add('hidden');

                bookingCodeDisplay.textContent = '—';
                bookingCustomerDisplay.textContent = '—';
                bookingDateDisplay.textContent = '—';

                return;
            }


            /*
             * Read booking information directly
             * from the selected option.
             */
            const bookingCode =
                selectedOption.dataset.bookingCode || 'N/A';

            const selectedCustomerId =
                selectedOption.dataset.customerId || '';

            const customerName =
                selectedOption.dataset.customerName || 'N/A';

            const bookingDate =
                selectedOption.dataset.bookingDate || 'N/A';


            /*
             * Customer is derived from booking.
             */
            customerDisplay.value =
                customerName;

            customerDisplay.placeholder = '';

            customerId.value =
                selectedCustomerId;


            /*
             * Booking information.
             */
            bookingCodeDisplay.textContent =
                bookingCode;

            bookingCustomerDisplay.textContent =
                customerName;

            bookingDateDisplay.textContent =
                bookingDate;


            bookingDetails.classList.remove('hidden');
        }


        bookingSelect.addEventListener(
            'change',
            updateBookingDetails
        );


        /*
         * Restore selected booking after
         * validation failure.
         */
        updateBookingDetails();


        /*
         * =========================================================
         * INVOICE AMOUNT CALCULATION
         * =========================================================
         */

        const subtotal =
            document.getElementById('subtotal');

        const taxAmount =
            document.getElementById('tax_amount');

        const discountAmount =
            document.getElementById('discount_amount');

        const amountPaid =
            document.getElementById('amount_paid');

        const totalAmount =
            document.getElementById('total_amount');

        const totalDisplay =
            document.getElementById('total_amount_display');

        const balanceDisplay =
            document.getElementById('balance_due_display');


        function calculateAmounts() {

            const subtotalValue =
                parseFloat(subtotal.value) || 0;

            const taxValue =
                parseFloat(taxAmount.value) || 0;

            const discountValue =
                parseFloat(discountAmount.value) || 0;

            const paidValue =
                parseFloat(amountPaid.value) || 0;


            /*
             * Total:
             *
             * Subtotal + Tax - Discount
             */
            let total =
                subtotalValue
                + taxValue
                - discountValue;


            /*
             * Never allow a negative total.
             */
            if (total < 0) {
                total = 0;
            }


            /*
             * Balance:
             *
             * Total - Amount Paid
             */
            let balance =
                total
                - paidValue;


            /*
             * Never display a negative balance.
             */
            if (balance < 0) {
                balance = 0;
            }


            /*
             * Update visible values.
             */
            totalDisplay.textContent =
                total.toFixed(2);

            balanceDisplay.textContent =
                balance.toFixed(2);


            /*
             * Hidden value sent to Laravel.
             *
             * NOTE:
             * The controller recalculates this again
             * on the server for security.
             */
            totalAmount.value =
                total.toFixed(2);
        }


        subtotal.addEventListener(
            'input',
            calculateAmounts
        );

        taxAmount.addEventListener(
            'input',
            calculateAmounts
        );

        discountAmount.addEventListener(
            'input',
            calculateAmounts
        );

        amountPaid.addEventListener(
            'input',
            calculateAmounts
        );


        /*
         * Initial calculation.
         */
        calculateAmounts();

    });
</script>

</x-app-layout>
