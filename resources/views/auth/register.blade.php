<x-guest-layout>

    <div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center px-4">

        {{-- Samaroh Brand --}}
        <div class="mb-5 text-center">

            <h1 class="text-3xl font-bold tracking-wide text-slate-900">
                Samaroh
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Banquet & Event Management
            </p>

        </div>


        {{-- Registration Card --}}
        <div class="w-full max-w-xs rounded-lg bg-white shadow-sm">

            <div class="px-5 py-5">

                {{-- Header --}}
                <div class="mb-5">

                    <h2 class="text-lg font-semibold text-gray-900">
                        Create Account
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Create your Samaroh account to get started.
                    </p>

                </div>


                <form method="POST" action="{{ route('register') }}">

                    @csrf


                    {{-- Name --}}
                    <div>

                        <x-input-label
                            for="name"
                            :value="__('Name')"
                            class="text-sm font-medium text-gray-700"
                        />

                        <x-text-input
                            id="name"
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Enter your name"
                        />

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Email --}}
                    <div class="mt-4">

                        <x-input-label
                            for="email"
                            :value="__('Email')"
                            class="text-sm font-medium text-gray-700"
                        />

                        <x-text-input
                            id="email"
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autocomplete="username"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Password --}}
                    <div class="mt-4">

                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="text-sm font-medium text-gray-700"
                        />

                        <x-text-input
                            id="password"
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Create a password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Confirm Password --}}
                    <div class="mt-4">

                        <x-input-label
                            for="password_confirmation"
                            :value="__('Confirm Password')"
                            class="text-sm font-medium text-gray-700"
                        />

                        <x-text-input
                            id="password_confirmation"
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Confirm your password"
                        />

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Actions --}}
                    <div class="mt-5 flex items-center justify-between">

                        <a
                            href="{{ route('login') }}"
                            class="text-xs font-medium text-slate-700 hover:text-slate-900"
                        >
                            Already registered?
                        </a>


                        <button
                            type="submit"
                            class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Sign Up
                        </button>

                    </div>

                </form>

            </div>

        </div>


        {{-- Footer --}}
        <p class="mt-5 text-xs text-gray-400">
            © {{ date('Y') }} Samaroh
        </p>

    </div>

</x-guest-layout>