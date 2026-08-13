<x-app-layout>

<x-slot name="header">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Event
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Update event information
            </p>
        </div>

        <a
            href="{{ route('events.show', $event) }}"
            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50"
        >
            Back to Event
        </a>
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        @if ($errors->any())
            <div class="mb-6 rounded-md bg-red-50 border border-red-200 px-4 py-3">
                <p class="text-sm font-semibold text-red-800">
                    Please correct the following errors:
                </p>

                <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('events.update', $event) }}"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            <!-- Event Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Event Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Update the basic details of the event.
                    </p>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Event Name -->
                        <div class="md:col-span-2">
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Event Name <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $event->name) }}"
                                required
                                maxlength="255"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <!-- Event Type -->
                        <div>
                            <label
                                for="event_type"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Event Type
                            </label>

                            <select
                                name="event_type"
                                id="event_type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select Event Type</option>

                                @foreach ([
                                    'Wedding',
                                    'Reception',
                                    'Birthday',
                                    'Corporate',
                                    'Conference',
                                    'Engagement',
                                    'Other'
                                ] as $type)
                                    <option
                                        value="{{ $type }}"
                                        @selected(old('event_type', $event->event_type) === $type)
                                    >
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label
                                for="status"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Status <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                @foreach ([
                                    'planned' => 'Planned',
                                    'ongoing' => 'Ongoing',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled'
                                ] as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected(old('status', $event->status) === $value)
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label
                                for="description"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('description', $event->description) }}</textarea>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Schedule -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Event Schedule
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Specify when the event will take place.
                    </p>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                        <!-- Event Date -->
                        <div>
                            <label
                                for="event_date"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Event Date <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="date"
                                name="event_date"
                                id="event_date"
                                value="{{ old('event_date', \Carbon\Carbon::parse($event->event_date)->format('Y-m-d')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <!-- Start Time -->
                        <div>
                            <label
                                for="start_time"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Start Time
                            </label>

                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                value="{{ old('start_time', $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        <!-- End Time -->
                        <div>
                            <label
                                for="end_time"
                                class="block text-sm font-medium text-gray-700"
                            >
                                End Time
                            </label>

                            <input
                                type="time"
                                name="end_time"
                                id="end_time"
                                value="{{ old('end_time', $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                    </div>
                </div>
            </div>

            <!-- Guest Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Guest Information
                    </h3>

                    <div class="mt-6">

                        <label
                            for="guest_count"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Number of Guests <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="guest_count"
                            id="guest_count"
                            value="{{ old('guest_count', $event->guest_count) }}"
                            min="1"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Additional Information
                    </h3>

                    <div class="mt-6 space-y-6">

                        <!-- Special Requirements -->
                        <div>
                            <label
                                for="special_requirements"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Special Requirements
                            </label>

                            <textarea
                                name="special_requirements"
                                id="special_requirements"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('special_requirements', $event->special_requirements) }}</textarea>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label
                                for="notes"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Notes
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('notes', $event->notes) }}</textarea>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3">

                <a
                    href="{{ route('events.show', $event) }}"
                    class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    Update Event
                </button>

            </div>

        </form>

    </div>
</div>
</x-app-layout>
