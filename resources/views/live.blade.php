@extends('layouts.app')

@section('content')
<main class="live-page">
    <div class="container">
        <section class="live-hero">
            <div>
                <span class="live-kicker"><span class="live-kicker__dot"></span>{{ __('messages.global.Live') }}</span>
                <h1>{{ __('messages.global.Live') }}</h1>
                <p>{{ __('messages.words.live') }}</p>
            </div>
            <div class="live-hero__mark" aria-hidden="true"><i class="fa-solid fa-tower-broadcast"></i></div>
        </section>

        <section class="live-layout" aria-label="{{ __('messages.global.Live') }}">
            <div class="live-player-card">
                <div class="live-player-card__top">
                    <span class="live-status"><span></span>{{ __('messages.global.Live') }}</span>
                    <span class="live-player-card__brand">KWAMI KINGDOM</span>
                </div>
                <div class="live-frame">
                    <iframe
                        src="https://player.kick.com/kwamikingdom"
                        title="{{ __('messages.global.Live') }}"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen
                        loading="lazy"></iframe>
                </div>
                <div class="live-player-card__footer">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    <span>{{ __('messages.global.Live') }} · Kwami Kingdom</span>
                </div>
            </div>

            <aside class="live-info-card">
                <div class="live-info-card__icon"><i class="fa-solid fa-satellite-dish"></i></div>
                <span class="live-kicker">{{ __('messages.global.Live') }}</span>
                <h2>{{ __('messages.words.live') }}</h2>
                <p>{{ __('messages.global.Live') }} {{ __('messages.words.live') }}</p>
                <div class="live-info-list">
                    <div><i class="fa-solid fa-tv"></i><span>{{ __('messages.global.Live') }}</span></div>
                    <div><i class="fa-solid fa-comments"></i><span>Kick</span></div>
                    <div><i class="fa-solid fa-globe"></i><span>{{ __('messages.global.Language') }}</span></div>
                </div>
                <a class="live-external-link" href="https://kick.com/kwamikingdom" target="_blank" rel="noopener">
                    Kick <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </aside>
        </section>
    </div>
</main>
<style>
.live-page{padding:64px 0 112px;background:radial-gradient(circle at 78% 8%,rgba(168,85,247,.13),transparent 30%),radial-gradient(circle at 12% 35%,rgba(59,130,246,.08),transparent 26%)}
.live-hero{display:flex;align-items:end;justify-content:space-between;gap:24px;margin:0 auto 32px;max-width:1180px}
.live-kicker{display:inline-flex;align-items:center;gap:9px;color:#c084fc;font-size:11px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
.live-kicker__dot,.live-status span{width:8px;height:8px;border-radius:50%;background:#ef476f;box-shadow:0 0 0 5px rgba(239,71,111,.12),0 0 16px #ef476f;display:inline-block}
.live-hero h1{color:#fff;font-size:clamp(38px,6vw,70px);line-height:1;margin:15px 0 10px}
.live-hero p{color:#9ca3af;margin:0;font-size:16px}
.live-hero__mark{width:76px;height:76px;display:grid;place-items:center;border:1px solid rgba(192,132,252,.28);border-radius:24px;color:#c084fc;font-size:28px;background:rgba(168,85,247,.08);transform:rotate(8deg)}
.live-layout{max-width:1180px;margin:auto;display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:22px;align-items:stretch}
.live-player-card,.live-info-card{border:1px solid rgba(192,132,252,.17);background:linear-gradient(145deg,rgba(23,22,40,.96),rgba(11,14,24,.96));border-radius:24px;box-shadow:0 20px 70px rgba(0,0,0,.2)}
.live-player-card{padding:14px}.live-player-card__top,.live-player-card__footer{display:flex;align-items:center;justify-content:space-between;padding:5px 6px 13px}
.live-status{display:inline-flex;align-items:center;gap:9px;color:#f6a4b7;font-size:11px;font-weight:800;letter-spacing:.13em;text-transform:uppercase}.live-status span{width:7px;height:7px}
.live-player-card__brand{color:#646b7d;font-size:10px;font-weight:800;letter-spacing:.16em}
.live-frame{overflow:hidden;border-radius:16px;background:#05060b;aspect-ratio:16/9}.live-frame iframe{border:0;width:100%;height:100%;display:block}
.live-player-card__footer{padding:13px 6px 2px;justify-content:flex-start;gap:9px;color:#858b9b;font-size:12px}.live-player-card__footer i{color:#a855f7}
.live-info-card{padding:28px;display:flex;flex-direction:column;align-items:flex-start}.live-info-card__icon{width:52px;height:52px;display:grid;place-items:center;color:#fff;background:linear-gradient(135deg,#a855f7,#6366f1);border-radius:16px;font-size:20px;margin-bottom:24px;box-shadow:0 12px 30px rgba(168,85,247,.25)}
.live-info-card h2{color:#fff;font-size:25px;line-height:1.15;margin:13px 0 10px}.live-info-card>p{color:#9298a8;font-size:14px;line-height:1.7;margin:0 0 22px}.live-info-list{width:100%;border-top:1px solid rgba(255,255,255,.08);padding-top:15px;display:grid;gap:12px}.live-info-list div{display:flex;align-items:center;gap:12px;color:#c2c6d1;font-size:13px}.live-info-list i{color:#c084fc;width:16px;text-align:center}.live-external-link{margin-top:auto;padding-top:25px;color:#c084fc;font-size:13px;font-weight:700;display:flex;gap:8px;align-items:center}.live-external-link:hover{color:#e9d5ff;text-decoration:none}
@media(max-width:800px){.live-page{padding-top:42px}.live-layout{grid-template-columns:1fr}.live-info-card{min-height:0}.live-info-card__icon{margin-bottom:18px}.live-external-link{margin-top:22px}}
@media(max-width:480px){.live-hero__mark{width:56px;height:56px;border-radius:18px;font-size:20px}.live-player-card{padding:10px;border-radius:19px}.live-frame{border-radius:12px}.live-player-card__brand{font-size:8px}.live-info-card{padding:22px;border-radius:19px}}
</style>
@endsection
