<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Vendors
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage vendors and service providers.
                </p>
            </div>

            <a
                href="{{ route('vendors.create') }}"
                class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                + Add Vendor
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


            {{-- Vendor Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Vendor List
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $vendors->total() }}
                                {{ $vendors->total() === 1 ? 'vendor' : 'vendors' }}
                                registered
                            </p>
                        </div>

                    </div>

                </div>


                @if ($vendors->count())

                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    {{-- Vendor --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Vendor
                                    </th>

                                    {{-- Category --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Category
                                    </th>

                                    {{-- Contact --}}
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Contact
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

                                @foreach ($vendors as $vendor)

                                    <tr class="transition hover:bg-gray-50">

                                        {{-- Vendor --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $vendor->name }}
                                            </div>

                                            @if ($vendor->vendor_code)
                                                <div class="mt-1 font-mono text-sm text-slate-700">
                                                    {{ $vendor->vendor_code }}
                                                </div>
                                            @endif

                                        </td>


                                        {{-- Category --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm text-gray-900">
                                                {{ $vendor->category ?: '—' }}
                                            </div>

                                        </td>


                                        {{-- Contact --}}
                                        <td class="px-6 py-4">

                                            @if ($vendor->contact_person)

                                                <div class="text-sm text-gray-900">
                                                    {{ $vendor->contact_person }}
                                                </div>

                                            @endif


                                            @if ($vendor->phone)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $vendor->phone }}
                                                </div>

                                            @endif


                                            @if ($vendor->email)

                                                <div class="mt-1 text-sm text-gray-500">
                                                    {{ $vendor->email }}
                                                </div>

                                            @endif


                                            @if (
                                                !$vendor->contact_person &&
                                                !$vendor->phone &&
                                                !$vendor->email
                                            )

                                                <span class="text-sm text-gray-400">
                                                    No contact information
                                                </span>

                                            @endif

                                        </td>


                                        {{-- Status --}}
                                        <td class="whitespace-nowrap px-6 py-4">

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

                                        </td>


                                        {{-- Actions --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                            <a
                                                href="{{ route('vendors.show', $vendor) }}"
                                                class="mr-4 font-medium text-slate-700 transition hover:text-slate-900"
                                            >
                                                View
                                            </a>


                                            <a
                                                href="{{ route('vendors.edit', $vendor) }}"
                                                class="mr-4 font-medium text-gray-600 transition hover:text-gray-900"
                                            >
                                                Edit
                                            </a>


                                            <form
                                                action="{{ route('vendors.destroy', $vendor) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this vendor?');"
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
                    @if ($vendors->hasPages())
                        <div class="border-t border-gray-200 px-6 py-4">
                            {{ $vendors->links() }}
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
                                    d="M3 7.5A2.5 2.5 0 0 1 5.5 5h13A2.5 2.5 0 0 1 21 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 16.5v-9Z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 5v14m8-14v14"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-4 text-lg font-semibold text-gray-900">
                            No vendors yet
                        </h3>


                        <p class="mt-2 text-sm text-gray-500">
                            Start by registering your first vendor or service provider.
                        </p>


                        <a
                            href="{{ route('vendors.create') }}"
                            class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            + Add Vendor
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>