<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-gray-900">
                New Booking
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Create a new banquet reservation.
            </p>
        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Validation Errors --}}
            @if ($errors->any())

                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                    <p class="font-semibold">
                        Please correct the following errors:
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            {{-- Main Form Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Form Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Booking Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Enter the customer, hall and event details for this reservation.
                    </p>

                </div>


                {{-- Booking Form --}}
                <form method="POST" action="{{ route('bookings.store') }}">

                    @csrf


                    {{-- =====================================================
                         BOOKING INFORMATION
                    ====================================================== --}}

                    <div class="space-y-6 p-6">

                        <div>
                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Booking Details
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Select the customer, banquet hall and event information.
                            </p>
                        </div>


                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            {{-- Customer --}}
                            <div>

                                <label
                                    for="customer_id"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Customer <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="customer_id"
                                    name="customer_id"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >
                                    <option value="">Select Customer</option>

                                    @foreach ($customers as $customer)

                                        <option
                                            value="{{ $customer->id }}"
                                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                                        >
                                            {{ $customer->name }}
                                            — {{ $customer->customer_code }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('customer_id')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Hall --}}
                            <div>

                                <label
                                    for="hall_id"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Banquet Hall <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="hall_id"
                                    name="hall_id"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >
                                    <option value="">Select Hall</option>

                                    @foreach ($halls as $hall)

                                        <option
                                            value="{{ $hall->id }}"
                                            data-price="{{ $hall->price_per_day }}"
                                            {{ old('hall_id') == $hall->id ? 'selected' : '' }}
                                        >
                                            {{ $hall->name }}
                                            — Capacity: {{ $hall->capacity }}
                                            — ₹{{ number_format($hall->price_per_day, 2) }}/day
                                        </option>

                                    @endforeach

                                </select>

                                @error('hall_id')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Event Name --}}
                            <div>

                                <label
                                    for="event_name"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Event Name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="event_name"
                                    name="event_name"
                                    value="{{ old('event_name') }}"
                                    required
                                    maxlength="255"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. Rahul & Priya Wedding"
                                >

                                @error('event_name')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Event Type --}}
                            <div>

                                <label
                                    for="event_type"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Event Type
                                </label>

                                <select
                                    id="event_type"
                                    name="event_type"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >
                                    <option value="">Select Event Type</option>

                                    <option value="Wedding" {{ old('event_type') === 'Wedding' ? 'selected' : '' }}>
                                        Wedding
                                    </option>

                                    <option value="Reception" {{ old('event_type') === 'Reception' ? 'selected' : '' }}>
                                        Reception
                                    </option>

                                    <option value="Birthday" {{ old('event_type') === 'Birthday' ? 'selected' : '' }}>
                                        Birthday
                                    </option>

                                    <option value="Corporate" {{ old('event_type') === 'Corporate' ? 'selected' : '' }}>
                                        Corporate
                                    </option>

                                    <option value="Conference" {{ old('event_type') === 'Conference' ? 'selected' : '' }}>
                                        Conference
                                    </option>

                                    <option value="Engagement" {{ old('event_type') === 'Engagement' ? 'selected' : '' }}>
                                        Engagement
                                    </option>

                                    <option value="Other" {{ old('event_type') === 'Other' ? 'selected' : '' }}>
                                        Other
                                    </option>

                                </select>

                                @error('event_type')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         EVENT SCHEDULE
                    ====================================================== --}}

                    <div class="border-t border-gray-100 px-6 py-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Event Schedule
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Select the start date and number of days. The end date will be calculated automatically.
                        </p>


                        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">

                            {{-- Start Date --}}
                            <div>

                                <label
                                    for="start_date"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Start Date <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="start_date"
                                    name="start_date"
                                    value="{{ old('start_date') }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('start_date')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Number of Days --}}
                            <div>

                                <label
                                    for="number_of_days"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Number of Days <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="number_of_days"
                                    name="number_of_days"
                                    value="{{ old('number_of_days', 1) }}"
                                    min="1"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. 2"
                                >

                                <p class="mt-1 text-xs text-gray-500">
                                    1 day means the start and end date are the same.
                                </p>

                                @error('number_of_days')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- End Date --}}
                            <div>

                                <label
                                    for="end_date"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    End Date
                                </label>

                                <input
                                    type="date"
                                    id="end_date"
                                    name="end_date"
                                    value="{{ old('end_date') }}"
                                    readonly
                                    tabindex="-1"
                                    class="mt-1 block w-full cursor-not-allowed rounded-md border-gray-300 bg-gray-100 text-gray-600 shadow-sm"
                                >

                                <p class="mt-1 text-xs text-gray-500">
                                    Automatically calculated from the start date and number of days.
                                </p>

                                @error('end_date')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Start Time --}}
                            <div>

                                <label
                                    for="start_time"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Start Time
                                </label>

                                <input
                                    type="time"
                                    id="start_time"
                                    name="start_time"
                                    value="{{ old('start_time') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('start_time')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- End Time --}}
                            <div>

                                <label
                                    for="end_time"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    End Time
                                </label>

                                <input
                                    type="time"
                                    id="end_time"
                                    name="end_time"
                                    value="{{ old('end_time') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('end_time')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         GUEST & PRICING
                    ====================================================== --}}

                    <div class="border-t border-gray-100 px-6 py-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Guest & Pricing Information
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Enter guest capacity and booking charges.
                        </p>


                        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                            {{-- Guest Count --}}
                            <div>

                                <label
                                    for="guest_count"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Number of Guests <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="guest_count"
                                    name="guest_count"
                                    value="{{ old('guest_count') }}"
                                    min="1"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. 250"
                                >

                                @error('guest_count')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Price Per Day --}}
                            <div>

                                <label
                                    for="price_per_day"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Price Per Day <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="price_per_day"
                                    name="price_per_day"
                                    value="{{ old('price_per_day') }}"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="0.00"
                                >

                                @error('price_per_day')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Additional Charges --}}
                            <div>

                                <label
                                    for="additional_charges"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Additional Charges
                                </label>

                                <input
                                    type="number"
                                    id="additional_charges"
                                    name="additional_charges"
                                    value="{{ old('additional_charges', 0) }}"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="0.00"
                                >

                                @error('additional_charges')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Discount --}}
                            <div>

                                <label
                                    for="discount"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Discount
                                </label>

                                <input
                                    type="number"
                                    id="discount"
                                    name="discount"
                                    value="{{ old('discount', 0) }}"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="0.00"
                                >

                                @error('discount')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- Total Preview --}}
                        <div class="mt-6 rounded-lg bg-gray-50 p-4">

                            <div class="flex items-center justify-between">

                                <span class="text-sm font-medium text-gray-600">
                                    Estimated Total
                                </span>

                                <span
                                    id="total_preview"
                                    class="text-xl font-bold text-gray-900"
                                >
                                    ₹0.00
                                </span>

                            </div>

                            <p class="mt-2 text-xs text-gray-500">
                                Price per day × number of days + additional charges − discount
                            </p>

                        </div>

                    </div>


                    {{-- =====================================================
                         BOOKING STATUS
                    ====================================================== --}}

                    <div class="border-t border-gray-100 px-6 py-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Booking Status
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Set the current booking and payment status.
                        </p>


                        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                            {{-- Booking Status --}}
                            <div>

                                <label
                                    for="status"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Booking Status <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                    <option
                                        value="enquiry"
                                        {{ old('status') === 'enquiry' ? 'selected' : '' }}
                                    >
                                        Enquiry
                                    </option>

                                    <option
                                        value="pending"
                                        {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}
                                    >
                                        Pending
                                    </option>

                                    <option
                                        value="confirmed"
                                        {{ old('status') === 'confirmed' ? 'selected' : '' }}
                                    >
                                        Confirmed
                                    </option>

                                    <option
                                        value="completed"
                                        {{ old('status') === 'completed' ? 'selected' : '' }}
                                    >
                                        Completed
                                    </option>

                                    <option
                                        value="cancelled"
                                        {{ old('status') === 'cancelled' ? 'selected' : '' }}
                                    >
                                        Cancelled
                                    </option>

                                </select>

                                @error('status')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Payment Status --}}
                            <div>

                                <label
                                    for="payment_status"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Payment Status <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="payment_status"
                                    name="payment_status"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                    <option
                                        value="unpaid"
                                        {{ old('payment_status', 'unpaid') === 'unpaid' ? 'selected' : '' }}
                                    >
                                        Unpaid
                                    </option>

                                    <option
                                        value="partial"
                                        {{ old('payment_status') === 'partial' ? 'selected' : '' }}
                                    >
                                        Partial
                                    </option>

                                    <option
                                        value="paid"
                                        {{ old('payment_status') === 'paid' ? 'selected' : '' }}
                                    >
                                        Paid
                                    </option>

                                    <option
                                        value="refunded"
                                        {{ old('payment_status') === 'refunded' ? 'selected' : '' }}
                                    >
                                        Refunded
                                    </option>

                                </select>

                                @error('payment_status')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         ADDITIONAL INFORMATION
                    ====================================================== --}}

                    <div class="border-t border-gray-100 px-6 py-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Additional Information
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Add any special requirements or additional notes for this booking.
                        </p>


                        <div class="mt-6 space-y-6">

                            {{-- Special Requirements --}}
                            <div>

                                <label
                                    for="special_requirements"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Special Requirements
                                </label>

                                <textarea
                                    id="special_requirements"
                                    name="special_requirements"
                                    rows="4"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="Catering, decorations, stage requirements, etc."
                                >{{ old('special_requirements') }}</textarea>

                                @error('special_requirements')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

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
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="Additional booking notes..."
                                >{{ old('notes') }}</textarea>

                                @error('notes')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         FORM ACTIONS
                    ====================================================== --}}

                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">

                        <a
                            href="{{ route('bookings.index') }}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Create Booking
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- =============================================================
         JavaScript
    ============================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const hallSelect = document.getElementById('hall_id');

            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const numberOfDaysInput = document.getElementById('number_of_days');

            const priceInput = document.getElementById('price_per_day');
            const additionalInput = document.getElementById('additional_charges');
            const discountInput = document.getElementById('discount');

            const totalPreview = document.getElementById('total_preview');


            /* =========================================================
               Date Helpers
            ========================================================= */

            function parseDate(dateString) {

                if (!dateString) {
                    return null;
                }

                const parts = dateString.split('-');

                if (parts.length !== 3) {
                    return null;
                }

                return new Date(
                    Number(parts[0]),
                    Number(parts[1]) - 1,
                    Number(parts[2])
                );
            }


            function formatDate(date) {

                const year = date.getFullYear();

                const month = String(
                    date.getMonth() + 1
                ).padStart(2, '0');

                const day = String(
                    date.getDate()
                ).padStart(2, '0');

                return `${year}-${month}-${day}`;
            }


            /* =========================================================
               Calculate End Date

               Start Date + Number of Days

               1 day = same date
               2 days = next date
               3 days = two days later
            ========================================================= */

            function updateEndDateFromStartAndDays() {

                const startDate = parseDate(
                    startDateInput.value
                );

                const numberOfDays = parseInt(
                    numberOfDaysInput.value,
                    10
                );

                if (
                    !startDate ||
                    !numberOfDays ||
                    numberOfDays < 1
                ) {
                    endDateInput.value = '';
                    return;
                }

                const endDate = new Date(startDate);

                endDate.setDate(
                    endDate.getDate() + numberOfDays - 1
                );

                endDateInput.value = formatDate(endDate);
            }


            /* =========================================================
               Start Date Changed
            ========================================================= */

            startDateInput.addEventListener('change', function () {
                updateEndDateFromStartAndDays();
            });


            /* =========================================================
               Number of Days Changed
            ========================================================= */

            numberOfDaysInput.addEventListener('input', function () {

                let numberOfDays = parseInt(
                    numberOfDaysInput.value,
                    10
                );

                if (!numberOfDays || numberOfDays < 1) {
                    numberOfDaysInput.value = 1;
                }

                updateEndDateFromStartAndDays();
                updateTotal();
            });


            /* =========================================================
               Hall Price
            ========================================================= */

            hallSelect.addEventListener('change', function () {

                const selectedOption =
                    hallSelect.options[
                        hallSelect.selectedIndex
                    ];

                const price =
                    selectedOption.dataset.price;

                if (price !== undefined && price !== '') {
                    priceInput.value = price;
                }

                updateTotal();
            });


            /* =========================================================
               Total Calculation
            ========================================================= */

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
               Financial Field Listeners
            ========================================================= */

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
               Initial Page Load
            ========================================================= */

            if (
                startDateInput.value &&
                numberOfDaysInput.value
            ) {
                updateEndDateFromStartAndDays();
            }

            updateTotal();

        });
    </script>

</x-app-layout>