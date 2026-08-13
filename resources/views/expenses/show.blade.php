<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Expense Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View details of recorded expense {{ $expense->expense_code }}.
                </p>
            </div>

            <a
                href="{{ route('expenses.index') }}"
                class="rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
            >
                Back to Expenses
            </a>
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

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Header --}}
                <div class="flex items-center justify-between border-b px-6 py-5">
                    <div>
                        <p class="text-sm text-gray-500">
                            Expense Code
                        </p>

                        <h3 class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ $expense->expense_code }}
                        </h3>
                    </div>

                    <div>
                        @php
                            $statusClasses = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'partially_paid' => 'bg-blue-100 text-blue-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];

                            $statusLabels = [
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'partially_paid' => 'Partially Paid',
                                'cancelled' => 'Cancelled',
                            ];
                        @endphp

                        <span
                            class="inline-flex rounded-full px-3 py-1 text-sm font-medium {{ $statusClasses[$expense->status] ?? 'bg-gray-100 text-gray-800' }}"
                        >
                            {{ $statusLabels[$expense->status] ?? ucfirst(str_replace('_', ' ', $expense->status)) }}
                        </span>
                    </div>
                </div>

                {{-- Main Information --}}
                <div class="px-6 py-6">

                    <div class="grid gap-6 md:grid-cols-2">

                        {{-- Booking --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Booking
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                @if ($expense->booking)
                                    Booking #{{ $expense->booking->id }}
                                @else
                                    —
                                @endif
                            </p>
                        </div>

                        {{-- Vendor --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Vendor
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                {{ $expense->vendor?->name ?? 'Internal / No Vendor' }}
                            </p>
                        </div>

                        {{-- Expense Date --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Expense Date
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                {{ $expense->expense_date?->format('d M Y') ?? '—' }}
                            </p>
                        </div>

                        {{-- Category --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Category
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                {{ $expense->category }}
                            </p>
                        </div>

                        {{-- Amount --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Amount
                            </p>

                            <p class="mt-1 text-xl font-semibold text-gray-900">
                                ₹{{ number_format((float) $expense->amount, 2) }}
                            </p>
                        </div>

                        {{-- Payment Method --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Payment Method
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                {{ ucwords(str_replace('_', ' ', $expense->payment_method)) }}
                            </p>
                        </div>

                        {{-- Reference Number --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Reference Number
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                {{ $expense->reference_number ?: '—' }}
                            </p>
                        </div>

                        {{-- Created --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Created
                            </p>

                            <p class="mt-1 text-base text-gray-900">
                                {{ $expense->created_at?->format('d M Y, h:i A') }}
                            </p>
                        </div>

                    </div>

                    {{-- Description --}}
                    <div class="mt-8 border-t pt-6">
                        <p class="text-sm font-medium text-gray-500">
                            Description
                        </p>

                        <p class="mt-2 whitespace-pre-line text-gray-900">
                            {{ $expense->description ?: 'No description provided.' }}
                        </p>
                    </div>

                    {{-- Notes --}}
                    <div class="mt-6 border-t pt-6">
                        <p class="text-sm font-medium text-gray-500">
                            Notes
                        </p>

                        <p class="mt-2 whitespace-pre-line text-gray-900">
                            {{ $expense->notes ?: 'No additional notes.' }}
                        </p>
                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between border-t bg-gray-50 px-6 py-4">

                    <a
                        href="{{ route('expenses.index') }}"
                        class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:bg-white"
                    >
                        Back
                    </a>

                    <div class="flex items-center gap-3">

                        <a
                            href="{{ route('expenses.edit', $expense) }}"
                            class="rounded-md bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800"
                        >
                            Edit Expense
                        </a>

                        <form
                            method="POST"
                            action="{{ route('expenses.destroy', $expense) }}"
                            onsubmit="return confirm('Are you sure you want to delete this expense?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-md bg-red-600 px-5 py-2 text-sm font-medium text-white hover:bg-red-700"
                            >
                                Delete Expense
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
