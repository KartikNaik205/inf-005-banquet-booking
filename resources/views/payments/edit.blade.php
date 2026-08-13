<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Edit Payment
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Update payment information for {{ $payment->payment_code }}.
                </p>
            </div>

            <a
                href="{{ route('payments.show', $payment) }}"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                Back to Payment
            </a>

        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Main Form Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Form Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Payment Information
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Payment Code:
                                <span class="font-semibold text-gray-700">
                                    {{ $payment->payment_code }}
                                </span>
                            </p>
                        </div>

                        {{-- Current Status --}}
                        <div>

                            @if ($payment->status === 'completed')

                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Completed
                                </span>

                            @elseif ($payment->status === 'pending')

                                <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                    Pending
                                </span>

                            @elseif ($payment->status === 'failed')

                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Failed
                                </span>

                            @elseif ($payment->status === 'refunded')

                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                    Refunded
                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                    {{ ucfirst($payment->status) }}
                                </span>

                            @endif

                        </div>

                    </div>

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
                    action="{{ route('payments.update', $payment) }}"
                >

                    @csrf
                    @method('PUT')


                    <div class="space-y-6 p-6">


                        {{-- =====================================================
                             INVOICE INFORMATION
                        ====================================================== --}}

                        <div>

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Invoice Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Select the invoice associated with this payment.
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
                                        @selected(old('invoice_id', $payment->invoice_id) == $invoice->id)
                                    >
                                        {{ $invoice->invoice_code }}
                                        — {{ $invoice->customer?->name ?? 'Customer #' . $invoice->customer_id }}
                                        — ₹{{ number_format($invoice->total_amount, 2) }}
                                    </option>

                                @endforeach

                            </select>

                            @error('invoice_id')

                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>

                            @enderror

                            <p class="mt-1 text-xs text-gray-500">
                                Booking and customer are automatically determined from the selected invoice.
                            </p>

                        </div>


                        {{-- =====================================================
                             PAYMENT DETAILS
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Payment Details
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Update the amount, type, method, and date of the payment.
                            </p>

                        </div>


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
                                    value="{{ old('amount', $payment->amount) }}"
                                    min="0.01"
                                    step="0.01"
                                    required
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

                                    @foreach (['advance', 'installment', 'final', 'refund'] as $type)

                                        <option
                                            value="{{ $type }}"
                                            @selected(old('payment_type', $payment->payment_type) === $type)
                                        >
                                            {{ $type === 'final' ? 'Final Payment' : ucfirst($type) }}
                                        </option>

                                    @endforeach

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

                                    @foreach (['cash', 'card', 'bank_transfer', 'upi', 'online'] as $method)

                                        <option
                                            value="{{ $method }}"
                                            @selected(old('payment_method', $payment->payment_method) === $method)
                                        >
                                            {{ ucwords(str_replace('_', ' ', $method)) }}
                                        </option>

                                    @endforeach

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
                                    value="{{ old('payment_date', optional($payment->payment_date)->format('Y-m-d')) }}"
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

                                    @foreach (['pending', 'completed', 'failed', 'refunded'] as $status)

                                        <option
                                            value="{{ $status }}"
                                            @selected(old('status', $payment->status) === $status)
                                        >
                                            {{ ucfirst($status) }}
                                        </option>

                                    @endforeach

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
                                    value="{{ old('transaction_reference', $payment->transaction_reference) }}"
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
                                placeholder="Additional payment notes"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                            >{{ old('notes', $payment->notes) }}</textarea>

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
                            href="{{ route('payments.show', $payment) }}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Update Payment
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>