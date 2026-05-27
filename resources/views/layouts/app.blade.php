<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="ms-auto btn-group btn-group-sm" role="group" aria-label="idioma">
            <a
                href="{{ route('locale.switch', ['locale' => 'es']) }}"
                class="btn btn-outline-primary {{ app()->getLocale() === 'es' ? 'btn-light' : 'btn-outline-light' }}"            
            >ES</a>
            <a
                href="{{ route('locale.switch', ['locale' => 'en']) }}"
                class="btn btn-outline-primary {{ app()->getLocale() === 'en' ? 'btn-light' : 'btn-outline-light' }}"            
            >EN</a>
        </div>
    </body>
</html>
