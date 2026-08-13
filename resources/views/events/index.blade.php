<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Events
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    Manage events and their schedules
                </p>
            </div>

            <a
                href="{{ route('events.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                + Add Event
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 border border-green-200 p-4">
                    <p class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- Events Card --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        All Events
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        A list of all events registered in the system.
                    </p>
                </div>

                @if ($events->count())

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Event
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Type
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Guests
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach ($events as $event)

                                    <tr class="hover:bg-gray-50">

                                        {{-- Event --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $event->name }}
                                            </div>

                                            <div class="text-xs text-gray-500">
                                                {{ $event->event_code }}
                                            </div>
                                        </td>

                                        {{-- Type --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-700">
                                                {{ $event->event_type ?: '—' }}
                                            </span>
                                        </td>

                                        {{-- Date --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $event->event_date->format('d M Y') }}
                                            </div>

                                            @if ($event->start_time || $event->end_time)
                                                <div class="text-xs text-gray-500">
                                                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('h:i A') : '—' }}
                                                    -
                                                    {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('h:i A') : '—' }}
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Guests --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-700">
                                                {{ number_format($event->guest_count) }}
                                            </span>
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-4 whitespace-nowrap">

                                            @php
                                                $statusClasses = [
                                                    'planned' => 'bg-blue-100 text-blue-800',
                                                    'ongoing' => 'bg-yellow-100 text-yellow-800',
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'cancelled' => 'bg-red-100 text-red-800',
                                                ];
                                            @endphp

                                            <span
                                                class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$event->status] ?? 'bg-gray-100 text-gray-800' }}"
                                            >
                                                {{ ucfirst($event->status) }}
                                            </span>

                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">

                                            <div class="flex justify-end gap-2">

                                                <a
                                                    href="{{ route('events.show', $event) }}"
                                                    class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 font-medium"
                                                >
                                                    View
                                                </a>

                                                <a
                                                    href="{{ route('events.edit', $event) }}"
                                                    class="inline-flex items-center px-3 py-1.5 bg-indigo-100 text-indigo-700 rounded-md hover:bg-indigo-200 font-medium"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('events.destroy', $event) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this event?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded-md hover:bg-red-200 font-medium"
                                                    >
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($events->hasPages())
                        <div class="p-6 border-t border-gray-200">
                            {{ $events->links() }}
                        </div>
                    @endif

                @else

                    {{-- Empty State --}}
                    <div class="p-12 text-center">

                        <div class="text-5xl mb-4">
                            📅
                        </div>

                        <h3 class="text-lg font-semibold text-gray-800">
                            No events found
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            No events have been added yet.
                        </p>

                        <a
                            href="{{ route('events.create') }}"
                            class="inline-flex items-center mt-6 px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700"
                        >
                            Add Your First Event
                        </a>

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>