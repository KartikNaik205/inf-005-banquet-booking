<x-guest-layout>

    <div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center px-4 py-8">

        {{-- Samaroh Brand --}}
        <div class="mb-6 text-center">

            <h1 class="text-3xl font-bold tracking-wide text-slate-900">
                Samaroh
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Banquet & Event Management
            </p>

        </div>


        {{-- Login Card --}}
        <div class="w-full max-w-sm overflow-hidden rounded-lg bg-white shadow-sm">

            {{-- Card Header --}}
            <div class="border-b border-gray-200 px-6 py-4">

                <h2 class="text-lg font-semibold text-gray-900">
                    Welcome
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Sign in to your account.
                </p>

            </div>


            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="space-y-5 p-6">

                    {{-- Session Status --}}
                    <x-auth-session-status
                        class="text-sm text-green-700"
                        :status="session('status')"
                    />


                    {{-- Validation Error --}}
                    @if ($errors->any())

                        <div class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                            Please check your login details.
                        </div>

                    @endif


                    {{-- Email --}}
                    <div>

                        <x-input-label
                            for="email"
                            :value="__('Email')"
                            class="text-sm font-medium text-gray-700"
                        />

                        <x-text-input
                            id="email"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Password --}}
                    <div>

                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="text-sm font-medium text-gray-700"
                        />

                        <x-text-input
                            id="password"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm transition focus:border-slate-500 focus:ring-slate-500"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Remember Me --}}
                    <div class="flex items-center">

                        <label
                            for="remember_me"
                            class="inline-flex items-center"
                        >

                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded border-gray-300 text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                                name="remember"
                            >

                            <span class="ms-2 text-sm text-gray-600">
                                {{ __('Remember me') }}
                            </span>

                        </label>

                    </div>


                    {{-- Actions --}}
                    <div class="flex items-center justify-between">

                        @if (Route::has('password.request'))

                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm font-medium text-slate-700 transition hover:text-slate-900"
                            >
                                Forgot password?
                            </a>

                        @endif

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-5 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Log in
                        </button>

                    </div>

                <div class="mt-4 border-t border-gray-100 pt-4 text-center">

                    <p class="text-xs text-gray-500">
                         Don't have an account?
                         <a
                             href="{{ route('register') }}"
                             class="font-medium text-slate-700 hover:text-slate-900"
                         >
                             Sign up
                         </a>
                    </p>

                    </div>

                </div>

            </form>

        </div>


        {{-- Footer --}}
        <p class="mt-6 text-xs text-gray-400">
            © {{ date('Y') }} Samaroh
        </p>

    </div>

</x-guest-layout>