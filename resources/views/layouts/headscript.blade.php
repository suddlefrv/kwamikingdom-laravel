<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = seoTitle();
        $pageDescription = \Illuminate\Support\Str::limit(trim(strip_tags(getDescBro())), 160, '');
        $canonicalUrl = url()->current();
        $socialImage = asset('img/fav.png');
    @endphp
    <title>{{ $pageTitle }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:site" content="TheMiraculous">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image:src" content="{{ $socialImage }}">
    <meta name="theme-color" content="#7913ac">

    <script src="
https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js
"></script>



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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        .btn-custom{
            padding: 5px 20px 5px 20px;
            border-radius: 4px;
            color:#fff;
            background-color: #bc221c;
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
<!-- Mucize Loader -->
<div id="loader">
    <div class="miraculous-loader">
        <img src="{{ asset('img/fav.png') }}" alt="Loading..." />
    </div>
</div>

<div id="app">
    <!-- Header Başlangıç -->
    <!-- Header Bitiş -->
    <!-- Ana Content -->




    @yield('content')
    <!-- Ana Content Bitiş -->





</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/slider-radio.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script src="{{ asset('js/smooth-scrollbar.js') }}"></script>
<script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.js"></script>
<script>
    var lazyLoadInstance = new LazyLoad({
        // Your custom settings go here
    });
    window.addEventListener('DOMContentLoaded',function () {
        lazyLoadInstance.update();

    });
</script>
<script>
    AOS.init({
        duration: 1100, // values from 0 to 3000, with step 50ms
    });
</script>
<script>
    window.addEventListener("load", function() {
        const loader = document.getElementById("loader");
        loader.style.opacity = "0";
        setTimeout(() => {
            loader.style.display = "none";
        }, 500);
    });
</script>

</body>
</html>
