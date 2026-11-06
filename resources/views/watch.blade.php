@extends('layouts.app')

@section('content')

    @php
        $isSpecial = $type === 'special';
        $posterPath = $isSpecial
            ? optimizedAsset("episodes/specials/{$episode->episode}.png")
            : optimizedAsset("episodes/{$season->seasonorj}{$episode->episode}/{$season->seasonorj}{$episode->episode}.png");

    @endphp
    <style>
        .kk-watch-page {
            position: relative;
            overflow: hidden;
            padding: 40px 0 90px;
            background: #090c14;
        }
        .kk-watch-page::before {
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
        .kk-watch-crumbs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 30px;
            color: rgba(255,255,255,.45);
            font-size: 12px;
        }
        .kk-watch-crumbs a { color: rgba(255,255,255,.65); }
        .kk-watch-crumbs a:hover { color: #d98aff; }
        .kk-watch-crumbs i { color: #9c53dd; font-size: 9px; }
        .kk-watch-hero {
            position: relative;
            display: grid;
            grid-template-columns: minmax(190px, 250px) 1fr;
            gap: 34px;
            align-items: center;
            min-height: 310px;
            margin-bottom: 28px;
            padding: 28px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 28px;
            background: linear-gradient(115deg, rgba(28,24,45,.96), rgba(14,19,30,.92));
            box-shadow: 0 25px 70px rgba(0,0,0,.28);
        }
        .kk-watch-hero::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(9,12,20,.25), rgba(9,12,20,.84) 72%);
            content: "";
            pointer-events: none;
        }
        .kk-watch-hero__backdrop {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(10,13,22,.5)), url('{{ $posterPath }}') right center / cover;
            opacity: .25;
            filter: saturate(1.15) blur(1px);
        }
        .kk-watch-poster,
        .kk-watch-hero__content { position: relative; z-index: 1; }
        .kk-watch-poster {
            aspect-ratio: 3 / 4;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 18px;
            background: #161b29;
            box-shadow: 0 18px 42px rgba(0,0,0,.42);
            transform: rotate(-2deg);
            transition: transform .35s ease;
        }
        .kk-watch-hero:hover .kk-watch-poster { transform: rotate(0) scale(1.025); }
        .kk-watch-poster img { width: 100%; height: 100%; object-fit: cover; }
        .kk-watch-eyebrow {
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
        .kk-watch-eyebrow i { font-size: 7px; }
        .kk-watch-title {
            margin: 0;
            color: #fff;
            font-size: clamp(30px, 5vw, 58px);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1;
        }
        .kk-watch-description {
            max-width: 650px;
            margin: 18px 0 22px;
            color: rgba(255,255,255,.64);
            font-size: 14px;
            line-height: 1.7;
        }
        .kk-watch-meta { display: flex; flex-wrap: wrap; gap: 10px; }
        .kk-watch-meta span {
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
        .kk-watch-meta i { color: #d77bff; }
        @media (max-width: 767px) {
            .kk-watch-page { padding: 24px 0 65px; }
            .kk-watch-hero {
                grid-template-columns: 100px 1fr;
                gap: 20px;
                min-height: 235px;
                padding: 18px;
                border-radius: 21px;
            }
            .kk-watch-title { font-size: 30px; }
            .kk-watch-description { margin: 12px 0 15px; font-size: 12px; line-height: 1.55; }
            .kk-watch-meta { gap: 6px; }
            .kk-watch-meta span { padding: 6px 8px; font-size: 9px; }
        }
        @media (max-width: 480px) {
            .kk-watch-hero { grid-template-columns: 1fr; }
            .kk-watch-poster { display: none; }
            .kk-watch-hero__backdrop { opacity: .18; }
        }
        .kk-player-shell {
            position: relative;
            overflow: visible;
            isolation: isolate;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 24px;
            background: linear-gradient(145deg, rgba(31, 24, 48, .96), rgba(10, 14, 24, .98));
            box-shadow: 0 24px 70px rgba(0, 0, 0, .42), 0 0 0 1px rgba(121, 19, 172, .12);
        }
        .kk-player-shell.has-track-panel {
            z-index: 20;
        }
        .kk-player-shell::before {
            position: absolute;
            z-index: -1;
            inset: -1px;
            border: 1px solid transparent;
            border-radius: inherit;
            background: linear-gradient(120deg, rgba(180, 92, 255, .5), transparent 32%, transparent 68%, rgba(239, 91, 121, .42)) border-box;
            opacity: .7;
            content: "";
            pointer-events: none;
            animation: kk-player-border-shift 10s ease-in-out infinite alternate;
        }
        .kk-player-glow {
            position: absolute;
            z-index: -1;
            width: 180px;
            height: 180px;
            top: 22%;
            left: 18%;
            border-radius: 50%;
            background: #8a32db;
            filter: blur(90px);
            opacity: .14;
            pointer-events: none;
            transition: opacity .5s ease, transform .5s ease;
        }
        .kk-player-shell.is-playing .kk-player-glow {
            opacity: .27;
            transform: scale(1.45);
        }
        .kk-player-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 34px;
            padding: 0 8px 8px;
            color: rgba(255, 255, 255, .58);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .16em;
        }
        .kk-player-brand {
            color: #fff;
        }
        .kk-player-brand i {
            margin-right: 5px;
            color: #d45cff;
        }
        .kk-player-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .kk-player-live i {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #5deda8;
            box-shadow: 0 0 12px #5deda8;
            animation: kk-player-pulse 1.8s ease-in-out infinite;
        }
        .kk-player-shell .video-js {
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
            overflow: visible !important;
            border-radius: 16px;
            background: #07090f;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .07);
        }
        .kk-player-shell .video-js .vjs-tech {
            border-radius: 16px;
        }
        .kk-player-shell .video-js .vjs-text-track-display {
            z-index: 1;
            bottom: 4.5em;
            pointer-events: none;
        }
        .kk-player-shell .video-js .vjs-control-bar {
            z-index: 2;
        }
        .kk-player-shell .video-js .vjs-text-track-display > div {
            background: transparent !important;
        }
        .kk-player-shell .video-js .vjs-text-track-display > div > div {
            color: #fff !important;
            background: rgba(5, 7, 14, .86) !important;
            box-shadow: 0 2px 14px rgba(0, 0, 0, .5);
            font-size: clamp(14px, 2vw, 22px) !important;
            line-height: 1.35 !important;
            text-shadow: 0 1px 3px #000;
        }
        .kk-player-shell .video-js .vjs-control-bar {
            right: 10px;
            bottom: 10px;
            left: 10px;
            width: auto;
            height: 52px;
            padding: 0 10px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 14px;
            background: rgba(10, 13, 24, .84);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
            backdrop-filter: blur(16px);
            overflow: visible !important;
        }
        .kk-player-shell .video-js .vjs-audio-button,
        .kk-player-shell .video-js .vjs-subs-caps-button,
        .kk-player-shell .video-js .vjs-audio-button + .vjs-menu,
        .kk-player-shell .video-js .vjs-subs-caps-button + .vjs-menu {
            display: none !important;
        }
        .kk-track-center {
            position: relative;
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            z-index: 8;
            width: 40px;
            height: 100%;
            margin: 0;
            color: #f8f5ff;
            font-family: inherit;
        }
        .kk-track-center__trigger {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            width: 40px;
            height: 100%;
            min-width: 40px;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            color: #fff;
            background: transparent;
            box-shadow: none;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .02em;
            line-height: 1;
            transition: color .2s ease, background .2s ease;
        }
        .kk-track-center__trigger:hover,
        .kk-track-center.is-open .kk-track-center__trigger {
            color: #f29bff;
            background: rgba(255, 255, 255, .1);
        }
        .kk-track-center__trigger-icon {
            display: grid;
            width: 30px;
            height: 30px;
            place-items: center;
            border-radius: 8px;
            color: #fff;
            background: transparent;
            font-size: 16px;
        }
        .kk-track-center__trigger-copy {
            display: none;
        }
        .kk-track-center__trigger-title {
            font-size: 11px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .kk-track-center__trigger-value {
            overflow: hidden;
            color: rgba(255, 255, 255, .58);
            font-size: 10px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .kk-track-center__chevron {
            display: none;
        }
        .kk-track-center__panel {
            position: absolute;
            right: 0;
            bottom: calc(100% + 10px);
            display: none;
            z-index: 1000;
            width: min(360px, calc(100vw - 36px));
            box-sizing: border-box;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 18px;
            color: #f8f5ff !important;
            background: linear-gradient(145deg, rgba(24, 18, 43, .98), rgba(11, 13, 27, .98));
            box-shadow: 0 22px 55px rgba(0, 0, 0, .55);
            backdrop-filter: blur(22px);
            font-family: 'Rubik', sans-serif !important;
            font-style: normal !important;
            font-synthesis: none;
            isolation: isolate;
        }
        .kk-track-center__panel *,
        .kk-track-center__panel *::before,
        .kk-track-center__panel *::after {
            box-sizing: border-box;
            font-family: inherit;
            font-style: normal;
        }
        .kk-track-center__panel button {
            position: static !important;
            float: none !important;
            transform: none;
            text-shadow: none !important;
            text-transform: none;
        }
        .kk-track-center [hidden] {
            display: none !important;
        }
        .kk-track-center.is-open .kk-track-center__panel {
            display: block;
            animation: kk-track-panel-in .18s ease-out;
        }
        .kk-track-center__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 17px 13px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }
        .kk-track-center__heading {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -.01em;
        }
        .kk-track-center__hint {
            margin: 4px 0 0;
            color: rgba(255, 255, 255, .48);
            font-size: 10px;
        }
        .kk-track-center__close {
            display: grid !important;
            flex: 0 0 28px;
            width: 28px !important;
            height: 28px !important;
            min-width: 28px !important;
            min-height: 28px !important;
            place-items: center;
            border: 0;
            border-radius: 8px;
            color: rgba(255, 255, 255, .68);
            background: rgba(255, 255, 255, .08);
            cursor: pointer;
            font-size: 17px;
        }
        .kk-track-center__close:hover { color: #fff; background: rgba(255, 255, 255, .16); }
        .kk-track-center__tabs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px;
            margin: 13px 14px 10px;
            padding: 4px;
            border-radius: 11px;
            background: rgba(0, 0, 0, .22);
        }
        .kk-track-center__tab {
            display: block !important;
            width: 100% !important;
            height: 36px !important;
            min-width: 0 !important;
            min-height: 36px !important;
            margin: 0 !important;
            padding: 9px 8px;
            border: 0;
            border-radius: 8px;
            color: rgba(255, 255, 255, .5);
            background: transparent;
            cursor: pointer;
            font: inherit !important;
            font-size: 11px;
            font-weight: 700;
        }
        .kk-track-center__tab.is-active {
            color: #fff;
            background: linear-gradient(100deg, rgba(155, 63, 255, .75), rgba(224, 93, 187, .7));
            box-shadow: 0 5px 15px rgba(155, 63, 255, .22);
        }
        .kk-track-center__list {
            display: grid;
            gap: 6px;
            max-height: min(52vh, 420px);
            overflow-y: auto;
            padding: 3px 10px 12px;
            scrollbar-width: thin;
            scrollbar-color: rgba(213, 133, 255, .6) transparent;
        }
        .kk-track-center__option {
            display: flex !important;
            align-items: center;
            gap: 11px;
            width: 100% !important;
            height: auto !important;
            min-height: 52px;
            margin: 0 !important;
            padding: 9px 11px;
            border: 1px solid transparent;
            border-radius: 12px;
            color: rgba(255, 255, 255, .72);
            background: rgba(255, 255, 255, .045);
            cursor: pointer;
            font: inherit !important;
            font-size: 12px !important;
            font-weight: 400;
            line-height: 1.25 !important;
            text-align: left;
            transition: border-color .18s ease, background .18s ease, color .18s ease;
        }
        .kk-track-center__option:hover,
        .kk-track-center__option:focus-visible {
            border-color: rgba(213, 133, 255, .55);
            color: #fff;
            background: rgba(180, 76, 255, .16);
            outline: none;
        }
        .kk-track-center__option.is-selected {
            border-color: rgba(213, 133, 255, .65);
            color: #fff;
            background: linear-gradient(100deg, rgba(155, 63, 255, .3), rgba(224, 93, 187, .18));
            box-shadow: inset 3px 0 #c15cff;
        }
        .kk-track-center__flag {
            display: grid;
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, .1);
            overflow: hidden;
        }
        .kk-track-center__flag img {
            display: block;
            width: 24px;
            height: 18px;
            object-fit: cover;
            border-radius: 2px;
        }
        .kk-track-center__option-copy {
            display: grid;
            flex: 1;
            gap: 3px;
            min-width: 0;
            color: inherit;
        }
        .kk-track-center__option-title {
            overflow: hidden;
            color: #f4d8ff;
            font-size: 12px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .kk-track-center__option-description {
            overflow: hidden;
            color: rgba(255, 255, 255, .48);
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .kk-track-center__check {
            display: grid;
            flex: 0 0 22px;
            width: 22px;
            height: 22px;
            min-width: 22px;
            min-height: 22px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 50%;
            color: transparent;
            font-size: 12px;
        }
        .kk-track-center__option.is-selected .kk-track-center__check {
            border-color: #d88cff;
            color: #fff;
            background: #b858ed;
        }
        @keyframes kk-track-panel-in {
            from { opacity: 0; transform: translateY(-7px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .kk-player-shell .video-js .vjs-play-progress,
        .kk-player-shell .video-js .vjs-volume-level {
            background: linear-gradient(90deg, #8b42ff, #ec62b8);
        }
        .kk-player-shell .video-js .vjs-progress-control .vjs-play-progress::before {
            color: #fff;
            text-shadow: 0 0 10px #df62e7;
        }
        .kk-player-shell .video-js .vjs-slider {
            background: rgba(255, 255, 255, .18);
        }
        .kk-player-shell .video-js .vjs-control:hover,
        .kk-player-shell .video-js .vjs-control:focus {
            color: #f29bff;
            text-shadow: 0 0 14px rgba(232, 98, 255, .7);
        }
        .kk-player-shell .video-js .vjs-big-play-button {
            top: 50% !important;
            left: 50% !important;
            width: 76px !important;
            height: 76px !important;
            margin: -38px 0 0 -38px !important;
            border: 1px solid rgba(255, 255, 255, .45) !important;
            border-radius: 50% !important;
            background: linear-gradient(135deg, #9b3fff, #e05dbb) !important;
            box-shadow: 0 0 0 10px rgba(155, 63, 255, .14), 0 12px 35px rgba(129, 39, 188, .5);
            font-size: 2.2em !important;
            line-height: 76px !important;
            transition: transform .28s ease, box-shadow .28s ease, filter .28s ease !important;
        }
        .kk-player-shell .video-js .vjs-big-play-button:hover {
            transform: scale(1.1);
            filter: brightness(1.12);
            box-shadow: 0 0 0 16px rgba(155, 63, 255, .12), 0 18px 45px rgba(129, 39, 188, .65);
        }
        .kk-player-corner {
            position: absolute;
            right: 20px;
            top: 20px;
            display: flex;
            gap: 5px;
            pointer-events: none;
        }
        .kk-player-corner span {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .65);
        }
        @keyframes kk-player-border-shift {
            0% { opacity: .42; filter: hue-rotate(0deg); }
            100% { opacity: .78; filter: hue-rotate(18deg); }
        }
        @keyframes kk-player-pulse { 50% { opacity: .35; transform: scale(.7); } }
        @media (max-width: 575px) {
            .kk-player-shell { padding: 6px; border-radius: 16px; }
            .kk-player-topline { min-height: 27px; padding: 0 5px 5px; font-size: 7px; }
            .kk-player-live { display: none; }
            .kk-player-shell .video-js,
            .kk-player-shell .video-js .vjs-tech { border-radius: 11px; }
            .kk-player-shell .video-js .vjs-control-bar { right: 6px; bottom: 6px; left: 6px; height: 44px; border-radius: 11px; }
            .kk-player-shell .video-js .vjs-big-play-button { width: 60px !important; height: 60px !important; margin: -30px 0 0 -30px !important; line-height: 60px !important; font-size: 1.8em !important; }
            .kk-track-center {
                width: 40px;
            }
            .kk-track-center__trigger {
                width: 40px;
                min-width: 40px;
            }
            .kk-track-center__panel {
                position: fixed;
                right: max(10px, env(safe-area-inset-right));
                bottom: calc(54px + env(safe-area-inset-bottom));
                left: max(10px, env(safe-area-inset-left));
                width: auto;
                max-height: min(70vh, 420px);
                z-index: 1000;
            }
            .kk-track-center__list {
                max-height: min(48vh, 300px);
            }
        }
        .cokaciktim-dimensions {
            width: 100% !important;
            height: auto !important;
        }
        .kk-player-shell .kk-native-video {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
            border-radius: 16px;
            background: #07090f;
            object-fit: contain;
        }
        .watch-synopsis-hero {
            max-width: 760px;
            margin: 22px 0 28px;
            padding: 18px 20px;
            border: 1px solid rgba(192, 132, 252, .2);
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(168, 85, 247, .13), rgba(15, 18, 30, .7));
            box-shadow: 0 12px 34px rgba(0, 0, 0, .16);
        }
        .watch-synopsis-hero__label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            color: #d8b4fe;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .watch-synopsis-hero__label i {
            color: #c084fc;
        }
        .watch-synopsis-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .78);
            font-size: 14px;
            line-height: 1.75;
        }
        .season-episode-slider {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            overflow: hidden;
            margin: 22px 0 26px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 18px;
            background: linear-gradient(145deg, rgba(24, 19, 39, .88), rgba(10, 14, 24, .92));
        }
        .season-episode-slider__heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 15px;
        }
        .season-episode-slider__eyebrow {
            color: #c084fc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .season-episode-slider h2 {
            margin: 5px 0 0;
            color: #fff;
            font-size: 20px;
        }
        .season-episode-slider__controls {
            display: flex;
            gap: 7px;
        }
        .season-episode-slider__arrow {
            width: 32px;
            height: 32px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 50%;
            color: #fff;
            background: rgba(255, 255, 255, .06);
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease;
        }
        .season-episode-slider__arrow:hover {
            border-color: #c084fc;
            background: rgba(168, 85, 247, .25);
        }
        .season-episode-slider__track {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 2px 2px 8px;
            scroll-behavior: smooth;
            scrollbar-width: thin;
            scrollbar-color: #8b42ff rgba(255, 255, 255, .08);
        }
        .season-episode-slider__track::-webkit-scrollbar {
            height: 5px;
        }
        .season-episode-slider__track::-webkit-scrollbar-thumb {
            border-radius: 10px;
            background: #8b42ff;
        }
        .season-episode-card {
            flex: 0 0 142px;
            min-width: 142px;
            max-width: 142px;
            color: #fff;
            text-decoration: none;
        }
        .season-episode-card__poster {
            position: relative;
            height: 82px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 10px;
            background: #080a11;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }
        .season-episode-card__poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .season-episode-card__poster::after {
            position: absolute;
            inset: 45% 0 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, .72));
            content: "";
        }
        .season-episode-card__play {
            position: absolute;
            z-index: 1;
            top: 50%;
            left: 50%;
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            background: rgba(168, 85, 247, .9);
            transform: translate(-50%, -50%);
            font-size: 10px;
        }
        .season-episode-card__current {
            position: absolute;
            z-index: 2;
            right: 5px;
            bottom: 5px;
            left: 5px;
            overflow: hidden;
            color: #f3e8ff;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .04em;
            text-align: center;
            text-overflow: ellipsis;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .season-episode-card__number {
            display: block;
            margin-top: 8px;
            color: #aeb3c1;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .season-episode-card strong {
            display: block;
            overflow: hidden;
            margin-top: 3px;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .season-episode-card:hover .season-episode-card__poster {
            border-color: #c084fc;
            transform: translateY(-3px);
        }
        .season-episode-card.is-current .season-episode-card__poster {
            border: 2px solid #c084fc;
            box-shadow: 0 0 0 3px rgba(168, 85, 247, .16), 0 8px 24px rgba(168, 85, 247, .25);
        }
        .season-episode-card.is-current .season-episode-card__number {
            color: #d8b4fe;
        }
        @media (max-width: 575px) {
            .season-episode-slider { padding: 15px; }
            .season-episode-slider h2 { font-size: 17px; }
            .season-episode-card { flex-basis: 128px; min-width: 128px; max-width: 128px; }
            .season-episode-card__poster { height: 74px; }
        }
    </style>
    <section class="kk-watch-page">
        <div class="container">
            <div class="article">
                <div class="row">
                    <div class="col-12">
                        <nav class="kk-watch-crumbs" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}">{{ __('messages.global.Home') }}</a>
                            <i class="fa-solid fa-chevron-right"></i>
                            <a href="{{ route('season.show', $season->id) }}">{{ $season->heading }}</a>
                            <i class="fa-solid fa-chevron-right"></i>
                            <strong>{{ getEpName($episode->videosource, $season->seasonorj) }}</strong>
                        </nav>
                        <section class="kk-watch-hero">
                            <div class="kk-watch-hero__backdrop" aria-hidden="true"></div>
                            <div class="kk-watch-poster">
                                <img src="{{ $posterPath }}" alt="{{ getEpName($episode->videosource, $season->seasonorj) }}" loading="eager" fetchpriority="high" decoding="async" width="640" height="360">
                            </div>
                            <div class="kk-watch-hero__content">
                                <span class="kk-watch-eyebrow"><i class="fa-solid fa-circle"></i> Kwami Kingdom episode</span>
                                <h1 class="kk-watch-title">{{ getEpName($episode->videosource, $season->seasonorj) }}</h1>
                                <p class="kk-watch-description">{{ filled($episode->sypnosis) ? $episode->sypnosis : __('messages.words.synopsisEmpty') }}</p>
                                <div class="kk-watch-meta">
                                    <span><i class="fa-solid fa-layer-group"></i> {{ $season->seasonorj }}. {{ __('messages.words.season') }}</span>
                                    <span><i class="fa-solid fa-film"></i> {{ __('messages.words.episode') }} {{ $episode->episode }}</span>
                                    @if($episode->episodelong)<span><i class="fa-regular fa-clock"></i> {{ $episode->episodelong }}</span>@endif
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-12 col-xl-8 video-container">
                        <div class="kk-player-shell" data-player-title="{{ getEpName($episode->videosource, $season->seasonorj) }}">
                            <div class="kk-player-glow" aria-hidden="true"></div>
                            <div class="kk-player-topline">
                                <span class="kk-player-brand"><i class="fa-solid fa-play"></i> KWAMI PLAYER</span>
                                <span class="kk-player-live"><i></i><span class="kk-player-state">READY TO WATCH</span></span>
                            </div>
                            <video id="cokaciktim" class="video-js vjs-big-play-centered" controls preload="auto" crossorigin="anonymous" webkit-playsinline
                                data-poster="{{ $posterPath }}">
                            <p class="vjs-no-js">
                                Your video is loading...<br/><br/>
                                If you see this message for an extended period of time,
                                <a href="https://videojs.com/html5-video-support/" target="_blank">unfortunately your browser is not supported</a>
                            </p>
                            </video>
                            <div class="kk-track-center" data-track-center>
                                <button type="button" class="kk-track-center__trigger" data-track-center-trigger
                                    aria-label="Ses ve altyazı seçenekleri" aria-expanded="false" aria-controls="kk-track-center-panel">
                                    <span class="kk-track-center__trigger-icon" aria-hidden="true"><i class="fa-solid fa-sliders"></i></span>
                                    <span class="kk-track-center__trigger-copy">
                                        <span class="kk-track-center__trigger-title">Track Center</span>
                                        <span class="kk-track-center__trigger-value" data-track-center-value>Ses ve altyazı</span>
                                    </span>
                                    <i class="fa-solid fa-chevron-down kk-track-center__chevron" aria-hidden="true"></i>
                                </button>
                                <div class="kk-track-center__panel" id="kk-track-center-panel" data-track-center-panel hidden>
                                    <div class="kk-track-center__header">
                                        <div>
                                            <h2 class="kk-track-center__heading">Ses ve altyazı</h2>
                                            <p class="kk-track-center__hint">Oynatma dilini ve altyazıyı seç</p>
                                        </div>
                                        <button type="button" class="kk-track-center__close" data-track-center-close aria-label="Kapat">
                                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="kk-track-center__tabs" role="tablist" aria-label="Track türü">
                                        <button type="button" class="kk-track-center__tab is-active" data-track-tab="audio" role="tab" aria-selected="true">Ses</button>
                                        <button type="button" class="kk-track-center__tab" data-track-tab="subtitle" role="tab" aria-selected="false">Altyazı</button>
                                    </div>
                                    <div class="kk-track-center__list" data-track-list="audio" role="listbox" aria-label="Ses seçenekleri"></div>
                                    <div class="kk-track-center__list" data-track-list="subtitle" role="listbox" aria-label="Altyazı seçenekleri" hidden></div>
                                </div>
                            </div>
                            <div class="kk-player-corner" aria-hidden="true"><span></span><span></span><span></span></div>
                        </div>
                    </div>
                    <div data-watch-config
                        data-share-url="{{ url('/watch/' . $season->id . '/' . $episode->id . '/' . $episode->episode) }}"
                        data-episode-title="{{ getEpName($episode->videosource, $season->seasonorj) }}"
                        data-download-url="{{ route('watch.download', [$season->id, $episode->id, $episode->episode]) }}"
                        data-source-url="{{ route('watch.source', [$season->id, $episode->id]) }}"
                        data-progress-url="{{ url('/api/continue-watch') }}"
                        data-episode-id="{{ $episode->id }}"
                        data-csrf="{{ csrf_token() }}"
                        data-resume="{{ (int) ($resume ?? 0) }}"
                        data-authenticated="{{ auth()->check() ? '1' : '0' }}"></div>
                    <div class="episode-controls mt-3">
                        <button type="button" data-share-trigger class="sharebutton" aria-label="Share episode" title="Share episode">
                            <i class="fa-solid fa-share-nodes" aria-hidden="true"></i>
                            <span>Share</span>
                        </button>
                        <button type="button" class="sharebutton downloadbutton" data-download-url="{{ route('watch.download', [$season->id, $episode->id, $episode->episode]) }}" aria-label="Download episode" title="Download episode">
                            <i class="fa-solid fa-download" aria-hidden="true"></i>
                            <span class="downloadbutton__label">Download</span>
                        </button>
                    </div>

                    <section class="season-episode-slider" aria-labelledby="season-episode-slider-title">
                        <div class="season-episode-slider__heading">
                            <div>
                                <span class="season-episode-slider__eyebrow">{{ __('messages.words.episode') }}</span>
                                <h2 id="season-episode-slider-title">{{ __('messages.words.episodelist') }}</h2>
                            </div>
                            <div class="season-episode-slider__controls">
                                <button type="button" class="season-episode-slider__arrow" data-slider-prev aria-label="Previous episodes"><i class="fa-solid fa-chevron-left"></i></button>
                                <button type="button" class="season-episode-slider__arrow" data-slider-next aria-label="Next episodes"><i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>
                        <div class="season-episode-slider__track" data-episode-slider>
                            @foreach($seasonEpisodes as $seasonEpisode)
                                @php
                                    $episodePoster = $isSpecial
                                        ? optimizedAsset("episodes/specials/{$seasonEpisode->episode}.png")
                                        : optimizedAsset("episodes/{$season->seasonorj}{$seasonEpisode->episode}/{$season->seasonorj}{$seasonEpisode->episode}.png");
                                    $episodeUrl = $isSpecial
                                        ? route('watch.special', [$season->id, $seasonEpisode->id])
                                        : route('watch.normal', [$season->id, $seasonEpisode->id, $seasonEpisode->episode]);
                                    $isCurrentEpisode = (int) $seasonEpisode->id === (int) $episode->id;
                                @endphp
                                <a class="season-episode-card {{ $isCurrentEpisode ? 'is-current' : '' }}" href="{{ $episodeUrl }}" @if($isCurrentEpisode) aria-current="page" @endif>
                                    <div class="season-episode-card__poster">
                                        <img src="{{ $episodePoster }}" alt="{{ __('messages.words.episode') }} {{ $seasonEpisode->episode }}" loading="lazy" decoding="async" width="160" height="90">
                                        <span class="season-episode-card__play"><i class="fa-solid fa-play"></i></span>
                                        @if($isCurrentEpisode)<span class="season-episode-card__current">{{ __('messages.words.currentepisode') }}</span>@endif
                                    </div>
                                    <span class="season-episode-card__number">{{ $isSpecial ? 'Special' : __('messages.words.episode') }} {{ $seasonEpisode->episode }}</span>
                                    <strong>{{ getEpName($seasonEpisode->videosource, $season->seasonorj) }}</strong>
                                </a>
                            @endforeach
                        </div>
                    </section>

                    @include('components.comment', [
                            'episodeId' => $episode->id,
                            'comments' => \App\Models\Comment::where('episodeid', $episode->id)
                                ->where('status', 1)
                                ->withCount('likes')
                                ->with(['author:id,username,email,permission,experience_points,name_color,profile_frame,profile_title,profile_badge,profile_theme', 'likes' => function ($query) {
                                    $query->when(auth()->check(), fn ($likeQuery) => $likeQuery->where('user_id', auth()->id()));
                                }])
                                ->orderByDesc('sabitli')
                                ->orderByDesc('id')
                                ->get()
                        ])
                </div>
            </div>
        </div>
    </section>

    <!-- VideoJS & Player Script -->
    <link href="https://unpkg.com/video.js@8.16.0/dist/video-js.min.css" rel="stylesheet">
    <script src="https://vjs.zencdn.net/8.16.1/video.min.js"></script>
    <script src="https://cdn.sc.gl/videojs-hotkeys/latest/videojs.hotkeys.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/videojs-mobile-ui@1.1.1/dist/videojs-mobile-ui.min.js"></script>
    <script src="https://unpkg.com/videojs-sprite-thumbnails@2.2.1/dist/videojs-sprite-thumbnails.min.js"></script>
    <script src="{{ asset('js/watch.js') }}?v=20261101" defer></script>
    <style>
        .kk-share-popup {
            width: min(520px, calc(100% - 28px)) !important;
            padding: 0 !important;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .13) !important;
            border-radius: 26px !important;
            background: #111622 !important;
            box-shadow: 0 28px 90px rgba(0, 0, 0, .58), 0 0 0 1px rgba(176, 78, 255, .08);
            text-align: left !important;
        }
        .kk-share-popup::before {
            position: absolute;
            width: 260px;
            height: 260px;
            top: -150px;
            right: -90px;
            border-radius: 50%;
            background: #a34fff;
            content: "";
            filter: blur(75px);
            opacity: .2;
            pointer-events: none;
        }
        .kk-share-popup .swal2-close {
            z-index: 2;
            color: rgba(255, 255, 255, .65);
        }
        .kk-share-popup .swal2-close:hover { color: #fff; }
        .kk-share-head {
            position: relative;
            padding: 28px 28px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }
        .kk-share-kicker {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #d56aff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
        }
        .kk-share-kicker i { font-size: 14px; }
        .kk-share-title {
            margin: 0;
            color: #fff;
            font-size: clamp(20px, 4vw, 27px);
            font-weight: 700;
            line-height: 1.15;
        }
        .kk-share-subtitle {
            margin: 9px 0 0;
            color: rgba(255, 255, 255, .55);
            font-size: 13px;
        }
        .kk-share-body { position: relative; padding: 22px 28px 28px; }
        .kk-share-label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, .55);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .kk-share-url {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 6px 6px 14px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 14px;
            background: rgba(255, 255, 255, .055);
        }
        .kk-share-url input {
            min-width: 0;
            flex: 1;
            border: 0;
            outline: 0;
            background: transparent;
            color: rgba(255, 255, 255, .78);
            font-size: 12px;
        }
        .kk-share-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 14px;
        }
        .kk-share-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 13px;
            background: rgba(255, 255, 255, .07);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }
        .kk-share-action:hover { transform: translateY(-2px); background: rgba(255, 255, 255, .13); border-color: rgba(213, 106, 255, .55); }
        .kk-share-action--primary { border: 0; background: linear-gradient(135deg, #873eff, #dd5ec1); }
        .kk-share-action--primary:hover { background: linear-gradient(135deg, #9958ff, #ec71d0); }
        .kk-share-action.is-copied { background: #249d72; }
        .kk-share-note {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 18px 0 0;
            color: rgba(255, 255, 255, .4);
            font-size: 11px;
        }
        .kk-share-note i { color: #6ee3b0; }
        .kk-share-alert { border-radius: 18px !important; }
        @media (max-width: 480px) {
            .kk-share-head { padding: 24px 20px 18px; }
            .kk-share-body { padding: 18px 20px 22px; }
            .kk-share-url { align-items: stretch; flex-direction: column; padding: 12px; }
            .kk-share-url input { width: 100%; }
            .kk-share-url .kk-share-action { min-height: 40px; }
            .kk-share-actions { grid-template-columns: 1fr; }
        }
    </style>

@endsection
