@extends('layouts.app')

@section('content')
<main class="kk-page kk-info-page kk-legal-page">
    <div class="container kk-wrap">
        <section class="kk-info-hero kk-legal-hero">
            <div class="kk-kicker"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ __('legal.privacy.eyebrow') }}</div>
            <h1>{{ __('legal.privacy.title') }}</h1>
            <p>{{ __('legal.privacy.intro') }}</p>
            <div class="kk-info-hero__meta">
                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ __('legal.privacy.updated') }}</span>
                <span><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ __('legal.privacy.notice') }}</span>
            </div>
        </section>

        <div class="kk-legal-layout">
            <aside class="kk-panel kk-legal-index">
                <span class="kk-legal-index__title">{{ __('legal.privacy.title') }}</span>
                @foreach(['collect','use','cookies','sharing','security','rights','children','changes'] as $key)
                    <a href="#privacy-{{ $key }}">{{ __('legal.privacy.' . $key . '_title') }}</a>
                @endforeach
            </aside>
            <article class="kk-panel kk-legal-content">
                @foreach(['collect','use','cookies','sharing','security','rights','children','changes'] as $key)
                    <section id="privacy-{{ $key }}" class="kk-legal-section">
                        <span class="kk-legal-section__number">{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h2>{{ __('legal.privacy.' . $key . '_title') }}</h2>
                            <p>{{ __('legal.privacy.' . $key . '_text') }}</p>
                        </div>
                    </section>
                @endforeach
            </article>
        </div>
    </div>
</main>
@endsection
