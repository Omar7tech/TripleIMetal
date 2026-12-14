@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ? $title.' | '.config('app.name') : config('app.name') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/logo-mark.svg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-charcoal antialiased">
        <a
            href="#main"
            class="sr-only rounded-full bg-charcoal px-5 py-3 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60]"
        >Skip to content</a>

        <x-navigation />

        <main id="main" tabindex="-1" class="outline-none">
            {{ $slot }}
        </main>

        <x-whatsapp-button />
    </body>
</html>
