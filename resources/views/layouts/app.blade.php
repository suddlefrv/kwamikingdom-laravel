<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $isStaff = auth()->check() && (int) auth()->user()->permission > 2;
            $pageTitle = seoTitle();
            $pageDescription = \Illuminate\Support\Str::limit(trim(strip_tags(getDescBro())), 160, '');
            $canonicalUrl = url()->current();
            $socialImage = asset('img/fav.png');
            $locale = str_replace('_', '-', app()->getLocale());
        @endphp
        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="robots" content="{{ request()->routeIs('profile.*', 'dashboard', 'login*', 'register', 'password.*', 'verification.*', 'admin.*') ? 'noindex, nofollow' : 'index, follow' }}">
        <link rel="canonical" href="{{ $canonicalUrl }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <meta property="og:type" content="{{ request()->routeIs('watch.*', 'shorts.show') ? 'video.episode' : 'website' }}">
        <meta property="og:url" content="{{ $canonicalUrl }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:image" content="{{ $socialImage }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:site_name" content="{{ seoBrand() }}">
        <meta property="og:locale" content="{{ $locale }}">
        <meta name="twitter:site" content="TheMiraculous">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image:src" content="{{ $socialImage }}">
        <meta name="twitter:image:alt" content="{{ $pageTitle }}">
        <meta name="theme-color" content="#a855f7">

        <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
        <link rel="dns-prefetch" href="//fonts.googleapis.com">
        <link rel="dns-prefetch" href="//fonts.gstatic.com">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
