<nav class="border-b border-gray-200 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="flex h-16 items-center justify-between">

            {{-- Logo --}}
            <div class="flex shrink-0 items-center">

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white">
                        S
                    </div>

                    <div>
                        <div class="text-sm font-bold tracking-wide text-slate-900">
                            SAMAROH
                        </div>

                        <div class="text-xs text-slate-500">
                            Event Management
                        </div>
                    </div>

                </a>

            </div>


            {{-- Main Navigation --}}
            <div class="flex items-center gap-1">

                {{-- Home --}}
                <a
                    href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Home
                </a>


                {{-- Customers --}}
                <a
                    href="{{ route('customers.index') }}"
                    class="{{ request()->routeIs('customers.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Customers
                </a>


                {{-- Halls --}}
                <a
                    href="{{ route('halls.index') }}"
                    class="{{ request()->routeIs('halls.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Halls
                </a>


                {{-- Bookings --}}
                <a
                    href="{{ route('bookings.index') }}"
                    class="{{ request()->routeIs('bookings.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Bookings
                </a>


                {{-- Vendors --}}
                <a
                    href="{{ route('vendors.index') }}"
                    class="{{ request()->routeIs('vendors.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Vendors
                </a>


                {{-- Invoices --}}
                <a
                    href="{{ route('invoices.index') }}"
                    class="{{ request()->routeIs('invoices.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Invoices
                </a>


                {{-- Payments --}}
                <a
                    href="{{ route('payments.index') }}"
                    class="{{ request()->routeIs('payments.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Payments
                </a>


                {{-- Expenses --}}
                <a
                    href="{{ route('expenses.index') }}"
                    class="{{ request()->routeIs('expenses.*')
                        ? 'bg-slate-100 text-slate-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                        rounded-md px-3 py-2 text-sm font-medium transition"
                >
                    Expenses
                </a>

            </div>


            {{-- User Menu --}}
            <div class="flex shrink-0 items-center gap-4">

                {{-- Notification --}}
                <div
                    x-data="{ open: false }"
                    class="relative"
                >

                    {{-- Notification Button --}}
                    <button
                        type="button"
                        @click="open = !open"
                        @click.outside="open = false"
                        class="relative flex h-9 w-9 items-center justify-center rounded-md text-gray-500 transition hover:bg-gray-100 hover:text-gray-900"
                    >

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


                        {{-- Unread Count --}}
                        @php
                            $unreadNotifications = auth()->user()
                                ->notifications()
                                ->whereNull('read_at')
                                ->count();
                        @endphp

                        @if ($unreadNotifications > 0)
                            <span
                                class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-slate-900 px-1 text-[10px] font-semibold text-white"
                            >
                                {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                            </span>
                        @endif

                    </button>


                    {{-- Notification Dropdown --}}
                    <div
                        x-show="open"
                        x-transition
                        style="display: none;"
                        class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg"
                    >

                        {{-- Dropdown Header --}}
                        <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">

                            <div>
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Notifications
                                </h3>

                                <p class="mt-0.5 text-xs text-gray-500">
                                    Your latest updates
                                </p>
                            </div>

                            @if ($unreadNotifications > 0)
                                <form
                                    method="POST"
                                    action="{{ route('notifications.read-all') }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="text-xs font-medium text-slate-600 hover:text-slate-900"
                                    >
                                        Mark all as read
                                    </button>
                                </form>
                            @endif

                        </div>


                        {{-- Notifications --}}
                        <div class="max-h-80 overflow-y-auto">

                            @php
                                $recentNotifications = auth()->user()
                                    ->notifications()
                                    ->latest()
                                    ->take(5)
                                    ->get();
                            @endphp

                            @forelse ($recentNotifications as $notification)

                                <div
                                    class="border-b border-gray-100 last:border-b-0
                                    {{ is_null($notification->read_at)
                                        ? 'bg-slate-50'
                                        : 'bg-white' }}"
                                >

                                    <form
                                        method="POST"
                                        action="{{ route('notifications.read', $notification) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="block w-full px-4 py-3 text-left transition hover:bg-gray-50"
                                        >

                                            <div class="flex gap-3">

                                                {{-- Unread Indicator --}}
                                                <div class="pt-1.5">

                                                    @if (is_null($notification->read_at))
                                                        <span class="block h-2 w-2 rounded-full bg-slate-900"></span>
                                                    @else
                                                        <span class="block h-2 w-2 rounded-full bg-gray-200"></span>
                                                    @endif

                                                </div>


                                                <div class="min-w-0 flex-1">

                                                    <p class="truncate text-sm font-medium text-gray-900">
                                                        {{ $notification->title }}
                                                    </p>

                                                    <p class="mt-1 line-clamp-2 text-xs text-gray-500">
                                                        {{ $notification->message }}
                                                    </p>

                                                    <p class="mt-1.5 text-[11px] text-gray-400">
                                                        {{ $notification->created_at?->diffForHumans() }}
                                                    </p>

                                                </div>

                                            </div>

                                        </button>

                                    </form>

                                </div>

                            @empty

                                <div class="px-4 py-8 text-center">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.5"
                                        stroke="currentColor"
                                        class="mx-auto h-8 w-8 text-gray-300"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M14.857 17.082a23.848 23.848 0 0 1-5.714 0m9.142-9.5a6.75 6.75 0 1 0-13.5 0c0 7.142-3 7.142-3 9.5h19.5c0-2.358-3-7.142-3-9.5h19.5Z"
                                        />
                                    </svg>

                                    <p class="mt-2 text-sm font-medium text-gray-700">
                                        No notifications
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        You're all caught up.
                                    </p>

                                </div>

                            @endforelse

                        </div>


                        {{-- Footer --}}
                        <div class="border-t border-gray-200 bg-gray-50 px-4 py-3 text-center">

                            <a
                                href="{{ route('notifications.index') }}"
                                class="text-sm font-medium text-slate-700 transition hover:text-slate-900"
                            >
                                View all notifications
                            </a>

                        </div>

                    </div>

                </div>


                {{-- User --}}
                <div class="flex items-center gap-3">

                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="text-xs text-gray-500">
                            {{ auth()->user()->role?->name === 'Super Administrator'
                                ? 'Administrator'
                                : (auth()->user()->role?->name ?? 'User') }}
                        </div>
                    </div>


                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-sm font-semibold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                </div>


                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-red-50 hover:text-red-600"
                    >
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>
</nav>
