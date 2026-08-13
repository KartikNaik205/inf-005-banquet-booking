<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Samaroh') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
        rel="stylesheet"
    />

    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100 text-gray-900">

    <div class="min-h-screen">

        {{-- Navigation --}}
        @include('layouts.navigation')


        {{-- Page Heading --}}
        @isset($header)
            <header class="bg-white border-b border-gray-200">
                <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset


        {{-- Page Content --}}
        <main>
            {{ $slot }}
        </main>


        {{-- Footer --}}
        <footer class="mt-8 border-t border-gray-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">

                <div class="flex flex-col items-center justify-between gap-1 text-center sm:flex-row sm:text-left">

                    <p class="text-xs text-gray-400">
                        © {{ date('Y') }} Samaroh
                    </p>

                    <p class="text-xs text-gray-400">
                        Banquet & Event Management
                    </p>

                </div>

            </div>
        </footer>

    </div>

</body>
</html>