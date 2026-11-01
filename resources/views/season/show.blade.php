@extends('layouts.app')

@section('content')
    @php
        $seasonImage = asset('seasons/' . $season->thumb . '.png');
        $episodeCount = $episodes->count();
        $firstEpisode = $episodes->first();
    @endphp

    <style>
        .kk-season-page {
            position: relative;
            overflow: hidden;
            padding: 40px 0 90px;
            background: #090c14;
        }
        .kk-season-page::before {
            position: absolute;
            width: 620px;
            height: 620px;
            top: -260px;
            right: -180px;
            border-radius: 50%;
            background: #8d43df;
            content: "";
            filter: blur(130px);
            opacity: .13;
            pointer-events: none;
        }
        .kk-season-crumbs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 30px;
            color: rgba(255,255,255,.45);
            font-size: 12px;
        }
        .kk-season-crumbs a { color: rgba(255,255,255,.65); }
        .kk-season-crumbs a:hover { color: #d98aff; }
        .kk-season-crumbs i { color: #9c53dd; font-size: 9px; }
        .kk-season-hero {
            position: relative;
            display: grid;
            grid-template-columns: minmax(190px, 250px) 1fr;
            gap: 34px;
            align-items: center;
            min-height: 310px;
            padding: 28px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 28px;
            background: linear-gradient(115deg, rgba(28,24,45,.96), rgba(14,19,30,.92));
            box-shadow: 0 25px 70px rgba(0,0,0,.28);
        }
        .kk-season-hero::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(9,12,20,.25), rgba(9,12,20,.84) 72%);
            content: "";
            pointer-events: none;
        }
        .kk-season-hero__backdrop {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(10,13,22,.5)), url('{{ $seasonImage }}') right center / cover;
            opacity: .25;
            filter: saturate(1.15) blur(1px);
        }
        .kk-season-poster,
        .kk-season-hero__content { position: relative; z-index: 1; }
        .kk-season-poster {
            aspect-ratio: 3 / 4;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 18px;
            background: #161b29;
            box-shadow: 0 18px 42px rgba(0,0,0,.42);
            transform: rotate(-2deg);
            transition: transform .35s ease;
        }
        .kk-season-hero:hover .kk-season-poster { transform: rotate(0) scale(1.025); }
        .kk-season-poster img { width: 100%; height: 100%; object-fit: cover; }
        .kk-season-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #d77bff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .kk-season-eyebrow i { font-size: 7px; }
        .kk-season-title {
            margin: 0;
            color: #fff;
            font-size: clamp(30px, 5vw, 58px);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1;
        }
        .kk-season-description {
            max-width: 650px;
            margin: 18px 0 22px;
            color: rgba(255,255,255,.64);
            font-size: 14px;
            line-height: 1.7;
        }
        .kk-season-meta { display: flex; flex-wrap: wrap; gap: 10px; }
        .kk-season-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 10px;
            background: rgba(255,255,255,.06);
            color: rgba(255,255,255,.72);
            font-size: 11px;
        }
        .kk-season-meta i { color: #d77bff; }
        .kk-season-list-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin: 58px 0 24px;
        }
        .kk-season-list-head h2 { margin: 0; color: #fff; font-size: 25px; }
        .kk-season-list-head p { margin: 7px 0 0; color: rgba(255,255,255,.48); font-size: 13px; }
        .kk-season-list-head__count { color: #d77bff; font-size: 12px; font-weight: 700; }
        .kk-episode-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }
        .kk-episode-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 17px;
            background: linear-gradient(145deg, #171d2b, #101521);
            box-shadow: 0 12px 28px rgba(0,0,0,.18);
            transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease;
        }
        .kk-episode-card:hover {
            border-color: rgba(214,110,255,.55);
            box-shadow: 0 18px 38px rgba(0,0,0,.35), 0 0 24px rgba(160,71,218,.12);
            transform: translateY(-7px);
        }
        .kk-episode-card__cover {
            position: relative;
            display: block;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: #0d111c;
        }
        .kk-episode-card__cover::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 45%, rgba(8,10,17,.82));
            content: "";
        }
        .kk-episode-card__cover img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .kk-episode-card:hover .kk-episode-card__cover img { transform: scale(1.08); }
        .kk-episode-card__number {
            position: absolute;
            z-index: 1;
            top: 12px;
            left: 12px;
            padding: 5px 8px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 7px;
            background: rgba(9,12,20,.7);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .08em;
        }
        .kk-episode-card__play {
            position: absolute;
            z-index: 1;
            right: 13px;
            bottom: 12px;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg,#9849ff,#dc5fbe);
            color: #fff;
            box-shadow: 0 6px 18px rgba(132,56,201,.45);
        }
        .kk-episode-card__body { padding: 15px 16px 17px; }
        .kk-episode-card__body h3 { margin: 0 0 8px; min-height: 38px; color: #fff; font-size: 14px; line-height: 1.35; }
        .kk-episode-card__body h3 a:hover { color: #db81ff; }
        .kk-episode-card__body p { margin: 0; color: rgba(255,255,255,.43); font-size: 11px; }
        .kk-season-empty {
            padding: 45px 20px;
            border: 1px dashed rgba(255,255,255,.16);
            border-radius: 18px;
            background: rgba(255,255,255,.035);
            color: rgba(255,255,255,.58);
            text-align: center;
        }
        @media (max-width: 991px) { .kk-episode-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 767px) {
            .kk-season-page { padding: 24px 0 65px; }
            .kk-season-hero { grid-template-columns: 100px 1fr; gap: 20px; min-height: 235px; padding: 18px; border-radius: 21px; }
            .kk-season-title { font-size: 30px; }
            .kk-season-description { margin: 12px 0 15px; font-size: 12px; line-height: 1.55; }
            .kk-season-list-head { margin-top: 42px; }
            .kk-episode-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .kk-episode-card__body { padding: 12px; }
            .kk-episode-card__body h3 { min-height: 34px; font-size: 12px; }
        }
        @media (max-width: 430px) {
            .kk-season-hero { grid-template-columns: 1fr; }
            .kk-season-poster { display: none; }
            .kk-season-hero__backdrop { opacity: .18; }
        }
    </style>

    <main class="kk-season-page">
        <div class="container">
            <nav class="kk-season-crumbs" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">{{ __('messages.global.Home') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>{{ __('messages.global.Episodes') }}</span>
                <i class="fa-solid fa-chevron-right"></i>
                <strong>{{ $season->heading }}</strong>
            </nav>

            <section class="kk-season-hero">
                <div class="kk-season-hero__backdrop" aria-hidden="true"></div>
                <div class="kk-season-poster">
                    <img src="{{ $seasonImage }}" alt="{{ $season->heading }}" loading="eager" fetchpriority="high" decoding="async" width="640" height="360">
                </div>
                <div class="kk-season-hero__content">
                    <span class="kk-season-eyebrow"><i class="fa-solid fa-circle"></i> Kwami Kingdom collection</span>
                    <h1 class="kk-season-title">{{ __('messages.words.season') }} {{ $season->seasonorj }}</h1>
                    <p class="kk-season-description">{{ $season->description ?: $season->heading }}</p>
                    <div class="kk-season-meta">
                        <span><i class="fa-solid fa-film"></i> {{ $episodeCount }} {{ __('messages.words.episodes') }}</span>
                        <span><i class="fa-solid fa-layer-group"></i> {{ $season->heading }}</span>
                    </div>
                </div>
            </section>

            <div class="kk-season-list-head">
                <div>
                    <h2>{{ __('messages.words.episodes') }}</h2>
                    <p>{{ __('messages.homeui.all_seasons') }}</p>
                </div>
                <span class="kk-season-list-head__count">{{ $episodeCount }} episodes</span>
            </div>

            @if($episodes->isEmpty())
                <div class="kk-season-empty">
                    <i class="fa-solid fa-film fa-2x"></i>
                    <p>No episodes found in this season.</p>
                </div>
            @else
                <div class="kk-episode-grid">
                    @foreach ($episodes as $episode)
                        @php
                            $watchUrl = url('/watch/' . $season->id . '/' . $episode->id . '/' . $episode->episode);
                            $image = optimizedAsset('episodes/' . $season->seasonorj . $episode->episode . '/' . $season->seasonorj . $episode->episode . '.png');
                            $smallImage = optimizedAsset('episodes/' . $season->seasonorj . $episode->episode . '/' . $season->seasonorj . $episode->episode . '-min.png');
                        @endphp
                        <article class="kk-episode-card">
                            <a class="kk-episode-card__cover" href="{{ $watchUrl }}">
                                <img src="{{ $smallImage }}" data-src="{{ $image }}" class="lazy" alt="{{ getEpName($episode->videosource, $season->seasonorj) }}" loading="lazy" decoding="async" width="320" height="180">
                                <span class="kk-episode-card__number">E{{ $episode->episode }}</span>
                                <span class="kk-episode-card__play"><i class="fa-solid fa-play"></i></span>
                            </a>
                            <div class="kk-episode-card__body">
                                <h3><a href="{{ $watchUrl }}">{{ getEpName($episode->videosource, $season->seasonorj) }}</a></h3>
                                <p>{{ __('messages.words.season') }} {{ $season->seasonorj }} · {{ __('messages.words.episode') }} {{ $episode->episode }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
@endsection
