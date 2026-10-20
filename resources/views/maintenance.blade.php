<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('maintenance.title') }}</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-widgets.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <main class="kk-maintenance-page">
        <div class="kk-maintenance-orb kk-maintenance-orb--one"></div>
        <div class="kk-maintenance-orb kk-maintenance-orb--two"></div>
        <section class="kk-panel kk-maintenance-card">
            <a class="kk-maintenance-brand" href="{{ url('/') }}" aria-label="Kwami Kingdom home">
                <img src="{{ asset('img/kwamim.png') }}" alt="Kwami Kingdom">
            </a>
            <div class="kk-maintenance-icon"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></div>
            <span class="profile-kicker">{{ __('maintenance.eyebrow') }}</span>
            <h1>{{ __('maintenance.title') }}</h1>
            <p>{{ $maintenanceMessage }}</p>
            <div class="kk-maintenance-status"><span></span> {{ __('maintenance.status') }}</div>
            <div class="kk-maintenance-actions">
                <a class="kk-maintenance-action" href="{{ url()->current() }}" onclick="window.location.reload(); return false;">
                    <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                    <span>{{ __('maintenance.refresh') }}</span>
                </a>
                <a class="kk-maintenance-action kk-maintenance-action--instagram" href="https://instagram.com/kwamikingdom" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                    <span>Instagram</span>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
