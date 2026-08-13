<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">

        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Bookings & Events
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage banquet bookings, events, schedules, and reservations.
                </p>
            </div>

            <a
                href="{{ route('bookings.create') }}"
                class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                + New Booking & Event
            </a>

        </div>

    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Booking Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <h3 class="text-lg font-semibold text-gray-900">
                                Booking List
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $bookings->total() }}
                                {{ $bookings->total() === 1 ? 'booking' : 'bookings' }}
                                registered
                            </p>

                        </div>

                    </div>

                </div>


                @if ($bookings->count())

                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    {{-- Booking --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Booking
                                    </th>

                                    {{-- Customer --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Customer
                                    </th>

                                    {{-- Hall --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Hall
                                    </th>

                                    {{-- Event --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Event
                                    </th>

                                    {{-- Event Schedule --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Schedule
                                    </th>

                                    {{-- Amount --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Amount
                                    </th>

                                    {{-- Status --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Status
                                    </th>

                                    {{-- Actions --}}
                                    <th
                                        class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($bookings as $booking)

                                    <tr class="transition hover:bg-gray-50">

                                        {{-- Booking --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $booking->booking_code }}
                                            </div>

                                            <div class="mt-1 text-sm text-gray-500">
                                                ID #{{ $booking->id }}
                                            </div>

                                        </td>


                                        {{-- Customer --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $booking->customer->name ?? 'N/A' }}
                                            </div>

                                            @if ($booking->customer?->phone)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $booking->customer->phone }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Hall --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $booking->hall->name ?? 'N/A' }}
                                            </div>

                                            @if ($booking->hall?->hall_code)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $booking->hall->hall_code }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Event --}}
                                        <td class="px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $booking->event_name }}
                                            </div>

                                            @if ($booking->event_type)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $booking->event_type }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Event Schedule --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            @if ($booking->start_date)

                                                <div class="text-sm text-gray-900">

                                                    {{ $booking->start_date->format('d M Y') }}

                                                    @if ($booking->end_date)

                                                        @if (
                                                            $booking->start_date->format('Y-m-d')
                                                            !==
                                                            $booking->end_date->format('Y-m-d')
                                                        )

                                                            -
                                                            {{ $booking->end_date->format('d M Y') }}

                                                        @endif

                                                    @endif

                                                </div>

                                            @else

                                                <div class="text-sm text-gray-500">
                                                    Date not set
                                                </div>

                                            @endif


                                            @if ($booking->number_of_days)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $booking->number_of_days }}
                                                    {{ $booking->number_of_days == 1 ? 'day' : 'days' }}
                                                </div>

                                            @endif


                                            @if ($booking->start_time)

                                                <div class="mt-1 text-sm text-gray-500">

                                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }}

                                                    @if ($booking->end_time)

                                                        -
                                                        {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}

                                                    @endif

                                                </div>

                                            @endif

                                        </td>


                                        {{-- Amount --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                ₹{{ number_format((float) $booking->total_amount, 2) }}
                                            </div>

                                            <div class="mt-1 text-sm text-gray-500">
                                                {{ $booking->guest_count }}
                                                {{ $booking->guest_count == 1 ? 'guest' : 'guests' }}
                                            </div>

                                        </td>


                                        {{-- Status --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            @php

                                                $statusClasses = [
                                                    'enquiry' =>
                                                        'bg-gray-100 text-gray-700',

                                                    'pending' =>
                                                        'bg-yellow-100 text-yellow-800',

                                                    'confirmed' =>
                                                        'bg-green-100 text-green-800',

                                                    'completed' =>
                                                        'bg-blue-100 text-blue-800',

                                                    'cancelled' =>
                                                        'bg-red-100 text-red-800',
                                                ];

                                                $statusClass =
                                                    $statusClasses[$booking->status]
                                                    ?? 'bg-gray-100 text-gray-700';

                                            @endphp


                                            <span
                                                class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}"
                                            >
                                                {{ ucfirst($booking->status) }}
                                            </span>


                                            @if ($booking->payment_status)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ ucfirst($booking->payment_status) }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Actions --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                            {{-- View --}}
                                            <a
                                                href="{{ route('bookings.show', $booking) }}"
                                                class="mr-4 font-medium text-slate-700 transition hover:text-slate-900"
                                            >
                                                View
                                            </a>


                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('bookings.edit', $booking) }}"
                                                class="mr-4 font-medium text-gray-600 transition hover:text-gray-900"
                                            >
                                                Edit
                                            </a>


                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('bookings.destroy', $booking) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this booking?');"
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

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- Pagination --}}
                    @if ($bookings->hasPages())

                        <div class="border-t border-gray-200 px-6 py-4">
                            {{ $bookings->links() }}
                        </div>

                    @endif


                @else

                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2Z"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-4 text-lg font-semibold text-gray-900">
                            No bookings yet
                        </h3>


                        <p class="mt-2 text-sm text-gray-500">
                            Start by creating your first banquet booking and event.
                        </p>


                        <a
                            href="{{ route('bookings.create') }}"
                            class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            + Add Booking & Event
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>