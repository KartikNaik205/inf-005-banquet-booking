<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Edit Customer
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Update customer information.
                </p>
            </div>

            <a
                href="{{ route('customers.show', $customer) }}"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                Back to Customer
            </a>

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
                        Customer Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Customer Code:
                        <span class="font-semibold text-gray-700">
                            {{ $customer->customer_code }}
                        </span>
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


                {{-- Customer Form --}}
                <form
                    method="POST"
                    action="{{ route('customers.update', $customer) }}"
                >

                    @csrf
                    @method('PUT')


                    <div class="space-y-6 p-6">


                        {{-- =====================================================
                             BASIC INFORMATION
                        ====================================================== --}}

                        <div>

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Basic Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Update the customer's basic contact information.
                            </p>

                        </div>


                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                            {{-- Customer Name --}}
                            <div>

                                <label
                                    for="name"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Customer Name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $customer->name) }}"
                                    required
                                    autofocus
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Email --}}
                            <div>

                                <label
                                    for="email"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $customer->email) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Phone --}}
                            <div>

                                <label
                                    for="phone"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Phone Number <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $customer->phone) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Alternate Phone --}}
                            <div>

                                <label
                                    for="alternate_phone"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Alternate Phone
                                </label>

                                <input
                                    type="text"
                                    id="alternate_phone"
                                    name="alternate_phone"
                                    value="{{ old('alternate_phone', $customer->alternate_phone) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('alternate_phone')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>


                        {{-- =====================================================
                             ADDRESS INFORMATION
                        ====================================================== --}}

                        <div class="border-t border-gray-100 pt-6">

                            <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                Address Information
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Update the customer's address details.
                            </p>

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
                            >{{ old('address', $customer->address) }}</textarea>

                            @error('address')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- Location --}}
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">


                            {{-- City --}}
                            <div>

                                <label
                                    for="city"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    City
                                </label>

                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    value="{{ old('city', $customer->city) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('city')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- State --}}
                            <div>

                                <label
                                    for="state"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    State
                                </label>

                                <input
                                    type="text"
                                    id="state"
                                    name="state"
                                    value="{{ old('state', $customer->state) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('state')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            {{-- Country --}}
                            <div>

                                <label
                                    for="country"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Country <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="country"
                                    name="country"
                                    value="{{ old('country', $customer->country) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                                >

                                @error('country')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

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
                                Update any additional information about the customer.
                            </p>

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
                            >{{ old('notes', $customer->notes) }}</textarea>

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
                            href="{{ route('customers.show', $customer) }}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Update Customer
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>