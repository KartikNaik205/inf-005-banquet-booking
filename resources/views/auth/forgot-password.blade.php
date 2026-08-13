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


        {{-- Forgot Password Card --}}
        <div class="w-full max-w-xs rounded-lg bg-white shadow-sm">

            <div class="px-5 py-5">

                {{-- Header --}}
                <div class="mb-5">

                    <h2 class="text-lg font-semibold text-gray-900">
                        Forgot Password?
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                        Enter your email address and we'll send you a password
                        reset link.
                    </p>

                </div>


                {{-- Session Status --}}
                <x-auth-session-status
                    class="mb-4 text-sm text-green-700"
                    :status="session('status')"
                />


                {{-- Validation Errors --}}
                @if ($errors->any())

                    <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700">
                        Please check your email address and try again.
                    </div>

                @endif


                <form method="POST" action="{{ route('password.email') }}">

                    @csrf


                    {{-- Email --}}
                    <div>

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
                            autofocus
                            autocomplete="email"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-1"
                        />

                    </div>


                    {{-- Actions --}}
                    <div class="mt-5 flex items-center justify-between">

                        <a
                            href="{{ route('login') }}"
                            class="text-xs font-medium text-slate-700 hover:text-slate-900"
                        >
                            Back to login
                        </a>


                        <button
                            type="submit"
                            class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                        >
                            Email Password Reset Link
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