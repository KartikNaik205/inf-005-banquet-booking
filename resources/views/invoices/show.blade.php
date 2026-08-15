<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Invoice Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View invoice and payment information.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <a
                    href="{{ route('invoices.index') }}"
                    class="rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
                >
                    Back to Invoices
                </a>

                {{-- Download Invoice PDF --}}
                <a
                    href="{{ route('invoices.pdf', $invoice) }}"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Download PDF
                </a>

                <a
                    href="{{ route('invoices.edit', $invoice) }}"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Edit Invoice
                </a>

            </div>

        </div>
    </x-slot>


    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Error Message --}}
            @if (session('error'))

                <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>

            @endif


            {{-- Invoice Header --}}
            <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">

                <div class="flex flex-col justify-between gap-6 md:flex-row">

                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Invoice Number
                        </p>

                        <h1 class="mt-1 text-2xl font-bold text-slate-900">
                            {{ $invoice->invoice_code }}
                        </h1>

                    </div>


                    <div class="text-left md:text-right">

                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        @php

                            $statusClasses = [
                                'draft' => 'bg-gray-100 text-gray-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'paid' => 'bg-green-100 text-green-700',
                                'partially_paid' => 'bg-blue-100 text-blue-700',
                                'overdue' => 'bg-red-100 text-red-700',
                                'cancelled' => 'bg-gray-100 text-gray-700',
                            ];

                        @endphp

                        <span
                            class="mt-1 inline-flex rounded-full px-3 py-1 text-sm font-medium {{ $statusClasses[$invoice->status] ?? 'bg-gray-100 text-gray-700' }}"
                        >
                            {{ ucwords(str_replace('_', ' ', $invoice->status)) }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- Booking and Customer --}}
            <div class="mb-6 grid gap-6 md:grid-cols-2">

                {{-- Customer --}}
                <div class="rounded-xl bg-white p-6 shadow-sm">

                    <h3 class="mb-4 text-lg font-semibold text-gray-900">
                        Customer
                    </h3>

                    <div class="space-y-2 text-sm">

                        <div class="flex justify-between">

                            <span class="text-gray-500">
                                Name
                            </span>

                            <span class="font-medium text-gray-900">
                                {{ $invoice->customer?->name ?? 'N/A' }}
                            </span>

                        </div>


                        <div class="flex justify-between">

                            <span class="text-gray-500">
                                Customer ID
                            </span>

                            <span class="font-medium text-gray-900">
                                #{{ $invoice->customer_id }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Booking --}}
                <div class="rounded-xl bg-white p-6 shadow-sm">

                    <h3 class="mb-4 text-lg font-semibold text-gray-900">
                        Booking
                    </h3>

                    <div class="space-y-2 text-sm">

                        <div class="flex justify-between">

                            <span class="text-gray-500">
                                Booking
                            </span>

                            <span class="font-medium text-gray-900">
                                #{{ $invoice->booking_id }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Invoice Dates --}}
            <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">

                <h3 class="mb-4 text-lg font-semibold text-gray-900">
                    Invoice Information
                </h3>

                <div class="grid gap-6 md:grid-cols-3">

                    <div>

                        <p class="text-sm text-gray-500">
                            Invoice Date
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $invoice->invoice_date?->format('d M Y') }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Due Date
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $invoice->due_date?->format('d M Y') ?? 'N/A' }}
                        </p>

                    </div>


                    <div>

                        <p class="text-sm text-gray-500">
                            Created
                        </p>

                        <p class="mt-1 font-medium text-gray-900">
                            {{ $invoice->created_at?->format('d M Y, h:i A') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Amount Summary --}}
            <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">

                <h3 class="mb-6 text-lg font-semibold text-gray-900">
                    Amount Summary
                </h3>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">

                        <span class="text-gray-600">
                            Subtotal
                        </span>

                        <span class="font-medium text-gray-900">
                            ₹{{ number_format($invoice->subtotal, 2) }}
                        </span>

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="text-gray-600">
                            Tax
                        </span>

                        <span class="font-medium text-gray-900">
                            ₹{{ number_format($invoice->tax_amount, 2) }}
                        </span>

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="text-gray-600">
                            Discount
                        </span>

                        <span class="font-medium text-gray-900">
                            − ₹{{ number_format($invoice->discount_amount, 2) }}
                        </span>

                    </div>


                    <div class="border-t pt-4">

                        <div class="flex items-center justify-between">

                            <span class="text-lg font-semibold text-gray-900">
                                Total Amount
                            </span>

                            <span class="text-2xl font-bold text-slate-900">
                                ₹{{ number_format($invoice->total_amount, 2) }}
                            </span>

                        </div>

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="text-gray-600">
                            Amount Paid
                        </span>

                        <span class="font-medium text-green-600">
                            ₹{{ number_format($invoice->amount_paid, 2) }}
                        </span>

                    </div>


                    <div class="rounded-lg bg-slate-50 p-4">

                        <div class="flex items-center justify-between">

                            <span class="font-semibold text-gray-900">
                                Balance Due
                            </span>

                            <span class="text-xl font-bold text-red-600">
                                ₹{{ number_format($invoice->balance_due, 2) }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Notes --}}
            @if ($invoice->notes)

                <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">

                    <h3 class="mb-3 text-lg font-semibold text-gray-900">
                        Notes
                    </h3>

                    <p class="whitespace-pre-line text-sm text-gray-600">
                        {{ $invoice->notes }}
                    </p>

                </div>

            @endif


            {{-- Delete --}}
            <div class="flex justify-end">

                @if ($invoice->status === 'partially_paid')

                    {{-- Delete disabled for partially paid invoices --}}
                    <span
                        class="cursor-not-allowed rounded-md px-4 py-2 text-sm font-medium text-gray-400"
                        title="This invoice cannot be deleted because it has received a partial payment."
                    >
                        Delete Invoice
                    </span>

                @else

                    {{-- Delete allowed --}}
                    <form
                        method="POST"
                        action="{{ route('invoices.destroy', $invoice) }}"
                        onsubmit="return confirm('Are you sure you want to delete this invoice?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-md px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                        >
                            Delete Invoice
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>