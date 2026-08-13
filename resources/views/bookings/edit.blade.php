<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('bookings.show', $booking) }}"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg
                               border border-slate-200 bg-white text-slate-500
                               hover:bg-slate-50 hover:text-slate-700 transition"
                        title="Back"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"
                            />
                        </svg>
                    </a>

                    <div>
                        <h2 class="text-xl font-semibold text-slate-900 leading-tight">
                            Edit Booking
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Update booking details and event schedule
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">
                    Booking #{{ $booking->id }}
                </span>
            </div>

        </div>
    </x-slot>


    <div class="py-8 bg-slate-50/60 min-h-screen">

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- =========================================================
                VALIDATION ERRORS
            ========================================================== --}}

            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4">

                    <div class="flex items-start gap-3">

                        <div class="flex-shrink-0 mt-0.5">
                            <svg
                                class="w-5 h-5 text-red-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4m0 4h.01M10.29 3.86l-8.82 15A2 2 0 003.2 22h17.6a2 2 0 001.73-3.14l-8.82-15a2 2 0 00-3.42 0z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-red-800">
                                Please correct the following errors
                            </h3>

                            <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                SUCCESS MESSAGE
            ========================================================== --}}

            @if (session('success'))

                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4">

                    <div class="flex items-center gap-3">

                        <div class="flex-shrink-0">
                            <svg
                                class="w-5 h-5 text-emerald-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>

                        <div class="text-sm font-medium text-emerald-800">
                            {{ session('success') }}
                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                MAIN FORM
            ========================================================== --}}

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <form
                    method="POST"
                    action="{{ route('bookings.update', $booking) }}"
                >

                    @csrf
                    @method('PUT')


                    {{-- =====================================================
                        BOOKING INFORMATION
                    ====================================================== --}}

                    <div class="px-6 py-7 border-b border-slate-200">

                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14H5V6a2 2 0 012-2z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Booking Information
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Update the customer, hall and event details.
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6">


                            {{-- Customer --}}
                            <div>

                                <label
                                    for="customer_id"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Customer
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="customer_id"
                                    name="customer_id"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >
                                    <option value="">
                                        Select Customer
                                    </option>

                                    @foreach ($customers as $customer)

                                        <option
                                            value="{{ $customer->id }}"
                                            {{ old('customer_id', $booking->customer_id) == $customer->id ? 'selected' : '' }}
                                        >
                                            {{ $customer->name }}
                                            — {{ $customer->customer_code }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('customer_id')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Hall --}}
                            <div>

                                <label
                                    for="hall_id"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Banquet Hall
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="hall_id"
                                    name="hall_id"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >
                                    <option value="">
                                        Select Hall
                                    </option>

                                    @foreach ($halls as $hall)

                                        <option
                                            value="{{ $hall->id }}"
                                            data-price="{{ $hall->price_per_day }}"
                                            {{ old('hall_id', $booking->hall_id) == $hall->id ? 'selected' : '' }}
                                        >
                                            {{ $hall->name }}
                                            — Capacity: {{ $hall->capacity }}
                                            — ₹{{ number_format($hall->price_per_day, 2) }}/day
                                        </option>

                                    @endforeach

                                </select>

                                @error('hall_id')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Event Name --}}
                            <div>

                                <label
                                    for="event_name"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Event Name
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="event_name"
                                    name="event_name"
                                    value="{{ old('event_name', $booking->event_name) }}"
                                    required
                                    maxlength="255"
                                    placeholder="e.g. Rahul & Priya Wedding"
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           placeholder-slate-400
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                @error('event_name')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Event Type --}}
                            <div>

                                <label
                                    for="event_type"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Event Type
                                </label>

                                <select
                                    id="event_type"
                                    name="event_type"
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >
                                    <option value="">
                                        Select Event Type
                                    </option>

                                    @foreach ([
                                        'Wedding',
                                        'Reception',
                                        'Birthday',
                                        'Corporate',
                                        'Conference',
                                        'Engagement',
                                        'Other'
                                    ] as $eventType)

                                        <option
                                            value="{{ $eventType }}"
                                            {{ old('event_type', $booking->event_type) === $eventType ? 'selected' : '' }}
                                        >
                                            {{ $eventType }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('event_type')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        EVENT SCHEDULE
                    ====================================================== --}}

                    <div class="px-6 py-7 border-b border-slate-200">

                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Event Schedule
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Select the event start date and number of days.
                                    The end date is calculated automatically.
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">


                            {{-- Start Date --}}
                            <div>

                                <label
                                    for="start_date"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Start Date
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="start_date"
                                    name="start_date"
                                    value="{{ old('start_date', optional($booking->start_date)->format('Y-m-d')) }}"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                @error('start_date')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Number Of Days --}}
                            <div>

                                <label
                                    for="number_of_days"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Number of Days
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="number_of_days"
                                    name="number_of_days"
                                    value="{{ old('number_of_days', $booking->number_of_days ?? 1) }}"
                                    min="1"
                                    required
                                    placeholder="e.g. 2"
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                @error('number_of_days')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <p class="mt-1.5 text-xs text-slate-500">
                                    1 day means the start and end dates are the same.
                                </p>

                            </div>


                            {{-- End Date --}}
                            <div>

                                <label
                                    for="end_date"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    End Date
                                </label>

                                <input
                                    type="date"
                                    id="end_date"
                                    name="end_date"
                                    value="{{ old('end_date', optional($booking->end_date)->format('Y-m-d')) }}"
                                    readonly
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-slate-100 text-sm text-slate-600
                                           shadow-sm cursor-not-allowed"
                                >

                                @error('end_date')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <p class="mt-1.5 text-xs text-slate-500">
                                    Automatically calculated from start date and number of days.
                                </p>

                            </div>


                            {{-- Start Time --}}
                            <div>

                                <label
                                    for="start_time"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Start Time
                                </label>

                                <input
                                    type="time"
                                    id="start_time"
                                    name="start_time"
                                    value="{{ old('start_time', $booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->format('H:i') : '') }}"
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                @error('start_time')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- End Time --}}
                            <div>

                                <label
                                    for="end_time"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    End Time
                                </label>

                                <input
                                    type="time"
                                    id="end_time"
                                    name="end_time"
                                    value="{{ old('end_time', $booking->end_time ? \Carbon\Carbon::parse($booking->end_time)->format('H:i') : '') }}"
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                @error('end_time')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        GUEST & PRICING INFORMATION
                    ====================================================== --}}

                    <div class="px-6 py-7 border-b border-slate-200">

                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 8c-3.314 0-6 1.343-6 3s2.686 3 6 3 6-1.343 6-3-2.686-3-6-3zm0 0V5m0 9v5m-4-2h8"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Guest & Pricing Information
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Update guest capacity and booking charges.
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6">


                            {{-- Guest Count --}}
                            <div>

                                <label
                                    for="guest_count"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Number of Guests
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="guest_count"
                                    name="guest_count"
                                    value="{{ old('guest_count', $booking->guest_count) }}"
                                    min="1"
                                    required
                                    placeholder="e.g. 250"
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                @error('guest_count')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Price Per Day --}}
                            <div>

                                <label
                                    for="price_per_day"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Price Per Day
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-slate-500">
                                        ₹
                                    </span>

                                    <input
                                        type="number"
                                        id="price_per_day"
                                        name="price_per_day"
                                        value="{{ old('price_per_day', $booking->price_per_day) }}"
                                        min="0"
                                        step="0.01"
                                        required
                                        placeholder="0.00"
                                        class="block w-full rounded-lg border-slate-300
                                               bg-white pl-8 text-sm text-slate-800
                                               shadow-sm
                                               focus:border-slate-500
                                               focus:ring-slate-500"
                                    >

                                </div>

                                @error('price_per_day')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Additional Charges --}}
                            <div>

                                <label
                                    for="additional_charges"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Additional Charges
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-slate-500">
                                        ₹
                                    </span>

                                    <input
                                        type="number"
                                        id="additional_charges"
                                        name="additional_charges"
                                        value="{{ old('additional_charges', $booking->additional_charges ?? 0) }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                        class="block w-full rounded-lg border-slate-300
                                               bg-white pl-8 text-sm text-slate-800
                                               shadow-sm
                                               focus:border-slate-500
                                               focus:ring-slate-500"
                                    >

                                </div>

                                @error('additional_charges')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Discount --}}
                            <div>

                                <label
                                    for="discount"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Discount
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-slate-500">
                                        ₹
                                    </span>

                                    <input
                                        type="number"
                                        id="discount"
                                        name="discount"
                                        value="{{ old('discount', $booking->discount ?? 0) }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                        class="block w-full rounded-lg border-slate-300
                                               bg-white pl-8 text-sm text-slate-800
                                               shadow-sm
                                               focus:border-slate-500
                                               focus:ring-slate-500"
                                    >

                                </div>

                                @error('discount')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- Total Preview --}}
                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>
                                    <p class="text-sm font-medium text-slate-600">
                                        Estimated Total
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Price per day × number of days + additional charges − discount
                                    </p>
                                </div>

                                <span
                                    id="total_preview"
                                    class="text-2xl font-semibold text-slate-900"
                                >
                                    ₹0.00
                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        BOOKING STATUS
                    ====================================================== --}}

                    <div class="px-6 py-7 border-b border-slate-200">

                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9 12l2 2 4-4m5-1a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Booking Status
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Update the current booking and payment status.
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6">


                            {{-- Booking Status --}}
                            <div>

                                <label
                                    for="status"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Booking Status
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                    @foreach ([
                                        'enquiry' => 'Enquiry',
                                        'pending' => 'Pending',
                                        'confirmed' => 'Confirmed',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled'
                                    ] as $value => $label)

                                        <option
                                            value="{{ $value }}"
                                            {{ old('status', $booking->status) === $value ? 'selected' : '' }}
                                        >
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('status')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Payment Status --}}
                            <div>

                                <label
                                    for="payment_status"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Payment Status
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="payment_status"
                                    name="payment_status"
                                    required
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >

                                    @foreach ([
                                        'unpaid' => 'Unpaid',
                                        'partial' => 'Partial',
                                        'paid' => 'Paid',
                                        'refunded' => 'Refunded'
                                    ] as $value => $label)

                                        <option
                                            value="{{ $value }}"
                                            {{ old('payment_status', $booking->payment_status) === $value ? 'selected' : '' }}
                                        >
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('payment_status')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        ADDITIONAL INFORMATION
                    ====================================================== --}}

                    <div class="px-6 py-7 border-b border-slate-200">

                        <div class="flex items-start gap-3">

                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M8 10h8M8 14h5M6 20l-2 1 1-3V6a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2H6z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Additional Information
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Add any special requirements or internal notes.
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 gap-5 mt-6">


                            {{-- Special Requirements --}}
                            <div>

                                <label
                                    for="special_requirements"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Special Requirements
                                </label>

                                <textarea
                                    id="special_requirements"
                                    name="special_requirements"
                                    rows="4"
                                    placeholder="Catering, decorations, stage requirements, etc."
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           placeholder-slate-400
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >{{ old('special_requirements', $booking->special_requirements) }}</textarea>

                                @error('special_requirements')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Notes --}}
                            <div>

                                <label
                                    for="notes"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    placeholder="Additional booking notes..."
                                    class="mt-2 block w-full rounded-lg border-slate-300
                                           bg-white text-sm text-slate-800
                                           placeholder-slate-400
                                           shadow-sm
                                           focus:border-slate-500
                                           focus:ring-slate-500"
                                >{{ old('notes', $booking->notes) }}</textarea>

                                @error('notes')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        ACTIONS
                    ====================================================== --}}

                    <div class="px-6 py-5 bg-slate-50">

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">

                            <a
                                href="{{ route('bookings.show', $booking) }}"
                                class="inline-flex items-center justify-center px-5 py-2.5
                                       rounded-lg border border-slate-300
                                       bg-white text-sm font-medium text-slate-700
                                       hover:bg-slate-50 hover:border-slate-400
                                       focus:outline-none focus:ring-2
                                       focus:ring-slate-400 focus:ring-offset-2
                                       transition"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5
                                       rounded-lg border border-transparent
                                       bg-slate-900 text-sm font-medium text-white
                                       hover:bg-slate-800
                                       focus:outline-none focus:ring-2
                                       focus:ring-slate-500 focus:ring-offset-2
                                       transition"
                            >
                                Update Booking
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- =========================================================
        JAVASCRIPT
    ========================================================== --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const hallSelect = document.getElementById('hall_id');

            const startDateInput =
                document.getElementById('start_date');

            const numberOfDaysInput =
                document.getElementById('number_of_days');

            const endDateInput =
                document.getElementById('end_date');

            const priceInput =
                document.getElementById('price_per_day');

            const additionalInput =
                document.getElementById('additional_charges');

            const discountInput =
                document.getElementById('discount');

            const totalPreview =
                document.getElementById('total_preview');


            /* =========================================================
               CALCULATE END DATE
            ========================================================== */

            function updateEndDate() {

                const startDateValue =
                    startDateInput.value;

                const numberOfDays =
                    parseInt(numberOfDaysInput.value, 10);


                if (
                    !startDateValue ||
                    !numberOfDays ||
                    numberOfDays < 1
                ) {
                    endDateInput.value = '';
                    return;
                }


                const startDate =
                    new Date(startDateValue + 'T00:00:00');


                startDate.setDate(
                    startDate.getDate() + numberOfDays - 1
                );


                const year =
                    startDate.getFullYear();

                const month =
                    String(startDate.getMonth() + 1)
                        .padStart(2, '0');

                const day =
                    String(startDate.getDate())
                        .padStart(2, '0');


                endDateInput.value =
                    `${year}-${month}-${day}`;
            }


            /* =========================================================
               UPDATE TOTAL
            ========================================================== */

            function updateTotal() {

                const price =
                    parseFloat(priceInput.value) || 0;

                const numberOfDays =
                    parseInt(numberOfDaysInput.value, 10) || 1;

                const additional =
                    parseFloat(additionalInput.value) || 0;

                const discount =
                    parseFloat(discountInput.value) || 0;


                const total = Math.max(
                    0,
                    (price * numberOfDays)
                    + additional
                    - discount
                );


                totalPreview.textContent =
                    '₹' + total.toLocaleString('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
            }


            /* =========================================================
               HALL PRICE
            ========================================================== */

            hallSelect.addEventListener('change', function () {

                const selectedOption =
                    hallSelect.options[
                        hallSelect.selectedIndex
                    ];


                const price =
                    selectedOption.dataset.price;


                if (price) {
                    priceInput.value = price;
                }


                updateTotal();
            });


            /* =========================================================
               DATE EVENTS
            ========================================================== */

            startDateInput.addEventListener(
                'change',
                updateEndDate
            );


            numberOfDaysInput.addEventListener(
                'input',
                function () {

                    updateEndDate();
                    updateTotal();

                }
            );


            /* =========================================================
               PRICING EVENTS
            ========================================================== */

            priceInput.addEventListener(
                'input',
                updateTotal
            );


            additionalInput.addEventListener(
                'input',
                updateTotal
            );


            discountInput.addEventListener(
                'input',
                updateTotal
            );


            /* =========================================================
               INITIAL CALCULATIONS
            ========================================================== */

            updateEndDate();
            updateTotal();

        });

    </script>

</x-app-layout>