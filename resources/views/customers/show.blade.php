<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Customer Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View customer information.
                </p>
            </div>

            <div class="flex items-center gap-3">

                {{-- Edit Customer --}}
                <a
                    href="{{ route('customers.edit', $customer) }}"
                    class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Edit Customer
                </a>

                {{-- Back to Customers --}}
                <a
                    href="{{ route('customers.index') }}"
                    class="inline-flex shrink-0 items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                >
                    Back to Customers
                </a>

            </div>

        </div>
    </x-slot>


    {{-- Page Content --}}
    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Customer Overview --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="p-6">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <h1 class="text-2xl font-semibold text-gray-900">
                                {{ $customer->name }}
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                Customer Code:
                                <span class="font-mono font-semibold text-slate-700">
                                    {{ $customer->customer_code }}
                                </span>
                            </p>

                        </div>

                        <div class="sm:text-right">

                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Customer ID
                            </p>

                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                #{{ $customer->id }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Contact Information --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Contact Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Customer contact details.
                    </p>

                </div>

                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                    {{-- Email --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Email
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->email ?: 'Not provided' }}
                        </p>

                    </div>

                    {{-- Phone --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Phone
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->phone }}
                        </p>

                    </div>

                    {{-- Alternate Phone --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Alternate Phone
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->alternate_phone ?: 'Not provided' }}
                        </p>

                    </div>

                    {{-- Country --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Country
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->country ?: 'Not provided' }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Address Information --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Address Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Customer address and location details.
                    </p>

                </div>

                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-3">

                    {{-- Address --}}
                    <div class="md:col-span-3">

                        <p class="text-sm font-medium text-gray-500">
                            Address
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->address ?: 'Not provided' }}
                        </p>

                    </div>

                    {{-- City --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            City
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->city ?: 'Not provided' }}
                        </p>

                    </div>

                    {{-- State --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            State
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->state ?: 'Not provided' }}
                        </p>

                    </div>

                    {{-- Country --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Country
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->country ?: 'Not provided' }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Notes --}}
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Notes
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Additional information about the customer.
                    </p>

                </div>

                <div class="p-6">

                    @if ($customer->notes)

                        <p class="whitespace-pre-line text-sm text-gray-700">
                            {{ $customer->notes }}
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

                    {{-- Customer ID --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Customer ID
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            #{{ $customer->id }}
                        </p>

                    </div>

                    {{-- Customer Code --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Customer Code
                        </p>

                        <p class="mt-1 font-mono text-sm font-semibold text-slate-700">
                            {{ $customer->customer_code }}
                        </p>

                    </div>

                    {{-- Created At --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Created At
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->created_at->format('d M Y, h:i A') }}
                        </p>

                    </div>

                    {{-- Updated At --}}
                    <div>

                        <p class="text-sm font-medium text-gray-500">
                            Last Updated
                        </p>

                        <p class="mt-1 text-sm text-gray-900">
                            {{ $customer->updated_at->format('d M Y, h:i A') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Bottom Actions --}}
            <div class="mt-6 flex items-center justify-end gap-3">

                <a
                    href="{{ route('customers.index') }}"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                >
                    Back to Customers
                </a>

                <a
                    href="{{ route('customers.edit', $customer) }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    Edit Customer
                </a>

            </div>

        </div>

    </div>

</x-app-layout>