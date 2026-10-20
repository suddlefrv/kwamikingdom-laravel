@extends('layouts.app')

@section('content')
    <main class="kk-page kk-info-page kk-credits-page">
        <div class="container kk-wrap">
            <section class="kk-info-hero kk-credits-hero">
                <div class="kk-kicker">
                    <i class="fa-solid fa-award" aria-hidden="true"></i>
                    {{ __('messages.pagetitle.credits') }}
                </div>
                <div class="kk-credits-hero__brand">
                    <img src="{{ asset('img/kwamik.png') }}" alt="Kwami Kingdom">
                    <div>
                        <h1>Kwami Kingdom</h1>
                        <p>{{ __('account.pages.credits_intro') }}</p>
                    </div>
                </div>
                <div class="kk-info-hero__meta">
                    <span><i class="fa-solid fa-code" aria-hidden="true"></i> {{ __('account.pages.community_project') }}</span>
                    <span><i class="fa-regular fa-copyright" aria-hidden="true"></i> {{ date('Y') }} Kwami Kingdom</span>
                </div>
            </section>

            <section class="kk-credits-grid">
                <article class="kk-panel kk-credits-card kk-credits-card--team">
                    <div class="kk-credits-card__icon" aria-hidden="true">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <span class="kk-credits-card__eyebrow">{{ __('account.pages.project_creator') }}</span>
                        <h2>suddlefrv</h2>
                        <p>
                            Thank you to everyone who helps keep the archive organized and accessible for fans.
                        </p>
                    </div>
                </article>

                <article class="kk-panel kk-credits-card">
                    <div class="kk-credits-card__icon" aria-hidden="true">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div>
                        <span class="kk-credits-card__eyebrow">{{ __('account.pages.rights_holders') }}</span>
                        <h2>{{ __('account.pages.creators') }}</h2>
                        <div class="kk-credits-rights">
                            <span>ZAG</span>
                            <span>Method Animation</span>
                            <span>On Entertainment</span>
                            <span>Toei Animation</span>
                            <span>SAMG Animation</span>
                            <span>Disney</span>
                            <span>Globosat</span>
                            <span>SK Broadband</span>
                            <span>AB International</span>
                            <span>Grupo Globo</span>
                            <span>De Agostini Editor S.p.A</span>
                            <span>and others</span>
                        </div>
                    </div>
                </article>
            </section>

            <section class="kk-panel kk-credits-notice">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <p>
                    All names and works remain the property of their respective owners. Kwami Kingdom is an
                    independent fan project and is not affiliated with or endorsed by the rights holders listed above.
                </p>
            </section>
        </div>
    </main>
@endsection
