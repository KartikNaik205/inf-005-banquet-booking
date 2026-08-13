<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Payments
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage and track all recorded payments.
                </p>
            </div>

            <a
                href="{{ route('payments.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                Record Payment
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


            {{-- Page Summary --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Payment Records
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                View and manage all customer payment transactions.
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            {{ $payments->total() }} payment(s)
                        </div>

                    </div>

                </div>

            </div>


            {{-- Payment Table --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                @if ($payments->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    {{-- Payment --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Payment
                                    </th>

                                    {{-- Customer --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Customer
                                    </th>

                                    {{-- Booking --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Booking
                                    </th>

                                    {{-- Payment Date --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Payment Date
                                    </th>

                                    {{-- Amount --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Amount
                                    </th>

                                    {{-- Payment Type --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Payment Type
                                    </th>

                                    {{-- Method --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Method
                                    </th>

                                    {{-- Status --}}
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Status
                                    </th>

                                    {{-- Actions --}}
                                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-200 bg-white">

                                @foreach ($payments as $payment)

                                    <tr class="transition hover:bg-gray-50">

                                        {{-- Payment --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="font-semibold text-gray-900">
                                                {{ $payment->payment_code }}
                                            </div>

                                            @if ($payment->invoice)
                                                <div class="text-xs text-gray-500">
                                                    {{ $payment->invoice->invoice_code }}
                                                </div>
                                            @endif

                                        </td>


                                        {{-- Customer --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="font-medium text-gray-900">
                                                {{ $payment->customer?->name ?? 'N/A' }}
                                            </div>

                                            @if ($payment->customer?->phone)
                                                <div class="text-xs text-gray-500">
                                                    {{ $payment->customer->phone }}
                                                </div>
                                            @endif

                                        </td>


                                        {{-- Booking --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="font-medium text-gray-900">
                                                {{ $payment->booking?->booking_code ?? 'Booking #' . $payment->booking_id }}
                                            </div>

                                        </td>


                                        {{-- Payment Date --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}

                                        </td>


                                        {{-- Amount --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <span class="font-semibold text-gray-900">
                                                ₹{{ number_format($payment->amount, 2) }}
                                            </span>

                                        </td>


                                        {{-- Payment Type --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                            {{ ucwords(str_replace('_', ' ', $payment->payment_type)) }}

                                        </td>


                                        {{-- Payment Method --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                            {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}

                                        </td>


                                        {{-- Status --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            @php
                                                $statusClasses = match ($payment->status) {
                                                    'completed' => 'bg-green-100 text-green-700',
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'failed' => 'bg-red-100 text-red-700',
                                                    'refunded' => 'bg-gray-100 text-gray-700',
                                                    default => 'bg-gray-100 text-gray-700',
                                                };
                                            @endphp

                                            <span
                                                class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses }}"
                                            >
                                                {{ ucfirst($payment->status) }}
                                            </span>

                                        </td>


                                        {{-- Actions --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                            <a
                                                href="{{ route('payments.show', $payment) }}"
                                                class="mr-3 font-medium text-slate-700 hover:text-slate-900"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="{{ route('payments.edit', $payment) }}"
                                                class="mr-3 font-medium text-blue-600 hover:text-blue-800"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('payments.destroy', $payment) }}"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this payment?');"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="font-medium text-red-600 hover:text-red-800"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- Pagination --}}
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $payments->links() }}
                    </div>


                @else

                    {{-- Empty State --}}
                    <div class="px-6 py-12 text-center">

                        <h3 class="text-lg font-semibold text-gray-900">
                            No payments yet
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Record your first payment to see it listed here.
                        </p>

                        <a
                            href="{{ route('payments.create') }}"
                            class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Record Payment
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>