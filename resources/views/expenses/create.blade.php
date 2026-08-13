<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Create Expense
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Record an expense associated with a banquet booking.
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
                    action="{{ route('expenses.store') }}"
                    class="space-y-6"
                >
                    @csrf

                    {{-- Booking & Vendor --}}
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
                                <option value="">Select Booking</option>

                                @foreach ($bookings as $booking)
                                    <option
                                        value="{{ $booking->id }}"
                                        {{ old('booking_id') == $booking->id ? 'selected' : '' }}
                                    >
                                        Booking #{{ $booking->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Vendor --}}
                        <div>
                            <label
                                for="vendor_id"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Vendor
                            </label>

                            <select
                                id="vendor_id"
                                name="vendor_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >
                                <option value="">No Vendor / Internal Expense</option>

                                @foreach ($vendors as $vendor)
                                    <option
                                        value="{{ $vendor->id }}"
                                        {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}
                                    >
                                        {{ $vendor->name }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-1 text-xs text-gray-500">
                                Select the vendor responsible for this expense, if applicable.
                            </p>
                        </div>

                    </div>

                    {{-- Expense Date & Category --}}
                    <div class="grid gap-6 md:grid-cols-2">

                        {{-- Expense Date --}}
                        <div>
                            <label
                                for="expense_date"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Expense Date
                            </label>

                            <input
                                type="date"
                                id="expense_date"
                                name="expense_date"
                                value="{{ old('expense_date', now()->format('Y-m-d')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >
                        </div>

                        {{-- Category --}}
                        <div>
                            <label
                                for="category"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Category
                            </label>

                            <input
                                type="text"
                                id="category"
                                name="category"
                                value="{{ old('category') }}"
                                placeholder="e.g. Catering, Decoration, Transport"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >
                        </div>

                    </div>

                    {{-- Description --}}
                    <div>
                        <label
                            for="description"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Describe what the expense was for..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >{{ old('description') }}</textarea>
                    </div>

                    {{-- Amount & Payment Method --}}
                    <div class="grid gap-6 md:grid-cols-2">

                        {{-- Amount --}}
                        <div>
                            <label
                                for="amount"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Amount
                            </label>

                            <div class="relative mt-1">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                                    ₹
                                </span>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="amount"
                                    name="amount"
                                    value="{{ old('amount') }}"
                                    placeholder="0.00"
                                    required
                                    class="block w-full rounded-md border-gray-300 pl-8 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                >
                            </div>
                        </div>

                        {{-- Payment Method --}}
                        <div>
                            <label
                                for="payment_method"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Payment Method
                            </label>

                            <select
                                id="payment_method"
                                name="payment_method"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >
                                <option value="">Select Payment Method</option>

                                @foreach ([
                                    'cash' => 'Cash',
                                    'card' => 'Card',
                                    'upi' => 'UPI',
                                    'bank_transfer' => 'Bank Transfer',
                                    'cheque' => 'Cheque',
                                    'other' => 'Other',
                                ] as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        {{ old('payment_method') === $value ? 'selected' : '' }}
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    {{-- Status & Reference Number --}}
                    <div class="grid gap-6 md:grid-cols-2">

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
                                    'pending' => 'Pending',
                                    'paid' => 'Paid',
                                    'partially_paid' => 'Partially Paid',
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
                        </div>

                        {{-- Reference Number --}}
                        <div>
                            <label
                                for="reference_number"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Reference Number
                            </label>

                            <input
                                type="text"
                                id="reference_number"
                                name="reference_number"
                                value="{{ old('reference_number') }}"
                                placeholder="Invoice / receipt / transaction number"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            >
                        </div>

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
                            placeholder="Additional notes about this expense..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >{{ old('notes') }}</textarea>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 border-t pt-6">

                        <a
                            href="{{ route('expenses.index') }}"
                            class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="rounded-md bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800"
                        >
                            Create Expense
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
