<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Booking Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View booking and event information.
                </p>
            </div>

            <div class="flex items-center gap-3">

                {{-- Edit Booking --}}
                <a
                    href="{{ route('bookings.edit', $booking) }}"
                    class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Edit Booking
                </a>

                {{-- Back to Bookings --}}
                <a
                    href="{{ route('bookings.index') }}"
                    class="inline-flex shrink-0 items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                >
                    Back to Bookings
                </a>

            </div>

        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif


            {{-- =========================================================
                 BOOKING OVERVIEW
            ========================================================== --}}

            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="p-6">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <h1 class="text-2xl font-semibold text-gray-900">
                                {{ $booking->event_name }}
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                Booking Code:
                                <span class="font-mono font-semibold text-slate-700">
                                    {{ $booking->booking_code }}
                                </span>
                            </p>

                        </div>


                        <div class="sm:text-right">

                            @php
                                $statusClasses = [
                                    'enquiry' => 'bg-gray-100 text-gray-700',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'completed' => 'bg-blue-100 text-blue-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];

                                $paymentClasses = [
                                    'unpaid' => 'bg-red-100 text-red-800',
                                    'partial' => 'bg-yellow-100 text-yellow-800',
                                    'paid' => 'bg-green-100 text-green-800',
                                    'refunded' => 'bg-purple-100 text-purple-800',
                                ];

                                $statusClass =
                                    $statusClasses[$booking->status]
                                    ?? 'bg-gray-100 text-gray-700';

                                $paymentClass =
                                    $paymentClasses[$booking->payment_status]
                                    ?? 'bg-gray-100 text-gray-700';
                            @endphp


                            <span
                                class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusClass }}"
                            >
                                {{ ucfirst($booking->status ?? 'Unknown') }}
                            </span>


                            <div class="mt-2">

                                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Payment
                                </span>

                                <span
                                    class="ml-2 inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $paymentClass }}"
                                >
                                    {{ ucfirst($booking->payment_status ?? 'Unknown') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 CUSTOMER & HALL INFORMATION
            ========================================================== --}}

            <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">


                {{-- Customer Information --}}
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-6 py-5">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Customer Information
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Customer associated with this booking.
                        </p>

                    </div>


                    <div class="space-y-5 p-6">

                        {{-- Customer Name --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Customer Name
                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $booking->customer?->name ?? 'N/A' }}
                            </p>

                        </div>


                        {{-- Customer Code --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Customer Code
                            </p>

                            <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
                                {{ $booking->customer?->customer_code ?? 'N/A' }}
                            </p>

                        </div>


                        {{-- Email --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Email
                            </p>

                            <p class="mt-1 text-sm text-gray-900">
                                {{ $booking->customer?->email ?? 'N/A' }}
                            </p>

                        </div>


                        {{-- Phone --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Phone
                            </p>

                            <p class="mt-1 text-sm text-gray-900">
                                {{ $booking->customer?->phone ?? 'N/A' }}
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Hall Information --}}
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-6 py-5">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Hall Information
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Banquet hall assigned to this booking.
                        </p>

                    </div>


                    <div class="space-y-5 p-6">

                        {{-- Hall Name --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Hall Name
                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $booking->hall?->name ?? 'N/A' }}
                            </p>

                        </div>


                        {{-- Hall Code --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Hall Code
                            </p>

                            <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
                                {{ $booking->hall?->hall_code ?? 'N/A' }}
                            </p>

                        </div>


                        {{-- Capacity --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Capacity
                            </p>

                            <p class="mt-1 text-sm text-gray-900">
                                {{ $booking->hall?->capacity ?? 'N/A' }}
                            </p>

                        </div>


                        {{-- Hall Type --}}
                        <div>

                            <p class="text-sm font-medium text-gray-500">
                                Hall Type
                            </p>

                            <p class="mt-1 text-sm text-gray-900">
                                {{ $booking->hall?->hall_type ?? 'N/A' }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 EVENT SCHEDULE
            ========================================================== --}}

            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Event Schedule
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Event date, duration, guest count and timings.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-3">

                    {{-- Event Type --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Event Type
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $booking->event_type ?: 'N/A' }}
                        </p>

                    </div>


                    {{-- Start Date --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Start Date
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">

                            @if ($booking->start_date)
                                {{ $booking->start_date->format('d M Y') }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>


                    {{-- End Date --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            End Date
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">

                            @if ($booking->end_date)
                                {{ $booking->end_date->format('d M Y') }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>


                    {{-- Duration --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Duration
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">

                            @if ($booking->number_of_days)
                                {{ $booking->number_of_days }}
                                {{ $booking->number_of_days == 1 ? 'day' : 'days' }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>


                    {{-- Guest Count --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Guest Count
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $booking->guest_count !== null ? number_format($booking->guest_count) : 'N/A' }}
                        </p>

                    </div>


                    {{-- Start Time --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Start Time
                        </p>

                        <p class="mt-1 text-sm text-gray-900">

                            @if ($booking->start_time)
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>


                    {{-- End Time --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            End Time
                        </p>

                        <p class="mt-1 text-sm text-gray-900">

                            @if ($booking->end_time)
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 PRICING INFORMATION
            ========================================================== --}}

            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Pricing Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Breakdown of booking charges and total amount.
                    </p>

                </div>


                <div class="p-6">

                    <div class="space-y-4">


                        {{-- Price Per Day --}}
                        <div class="flex items-center justify-between">

                            <span class="text-sm text-gray-600">
                                Price Per Day
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                ₹{{ number_format((float) ($booking->price_per_day ?? 0), 2) }}
                            </span>

                        </div>


                        {{-- Number of Days --}}
                        <div class="flex items-center justify-between">

                            <span class="text-sm text-gray-600">
                                Number of Days
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                {{ $booking->number_of_days ?? 1 }}
                            </span>

                        </div>


                        {{-- Hall Charges --}}
                        <div class="flex items-center justify-between">

                            <span class="text-sm text-gray-600">
                                Hall Charges
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                ₹{{ number_format(
                                    (float) ($booking->price_per_day ?? 0)
                                    * (int) ($booking->number_of_days ?? 1),
                                    2
                                ) }}
                            </span>

                        </div>


                        {{-- Additional Charges --}}
                        <div class="flex items-center justify-between">

                            <span class="text-sm text-gray-600">
                                Additional Charges
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                ₹{{ number_format((float) ($booking->additional_charges ?? 0), 2) }}
                            </span>

                        </div>


                        {{-- Discount --}}
                        <div class="flex items-center justify-between">

                            <span class="text-sm text-gray-600">
                                Discount
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                - ₹{{ number_format((float) ($booking->discount ?? 0), 2) }}
                            </span>

                        </div>


                        {{-- Total --}}
                        <div class="border-t border-gray-200 pt-4">

                            <div class="flex items-center justify-between">

                                <span class="text-lg font-semibold text-gray-900">
                                    Total Amount
                                </span>

                                <span class="text-xl font-bold text-slate-900">
                                    ₹{{ number_format((float) ($booking->total_amount ?? 0), 2) }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 STATUS INFORMATION
            ========================================================== --}}

            <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">


                {{-- Booking Status --}}
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-6 py-5">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Booking Status
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Current status of the booking.
                        </p>

                    </div>


                    <div class="p-6">

                        <p class="text-sm font-medium text-gray-500">
                            Current Status
                        </p>

                        <div class="mt-2">

                            <span
                                class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusClass }}"
                            >
                                {{ ucfirst($booking->status ?? 'Unknown') }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Payment Status --}}
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-6 py-5">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Payment Status
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Current payment status of the booking.
                        </p>

                    </div>


                    <div class="p-6">

                        <p class="text-sm font-medium text-gray-500">
                            Current Payment Status
                        </p>

                        <div class="mt-2">

                            <span
                                class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $paymentClass }}"
                            >
                                {{ ucfirst($booking->payment_status ?? 'Unknown') }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 ADDITIONAL INFORMATION
            ========================================================== --}}

            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Additional Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Special requirements and internal booking notes.
                    </p>

                </div>


                <div class="space-y-5 p-6">


                    {{-- Special Requirements --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Special Requirements
                        </p>

                        @if ($booking->special_requirements)

                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700">
                                {{ $booking->special_requirements }}
                            </p>

                        @else

                            <p class="mt-1 text-sm text-gray-500">
                                None specified.
                            </p>

                        @endif

                    </div>


                    {{-- Notes --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Notes
                        </p>

                        @if ($booking->notes)

                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700">
                                {{ $booking->notes }}
                            </p>

                        @else

                            <p class="mt-1 text-sm text-gray-500">
                                No notes added.
                            </p>

                        @endif

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 RECORD INFORMATION
            ========================================================== --}}

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Record Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        System record details.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">


                    {{-- Booking ID --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Booking ID
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            #{{ $booking->id }}
                        </p>

                    </div>


                    {{-- Booking Code --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Booking Code
                        </p>

                        <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
                            {{ $booking->booking_code }}
                        </p>

                    </div>


                    {{-- Created At --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Created At
                        </p>

                        <p class="mt-1 text-sm text-gray-900">

                            @if ($booking->created_at)
                                {{ $booking->created_at->format('d M Y, h:i A') }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>


                    {{-- Updated At --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Last Updated
                        </p>

                        <p class="mt-1 text-sm text-gray-900">

                            @if ($booking->updated_at)
                                {{ $booking->updated_at->format('d M Y, h:i A') }}
                            @else
                                N/A
                            @endif

                        </p>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 BOTTOM ACTIONS
            ========================================================== --}}

            <div class="mt-6 flex items-center justify-end gap-3">

                <a
                    href="{{ route('bookings.index') }}"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                >
                    Back to Bookings
                </a>

                <a
                    href="{{ route('bookings.edit', $booking) }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Edit Booking
                </a>

            </div>

        </div>

    </div>

</x-app-layout>