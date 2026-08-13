<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Reports & Analytics
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Banquet business performance and financial analysis
                </p>
            </div>

            <div class="text-sm text-gray-500">
                Generated {{ now()->format('d M Y') }}
            </div>
        </div>
    </x-slot>


    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- =====================================================
                 INDIAN RUPEE NUMBER FORMATTER
            ====================================================== --}}

            @php
                $formatRupees = function ($value) {

                    $value = (float) ($value ?? 0);

                    $isNegative = $value < 0;

                    $value = abs($value);

                    $formatted = number_format($value, 2, '.', '');

                    [$integer, $decimal] = explode('.', $formatted);

                    if (strlen($integer) > 3) {

                        $lastThree = substr($integer, -3);
                        $remaining = substr($integer, 0, -3);

                        $remaining = preg_replace(
                            '/\B(?=(\d{2})+(?!\d))/',
                            ',',
                            $remaining
                        );

                        $integer = $remaining . ',' . $lastThree;
                    }

                    return ($isNegative ? '-' : '') . $integer . '.' . $decimal;
                };
            @endphp


            {{-- =====================================================
                 FINANCIAL OVERVIEW
            ====================================================== --}}

            <div>

                <div class="mb-4">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Financial Overview
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Current revenue, expenses and outstanding balances
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Completed Revenue --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Completed Revenue
                        </p>

                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            &#8377;{{ $formatRupees($totalRevenue) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Completed payments
                        </p>

                    </div>


                    {{-- Total Expenses --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Total Expenses
                        </p>

                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            &#8377;{{ $formatRupees($totalExpenses) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Recorded expenses
                        </p>

                    </div>


                    {{-- Net Revenue --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Net Revenue
                        </p>

                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            &#8377;{{ $formatRupees($netRevenue) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Revenue minus expenses
                        </p>

                    </div>


                    {{-- Outstanding Payments --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Outstanding Payments
                        </p>

                        <p class="mt-2 text-2xl font-bold text-gray-900">
                            &#8377;{{ $formatRupees($outstandingPayments) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Remaining invoice balances
                        </p>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 BOOKING OVERVIEW
            ====================================================== --}}

            <div class="mt-8">

                <div class="mb-4">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Booking Overview
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Current reservation and event activity
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Total Bookings --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Total Bookings
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $totalBookings }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            All reservations
                        </p>

                    </div>


                    {{-- Confirmed --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Confirmed
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $confirmedBookings }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Confirmed reservations
                        </p>

                    </div>


                    {{-- Pending --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Pending
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $pendingBookings }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Awaiting confirmation
                        </p>

                    </div>


                    {{-- Upcoming --}}

                    <div class="rounded-lg bg-white p-6 shadow-sm">

                        <p class="text-sm font-medium text-gray-500">
                            Upcoming
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $upcomingBookings }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Future reservations
                        </p>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 PERFORMANCE ANALYSIS
            ====================================================== --}}

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">


                {{-- Event Type Analysis --}}

                <div class="rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 p-6">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Bookings by Event Type
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Distribution of reservations by event type
                        </p>

                    </div>


                    <div class="p-6">

                        @if ($bookingsByEventType->count())

                            <div class="space-y-4">

                                @foreach ($bookingsByEventType as $eventType)

                                    @php
                                        $eventPercentage = $totalBookings > 0
                                            ? ($eventType->total / $totalBookings) * 100
                                            : 0;
                                    @endphp

                                    <div>

                                        <div class="mb-1 flex items-center justify-between">

                                            <span class="text-sm font-medium text-gray-700">
                                                {{ $eventType->event_type }}
                                            </span>

                                            <span class="text-sm font-semibold text-gray-900">
                                                {{ $eventType->total }}
                                            </span>

                                        </div>


                                        <div class="h-2 overflow-hidden rounded-full bg-gray-100">

                                            <div
                                                class="h-full rounded-full bg-slate-700"
                                                style="width: {{ min($eventPercentage, 100) }}%"
                                            ></div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="py-8 text-center text-sm text-gray-500">
                                No event type data available.
                            </div>

                        @endif

                    </div>

                </div>


                {{-- Expense Category Analysis --}}

                <div class="rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 p-6">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Expenses by Category
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Breakdown of recorded operational expenses
                        </p>

                    </div>


                    <div class="p-6">

                        @if ($expensesByCategory->count())

                            <div class="space-y-4">

                                @foreach ($expensesByCategory as $category)

                                    @php
                                        $expensePercentage = $totalExpenses > 0
                                            ? ($category->total / $totalExpenses) * 100
                                            : 0;
                                    @endphp

                                    <div>

                                        <div class="mb-1 flex items-center justify-between">

                                            <span class="text-sm font-medium text-gray-700">
                                                {{ $category->category }}
                                            </span>

                                            <span class="text-sm font-semibold text-gray-900">
                                                &#8377;{{ $formatRupees($category->total) }}
                                            </span>

                                        </div>


                                        <div class="h-2 overflow-hidden rounded-full bg-gray-100">

                                            <div
                                                class="h-full rounded-full bg-slate-700"
                                                style="width: {{ min($expensePercentage, 100) }}%"
                                            ></div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="py-8 text-center text-sm text-gray-500">
                                No expense data available.
                            </div>

                        @endif

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 HALL PERFORMANCE
            ====================================================== --}}

            <div class="mt-8 rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Hall Performance
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Number of bookings associated with each hall
                    </p>

                </div>


                <div class="p-6">

                    @if ($bookingsByHall->count())

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <thead>

                                    <tr>

                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Hall
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Bookings
                                        </th>

                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-gray-100">

                                    @foreach ($bookingsByHall as $hallData)

                                        <tr>

                                            <td class="px-4 py-4 text-sm font-medium text-gray-900">
                                                {{ $hallData->hall?->name ?? 'Unknown Hall' }}
                                            </td>

                                            <td class="px-4 py-4 text-right text-sm font-semibold text-gray-900">
                                                {{ $hallData->total }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="py-8 text-center text-sm text-gray-500">
                            No hall booking data available.
                        </div>

                    @endif

                </div>

            </div>


            {{-- =====================================================
                 MONTHLY FINANCIAL PERFORMANCE
            ====================================================== --}}

            <div class="mt-8 rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Monthly Financial Performance
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Revenue and expenses recorded by month
                    </p>

                </div>


                <div class="p-6">

                    @php
                        $monthlyData = collect();

                        foreach ($monthlyRevenue as $revenue) {

                            $monthlyData->put($revenue->month, [
                                'revenue' => (float) $revenue->total,
                                'expenses' => 0,
                            ]);

                        }

                        foreach ($monthlyExpenses as $expense) {

                            $existing = $monthlyData->get($expense->month, [
                                'revenue' => 0,
                                'expenses' => 0,
                            ]);

                            $existing['expenses'] = (float) $expense->total;

                            $monthlyData->put($expense->month, $existing);

                        }

                        $monthlyData = $monthlyData->sortKeys();
                    @endphp


                    @if ($monthlyData->count())

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <thead>

                                    <tr>

                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Month
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Revenue
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Expenses
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Net
                                        </th>

                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-gray-100">

                                    @foreach ($monthlyData as $month => $data)

                                        @php
                                            $monthlyNet = $data['revenue'] - $data['expenses'];
                                        @endphp

                                        <tr>

                                            <td class="px-4 py-4 text-sm font-medium text-gray-900">
                                                {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}
                                            </td>


                                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                                &#8377;{{ $formatRupees($data['revenue']) }}
                                            </td>


                                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                                &#8377;{{ $formatRupees($data['expenses']) }}
                                            </td>


                                            <td class="px-4 py-4 text-right text-sm font-semibold {{ $monthlyNet >= 0 ? 'text-gray-900' : 'text-red-600' }}">
                                                &#8377;{{ $formatRupees($monthlyNet) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="py-8 text-center text-sm text-gray-500">
                            No monthly financial data available.
                        </div>

                    @endif

                </div>

            </div>


            {{-- =====================================================
                 RECENT PAYMENTS & EXPENSES
            ====================================================== --}}

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">


                {{-- Recent Payments --}}

                <div class="rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 p-6">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Recent Payments
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Latest payment transactions
                        </p>

                    </div>


                    <div class="p-6">

                        @if ($recentPayments->count())

                            <div class="divide-y divide-gray-100">

                                @foreach ($recentPayments as $payment)

                                    <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">

                                        <div class="min-w-0">

                                            <p class="font-medium text-gray-900">
                                                {{ $payment->payment_code }}
                                            </p>

                                            <p class="mt-1 truncate text-sm text-gray-500">
                                                {{ $payment->customer?->name ?? 'No customer' }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                {{ $payment->payment_date?->format('d M Y') ?? 'Date not set' }}
                                            </p>

                                        </div>


                                        <div class="shrink-0 text-right">

                                            <p class="font-semibold text-gray-900">
                                                &#8377;{{ $formatRupees($payment->amount ?? 0) }}
                                            </p>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="py-8 text-center text-sm text-gray-500">
                                No payment transactions recorded.
                            </div>

                        @endif

                    </div>

                </div>


                {{-- Recent Expenses --}}

                <div class="rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 p-6">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Recent Expenses
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Latest recorded operational expenses
                        </p>

                    </div>


                    <div class="p-6">

                        @if ($recentExpenses->count())

                            <div class="divide-y divide-gray-100">

                                @foreach ($recentExpenses as $expense)

                                    <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">

                                        <div class="min-w-0">

                                            <p class="font-medium text-gray-900">
                                                {{ $expense->expense_code }}
                                            </p>

                                            <p class="mt-1 truncate text-sm text-gray-500">
                                                {{ $expense->category ?? 'Other' }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                {{ $expense->expense_date?->format('d M Y') ?? 'Date not set' }}
                                            </p>

                                        </div>


                                        <div class="shrink-0 text-right">

                                            <p class="font-semibold text-gray-900">
                                                &#8377;{{ $formatRupees($expense->amount ?? 0) }}
                                            </p>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="py-8 text-center text-sm text-gray-500">
                                No expenses recorded.
                            </div>

                        @endif

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 REPORT FOOTER
            ====================================================== --}}

            <div class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-5">

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <p class="text-sm font-medium text-gray-700">
                            Report Summary
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Financial figures are calculated from completed payments
                            and recorded expenses.
                        </p>

                    </div>


                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                    >
                        ← Back to Dashboard
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>