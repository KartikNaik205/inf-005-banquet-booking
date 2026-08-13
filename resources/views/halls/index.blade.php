<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900">
                    Halls
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage banquet halls and their availability.
                </p>
            </div>

            <a
                href="{{ route('halls.create') }}"
                class="inline-flex shrink-0 items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
            >
                + Add Hall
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


            {{-- Halls Card --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Hall List
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $halls->total() }}
                                {{ $halls->total() === 1 ? 'hall' : 'halls' }}
                                registered
                            </p>
                        </div>

                    </div>

                </div>


                @if ($halls->count())

                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    {{-- Hall --}}
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Hall
                                    </th>

                                    {{-- Capacity --}}
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Capacity
                                    </th>

                                    {{-- Type --}}
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Type
                                    </th>

                                    {{-- Price --}}
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Price / Day
                                    </th>

                                    {{-- Status --}}
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Status
                                    </th>

                                    {{-- Actions --}}
                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100 bg-white">

                                @foreach ($halls as $hall)

                                    <tr class="transition hover:bg-gray-50">

                                        {{-- Hall --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $hall->name }}
                                                </div>

                                                <div class="mt-1 font-mono text-sm font-semibold text-slate-700">
                                                    {{ $hall->hall_code }}
                                                </div>
                                            </div>

                                        </td>


                                        {{-- Capacity --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm text-gray-900">
                                                {{ number_format($hall->capacity) }}
                                            </div>

                                            <div class="mt-1 text-sm text-gray-500">
                                                guests
                                            </div>

                                        </td>


                                        {{-- Type --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm text-gray-900">
                                                {{ $hall->hall_type ?: '—' }}
                                            </div>

                                        </td>


                                        {{-- Price --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <div class="text-sm font-medium text-gray-900">
                                                ₹{{ number_format((float) $hall->price_per_day, 2) }}
                                            </div>

                                            <div class="mt-1 text-sm text-gray-500">
                                                per day
                                            </div>

                                        </td>


                                        {{-- Status --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            @if ($hall->status === 'available')

                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                                    Available
                                                </span>

                                            @elseif ($hall->status === 'maintenance')

                                                <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-800">
                                                    Maintenance
                                                </span>

                                            @else

                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800">
                                                    Inactive
                                                </span>

                                            @endif

                                        </td>


                                        {{-- Actions --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                            {{-- View --}}
                                            <a
                                                href="{{ route('halls.show', $hall) }}"
                                                class="mr-4 font-medium text-slate-700 transition hover:text-slate-900"
                                            >
                                                View
                                            </a>


                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('halls.edit', $hall) }}"
                                                class="mr-4 font-medium text-gray-600 transition hover:text-gray-900"
                                            >
                                                Edit
                                            </a>


                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('halls.destroy', $hall) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this hall?');"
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
                    @if ($halls->hasPages())

                        <div class="border-t border-gray-200 px-6 py-4">
                            {{ $halls->links() }}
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
                                    d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 10h.01M15 10h.01M9 13h.01M15 13h.01"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-4 text-lg font-semibold text-gray-900">
                            No halls yet
                        </h3>


                        <p class="mt-2 text-sm text-gray-500">
                            Start by adding your first banquet hall.
                        </p>


                        <a
                            href="{{ route('halls.create') }}"
                            class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            + Add Hall
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>