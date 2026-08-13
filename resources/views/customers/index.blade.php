<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Customers
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage banquet customers and their contact information.
                </p>
            </div>

            <a
                href="{{ route('customers.create') }}"
                class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                + Add Customer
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


            {{-- Customer Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Customer List
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $customers->total() }}
                                {{ $customers->total() === 1 ? 'customer' : 'customers' }}
                                registered
                            </p>
                        </div>

                    </div>

                </div>


                @if ($customers->count())

                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Code
                                    </th>

                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Customer
                                    </th>

                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Contact
                                    </th>

                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Location
                                    </th>

                                    <th
                                        class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($customers as $customer)

                                    <tr class="transition hover:bg-gray-50">

                                        {{-- Customer Code --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <span class="font-mono text-sm font-semibold text-slate-700">
                                                {{ $customer->customer_code }}
                                            </span>

                                        </td>


                                        {{-- Customer --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $customer->name }}
                                            </div>

                                            @if ($customer->email)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $customer->email }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Contact --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm text-gray-900">
                                                {{ $customer->phone }}
                                            </div>

                                            @if ($customer->alternate_phone)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $customer->alternate_phone }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Location --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm text-gray-900">
                                                {{ $customer->city ?: '—' }}
                                            </div>

                                            @if ($customer->state)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $customer->state }}
                                                </div>

                                            @endif

                                        </td>


                                        {{-- Actions --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                            <a
                                                href="{{ route('customers.show', $customer) }}"
                                                class="mr-4 font-medium text-slate-700 transition hover:text-slate-900"
                                            >
                                                View
                                            </a>


                                            <a
                                                href="{{ route('customers.edit', $customer) }}"
                                                class="mr-4 font-medium text-gray-600 transition hover:text-gray-900"
                                            >
                                                Edit
                                            </a>


                                            <form
                                                action="{{ route('customers.destroy', $customer) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this customer?');"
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
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $customers->links() }}
                    </div>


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
                                    d="M15 19a3 3 0 0 0-6 0m9-10a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"
                                />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-lg font-semibold text-gray-900">
                            No customers yet
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Start by registering your first banquet customer.
                        </p>

                        <a
                            href="{{ route('customers.create') }}"
                            class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            + Add Customer
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>