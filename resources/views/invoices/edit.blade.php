<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Edit Invoice
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Update invoice {{ $invoice->invoice_code }}.
                </p>
            </div>

            <a
                href="{{ route('invoices.show', $invoice) }}"
                class="rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
            >
                Back to Invoice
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
                    action="{{ route('invoices.update', $invoice) }}"
                    class="space-y-6"
                >

                    @csrf
                    @method('PUT')


                    {{-- Invoice Code --}}
                    <div class="rounded-lg bg-slate-50 p-4">

                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Invoice Number
                        </p>

                        <p class="mt-1 text-lg font-bold text-slate-900">
                            {{ $invoice->invoice_code }}
                        </p>

                    </div>


                    {{-- Booking and Customer --}}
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
                                        {{ old('booking_id', $invoice->booking_id) == $booking->id ? 'selected' : '' }}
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
                                Selecting a booking automatically determines the customer.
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
                                value="{{ old('customer_id', $invoice->customer_id) }}"
                            >

                            @error('customer_id')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-1 text-xs text-gray-500">
                                Customer is automatically linked to the selected booking.
                            </p>

                        </div>

                    </div>


                    {{-- Selected Booking Information --}}
                    <div
                        id="booking-details"
                        class="rounded-lg border border-slate-200 bg-slate-50 p-4"
                    >

                        <h3 class="text-sm font-semibold text-gray-800">
                            Booking Information
                        </h3>

                        <div class="mt-3 grid gap-4 sm:grid-cols-2">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Booking
                                </p>

                                <p
                                    id="booking-display"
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
                                    id="customer-info-display"
                                    class="mt-1 text-sm font-medium text-gray-900"
                                >
                                    —
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Dates --}}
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
                                value="{{ old('invoice_date', optional($invoice->invoice_date)->format('Y-m-d')) }}"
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
                                value="{{ old('due_date', optional($invoice->due_date)->format('Y-m-d')) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                            @error('due_date')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>


                    {{-- Amounts --}}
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
                                value="{{ old('subtotal', $invoice->subtotal) }}"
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
                                value="{{ old('tax_amount', $invoice->tax_amount) }}"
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
                                value="{{ old('discount_amount', $invoice->discount_amount) }}"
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
                                value="{{ old('amount_paid', $invoice->amount_paid) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                            @error('amount_paid')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>


                    {{-- Total Amount --}}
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
                            value="{{ old('total_amount', $invoice->total_amount) }}"
                        >

                    </div>


                    {{-- Balance Due --}}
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


                    {{-- Status --}}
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
                                    {{ old('status', $invoice->status) === $value ? 'selected' : '' }}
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
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            placeholder="Optional invoice notes..."
                        >{{ old('notes', $invoice->notes) }}</textarea>

                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 border-t pt-6">

                        <a
                            href="{{ route('invoices.show', $invoice) }}"
                            class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="rounded-md bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800"
                        >
                            Update Invoice
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- Booking → Customer + Amount Calculations --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * =========================================================
             * BOOKING → CUSTOMER
             * =========================================================
             */

            const bookingSelect =
                document.getElementById('booking_id');

            const customerDisplay =
                document.getElementById('customer_display');

            const customerInput =
                document.getElementById('customer_id');

            const bookingDisplay =
                document.getElementById('booking-display');

            const customerInfoDisplay =
                document.getElementById('customer-info-display');


            /*
             * IMPORTANT:
             *
             * Do NOT use:
             *
             * @json($bookings->mapWithKeys(...))
             *
             * here.
             *
             * We pass the collection directly to JavaScript.
             */
            const bookingData = @json($bookings);


            /*
             * Convert booking array into a lookup object.
             */
            const bookings = {};

            bookingData.forEach(function (booking) {

                bookings[booking.id] = {
                    customer_id: booking.customer_id ?? null,

                    customer_name:
                        booking.customer
                            ? booking.customer.name
                            : 'N/A',

                    booking_code:
                        booking.booking_code
                            ?? ('Booking #' + booking.id)
                };

            });


            /*
             * =========================================================
             * UPDATE BOOKING / CUSTOMER
             * =========================================================
             */

            function updateCustomerFromBooking() {

                const bookingId =
                    bookingSelect.value;

                const booking =
                    bookings[bookingId];


                /*
                 * No booking selected.
                 */
                if (!booking) {

                    customerInput.value = '';

                    customerDisplay.value = '';
                    customerDisplay.placeholder =
                        'Select a booking first';

                    bookingDisplay.textContent =
                        '—';

                    customerInfoDisplay.textContent =
                        '—';

                    return;
                }


                /*
                 * Customer is always derived from booking.
                 */
                customerInput.value =
                    booking.customer_id ?? '';


                /*
                 * Display customer.
                 */
                customerDisplay.value =
                    booking.customer_name;

                customerDisplay.placeholder = '';


                /*
                 * Display booking information.
                 */
                bookingDisplay.textContent =
                    booking.booking_code;

                customerInfoDisplay.textContent =
                    booking.customer_name;
            }


            /*
             * Update when booking changes.
             */
            bookingSelect.addEventListener(
                'change',
                updateCustomerFromBooking
            );


            /*
             * Initialise using the invoice's
             * existing booking.
             */
            updateCustomerFromBooking();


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
                 * Total =
                 * Subtotal + Tax - Discount
                 */
                let total =
                    subtotalValue
                    + taxValue
                    - discountValue;


                /*
                 * Prevent negative total.
                 */
                if (total < 0) {
                    total = 0;
                }


                /*
                 * Balance =
                 * Total - Amount Paid
                 */
                let balance =
                    total - paidValue;


                /*
                 * Prevent negative balance.
                 */
                if (balance < 0) {
                    balance = 0;
                }


                /*
                 * Update displayed total.
                 */
                totalDisplay.textContent =
                    total.toFixed(2);


                /*
                 * Update displayed balance.
                 */
                balanceDisplay.textContent =
                    balance.toFixed(2);


                /*
                 * Update hidden total field.
                 *
                 * The controller recalculates this on the
                 * server, so this is only for frontend display.
                 */
                totalAmount.value =
                    total.toFixed(2);
            }


            /*
             * Recalculate when amounts change.
             */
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
             * Calculate initial values.
             */
            calculateAmounts();

        });
    </script>

</x-app-layout>