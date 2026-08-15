<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Payment Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View payment, invoice, and transaction information.
                </p>
            </div>


            <div class="flex items-center gap-3">

                {{-- Download Payment PDF --}}
                <a
                    href="{{ route('payments.pdf', $payment) }}"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Download PDF
                </a>


                {{-- Edit Payment --}}
                <a
                    href="{{ route('payments.edit', $payment) }}"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Edit Payment
                </a>


                {{-- Back to Payments --}}
                <a
                    href="{{ route('payments.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Back to Payments
                </a>

            </div>

        </div>
    </x-slot>


    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">


            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Payment Card --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">


                {{-- =====================================================
                     PAYMENT HEADER
                ====================================================== --}}

                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Payment Code
                            </p>

                            <h3 class="mt-1 text-2xl font-bold text-slate-900">
                                {{ $payment->payment_code }}
                            </h3>

                        </div>


                        <span
                            class="rounded-full px-3 py-1 text-sm font-medium
                            {{ $payment->status === 'completed'
                                ? 'bg-green-100 text-green-700'
                                : ($payment->status === 'pending'
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : 'bg-red-100 text-red-700') }}"
                        >
                            {{ ucfirst($payment->status) }}
                        </span>

                    </div>

                </div>


                {{-- =====================================================
                     PAYMENT INFORMATION
                ====================================================== --}}

                <div class="grid gap-6 p-6 md:grid-cols-2">


                    {{-- Invoice --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Invoice
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->invoice?->invoice_code ?? 'N/A' }}
                        </p>

                    </div>


                    {{-- Amount --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Amount
                        </p>

                        <p class="mt-1 text-lg font-semibold text-slate-900">
                            ₹{{ number_format($payment->amount, 2) }}
                        </p>

                    </div>


                    {{-- Payment Type --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Payment Type
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ ucfirst($payment->payment_type) }}
                        </p>

                    </div>


                    {{-- Payment Method --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Payment Method
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                        </p>

                    </div>


                    {{-- Payment Date --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Payment Date
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                        </p>

                    </div>


                    {{-- Customer --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Customer
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->customer?->name ?? 'N/A' }}
                        </p>

                    </div>


                    {{-- Booking --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Booking
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->booking?->booking_code ?? 'Booking #' . $payment->booking_id }}
                        </p>

                    </div>


                    {{-- Transaction Reference --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Transaction Reference
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->transaction_reference ?: 'N/A' }}
                        </p>

                    </div>


                    {{-- Created At --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Created At
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->created_at?->format('d M Y, h:i A') }}
                        </p>

                    </div>


                    {{-- Updated At --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Last Updated
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->updated_at?->format('d M Y, h:i A') }}
                        </p>

                    </div>

                </div>


                {{-- =====================================================
                     INVOICE SUMMARY
                ====================================================== --}}

                @if ($payment->invoice)

                    <div class="border-t border-gray-200 bg-gray-50 px-6 py-5">

                        <h4 class="text-base font-semibold text-slate-900">
                            Invoice Summary
                        </h4>


                        <div class="mt-4 grid gap-4 md:grid-cols-3">


                            {{-- Invoice Total --}}
                            <div>

                                <p class="text-sm text-gray-500">
                                    Invoice Total
                                </p>

                                <p class="mt-1 font-semibold text-gray-900">
                                    ₹{{ number_format($payment->invoice->total_amount, 2) }}
                                </p>

                            </div>


                            {{-- Amount Paid --}}
                            <div>

                                <p class="text-sm text-gray-500">
                                    Amount Paid
                                </p>

                                <p class="mt-1 font-semibold text-green-700">
                                    ₹{{ number_format($payment->invoice->amount_paid, 2) }}
                                </p>

                            </div>


                            {{-- Balance Due --}}
                            <div>

                                <p class="text-sm text-gray-500">
                                    Balance Due
                                </p>

                                <p
                                    class="mt-1 font-semibold
                                    {{ (float) $payment->invoice->balance_due > 0
                                        ? 'text-red-600'
                                        : 'text-green-700' }}"
                                >
                                    ₹{{ number_format($payment->invoice->balance_due, 2) }}
                                </p>

                            </div>

                        </div>

                    </div>

                @endif


                {{-- =====================================================
                     NOTES
                ====================================================== --}}

                @if ($payment->notes)

                    <div class="border-t border-gray-200 px-6 py-5">

                        <p class="text-sm text-gray-500">
                            Notes
                        </p>

                        <p class="mt-2 text-gray-900">
                            {{ $payment->notes }}
                        </p>

                    </div>

                @endif


                {{-- =====================================================
                     DELETE
                ====================================================== --}}

                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4">

                    <form
                        method="POST"
                        action="{{ route('payments.destroy', $payment) }}"
                        onsubmit="return confirm('Are you sure you want to delete this payment?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-md px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                        >
                            Delete Payment
                        </button>

                    </form>

                </div>


            </div>

        </div>

    </div>

</x-app-layout>