@if(!$isStaff)
<script type="text/javascript">
(function(d, w, u){
const webId = 22235;
const interval = 30;
const waitTime = 0;
var n = d.getElementsByTagName("script")[0],
s = d.createElement("script");
s.id = "kk-ad-script";
s.type = "text/javascript";
s.async = true;
s.src = u;
s.onload = function(){
window.kkAdScriptLoaded = true;
window.dispatchEvent(new Event("kk-ad-script-loaded"));
if(waitTime > 0){
setTimeout(function(){
if (typeof PC === "function") {
new PC(webId, interval);
}
}, (waitTime > 10 ? 10 : waitTime) * 1000)
}else{
if (typeof PC === "function") {
new PC(webId, interval);
}
}
};
s.onerror = function(){
window.kkAdScriptBlocked = true;
window.dispatchEvent(new Event("kk-ad-script-blocked"));
};
if(w.opera == "[object Opera]"){
d.addEventListener("DOMContentLoaded", function(){
n.parentNode.insertBefore(s, n);
}, false);
}else{
n.parentNode.insertBefore(s, n);
}
})(document, window, 'https://flarby.com/cdn/app.min.js');
</script>
@endif
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-PYVDSDX59J"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-PYVDSDX59J');
</script>


        <link rel="stylesheet" href="{{ asset('css/bootstrap-reboot.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/slider-radio.css') }}">
        <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/vanilla-lazyload@19.1.3/dist/lazyload.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@5/dark.css" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
        <link rel="stylesheet" href="{{ asset('css/main.css') }}">
        <link rel="stylesheet" href="{{ asset('css/theme-widgets.css') }}">
        <link rel="stylesheet" href="{{ asset('css/miraculous-identity.css') }}">
        <link rel="stylesheet" href="{{ asset('fa/css/all.css') }}" />
        <link rel="icon" type="image/png" href="{{ asset('img/fav.png') }}" sizes="32x32">
        <link rel="apple-touch-icon" href="{{ asset('img/fav.png') }}">
        <meta name="keywords" content="{{ getKW() }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="author" content="suddlefrv">
        @foreach(seoStructuredData() as $structuredData)
        <script type="application/ld+json">
        {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
        @endforeach
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.css">
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <style>
            html,
            body {
                max-width: 100%;
                overflow-x: hidden;
            }
            html.kk-transition-enabled body {
                position: relative;
                min-height: 100vh;
                background: #090c14;
            }
            html.kk-transition-enabled body::before,
            html.kk-transition-enabled body::after {
                position: fixed;
                z-index: 0;
                width: 46vw;
                height: 46vw;
                max-width: 760px;
                max-height: 760px;
                border-radius: 50%;
                content: "";
                pointer-events: none;
                will-change: transform;
            }
            html.kk-transition-enabled body::before {
                top: -20vw;
                left: -14vw;
                background: radial-gradient(circle, rgba(139, 66, 255, .2) 0, rgba(105, 50, 211, .1) 28%, transparent 70%);
                filter: blur(18px);
                animation: kk-backlight-drift 18s ease-in-out infinite alternate;
            }
            html.kk-transition-enabled body::after {
                right: -15vw;
                bottom: -24vw;
                background: radial-gradient(circle, rgba(236, 98, 184, .16) 0, rgba(57, 130, 246, .1) 30%, transparent 71%);
                filter: blur(22px);
                animation: kk-backlight-drift-reverse 23s ease-in-out infinite alternate;
            }
            html.kk-transition-enabled #app {
                position: relative;
                z-index: 1;
                max-width: 100%;
                opacity: 1;
                transform: translate3d(0, 0, 0);
                transition: opacity .38s ease, transform .38s cubic-bezier(.22, .61, .36, 1);
            }
            html.kk-transition-enabled #app::before {
                position: fixed;
                z-index: -1;
                inset: 0;
                background:
                    linear-gradient(rgba(255, 255, 255, .018) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, .018) 1px, transparent 1px);
                background-size: 72px 72px;
                content: "";
                opacity: .24;
                pointer-events: none;
                mask-image: linear-gradient(to bottom, rgba(0, 0, 0, .85), transparent 88%);
            }
            html.kk-transition-enabled body:not(.kk-page-ready) #app {
                opacity: 0;
                transform: translate3d(24px, 0, 0);
            }
            html.kk-transition-enabled body.kk-page-leaving #app {
                opacity: .2;
                transform: translate3d(-24px, 0, 0);
                pointer-events: none;
            }
            @media (prefers-reduced-motion: reduce) {
                html.kk-transition-enabled #app {
                    transition-duration: .01ms !important;
                }
                html.kk-transition-enabled body::before,
                html.kk-transition-enabled body::after {
                    animation: none !important;
                }
            }
            @keyframes kk-backlight-drift {
                0% { transform: translate3d(0, 0, 0) scale(1); }
                50% { transform: translate3d(18vw, 12vh, 0) scale(1.14); }
                100% { transform: translate3d(8vw, 30vh, 0) scale(.92); }
            }
            @keyframes kk-backlight-drift-reverse {
                0% { transform: translate3d(0, 0, 0) scale(1); }
                50% { transform: translate3d(-17vw, -13vh, 0) scale(1.12); }
                100% { transform: translate3d(-5vw, -28vh, 0) scale(.9); }
            }
            .btn-custom{
                padding: 5px 20px 5px 20px;
                border-radius: 4px;
                color:#fff;
                background-color: #a855f7;
                text-align: center;
            }
            .uyari-sistem{
                margin: auto;
                margin-bottom: 30px;
            }
            .uyari {
                position: relative;
                padding: 5px;
                text-align: center;
                margin-bottom: 15px;
                border: 1px solid #121212;
            }



            .uyari img {
                max-height: 180px;
                border-radius: 15px;
                display: block;
                margin: auto;
                box-shadow: 0px 0px 15px 15px rgb(84 25 129 / 10%);
            }
            .msg-uyari {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                color: white;
                font-size: 20px;
                font-weight: bold;
                text-shadow: 1px 1px 5px black;
                pointer-events: none;
            }
            @media screen and (max-width: 450px) {

                .uyari img {
                    max-height: 64px;
                    border-radius: 15px;
                    display: block;
                    margin: auto;
                    margin-top: 20px;
                    box-shadow: 0px 0px 15px 15px rgb(84 25 129 / 10%);
                }
                .msg-uyari {
                    position: absolute;
                    top: 60%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    color: white;
                    font-size: 0.8rem;
                    font-weight: bold;
                    text-shadow: 1px 1px 5px black;
                    pointer-events: none;
                }
            }
        </style>
    </head>

    <body>
    <script>document.documentElement.classList.add('kk-transition-enabled');</script>
    @if(!$isStaff)
    <aside class="kk-adblock-gate" id="kk-adblock-gate" role="alertdialog" aria-modal="true" aria-labelledby="kk-adblock-title" hidden>
        <div class="kk-adblock-gate__panel">
            <div class="kk-adblock-gate__icon" aria-hidden="true">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="kk-adblock-gate__content">
            <strong>
                {{ app()->getLocale() === 'tr' ? 'Reklam engelleyici algılandı' : 'Ad blocker detected' }}
            </strong>
            <h1 id="kk-adblock-title">
                {{ app()->getLocale() === 'tr' ? 'Siteye devam etmek için reklam engelleyicinizi kapatın' : 'Disable your ad blocker to continue' }}
            </h1>
            <p>
                {{ app()->getLocale() === 'tr'
                    ? 'Reklam scripti engellendiği için site içeriği yüklenemiyor. Lütfen uBlock Origin Lite’ı bu site için kapatın ve sayfayı yenileyin.'
                    : 'The advertising script was blocked, so the site cannot load. Disable uBlock Origin Lite for this site and reload the page.' }}
            </p>
            <button type="button" class="kk-adblock-gate__reload" onclick="window.location.reload()">
                <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                {{ app()->getLocale() === 'tr' ? 'Sayfayı yenile' : 'Reload page' }}
            </button>
            </div>
        </div>
    </aside>
    @endif
    <!-- Mucize Loader -->

    <div id="app">
        <!-- Header Başlangıç -->
        @include('layouts.site-header')
        @if(false)
        <header class="header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="header__content">
                            <button class="header__menu" type="button" aria-label="Toggle navigation" aria-expanded="false">
                                <span></span>
                                <span></span>
                                <span></span>
                            </button>
                            <a href="/" class="header__logo" aria-label="Kwami Kingdom home">
                                <img src="{{ asset('img/kwamim.png')  }}" style="" alt="Kwami Kingdom">
                            </a>
                            <ul class="header__nav">

                                <li class="header__nav-item">
                                    <a class="header__nav-link" href="/">{{ __('messages.global.Home') }}</a>
                                </li>
                                <li class="header__nav-item">
                                    <a class="header__nav-link" href="/clips">{{ __('messages.words.clips') }}</a>
                                </li>
                                <li class="header__nav-item">
                                    <a class="header__nav-link" href="#" role="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ __('messages.global.Episodes') }} <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.93893 3.30334C1.08141 3.30334 0.384766 2.60669 0.384766 1.75047C0.384766 0.894254 1.08141 0.196308 1.93893 0.196308C2.79644 0.196308 3.49309 0.894254 3.49309 1.75047C3.49309 2.60669 2.79644 3.30334 1.93893 3.30334Z"/></svg></a>

                                    <ul class="dropdown-menu header__nav-menu" aria-labelledby="dropdownMenu1">
                                        @foreach($footerSeasons as $ep)

                                            <li><a href="/season/{{ $ep->id }}">{{ __('messages.words.season') }} {{ $ep->seasonorj }}</a></li>
                                        @endforeach
                                        <li><a href="/specials">{{ getWord("specials", "pagetitle") }}</a></li>
                                    </ul>
                                </li>

                                <li class="header__nav-item">
                                    <a class="header__nav-link" href="/credits">{{ __('messages.pagetitle.credits') }}</a>
                                </li>
                                <li class="header__nav-item">
                                    <a class="header__nav-link header__nav-link--live" href="/live">{{ __('messages.global.Live') }}<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="4" r="4" fill="#EB5757" fill-opacity="0.5"/><g filter="url(#filter0_d)"><circle cx="6" cy="4" r="2" fill="#EB5757"/></g><defs><filter id="filter0_d" x="0" y="0" width="12" height="12" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"/><feOffset dy="2"/><feGaussianBlur stdDeviation="2"/><feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.3 0"/><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/></filter></defs></svg></a>
                                </li>

                                <div class="header__actions">
                                    <style>
                                        .active{
                                            color: #c084fc!important;
                                        }
                                    </style>
                                    <div class="header__dropdown header__language-dropdown">
                                    <button class="header__user header__dropdown-toggle" type="button" id="eee" aria-haspopup="true" aria-expanded="false"><span>{{ __('messages.global.Language') }}</span> <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.93893 3.30334C1.08141 3.30334 0.384766 2.60669 0.384766 1.75047C0.384766 0.894254 1.08141 0.196308 1.93893 0.196308C2.79644 0.196308 3.49309 0.894254 3.49309 1.75047C3.49309 2.60669 2.79644 3.30334 1.93893 3.30334Z"/></svg></button>
                                    <ul class="dropdown-menu header__nav-menu header__language-menu" aria-labelledby="eee">
                                        <li><a href="{{ url('lang/tr') }}" class="{{ App::getLocale() == 'tr' ? 'active' : '' }}">Türkçe</a></li>
                                        <li><a href="{{ url('lang/en') }}" class="{{ App::getLocale() == 'en' ? 'active' : '' }}">English</a></li>
                                        <li><a href="{{ url('lang/de') }}" class="{{ App::getLocale() == 'de' ? 'active' : '' }}">Deutsch</a></li>
                                        <li><a href="{{ url('lang/es') }}" class="{{ App::getLocale() == 'es' ? 'active' : '' }}">Español</a></li>
                                        <li><a href="{{ url('lang/fr') }}" class="{{ App::getLocale() == 'fr' ? 'active' : '' }}">Français</a></li>
                                        <li><a href="{{ url('lang/it') }}" class="{{ App::getLocale() == 'it' ? 'active' : '' }}">Italiano</a></li>
                                        <li><a href="{{ url('lang/pt') }}" class="{{ App::getLocale() == 'pt' ? 'active' : '' }}">Português</a></li>
                                        <li><a href="{{ url('lang/ru') }}" class="{{ App::getLocale() == 'ru' ? 'active' : '' }}">Русский</a></li>
                                    
                                    </ul>
                                    </div>
                                    @if (!Auth::check())
                                    <a href="/login" class="header__user">
                                        <span>{{ __('messages.global.Signin') }}</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20,12a1,1,0,0,0-1-1H11.41l2.3-2.29a1,1,0,1,0-1.42-1.42l-4,4a1,1,0,0,0-.21.33,1,1,0,0,0,0,.76,1,1,0,0,0,.21.33l4,4a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42L11.41,13H19A1,1,0,0,0,20,12ZM17,2H7A3,3,0,0,0,4,5V19a3,3,0,0,0,3,3H17a3,3,0,0,0,3-3V16a1,1,0,0,0-2,0v3a1,1,0,0,1-1,1H7a1,1,0,0,1-1-1V5A1,1,0,0,1,7,4H17a1,1,0,0,1,1,1V8a1,1,0,0,0,2,0V5A3,3,0,0,0,17,2Z"/></svg>
                                    </a>
                                    @else
                                    <div class="header__dropdown header__account-dropdown">
                                    <button class="header__user header__account-toggle header__dropdown-toggle" type="button" id="account-menu" aria-haspopup="true" aria-expanded="false">
                                        <img class="header__account-avatar" src="{{ getAvatar(Auth::user()->email) }}" alt="{{ Auth::user()->username }} profil fotoğrafı">
                                        <span class="header__account-name">{{ Auth::user()->username }}</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12.3,12.22A4.92,4.92,0,0,0,14,8.5a5,5,0,0,0-10,0,4.92,4.92,0,0,0,1.7,3.72A8,8,0,0,0,1,19.5a1,1,0,0,0,2,0,6,6,0,0,1,12,0,1,1,0,0,0,2,0A8,8,0,0,0,12.3,12.22ZM9,11.5a3,3,0,1,1,3-3A3,3,0,0,1,9,11.5Zm9.74.32A5,5,0,0,0,15,3.5a1,1,0,0,0,0,2,3,3,0,0,1,3,3,3,3,0,0,1-1.5,2.59,1,1,0,0,0-.5.84,1,1,0,0,0,.45.86l.39.26.13.07a7,7,0,0,1,4,6.38,1,1,0,0,0,2,0A9,9,0,0,0,18.74,11.82Z"></path>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu header__nav-menu header__account-menu" aria-labelledby="account-menu">
                                        <li><a href="{{ route('profile.edit') }}"><i class="fa-regular fa-user" aria-hidden="true"></i> Profile</a></li>
                                        @if ((int) Auth::user()->permission > 1)
                                            <li><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i> Admin Panel</a></li>
                                        @endif
                                        <li><a href="{{ route('profile.logout') }}"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> {{ getWord("signout", "profile") }}</a></li>
                                    </ul>
                                    </div>
                                    @endif


                                </div>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>

        </header>
        <!-- Header Bitiş -->
        @endif
        <!-- Ana Content -->




        @yield('content')
        <!-- Ana Content Bitiş -->


        @include('layouts.site-footer')
        @if(false)
        <footer class="footer">
            <div class="container">
                <div class="row">

                    {{-- Sol Blok --}}
                    <div class="col-12 col-sm-8 col-md-6 col-lg-4 col-xl-3 order-4 order-md-1 order-lg-4 order-xl-1">
                        <div class="footer__brand">
                            <div class="footer__flixtv">
                                <img src="{{ asset('img/kwamim.png') }}" style="max-height: 80px;" alt="Kwami Kingdom">
                            </div>
                            <span class="footer__eyebrow">Kwami Kingdom</span>
                        </div>
                        <p class="footer__tagline">Official home of Kwami Kingdom episodes, specials and community updates.</p>
                        <p class="footer__tagline">Support:
                            <a href="mailto:help@kwamikingdom.com">help@kwamikingdom.com</a>
                        </p>
                        <details class="footer-active-visitors">
                            <summary>
                                <span class="footer-active-visitors__pulse" aria-hidden="true"></span>
                                <span>{{ $activeVisitors->sum('visitors') }} {{ __('messages.homeui.active_visitors') }}</span>
                            </summary>
                            <div class="footer-active-visitors__details">
                                @forelse($activeVisitors as $visitor)
                                    <div class="footer-active-visitors__country">
                                        <span>{{ $visitor->country_code === 'UN' ? __('messages.homeui.unknown_country') : $visitor->country_code }}</span>
                                        <strong>{{ $visitor->visitors }}</strong>
                                    </div>
                                @empty
                                    <span>{{ __('messages.homeui.no_active_visitors') }}</span>
                                @endforelse
                            </div>
                        </details>
                        <div class="footer__social" aria-label="Social media links">
                            <a href="/twitter" target="_blank"><svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15Z" fill="#55ACEE"/><path d="M14.5508 12.1922L14.5822 12.7112L14.0576 12.6477C12.148 12.404 10.4798 11.5778 9.06334 10.1902L8.37085 9.50169L8.19248 10.0101C7.81477 11.1435 8.05609 12.3405 8.843 13.1455C9.26269 13.5904 9.16826 13.654 8.4443 13.3891C8.19248 13.3044 7.97215 13.2408 7.95116 13.2726C7.87772 13.3468 8.12953 14.3107 8.32888 14.692C8.60168 15.2217 9.15777 15.7407 9.76631 16.0479L10.2804 16.2915L9.67188 16.3021C9.08432 16.3021 9.06334 16.3127 9.12629 16.5351C9.33613 17.2236 10.165 17.9545 11.0883 18.2723L11.7388 18.4947L11.1723 18.8337C10.3329 19.321 9.34663 19.5964 8.36036 19.6175C7.88821 19.6281 7.5 19.6705 7.5 19.7023C7.5 19.8082 8.78005 20.4014 9.52499 20.6344C11.7598 21.3229 14.4144 21.0264 16.4079 19.8506C17.8243 19.0138 19.2408 17.3507 19.9018 15.7407C20.2585 14.8827 20.6152 13.315 20.6152 12.5629C20.6152 12.0757 20.6467 12.0121 21.2343 11.4295C21.5805 11.0906 21.9058 10.7198 21.9687 10.6139C22.0737 10.4126 22.0632 10.4126 21.5281 10.5927C20.6362 10.9105 20.5103 10.8681 20.951 10.3915C21.2762 10.0525 21.6645 9.43813 21.6645 9.25806C21.6645 9.22628 21.5071 9.27924 21.3287 9.37458C21.1398 9.4805 20.7202 9.63939 20.4054 9.73472L19.8388 9.91479L19.3247 9.56524C19.0414 9.37458 18.6427 9.16273 18.4329 9.09917C17.8978 8.95087 17.0794 8.97206 16.5967 9.14154C15.2852 9.6182 14.4563 10.8469 14.5508 12.1922Z" fill="white"/></svg></a>
                            <a href="/instagram" target="_blank"><svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15Z" fill="white"/><mask id="mask0" maskUnits="userSpaceOnUse" x="0" y="0" width="30" height="30"><path fill-rule="evenodd" clip-rule="evenodd" d="M0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15Z" fill="white"/></mask><g mask="url(#mask0)"><path fill-rule="evenodd" clip-rule="evenodd" d="M14.9984 7C12.8279 7 12.5552 7.00949 11.7022 7.04834C10.8505 7.08734 10.2692 7.22217 9.76048 7.42001C9.23431 7.62433 8.78797 7.89767 8.3433 8.3425C7.8983 8.78717 7.62496 9.23352 7.41996 9.75952C7.22162 10.2684 7.08662 10.8499 7.04829 11.7012C7.01012 12.5546 7.00012 12.8274 7.00012 15.0001C7.00012 17.1728 7.00979 17.4446 7.04846 18.2979C7.08762 19.1496 7.22246 19.731 7.42013 20.2396C7.62463 20.7658 7.89796 21.2122 8.3428 21.6568C8.78731 22.1018 9.23365 22.3758 9.75948 22.5802C10.2685 22.778 10.85 22.9128 11.7015 22.9518C12.5548 22.9907 12.8273 23.0002 14.9999 23.0002C17.1727 23.0002 17.4446 22.9907 18.2979 22.9518C19.1496 22.9128 19.7316 22.778 20.2406 22.5802C20.7666 22.3758 21.2123 22.1018 21.6568 21.6568C22.1018 21.2122 22.3751 20.7658 22.5801 20.2398C22.7768 19.731 22.9118 19.1495 22.9518 18.2981C22.9901 17.4448 23.0001 17.1728 23.0001 15.0001C23.0001 12.8274 22.9901 12.5547 22.9518 11.7014C22.9118 10.8497 22.7768 10.2684 22.5801 9.7597C22.3751 9.23352 22.1018 8.78717 21.6568 8.3425C21.2118 7.89752 20.7668 7.62418 20.2401 7.42001C19.7301 7.22217 19.1484 7.08734 18.2967 7.04834C17.4434 7.00949 17.1717 7 14.9984 7ZM14.5903 8.44156L14.7343 8.44165L15.0009 8.44171C17.1369 8.44171 17.3901 8.44937 18.2336 8.4877C19.0136 8.52338 19.437 8.65369 19.719 8.76321C20.0923 8.9082 20.3585 9.08154 20.6383 9.36154C20.9183 9.64154 21.0916 9.9082 21.237 10.2816C21.3465 10.5632 21.477 10.9866 21.5125 11.7666C21.5508 12.6099 21.5591 12.8633 21.5591 14.9983C21.5591 17.1333 21.5508 17.3866 21.5125 18.23C21.4768 19.01 21.3465 19.4333 21.237 19.715C21.092 20.0883 20.9183 20.3542 20.6383 20.634C20.3583 20.914 20.0925 21.0873 19.719 21.2323C19.4373 21.3423 19.0136 21.4723 18.2336 21.508C17.3903 21.5463 17.1369 21.5547 15.0009 21.5547C12.8647 21.5547 12.6115 21.5463 11.7682 21.508C10.9882 21.472 10.5649 21.3417 10.2827 21.2322C9.90935 21.0872 9.64268 20.9138 9.36268 20.6338C9.08268 20.3538 8.90934 20.0878 8.76401 19.7143C8.65451 19.4326 8.52401 19.0093 8.48851 18.2293C8.45017 17.386 8.4425 17.1326 8.4425 14.9963C8.4425 12.8599 8.45017 12.6079 8.48851 11.7646C8.52417 10.9846 8.65451 10.5612 8.76401 10.2792C8.90901 9.90588 9.08268 9.63922 9.36268 9.35919C9.64268 9.07919 9.90935 8.90588 10.2827 8.76053C10.5647 8.65054 10.9882 8.52054 11.7682 8.48471C12.5062 8.45135 12.7922 8.44138 14.2832 8.4397V8.44171C14.3803 8.44156 14.4825 8.44153 14.5903 8.44156ZM18.3113 10.7296C18.3113 10.1994 18.7413 9.76987 19.2713 9.76987V9.76953C19.8013 9.76953 20.2313 10.1995 20.2313 10.7296C20.2313 11.2596 19.8013 11.6895 19.2713 11.6895C18.7413 11.6895 18.3113 11.2596 18.3113 10.7296ZM15.0011 10.8916C12.7323 10.8916 10.8928 12.7311 10.8928 15C10.8928 17.2688 12.7323 19.1075 15.0011 19.1075C17.27 19.1075 19.1088 17.2688 19.1088 15C19.1088 12.7311 17.2698 10.8916 15.0011 10.8916ZM17.6678 14.9999C17.6678 13.5271 16.4738 12.3333 15.0011 12.3333C13.5283 12.3333 12.3344 13.5271 12.3344 14.9999C12.3344 16.4726 13.5283 17.6666 15.0011 17.6666C16.4738 17.6666 17.6678 16.4726 17.6678 14.9999Z" fill="black"/></g></svg></a>
                            <a href="/tiktok" target="_blank"><svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15Z" fill="#010101"/><path d="M13.2143 13.1245V12.4195C12.9696 12.3808 12.7224 12.3595 12.4747 12.356C10.0763 12.3509 7.95291 13.9051 7.23271 16.1928C6.51252 18.4805 7.36263 20.9708 9.33138 22.3405C7.85664 20.7622 7.44716 18.4646 8.28583 16.474C9.1245 14.4834 11.0547 13.1716 13.2143 13.1245Z" fill="#25F4EE"/><path d="M13.3472 21.1097C14.6881 21.1079 15.7904 20.0515 15.8491 18.7118V6.75693H18.0332C17.9886 6.50713 17.9673 6.25373 17.9696 6H14.9824V17.9433C14.9327 19.2898 13.8279 20.3564 12.4804 20.3586C12.0778 20.3552 11.6817 20.2561 11.3248 20.0697C11.794 20.7197 12.5456 21.1062 13.3472 21.1097Z" fill="#25F4EE"/><path d="M22.1125 10.8133V10.1489C21.3087 10.1491 20.5227 9.91193 19.8533 9.46704C20.4401 10.1493 21.2332 10.6219 22.1125 10.8133Z" fill="#25F4EE"/><path d="M19.8534 9.46693C19.1939 8.71597 18.8304 7.75063 18.8306 6.75122H18.0333C18.2414 7.86795 18.8996 8.84996 19.8534 9.46693Z" fill="#FE2C55"/><path d="M12.4747 15.343C11.324 15.3489 10.325 16.1372 10.0517 17.2551C9.77836 18.3729 10.3009 19.5333 11.3191 20.0695C10.7674 19.3078 10.6895 18.301 11.1174 17.4635C11.5453 16.626 12.4067 16.0992 13.3472 16.0999C13.598 16.103 13.8471 16.1419 14.0868 16.2155V13.1762C13.842 13.1395 13.5948 13.1202 13.3472 13.1184H13.2143V15.4296C12.9733 15.365 12.7242 15.3358 12.4747 15.343Z" fill="#FE2C55"/><path d="M22.1125 10.813V13.1242C20.6245 13.1214 19.1751 12.6503 17.9696 11.7779V17.8507C17.9632 20.881 15.5049 23.3341 12.4746 23.3341C11.3493 23.3361 10.251 22.9889 9.33136 22.3403C10.8662 23.991 13.2547 24.5344 15.3525 23.71C17.4504 22.8857 18.8301 20.8616 18.8306 18.6076V12.5522C20.0401 13.4189 21.4913 13.8838 22.9792 13.8812V10.9054C22.6879 10.9045 22.3975 10.8735 22.1125 10.813Z" fill="#FE2C55"/><path d="M17.9696 17.851V11.7782C19.1787 12.6456 20.6301 13.1105 22.1182 13.1071V10.7959C21.2391 10.6102 20.4441 10.1438 19.8532 9.46693C18.8994 8.84996 18.2413 7.86795 18.0331 6.75122H15.849V18.7119C15.8053 19.779 15.0906 20.7013 14.0682 21.01C13.0458 21.3186 11.9401 20.9459 11.3132 20.0813C10.295 19.5451 9.77243 18.3847 10.0457 17.2669C10.319 16.1491 11.3181 15.3607 12.4688 15.3548C12.7197 15.357 12.9688 15.396 13.2084 15.4704V13.1591C11.0368 13.1959 9.09197 14.5124 8.25091 16.5149C7.40985 18.5174 7.83142 20.8277 9.32553 22.4041C10.2543 23.0313 11.3541 23.3562 12.4746 23.3344C15.5049 23.3344 17.9632 20.8812 17.9696 17.851Z" fill="white"/></svg></a>
                        </div>
                    </div>

                    {{-- Orta Blok --}}
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2 order-1 order-md-2 order-lg-1 order-xl-2 offset-md-2 offset-lg-0 offset-xl-1">
                        <h6 class="footer__title">Kwamikingdom.com</h6>
                        <div class="footer__nav">
                            <a href="{{ url('credits') }}">{{ __('messages.pagetitle.credits') }}</a>
                            <a href="{{ url('availability') }}">{{ __('messages.words.availability') }}</a>
                            <a href="{{ url('translation') }}">{{ __('messages.words.translation') }}</a>
                            <a href="{{ url('discord') }}">Discord</a>
                        </div>
                    </div>

                    {{-- Sağ Blok --}}
                    <div class="col-12 col-md-8 col-lg-6 col-xl-4 order-3 order-lg-2 order-md-3 order-xl-3">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="footer__title"><span>{{ __('messages.words.seasons') }}</span></h6>
                            </div>

                            @php
                                $firstColumn = $footerSeasons->take(3);
                                $secondColumn = $footerSeasons->slice(3);
                            @endphp

                            <div class="col-6">
                                <div class="footer__nav">
                                    <a href="{{ url('clips') }}">{{ __('messages.words.clips') }}</a>
                                    @foreach($firstColumn as $season)
                                        <a href="{{ url('season/' . $season->id) }}">
                                            {{ __('messages.words.season') }} {{ $season->seasonorj }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="footer__nav">
                                    @foreach($secondColumn as $season)
                                        <a href="{{ url('season/' . $season->id) }}">
                                            {{ __('messages.words.season') }} {{ $season->seasonorj }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Alt Bilgi --}}
                <div class="row">
                    <div class="col-12">
                        <div class="footer__content">
                            <div class="footer__links">
                                <a href="{{ url('privacy-policy') }}">{{ __('messages.words.Privacy') }}</a>
                                <a href="{{ url('terms-conditions') }}">{{ __('messages.words.Terms') }}</a>
                            </div>
                            <small class="footer__copyright">
                                Â© {{ date('Y', time()) }} Kwami Kingdom
                                <span class="footer__credit">Created by
                                <a href="https://mizrak.net.tr" target="_blank">suddlefrv</a>.
                                </span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        @endif


    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/slider-radio.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="{{ asset('js/smooth-scrollbar.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/home-widgets.js') }}"></script>
    <script src="{{ asset('js/site.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.js"></script>
    </body>
</html>
