<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Kwami Kingdom') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/miraculous-identity.css') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="kk-guest-body">
        <main class="kk-guest-shell">
            <a class="kk-guest-brand" href="{{ url('/') }}" aria-label="Kwami Kingdom"><img src="{{ asset('img/kwamim.png') }}" alt="Kwami Kingdom"><span>KWAMI KINGDOM</span></a>
            <section class="kk-guest-card">{{ $slot }}</section>
            <a class="kk-guest-back" href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kwami Kingdom'a dön</a>
        </main>
    </body>
</html>
