<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Invoices
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage invoices generated for banquet bookings.
                </p>
            </div>

            <a
                href="{{ route('invoices.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                + Create Invoice
            </a>

        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Error Message --}}
            @if (session('error'))

                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>

            @endif


            {{-- Main Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Invoice Records
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        View and manage invoices associated with customer bookings.
                    </p>

                </div>


                {{-- Invoice Table --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Invoice
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Customer
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Booking
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Invoice Date
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Total
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Paid
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Balance
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Status
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse ($invoices as $invoice)

                                <tr class="transition hover:bg-gray-50">

                                    {{-- Invoice Code --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        <a
                                            href="{{ route('invoices.show', $invoice) }}"
                                            class="font-semibold text-slate-900 transition hover:text-slate-600"
                                        >
                                            {{ $invoice->invoice_code }}
                                        </a>

                                    </td>


                                    {{-- Customer --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                        {{ $invoice->customer?->name ?? 'N/A' }}

                                    </td>


                                    {{-- Booking --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                        #{{ $invoice->booking_id }}

                                    </td>


                                    {{-- Invoice Date --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                        {{ $invoice->invoice_date?->format('d M Y') ?? 'N/A' }}

                                    </td>


                                    {{-- Total --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-gray-900">

                                        ₹{{ number_format($invoice->total_amount, 2) }}

                                    </td>


                                    {{-- Paid --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-green-600">

                                        ₹{{ number_format($invoice->amount_paid, 2) }}

                                    </td>


                                    {{-- Balance --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-red-600">

                                        ₹{{ number_format($invoice->balance_due, 2) }}

                                    </td>


                                    {{-- Status --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-center">

                                        @php

                                            $statusClasses = [
                                                'draft' => 'bg-gray-100 text-gray-700',
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'paid' => 'bg-green-100 text-green-700',
                                                'partially_paid' => 'bg-blue-100 text-blue-700',
                                                'overdue' => 'bg-red-100 text-red-700',
                                                'cancelled' => 'bg-gray-200 text-gray-600',
                                            ];

                                            $statusLabels = [
                                                'draft' => 'Draft',
                                                'pending' => 'Pending',
                                                'paid' => 'Paid',
                                                'partially_paid' => 'Partially Paid',
                                                'overdue' => 'Overdue',
                                                'cancelled' => 'Cancelled',
                                            ];

                                        @endphp

                                        <span
                                            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$invoice->status] ?? 'bg-gray-100 text-gray-700' }}"
                                        >
                                            {{ $statusLabels[$invoice->status] ?? ucfirst(str_replace('_', ' ', $invoice->status)) }}
                                        </span>

                                    </td>


                                    {{-- Actions --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                        <div class="flex justify-end gap-3">

                                            {{-- View --}}
                                            <a
                                                href="{{ route('invoices.show', $invoice) }}"
                                                class="font-medium text-slate-700 transition hover:text-slate-900"
                                            >
                                                View
                                            </a>


                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('invoices.edit', $invoice) }}"
                                                class="font-medium text-blue-600 transition hover:text-blue-800"
                                            >
                                                Edit
                                            </a>


                                            {{-- Delete --}}
                                            @if ($invoice->status === 'partially_paid')

                                                <span
                                                    class="cursor-not-allowed font-medium text-gray-400"
                                                    title="This invoice cannot be deleted because it has received a partial payment."
                                                >
                                                    Delete
                                                </span>

                                            @else

                                                <form
                                                    method="POST"
                                                    action="{{ route('invoices.destroy', $invoice) }}"
                                                    onsubmit="return confirm('Are you sure you want to delete this invoice?');"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="font-medium text-red-600 transition hover:text-red-800"
                                                    >
                                                        Delete
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="9"
                                        class="px-6 py-12 text-center"
                                    >

                                        <p class="text-sm text-gray-500">
                                            No invoices found.
                                        </p>

                                        <a
                                            href="{{ route('invoices.create') }}"
                                            class="mt-3 inline-block text-sm font-semibold text-slate-700 transition hover:text-slate-900"
                                        >
                                            Create your first invoice
                                        </a>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($invoices->hasPages())

                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $invoices->links() }}
                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>