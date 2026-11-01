@extends('layouts.app')

@section('content')
    @php
        $specialCount = $episodes->count();
        $featuredSpecial = $episodes->first();
        $heroImage = $featuredSpecial
            ? optimizedAsset('episodes/specials/' . $featuredSpecial->episode . '.png')
            : asset('uiy/uiy.png');
    @endphp

    <style>
        .kk-specials-page {
            position: relative;
            overflow: hidden;
            padding: 40px 0 90px;
            background: #090c14;
        }
        .kk-specials-page::before {
            position: absolute;
            width: 680px;
            height: 680px;
            top: -280px;
            left: -220px;
            border-radius: 50%;
            background: #d3438c;
            content: "";
            filter: blur(145px);
            opacity: .14;
            pointer-events: none;
        }
        .kk-specials-breadcrumb {
            display: flex;
            gap: 9px;
            align-items: center;
            margin-bottom: 30px;
            color: rgba(255,255,255,.48);
            font-size: 12px;
        }
        .kk-specials-breadcrumb a { color: rgba(255,255,255,.7); }
        .kk-specials-breadcrumb a:hover { color: #ff8bc8; }
        .kk-specials-breadcrumb i { color: #ef5ca8; font-size: 9px; }
        .kk-specials-hero {
            position: relative;
            min-height: 330px;
            overflow: hidden;
            padding: 45px 48px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 29px;
            background: #171222;
            box-shadow: 0 25px 70px rgba(0,0,0,.3);
        }
        .kk-specials-hero__image {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #161021 12%, rgba(22,16,33,.82) 48%, rgba(22,16,33,.2)), url('{{ $heroImage }}') center / cover;
            filter: saturate(1.25);
            opacity: .72;
        }
        .kk-specials-hero__image::after {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 76% 40%, rgba(235,78,157,.35), transparent 35%);
            content: "";
        }
        .kk-specials-hero__content { position: relative; z-index: 1; max-width: 570px; }
        .kk-specials-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            color: #ff8bc8;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .17em;
            text-transform: uppercase;
        }
        .kk-specials-eyebrow i { font-size: 8px; }
        .kk-specials-title {
            margin: 0;
            color: #fff;
            font-size: clamp(34px, 6vw, 68px);
            font-weight: 850;
            letter-spacing: -.055em;
            line-height: .95;
        }
        .kk-specials-copy {
            max-width: 470px;
            margin: 20px 0 24px;
            color: rgba(255,255,255,.68);
            font-size: 14px;
            line-height: 1.65;
        }
        .kk-specials-stats { display: flex; flex-wrap: wrap; gap: 10px; }
        .kk-specials-stats span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 10px;
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.78);
            font-size: 11px;
        }
        .kk-specials-stats i { color: #ff79bb; }
        .kk-specials-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin: 58px 0 24px;
        }
        .kk-specials-heading h2 { margin: 0; color: #fff; font-size: 25px; }
        .kk-specials-heading p { margin: 7px 0 0; color: rgba(255,255,255,.48); font-size: 13px; }
        .kk-specials-heading__count { color: #ff8bc8; font-size: 12px; font-weight: 700; }
        .kk-special-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }
        .kk-special-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 18px;
            background: linear-gradient(145deg, #21182e, #121521);
            box-shadow: 0 12px 28px rgba(0,0,0,.2);
            transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease;
        }
        .kk-special-card:hover {
            border-color: rgba(255,116,188,.65);
            box-shadow: 0 19px 40px rgba(0,0,0,.38), 0 0 24px rgba(225,72,144,.15);
            transform: translateY(-7px);
        }
        .kk-special-card__cover {
            position: relative;
            display: block;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #0d111c;
        }
        .kk-special-card__cover::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 35%, rgba(10,8,17,.88));
            content: "";
        }
        .kk-special-card__cover img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .kk-special-card:hover .kk-special-card__cover img { transform: scale(1.09); }
        .kk-special-card__badge {
            position: absolute;
            z-index: 1;
            top: 12px;
            left: 12px;
            padding: 5px 8px;
            border: 1px solid rgba(255,153,211,.38);
            border-radius: 7px;
            background: rgba(45,14,53,.72);
            color: #ffb0d8;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .kk-special-card__play {
            position: absolute;
            z-index: 1;
            right: 13px;
            bottom: 12px;
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg,#f04f9b,#a34dff);
            color: #fff;
            box-shadow: 0 7px 20px rgba(214,55,142,.45);
        }
        .kk-special-card__body { padding: 15px 16px 17px; }
        .kk-special-card__body h3 { margin: 0 0 9px; min-height: 38px; color: #fff; font-size: 14px; line-height: 1.35; }
        .kk-special-card__body h3 a:hover { color: #ff8bc8; }
        .kk-special-card__body p { margin: 0; color: rgba(255,255,255,.46); font-size: 11px; }
        .kk-special-empty {
            padding: 48px 20px;
            border: 1px dashed rgba(255,255,255,.16);
            border-radius: 18px;
            background: rgba(255,255,255,.035);
            color: rgba(255,255,255,.58);
            text-align: center;
        }
        @media (max-width: 991px) { .kk-special-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 767px) {
            .kk-specials-page { padding: 24px 0 65px; }
            .kk-specials-hero { min-height: 290px; padding: 31px 23px; border-radius: 21px; }
            .kk-specials-title { font-size: 40px; }
            .kk-specials-copy { margin: 15px 0 20px; font-size: 12px; }
            .kk-special-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .kk-special-card__body { padding: 12px; }
            .kk-special-card__body h3 { min-height: 34px; font-size: 12px; }
        }
    </style>

    <main class="kk-specials-page">
        <div class="container">
            <nav class="kk-specials-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">{{ __('messages.global.Home') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>{{ getWord("specials", "pagetitle") }}</span>
            </nav>

            <section class="kk-specials-hero">
                <div class="kk-specials-hero__image" aria-hidden="true"></div>
                <div class="kk-specials-hero__content">
                    <span class="kk-specials-eyebrow"><i class="fa-solid fa-circle"></i> {{ __('messages.homeui.specials_collection') }}</span>
                    <h1 class="kk-specials-title">{{ getWord("specials", "pagetitle") }}</h1>
                    <p class="kk-specials-copy">{{ __('messages.homeui.specials_description') }}</p>
                    <div class="kk-specials-stats">
                        <span><i class="fa-solid fa-wand-magic-sparkles"></i> {{ $specialCount }} {{ __('messages.homeui.special_episode_count') }}</span>
                        <span><i class="fa-solid fa-play"></i> {{ __('messages.homeui.watch_anytime') }}</span>
                    </div>
                </div>
            </section>

            <div class="kk-specials-heading">
                <div>
                    <h2>{{ __('messages.homeui.special_episodes') }}</h2>
                    <p>{{ __('messages.homeui.specials_subtitle') }}</p>
                </div>
                <span class="kk-specials-heading__count">{{ $specialCount }} {{ __('messages.homeui.specials_available') }}</span>
            </div>

            @if($episodes->isEmpty())
                <div class="kk-special-empty">
                    <i class="fa-solid fa-wand-magic-sparkles fa-2x"></i>
                    <p>{{ __('messages.homeui.no_specials') }}</p>
                </div>
            @else
                <div class="kk-special-grid">
                    @foreach ($episodes as $episode)
                        @php
                            $watchUrl = url('/watch/special/' . $episode->season->id . '/' . $episode->id);
                            $image = optimizedAsset('episodes/specials/' . $episode->episode . '.png');
                        @endphp
                        <article class="kk-special-card">
                            <a href="{{ $watchUrl }}" class="kk-special-card__cover">
                                <img src="{{ $image }}" alt="{{ getEpName($episode->videosource, $episode->season->seasonorj) }}" loading="lazy" decoding="async" width="320" height="180">
                                <span class="kk-special-card__badge">{{ __('messages.homeui.special_badge') }}</span>
                                <span class="kk-special-card__play"><i class="fa-solid fa-play"></i></span>
                            </a>
                            <div class="kk-special-card__body">
                                <h3><a href="{{ $watchUrl }}">{{ getEpName($episode->videosource, $episode->season->seasonorj) }}</a></h3>
                                <p>{{ $episode->season->heading }} · Special {{ $episode->episode }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
@endsection
