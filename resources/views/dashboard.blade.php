<x-app-layout>

    {{-- =========================================================
         DASHBOARD CONTENT
    ========================================================== --}}

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- =================================================
                 INDIAN CURRENCY FORMATTER
            ================================================== --}}

            @php
                $formatInr = function ($amount) {
                    $amount = number_format((float) ($amount ?? 0), 2, '.', '');

                    [$integer, $decimal] = explode('.', $amount);

                    $sign = '';

                    if (str_starts_with($integer, '-')) {
                        $sign = '-';
                        $integer = ltrim($integer, '-');
                    }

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

                    return $sign . $integer . '.' . $decimal;
                };
            @endphp


            {{-- =================================================
                 WELCOME SECTION
            ================================================== --}}

            <div class="mb-8">

                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Good morning, {{ auth()->user()->name }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Here's what's happening today.
                </p>

            </div>


            {{-- =================================================
                 STATISTICS
            ================================================== --}}

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Bookings --}}

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Bookings
                    </p>

                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        {{ $totalBookings }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        All reservations
                    </p>

                </div>


                {{-- Events --}}

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Events
                    </p>

                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        {{ $upcomingEvents }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Upcoming events
                    </p>

                </div>


                {{-- Revenue --}}

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Revenue
                    </p>

                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        &#8377;{{ $formatInr($totalRevenue) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Completed payments
                    </p>

                </div>


                {{-- Pending --}}

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                    <p class="text-sm font-medium text-slate-500">
                        Pending
                    </p>

                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        &#8377;{{ $formatInr($pendingPayments) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Outstanding balance
                    </p>

                </div>

            </div>


            {{-- =================================================
                 UPCOMING EVENTS
            ================================================== --}}

            <div class="mt-8 rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- Header --}}

                <div class="border-b border-slate-200 p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <h2 class="text-lg font-semibold text-slate-900">
                                Upcoming Events
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Scheduled events and reservations
                            </p>

                        </div>


                        @if ($upcomingEventList->count())

                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                {{ $upcomingEventList->count() }}
                                {{ $upcomingEventList->count() === 1 ? 'event' : 'events' }}
                            </span>

                        @endif

                    </div>

                </div>


                {{-- Event List --}}

                <div class="p-6">

                    @if ($upcomingEventList->count())

                        <div class="divide-y divide-slate-100">

                            @foreach ($upcomingEventList as $event)

                                {{-- =================================================
                                     SINGLE UPCOMING EVENT
                                ================================================== --}}

                                <div class="flex items-center justify-between gap-12 py-7 first:pt-0 last:pb-0">

                                    {{-- =============================================
                                         LEFT SIDE
                                    ============================================== --}}

                                    <div class="min-w-0 flex-1">

                                        {{-- Event Name + Status --}}

                                        <div class="flex flex-wrap items-center gap-3">

                                            <p class="font-medium text-slate-900">
                                                {{ $event->event_name ?? 'Unnamed Event' }}
                                            </p>

                                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600">
                                                {{ ucfirst($event->status ?? 'N/A') }}
                                            </span>

                                        </div>


                                        {{-- Booking Code + Hall --}}

                                        <p class="mt-2 text-sm text-slate-500">

                                            {{ $event->booking_code }}

                                            @if ($event->hall)
                                                · {{ $event->hall->name }}
                                            @endif

                                        </p>

                                    </div>


                                    {{-- =============================================
                                         RIGHT SIDE
                                    ============================================== --}}

                                    <div class="w-[48%] shrink-0">

                                        {{-- Date --}}

                                        @if ($event->start_date)

                                            <div>

                                                <p class="text-xs font-medium text-slate-400">
                                                    Date
                                                </p>

                                                <p class="mt-1 font-medium text-slate-800">

                                                    {{ $event->start_date->format('d M Y') }}

                                                    @if (
                                                        $event->end_date &&
                                                        $event->end_date->format('Y-m-d') !==
                                                        $event->start_date->format('Y-m-d')
                                                    )

                                                        -
                                                        {{ $event->end_date->format('d M Y') }}

                                                    @endif

                                                </p>

                                            </div>

                                        @endif


                                        {{-- Duration --}}

                                        @if ($event->number_of_days)

                                            <p class="mt-3 text-sm text-slate-500">

                                                <span class="text-xs text-slate-400">
                                                    Duration:
                                                </span>

                                                <span class="ml-1 font-medium text-slate-800">
                                                    {{ $event->number_of_days }}
                                                    {{ $event->number_of_days == 1 ? 'Day' : 'Days' }}
                                                </span>

                                            </p>

                                        @endif


                                        {{-- Time --}}

                                        @if ($event->start_time)

                                            <p class="mt-1 text-sm text-slate-500">

                                                <span class="text-xs text-slate-400">
                                                    Time:
                                                </span>

                                                <span class="ml-1 font-medium text-slate-800">

                                                    {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}

                                                    @if ($event->end_time)

                                                        -
                                                        {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}

                                                    @endif

                                                </span>

                                            </p>

                                        @endif

                                    </div>

                                </div>

                            @endforeach

                        </div>


                        {{-- View All --}}

                        <div class="mt-5 border-t border-slate-100 pt-4">

                            <a
                                href="{{ route('bookings.index') }}"
                                class="text-sm font-medium text-slate-700 transition hover:text-slate-950"
                            >
                                View all bookings →
                            </a>

                        </div>

                    @else

                        <div class="py-10 text-center">

                            <p class="text-sm text-slate-500">
                                No upcoming events.
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Scheduled events will appear here.
                            </p>

                        </div>

                    @endif

                </div>

            </div>


            {{-- =================================================
                 RECENT BOOKINGS + FINANCIAL OVERVIEW
            ================================================== --}}

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">


                {{-- =================================================
                     RECENT BOOKINGS
                ================================================== --}}

                <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">

                    <div class="border-b border-slate-200 p-6">

                        <div class="flex items-center justify-between">

                            <div>

                                <h2 class="text-lg font-semibold text-slate-900">
                                    Recent Bookings
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Latest banquet reservations
                                </p>

                            </div>


                            @if ($recentBookings->count())

                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                    {{ $recentBookings->count() }}
                                </span>

                            @endif

                        </div>

                    </div>


                    <div class="p-6">

                        @if ($recentBookings->count())

                            <div class="divide-y divide-slate-100">

                                @foreach ($recentBookings as $booking)

                                    <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">

                                        <div class="min-w-0">

                                            <div class="flex flex-wrap items-center gap-3">

                                                <p class="font-medium text-slate-900">
                                                    {{ $booking->booking_code }}
                                                </p>

                                                <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600">
                                                    {{ ucfirst($booking->status ?? 'N/A') }}
                                                </span>

                                            </div>


                                            <p class="mt-1 text-sm text-slate-500">

                                                {{ $booking->customer?->name ?? 'No customer' }}

                                                @if ($booking->hall)
                                                    · {{ $booking->hall->name }}
                                                @endif

                                            </p>


                                            <p class="mt-1 text-xs text-slate-400">

                                                @if ($booking->start_date)

                                                    {{ $booking->start_date->format('d M Y') }}

                                                    @if (
                                                        $booking->end_date &&
                                                        $booking->end_date->format('Y-m-d') !==
                                                        $booking->start_date->format('Y-m-d')
                                                    )

                                                        -
                                                        {{ $booking->end_date->format('d M Y') }}

                                                    @endif

                                                @else

                                                    Date not set

                                                @endif

                                            </p>

                                        </div>


                                        <div class="shrink-0 text-right">

                                            <p class="font-semibold text-slate-900">
                                                &#8377;{{ $formatInr($booking->total_amount ?? 0) }}
                                            </p>

                                            <a
                                                href="{{ route('bookings.show', $booking) }}"
                                                class="mt-1 inline-block text-xs font-medium text-slate-600 hover:text-slate-950"
                                            >
                                                View
                                            </a>

                                        </div>

                                    </div>

                                @endforeach

                            </div>


                            <div class="mt-5 border-t border-slate-100 pt-4">

                                <a
                                    href="{{ route('bookings.index') }}"
                                    class="text-sm font-medium text-slate-700 hover:text-slate-950"
                                >
                                    View all bookings →
                                </a>

                            </div>

                        @else

                            <div class="py-10 text-center">

                                <p class="text-sm text-slate-500">
                                    No bookings have been created yet.
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    New reservations will appear here.
                                </p>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- =================================================
                     FINANCIAL OVERVIEW
                ================================================== --}}

                <div class="rounded-xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-200 p-6">

                        <h2 class="text-lg font-semibold text-slate-900">
                            Financial Overview
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Current financial position
                        </p>

                    </div>


                    <div class="divide-y divide-slate-100">

                        <div class="p-6">

                            <p class="text-sm text-slate-500">
                                Completed Revenue
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                &#8377;{{ $formatInr($totalRevenue) }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Completed payments
                            </p>

                        </div>


                        <div class="p-6">

                            <p class="text-sm text-slate-500">
                                Total Expenses
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                &#8377;{{ $formatInr($totalExpenses) }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Recorded expenses
                            </p>

                        </div>


                        <div class="p-6">

                            <p class="text-sm text-slate-500">
                                Net Revenue
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                &#8377;{{ $formatInr($netRevenue) }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Revenue minus expenses
                            </p>

                        </div>


                        <div class="p-6">

                            <a
                                href="{{ route('reports.index') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800"
                            >
                                View Detailed Reports
                            </a>

                            <p class="mt-2 text-xs text-slate-400">
                                Detailed business and financial analysis
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 RECENT PAYMENTS
            ================================================== --}}

            <div class="mt-8 rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <h2 class="text-lg font-semibold text-slate-900">
                                Recent Payments
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Latest recorded payment transactions
                            </p>

                        </div>


                        <a
                            href="{{ route('payments.index') }}"
                            class="text-sm font-medium text-slate-700 hover:text-slate-950"
                        >
                            View all →
                        </a>

                    </div>

                </div>


                <div class="p-6">

                    @if ($recentPayments->count())

                        <div class="divide-y divide-slate-100">

                            @foreach ($recentPayments as $payment)

                                <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-3">

                                            <p class="font-medium text-slate-900">
                                                {{ $payment->payment_code }}
                                            </p>

                                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600">
                                                {{ ucfirst($payment->status ?? 'N/A') }}
                                            </span>

                                        </div>


                                        <p class="mt-1 text-sm text-slate-500">

                                            {{ $payment->customer?->name ?? 'No customer' }}

                                            @if ($payment->payment_method)
                                                · {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                            @endif

                                        </p>


                                        <p class="mt-1 text-xs text-slate-400">

                                            @if ($payment->payment_date)
                                                {{ $payment->payment_date->format('d M Y') }}
                                            @else
                                                Date not set
                                            @endif

                                        </p>

                                    </div>


                                    <div class="shrink-0 text-right">

                                        <p class="font-semibold text-slate-900">
                                            &#8377;{{ $formatInr($payment->amount ?? 0) }}
                                        </p>

                                        @if ($payment->transaction_reference)

                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $payment->transaction_reference }}
                                            </p>

                                        @endif

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="py-10 text-center">

                            <p class="text-sm text-slate-500">
                                No payments have been recorded yet.
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Payment transactions will appear here.
                            </p>

                        </div>

                    @endif

                </div>

            </div>


            {{-- =================================================
                 QUICK ACTIONS
            ================================================== --}}

            <div class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

                <div>

                    <h2 class="text-lg font-semibold text-slate-900">
                        Quick Actions
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Common banquet management operations
                    </p>

                </div>


                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Add Customer --}}

                    <a
                        href="{{ route('customers.create') }}"
                        class="rounded-lg border border-slate-200 p-5 transition hover:border-slate-400 hover:bg-slate-50"
                    >

                        <p class="font-medium text-slate-900">
                            Add Customer
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Register a new customer
                        </p>

                    </a>


                    {{-- New Booking --}}

                    <a
                        href="{{ route('bookings.create') }}"
                        class="rounded-lg border border-slate-200 p-5 transition hover:border-slate-400 hover:bg-slate-50"
                    >

                        <p class="font-medium text-slate-900">
                            New Booking
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Create a reservation
                        </p>

                    </a>


                    {{-- Add Hall --}}

                    <a
                        href="{{ route('halls.create') }}"
                        class="rounded-lg border border-slate-200 p-5 transition hover:border-slate-400 hover:bg-slate-50"
                    >

                        <p class="font-medium text-slate-900">
                            Add Hall
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Configure a banquet hall
                        </p>

                    </a>


                    {{-- Detailed Reports --}}

                    <a
                        href="{{ route('reports.index') }}"
                        class="rounded-lg border border-slate-200 p-5 transition hover:border-slate-400 hover:bg-slate-50"
                    >

                        <p class="font-medium text-slate-900">
                            View Reports
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Analyze business performance
                        </p>

                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>