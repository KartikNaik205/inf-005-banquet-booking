<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Hall Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View banquet hall information and availability.
                </p>
            </div>

            <div class="flex items-center gap-3">

                {{-- Edit Hall --}}
                <a
                    href="{{ route('halls.edit', $hall) }}"
                    class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Edit Hall
                </a>

                {{-- Back to Halls --}}
                <a
                    href="{{ route('halls.index') }}"
                    class="inline-flex shrink-0 items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                >
                    Back to Halls
                </a>

            </div>

        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Hall Overview --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="p-6">

                    <div class="flex items-center justify-between gap-6">

                        <div>

                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ $hall->name }}
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                Hall Code:
                                <span class="font-semibold text-slate-700">
                                    {{ $hall->hall_code }}
                                </span>
                            </p>

                        </div>


                        <div class="text-right">

                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                Hall ID
                            </p>

                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                #{{ $hall->id }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Basic Information --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Basic Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        General information about the banquet hall.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                    {{-- Hall Name --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Hall Name
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $hall->name }}
                        </p>

                    </div>


                    {{-- Hall Code --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Hall Code
                        </p>

                        <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
                            {{ $hall->hall_code }}
                        </p>

                    </div>


                    {{-- Hall Type --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Hall Type
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $hall->hall_type ?: 'Not specified' }}
                        </p>

                    </div>


                    {{-- Status --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Status
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ ucfirst($hall->status) }}
                        </p>

                    </div>


                    {{-- Description --}}
                    <div class="md:col-span-2">

                        <p class="text-sm font-medium text-gray-500">
                            Description
                        </p>

                        @if ($hall->description)

                            <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">
                                {{ $hall->description }}
                            </p>

                        @else

                            <p class="mt-1 text-sm text-gray-500">
                                No description provided.
                            </p>

                        @endif

                    </div>

                </div>

            </div>


            {{-- Capacity & Pricing --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Capacity & Pricing
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Hall capacity, area and daily rental pricing.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 md:grid-cols-3">

                    {{-- Capacity --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Capacity
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ number_format($hall->capacity) }}

                            <span class="text-sm text-gray-500">
                                guests
                            </span>
                        </p>

                    </div>


                    {{-- Area --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Area
                        </p>

                        <p class="mt-1 text-sm text-gray-900">

                            @if ($hall->area !== null)

                                {{ number_format((float) $hall->area, 2) }}

                                <span class="text-sm text-gray-500">
                                    sq. ft.
                                </span>

                            @else

                                Not specified

                            @endif

                        </p>

                    </div>


                    {{-- Price Per Day --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Price Per Day
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            ₹{{ number_format((float) $hall->price_per_day, 2) }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Location Information --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Location Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Hall location and address details.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                    {{-- Floor --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Floor
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $hall->floor ?: 'Not specified' }}
                        </p>

                    </div>


                    {{-- Address --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Address
                        </p>

                        <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">
                            {{ $hall->address ?: 'Not provided' }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Amenities --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Amenities
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Facilities and services available in the hall.
                    </p>

                </div>


                <div class="p-6">

                    @if ($hall->amenities)

                        <p class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $hall->amenities }}
                        </p>

                    @else

                        <p class="text-sm text-gray-500">
                            No amenities have been specified.
                        </p>

                    @endif

                </div>

            </div>


            {{-- Notes --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Notes
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Additional information about the hall.
                    </p>

                </div>


                <div class="p-6">

                    @if ($hall->notes)

                        <p class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $hall->notes }}
                        </p>

                    @else

                        <p class="text-sm text-gray-500">
                            No additional notes available.
                        </p>

                    @endif

                </div>

            </div>


            {{-- Record Information --}}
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

                    {{-- Hall ID --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Hall ID
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            #{{ $hall->id }}
                        </p>

                    </div>


                    {{-- Hall Code --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Hall Code
                        </p>

                        <p class="mt-1 font-mono text-sm text-slate-700">
                            {{ $hall->hall_code }}
                        </p>

                    </div>


                    {{-- Created At --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Created At
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $hall->created_at->format('d M Y, h:i A') }}
                        </p>

                    </div>


                    {{-- Last Updated --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Last Updated
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $hall->updated_at->format('d M Y, h:i A') }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>