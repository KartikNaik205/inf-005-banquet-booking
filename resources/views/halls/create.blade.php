<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-gray-900">
                Add Hall
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Add a new banquet hall to the system.
            </p>
        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Main Form Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Form Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Hall Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Enter the details of the banquet hall.
                        The hall code will be generated automatically.
                    </p>

                </div>


                {{-- Validation Errors --}}
                @if ($errors->any())

                    <div class="mx-6 mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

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


                {{-- Hall Form --}}
                <form
                    method="POST"
                    action="{{ route('halls.store') }}"
                >

                    @csrf

                    <div class="space-y-6 p-6">


                        {{-- =====================================================
                             BASIC INFORMATION
                        ====================================================== --}}

                        <div>

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Basic Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Enter the basic information about the banquet hall.
                            </p>

                        </div>


                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            {{-- Hall Name --}}
                            <div>

                                <label
                                    for="name"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Hall Name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. Grand Ballroom"
                                >

                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Hall Type --}}
                            <div>

                                <label
                                    for="hall_type"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Hall Type
                                </label>

                                <input
                                    type="text"
                                    id="hall_type"
                                    name="hall_type"
                                    value="{{ old('hall_type') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. Banquet, Conference, Wedding"
                                >

                                @error('hall_type')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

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
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                placeholder="Describe the hall..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- =====================================================
                             CAPACITY & PRICING
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Capacity & Pricing
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Specify the hall's capacity, area and daily rental price.
                            </p>

                        </div>


                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                            {{-- Capacity --}}
                            <div>

                                <label
                                    for="capacity"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Capacity <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="capacity"
                                    name="capacity"
                                    value="{{ old('capacity') }}"
                                    min="1"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. 500"
                                >

                                @error('capacity')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Area --}}
                            <div>

                                <label
                                    for="area"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Area (sq. ft.)
                                </label>

                                <input
                                    type="number"
                                    id="area"
                                    name="area"
                                    value="{{ old('area') }}"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. 5000"
                                >

                                @error('area')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Price --}}
                            <div>

                                <label
                                    for="price_per_day"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Price Per Day (₹) <span class="text-red-500">*</span>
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
                                    placeholder="e.g. 25000"
                                >

                                @error('price_per_day')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- =====================================================
                             LOCATION INFORMATION
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Location Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Enter the physical location and address of the hall.
                            </p>

                        </div>


                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            {{-- Floor --}}
                            <div>

                                <label
                                    for="floor"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Floor
                                </label>

                                <input
                                    type="text"
                                    id="floor"
                                    name="floor"
                                    value="{{ old('floor') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="e.g. Ground Floor"
                                >

                                @error('floor')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Address --}}
                            <div>

                                <label
                                    for="address"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Address
                                </label>

                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                    placeholder="Hall address..."
                                >{{ old('address') }}</textarea>

                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- =====================================================
                             AVAILABILITY
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Availability
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Set the current availability status of the hall.
                            </p>

                        </div>


                        <div class="max-w-md">

                            <label
                                for="status"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Status <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                            >

                                <option value="">
                                    Select status
                                </option>

                                <option
                                    value="available"
                                    {{ old('status', 'available') === 'available' ? 'selected' : '' }}
                                >
                                    Available
                                </option>

                                <option
                                    value="maintenance"
                                    {{ old('status') === 'maintenance' ? 'selected' : '' }}
                                >
                                    Maintenance
                                </option>

                                <option
                                    value="inactive"
                                    {{ old('status') === 'inactive' ? 'selected' : '' }}
                                >
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- =====================================================
                             AMENITIES & ADDITIONAL INFORMATION
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Amenities & Additional Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Add the facilities and any additional information about the hall.
                            </p>

                        </div>


                        {{-- Amenities --}}
                        <div>

                            <label
                                for="amenities"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Amenities
                            </label>

                            <textarea
                                id="amenities"
                                name="amenities"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                placeholder="e.g. Air Conditioning, Parking, Wi-Fi, Stage, Sound System..."
                            >{{ old('amenities') }}</textarea>

                            @error('amenities')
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
                                placeholder="Additional information about the hall..."
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>


                    {{-- =====================================================
                         FORM ACTIONS
                    ====================================================== --}}

                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">

                        <a
                            href="{{ route('halls.index') }}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Save Hall
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>