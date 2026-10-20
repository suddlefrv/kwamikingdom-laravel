@extends('layouts.app')

@section('content')
<main class="kk-page kk-info-page kk-legal-page">
    <div class="container kk-wrap">
        <section class="kk-info-hero kk-legal-hero">
            <div class="kk-kicker"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i> {{ __('legal.terms.eyebrow') }}</div>
            <h1>{{ __('legal.terms.title') }}</h1>
            <p>{{ __('legal.terms.intro') }}</p>
            <div class="kk-info-hero__meta">
                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ __('legal.terms.updated') }}</span>
                <span><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('legal.terms.notice') }}</span>
            </div>
        </section>

        <div class="kk-legal-layout">
            <aside class="kk-panel kk-legal-index">
                <span class="kk-legal-index__title">{{ __('legal.terms.title') }}</span>
                @foreach(['use','accounts','content','community','availability','disclaimer','changes','contact'] as $key)
                    <a href="#terms-{{ $key }}">{{ __('legal.terms.' . $key . '_title') }}</a>
                @endforeach
            </aside>
            <article class="kk-panel kk-legal-content">
                @foreach(['use','accounts','content','community','availability','disclaimer','changes','contact'] as $key)
                    <section id="terms-{{ $key }}" class="kk-legal-section">
                        <span class="kk-legal-section__number">{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h2>{{ __('legal.terms.' . $key . '_title') }}</h2>
                            <p>{{ __('legal.terms.' . $key . '_text') }}</p>
                        </div>
                    </section>
                @endforeach
            </article>
        </div>
    </div>
</main>
@endsection
