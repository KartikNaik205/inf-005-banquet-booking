<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Notifications
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View and manage your system notifications.
                </p>
            </div>

            @if ($unreadCount > 0)

                <form
                    method="POST"
                    action="{{ route('notifications.read-all') }}"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800"
                    >
                        Mark All as Read
                    </button>
                </form>

            @endif

        </div>

    </x-slot>


    <div class="py-8">

        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">


            {{-- =====================================================
                 SUCCESS MESSAGE
            ====================================================== --}}

            @if (session('success'))

                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- =====================================================
                 NOTIFICATION SUMMARY
            ====================================================== --}}

            <div class="mb-6 grid gap-4 sm:grid-cols-2">

                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">

                    <p class="text-sm text-gray-500">
                        Total Notifications
                    </p>

                    <p class="mt-1 text-2xl font-bold text-slate-900">
                        {{ $notifications->total() }}
                    </p>

                </div>


                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">

                    <p class="text-sm text-gray-500">
                        Unread Notifications
                    </p>

                    <p class="mt-1 text-2xl font-bold text-slate-900">
                        {{ $unreadCount }}
                    </p>

                </div>

            </div>


            {{-- =====================================================
                 NOTIFICATIONS
            ====================================================== --}}

            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-100">


                {{-- Header --}}

                <div class="border-b border-gray-200 px-6 py-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="text-base font-semibold text-slate-900">
                                Notification Center
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Recent system activity and alerts.
                            </p>

                        </div>


                        @if ($unreadCount > 0)

                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                {{ $unreadCount }} unread
                            </span>

                        @endif

                    </div>

                </div>


                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                @if ($notifications->isEmpty())

                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="h-6 w-6 text-gray-500"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M14.857 17.082a23.848 23.848 0 0 1-5.714 0m9.142-9.5a6.75 6.75 0 1 0-13.5 0c0 7.142-3 7.142-3 9.5h19.5c0-2.358-3-2.358-3-9.5Z"
                                />
                            </svg>

                        </div>


                        <h3 class="mt-4 text-sm font-semibold text-gray-900">
                            No notifications
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            You're all caught up. New notifications will appear here.
                        </p>

                    </div>

                @else


                    {{-- =================================================
                         NOTIFICATION LIST
                    ================================================== --}}

                    <div class="divide-y divide-gray-100">

                        @foreach ($notifications as $notification)

                            <div
                                class="group flex gap-4 px-6 py-5 transition
                                {{ is_null($notification->read_at)
                                    ? 'bg-blue-50/40'
                                    : 'bg-white hover:bg-gray-50' }}"
                            >


                                {{-- Notification Icon --}}

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full
                                    {{ is_null($notification->read_at)
                                        ? 'bg-blue-100 text-blue-600'
                                        : 'bg-gray-100 text-gray-500' }}"
                                >

                                    @if (str_contains($notification->type, 'payment'))

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            class="h-5 w-5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M2.25 8.25h19.5m-16.5 0v8.25A2.25 2.25 0 0 0 7.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25V8.25m-16.5 0V6A2.25 2.25 0 0 1 4.5 3.75h15A2.25 2.25 0 0 1 21.75 6v2.25"
                                            />
                                        </svg>

                                    @elseif (str_contains($notification->type, 'booking'))

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            class="h-5 w-5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3.75 9h16.5M5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v11.5A2.25 2.25 0 0 1 18.75 20.5H5.25A2.25 2.25 0 0 1 3 18.25V6.75A2.25 2.25 0 0 1 5.25 4.5Z"
                                            />
                                        </svg>

                                    @elseif (str_contains($notification->type, 'invoice'))

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            class="h-5 w-5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M19.5 14.25v-9A2.25 2.25 0 0 0 17.25 3H6.75A2.25 2.25 0 0 0 4.5 5.25v13.5A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-4.5M8.25 7.5h7.5M8.25 11.25h7.5M8.25 15h4.5"
                                            />
                                        </svg>

                                    @elseif (str_contains($notification->type, 'event'))

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            class="h-5 w-5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 3v18m9-9H3m14.25-6.75L12 9l-5.25-3.75M17.25 17.25 12 15l-5.25 2.25"
                                            />
                                        </svg>

                                    @else

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            class="h-5 w-5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M14.857 17.082a23.848 23.848 0 0 1-5.714 0m9.142-9.5a6.75 6.75 0 1 0-13.5 0c0 7.142-3 7.142-3 9.5h19.5c0-2.358-3-2.358-3-9.5Z"
                                            />
                                        </svg>

                                    @endif

                                </div>


                                {{-- Notification Content --}}

                                <div class="min-w-0 flex-1">

                                    <div class="flex items-start justify-between gap-4">

                                        <div class="min-w-0">

                                            <div class="flex items-center gap-2">

                                                <h4 class="truncate text-sm
                                                    {{ is_null($notification->read_at)
                                                        ? 'font-semibold text-slate-900'
                                                        : 'font-medium text-gray-800' }}"
                                                >
                                                    {{ $notification->title }}
                                                </h4>


                                                @if (is_null($notification->read_at))

                                                    <span class="h-2 w-2 shrink-0 rounded-full bg-blue-600"></span>

                                                @endif

                                            </div>


                                            <p class="mt-1 text-sm leading-6 text-gray-600">
                                                {{ $notification->message }}
                                            </p>


                                            <div class="mt-2 flex items-center gap-3 text-xs text-gray-400">

                                                <span>
                                                    {{ $notification->created_at?->diffForHumans() }}
                                                </span>

                                                <span>
                                                    •
                                                </span>

                                                <span>
                                                    {{ ucwords(str_replace('_', ' ', $notification->type)) }}
                                                </span>

                                            </div>

                                        </div>


                                        {{-- Actions --}}

                                        <div class="flex shrink-0 items-center gap-2 opacity-0 transition group-hover:opacity-100">

                                            @if (is_null($notification->read_at))

                                                <form
                                                    method="POST"
                                                    action="{{ route('notifications.read', $notification) }}"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="rounded-md px-2.5 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                                    >
                                                        Mark as Read
                                                    </button>

                                                </form>

                                            @endif


                                            <form
                                                method="POST"
                                                action="{{ route('notifications.destroy', $notification) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this notification?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- =================================================
                         PAGINATION
                    ================================================== --}}

                    @if ($notifications->hasPages())

                        <div class="border-t border-gray-200 px-6 py-4">

                            {{ $notifications->links() }}

                        </div>

                    @endif

                @endif

            </div>

        </div>

    </div>

</x-app-layout>