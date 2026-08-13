<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Expenses
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Track and manage expenses associated with banquet bookings.
                </p>
            </div>

            <a
                href="{{ route('expenses.create') }}"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                Create Expense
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


            {{-- Expense Table Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                            <tr>

                                {{-- Expense --}}
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Expense
                                </th>

                                {{-- Booking --}}
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Booking
                                </th>

                                {{-- Vendor --}}
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Vendor
                                </th>

                                {{-- Category --}}
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Category
                                </th>

                                {{-- Date --}}
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Date
                                </th>

                                {{-- Amount --}}
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Amount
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

                            @forelse ($expenses as $expense)

                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'paid' => 'bg-green-100 text-green-700',
                                        'partially_paid' => 'bg-blue-100 text-blue-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];

                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'paid' => 'Paid',
                                        'partially_paid' => 'Partially Paid',
                                        'cancelled' => 'Cancelled',
                                    ];
                                @endphp


                                <tr class="transition hover:bg-gray-50">

                                    {{-- Expense --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        <div class="font-semibold text-gray-900">
                                            {{ $expense->expense_code }}
                                        </div>

                                        <div class="text-xs text-gray-500">
                                            {{ $expense->description
                                                ? \Illuminate\Support\Str::limit($expense->description, 35)
                                                : 'No description'
                                            }}
                                        </div>

                                    </td>


                                    {{-- Booking --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        @if ($expense->booking)

                                            <div class="font-medium text-gray-900">
                                                Booking #{{ $expense->booking->id }}
                                            </div>

                                        @else

                                            <span class="text-sm text-gray-500">
                                                —
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Vendor --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        <div class="font-medium text-gray-900">
                                            {{ $expense->vendor?->name ?? 'Internal / No Vendor' }}
                                        </div>

                                    </td>


                                    {{-- Category --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                        {{ $expense->category }}

                                    </td>


                                    {{-- Date --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                        {{ $expense->expense_date?->format('d M Y') ?? '—' }}

                                    </td>


                                    {{-- Amount --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        <span class="font-semibold text-gray-900">
                                            ₹{{ number_format((float) $expense->amount, 2) }}
                                        </span>

                                    </td>


                                    {{-- Status --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        <span
                                            class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses[$expense->status] ?? 'bg-gray-100 text-gray-700' }}"
                                        >
                                            {{ $statusLabels[$expense->status] ?? ucfirst(str_replace('_', ' ', $expense->status)) }}
                                        </span>

                                    </td>


                                    {{-- Actions --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                        <a
                                            href="{{ route('expenses.show', $expense) }}"
                                            class="mr-3 font-medium text-slate-700 hover:text-slate-900"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('expenses.edit', $expense) }}"
                                            class="mr-3 font-medium text-blue-600 hover:text-blue-800"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('expenses.destroy', $expense) }}"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this expense?');"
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


                            @empty

                                {{-- Empty State --}}
                                <tr>

                                    <td
                                        colspan="8"
                                        class="px-6 py-12 text-center"
                                    >

                                        <h3 class="text-lg font-semibold text-gray-900">
                                            No expenses found
                                        </h3>

                                        <p class="mt-2 text-sm text-gray-500">
                                            Start by recording your first expense.
                                        </p>

                                        <a
                                            href="{{ route('expenses.create') }}"
                                            class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                                        >
                                            Create Expense
                                        </a>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($expenses->hasPages())

                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $expenses->links() }}
                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>