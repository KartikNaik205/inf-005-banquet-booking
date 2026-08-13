<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    New Event
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    Create a new event
                </p>
            </div>

            <a
                href="{{ route('events.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50"
            >
                Back to Events
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-4">
                    <h3 class="text-sm font-semibold text-red-800">
                        Please correct the following errors:
                    </h3>

                    <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('events.store') }}"
                class="space-y-6"
            >

                @csrf

                {{-- Event Information --}}
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Event Information
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Enter the basic details of the event.
                        </p>
                    </div>

                    <div class="p-6 space-y-6">

                        {{-- Name --}}
                        <div>
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Event Name <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                maxlength="255"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="e.g. Annual Corporate Conference"
                            >
                        </div>

                        {{-- Event Type --}}
                        <div>
                            <label
                                for="event_type"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Event Type
                            </label>

                            <select
                                id="event_type"
                                name="event_type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select Event Type</option>

                                <option value="Wedding" @selected(old('event_type') === 'Wedding')>
                                    Wedding
                                </option>

                                <option value="Reception" @selected(old('event_type') === 'Reception')>
                                    Reception
                                </option>

                                <option value="Birthday" @selected(old('event_type') === 'Birthday')>
                                    Birthday
                                </option>

                                <option value="Corporate" @selected(old('event_type') === 'Corporate')>
                                    Corporate
                                </option>

                                <option value="Conference" @selected(old('event_type') === 'Conference')>
                                    Conference
                                </option>

                                <option value="Engagement" @selected(old('event_type') === 'Engagement')>
                                    Engagement
                                </option>

                                <option value="Other" @selected(old('event_type') === 'Other')>
                                    Other
                                </option>
                            </select>
                        </div>

                        {{-- Description --}}
                        <div>
                            <label
                                for="description"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Describe the event..."
                            >{{ old('description') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Event Schedule --}}
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Event Schedule
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Specify when the event will take place.
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                        {{-- Date --}}
                        <div>
                            <label
                                for="event_date"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Event Date <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="date"
                                id="event_date"
                                name="event_date"
                                value="{{ old('event_date') }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        {{-- Start Time --}}
                        <div>
                            <label
                                for="start_time"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Start Time
                            </label>

                            <input
                                type="time"
                                id="start_time"
                                name="start_time"
                                value="{{ old('start_time') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                        {{-- End Time --}}
                        <div>
                            <label
                                for="end_time"
                                class="block text-sm font-medium text-gray-700"
                            >
                                End Time
                            </label>

                            <input
                                type="time"
                                id="end_time"
                                name="end_time"
                                value="{{ old('end_time') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>

                    </div>
                </div>

                {{-- Guest Information --}}
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Guest Information
                        </h3>
                    </div>

                    <div class="p-6">

                        <label
                            for="guest_count"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Number of Guests <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="guest_count"
                            name="guest_count"
                            value="{{ old('guest_count') }}"
                            required
                            min="1"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="e.g. 250"
                        >

                    </div>
                </div>

                {{-- Status --}}
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Event Status
                        </h3>
                    </div>

                    <div class="p-6">

                        <label
                            for="status"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Status <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="planned" @selected(old('status', 'planned') === 'planned')>
                                Planned
                            </option>

                            <option value="ongoing" @selected(old('status') === 'ongoing')>
                                Ongoing
                            </option>

                            <option value="completed" @selected(old('status') === 'completed')>
                                Completed
                            </option>

                            <option value="cancelled" @selected(old('status') === 'cancelled')>
                                Cancelled
                            </option>
                        </select>

                    </div>
                </div>

                {{-- Additional Information --}}
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Additional Information
                        </h3>
                    </div>

                    <div class="p-6 space-y-6">

                        {{-- Special Requirements --}}
                        <div>
                            <label
                                for="special_requirements"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Special Requirements
                            </label>

                            <textarea
                                id="special_requirements"
                                name="special_requirements"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Any special arrangements or requirements..."
                            >{{ old('special_requirements') }}</textarea>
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
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Additional notes..."
                            >{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-end gap-3">

                    <a
                        href="{{ route('events.index') }}"
                        class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Create Event
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>