@extends('layouts.app')

@section('content')
    <main class="kk-page kk-info-page">
        <div class="container kk-wrap">
            <section class="kk-info-hero">
                <div class="kk-kicker">
                    <i class="fa-solid fa-language"></i>
                    {{ __('messages.words.translation') }}
                </div>
                <h1>{{ __('account.pages.translation_title') }}</h1>
                <p>
                    The site uses English as its source language. This page reads the translation files directly
                    and shows how complete each language is.
                </p>
                <div class="kk-info-hero__meta">
                    <span><i class="fa-solid fa-list-check"></i> {{ $totalKeys }} source keys</span>
                    <span><i class="fa-solid fa-rotate"></i> {{ __('account.pages.updated_auto') }}</span>
                </div>
            </section>

            <section class="kk-section kk-translation-grid" aria-label="Translation progress">
                @foreach($languages as $language)
                    <article class="kk-panel kk-translation-card">
                        <div class="kk-translation-card__top">
                            <div>
                                <span class="kk-translation-card__locale">{{ strtoupper($language['locale']) }}</span>
                                <h2>{{ $language['name'] }}</h2>
                            </div>
                            <strong>{{ $language['percent'] }}%</strong>
                        </div>
                        <div class="kk-translation-card__bar" role="progressbar"
                             aria-valuenow="{{ $language['percent'] }}" aria-valuemin="0" aria-valuemax="100"
                             aria-label="{{ $language['name'] }} translation progress">
                            <span style="width: {{ $language['percent'] }}%"></span>
                        </div>
                        <div class="kk-translation-card__stats">
                            <span>{{ $language['completed'] }} translated</span>
                            <span>
                                @if($language['isSource'])
                                    Source language
                                @else
                                    {{ $language['missing'] }} missing
                                @endif
                            </span>
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="kk-panel kk-translation-help">
                <div class="kk-translation-help__icon" aria-hidden="true">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <div>
                    <h2>{{ __('account.pages.translation_help') }}</h2>
                    <p>
                        Want to help? Tell the team which language you can translate or report an incorrect phrase
                        by email.
                    </p>
                    <a class="kk-btn kk-btn--primary" href="mailto:help@kwamikingdom.com?subject=Translation%20help">
                        <i class="fa-solid fa-envelope"></i> Contact the team
                    </a>
                </div>
            </section>
        </div>
    </main>
@endsection
