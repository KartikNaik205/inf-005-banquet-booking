<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Vendor Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View vendor information and contact details.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <a
                    href="{{ route('vendors.edit', $vendor) }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Edit Vendor
                </a>

                <a
                    href="{{ route('vendors.index') }}"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Back to Vendors
                </a>

            </div>

        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Main Vendor Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">


                {{-- =====================================================
                     VENDOR HEADER
                ====================================================== --}}

                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-start justify-between gap-6">

                        <div>

                            <p class="text-sm font-medium text-slate-600">
                                {{ $vendor->vendor_code }}
                            </p>

                            <h1 class="mt-1 text-2xl font-semibold text-gray-900">
                                {{ $vendor->name }}
                            </h1>

                            @if ($vendor->category)

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $vendor->category }}
                                </p>

                            @endif

                        </div>


                        {{-- Status --}}
                        <div>

                            @if ($vendor->status === 'active')

                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                    Active
                                </span>

                            @elseif ($vendor->status === 'inactive')

                                <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-800">
                                    Inactive
                                </span>

                            @else

                                <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                    {{ ucfirst($vendor->status) }}
                                </span>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     VENDOR INFORMATION
                ====================================================== --}}

                <div class="space-y-6 p-6">


                    {{-- Basic Information --}}
                    <div>

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Basic Information
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Basic information about the vendor.
                        </p>

                    </div>


                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                        {{-- Vendor Code --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Vendor Code
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ $vendor->vendor_code }}
                            </p>

                        </div>


                        {{-- Vendor Name --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Vendor Name
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ $vendor->name }}
                            </p>

                        </div>


                        {{-- Category --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Category
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ $vendor->category ?: 'Not provided' }}
                            </p>

                        </div>


                        {{-- Status --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Status
                            </p>

                            <div class="mt-1">

                                @if ($vendor->status === 'active')

                                    <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                        Active
                                    </span>

                                @elseif ($vendor->status === 'inactive')

                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-800">
                                        Inactive
                                    </span>

                                @else

                                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                        {{ ucfirst($vendor->status) }}
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                         CONTACT INFORMATION
                    ====================================================== --}}

                    <div class="border-t border-gray-100 pt-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Contact Information
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Vendor contact and communication details.
                        </p>

                    </div>


                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                        {{-- Contact Person --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Contact Person
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ $vendor->contact_person ?: 'Not provided' }}
                            </p>

                        </div>


                        {{-- Phone --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Phone Number
                            </p>

                            @if ($vendor->phone)

                                <p class="mt-1 font-medium text-gray-900">
                                    {{ $vendor->phone }}
                                </p>

                            @else

                                <p class="mt-1 font-medium text-gray-500">
                                    Not provided
                                </p>

                            @endif

                        </div>


                        {{-- Email --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Email Address
                            </p>

                            @if ($vendor->email)

                                <a
                                    href="mailto:{{ $vendor->email }}"
                                    class="mt-1 inline-block font-medium text-slate-700 transition hover:text-slate-900"
                                >
                                    {{ $vendor->email }}
                                </a>

                            @else

                                <p class="mt-1 font-medium text-gray-500">
                                    Not provided
                                </p>

                            @endif

                        </div>


                        {{-- Address --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Address
                            </p>

                            <p class="mt-1 font-medium text-gray-900 whitespace-pre-line">
                                {{ $vendor->address ?: 'Not provided' }}
                            </p>

                        </div>

                    </div>


                    {{-- =====================================================
                         ADDITIONAL INFORMATION
                    ====================================================== --}}

                    <div class="border-t border-gray-100 pt-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Additional Information
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            Additional information about the vendor.
                        </p>

                    </div>


                    {{-- Description --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Description
                        </p>

                        @if ($vendor->description)

                            <p class="mt-2 text-sm leading-6 text-gray-700 whitespace-pre-line">
                                {{ $vendor->description }}
                            </p>

                        @else

                            <p class="mt-2 text-sm text-gray-500">
                                No additional information provided.
                            </p>

                        @endif

                    </div>


                    {{-- =====================================================
                         RECORD INFORMATION
                    ====================================================== --}}

                    <div class="border-t border-gray-100 pt-6">

                        <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                            Record Information
                        </h4>

                        <p class="mt-1 text-sm text-gray-500">
                            System record and timestamp information.
                        </p>

                    </div>


                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                        {{-- Created At --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Created At
                            </p>

                            <p class="mt-1 text-sm font-medium text-gray-900">
                                {{ $vendor->created_at->format('d M Y, h:i A') }}
                            </p>

                        </div>


                        {{-- Updated At --}}
                        <div>

                            <p class="text-sm text-gray-500">
                                Last Updated
                            </p>

                            <p class="mt-1 text-sm font-medium text-gray-900">
                                {{ $vendor->updated_at->format('d M Y, h:i A') }}
                            </p>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     FORM ACTIONS
                ====================================================== --}}

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">

                    <a
                        href="{{ route('vendors.index') }}"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                    >
                        Back to Vendors
                    </a>

                    <a
                        href="{{ route('vendors.edit', $vendor) }}"
                        class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                    >
                        Edit Vendor
                    </a>

                </div>


            </div>

        </div>

    </div>

</x-app-layout>