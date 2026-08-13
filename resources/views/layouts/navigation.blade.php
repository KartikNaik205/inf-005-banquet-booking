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
                <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900"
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
                </button>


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