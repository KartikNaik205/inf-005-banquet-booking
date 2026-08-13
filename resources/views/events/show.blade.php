<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Event Details
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View event information
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('events.edit', $event) }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    Edit Event
                </a>

                <a
                    href="{{ route('events.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50"
                >
                    Back to Events
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $statusClasses = match ($event->status) {
            'planned' => 'bg-blue-100 text-blue-800',
            'ongoing' => 'bg-green-100 text-green-800',
            'completed' => 'bg-gray-100 text-gray-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-yellow-100 text-yellow-800',
        };
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Event Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    <div class="flex items-start justify-between gap-6">

                        <div>
                            <p class="text-sm font-medium text-indigo-600">
                                {{ $event->event_code }}
                            </p>

                            <h1 class="mt-1 text-2xl font-bold text-gray-900">
                                {{ $event->name }}
                            </h1>

                            @if ($event->event_type)
                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $event->event_type }}
                                </p>
                            @endif
                        </div>

                        <div class="text-right">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>

                    </div>

                    @if ($event->description)
                        <div class="mt-6 border-t border-gray-200 pt-5">
                            <h3 class="text-sm font-semibold text-gray-700">
                                Description
                            </h3>

                            <p class="mt-2 text-sm text-gray-600 whitespace-pre-line">
                                {{ $event->description }}
                            </p>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Event Schedule -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Event Schedule
                    </h3>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">
                                Event Date
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Start Time
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('h:i A') : 'Not specified' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                End Time
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('h:i A') : 'Not specified' }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Guest Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Guest Information
                    </h3>

                    <div class="mt-5">
                        <p class="text-sm text-gray-500">
                            Number of Guests
                        </p>

                        <p class="mt-1 text-2xl font-bold text-gray-900">
                            {{ number_format($event->guest_count) }}
                        </p>
                    </div>

                </div>
            </div>

            <!-- Additional Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Additional Information
                    </h3>

                    <div class="mt-5 space-y-5">

                        @if ($event->special_requirements)
                            <div>
                                <p class="text-sm font-medium text-gray-700">
                                    Special Requirements
                                </p>

                                <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">
                                    {{ $event->special_requirements }}
                                </p>
                            </div>
                        @endif

                        @if ($event->notes)
                            <div>
                                <p class="text-sm font-medium text-gray-700">
                                    Notes
                                </p>

                                <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">
                                    {{ $event->notes }}
                                </p>
                            </div>
                        @endif

                        @if (!$event->special_requirements && !$event->notes)
                            <p class="text-sm text-gray-500">
                                No additional information provided.
                            </p>
                        @endif

                    </div>

                </div>
            </div>

            <!-- Record Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Record Information
                    </h3>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">
                                Created At
                            </p>

                            <p class="mt-1 text-sm text-gray-900">
                                {{ $event->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Last Updated
                            </p>

                            <p class="mt-1 text-sm text-gray-900">
                                {{ $event->updated_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
