@extends('layouts.app')

@section('content')
    <main class="kk-page kk-info-page kk-availability-page">
        <div class="container kk-wrap">
            <section class="kk-info-hero kk-availability-hero">
                <div class="kk-kicker">
                    <i class="fa-solid fa-closed-captioning" aria-hidden="true"></i>
                    {{ __('messages.words.availability') }}
                </div>
                <h1>{{ __('account.pages.availability_title') }}</h1>
                <p>
                    Check which episodes currently have a video source configured on the Kwami Kingdom CDN.
                    Availability is read directly from the episode catalog.
                </p>
                <div class="kk-info-hero__meta">
                    <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ $completed }} CDN available</span>
                    <span><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> {{ $missing }} unavailable</span>
                    <span><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> {{ $percent }}% available</span>
                </div>
            </section>

            <section class="kk-availability-summary kk-panel" aria-label="Availability overview">
                <div>
                    <span class="kk-availability-summary__label">{{ __('account.pages.cdn_availability') }}</span>
                    <strong>{{ $completed }} <small>/ {{ $total }} episodes</small></strong>
                </div>
                <div class="kk-availability-summary__bar" role="progressbar"
                     aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"
                     aria-label="Overall subtitle progress">
                    <span style="width: {{ $percent }}%"></span>
                </div>
            </section>

            <section class="kk-availability-seasons" aria-label="Episode availability by season">
                @foreach($seasons as $season)
                    <article class="kk-panel kk-availability-season">
                        <div class="kk-availability-season__header">
                            <div>
                                <span class="kk-translation-card__locale">S{{ str_pad($season['number'], 2, '0', STR_PAD_LEFT) }}</span>
                                <h2>{{ $season['title'] ?: 'Season ' . $season['number'] }}</h2>
                            </div>
                            <strong>{{ $season['percent'] }}%</strong>
                        </div>
                        <div class="kk-translation-card__bar" role="progressbar"
                             aria-valuenow="{{ $season['percent'] }}" aria-valuemin="0" aria-valuemax="100"
                             aria-label="Season {{ $season['number'] }} subtitle progress">
                            <span style="width: {{ $season['percent'] }}%"></span>
                        </div>
                        <div class="kk-availability-season__stats">
                            <span><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $season['completed'] }} CDN available</span>
                            <span><i class="fa-solid fa-xmark" aria-hidden="true"></i> {{ $season['missing'] }} unavailable</span>
                        </div>
                        <div class="kk-availability-episodes">
                            @foreach($season['episodes'] as $episode)
                                @php($isAvailable = $episode->cdn_available)
                                <a class="kk-availability-episode {{ $isAvailable ? 'is-complete' : 'is-pending' }}"
                                   href="{{ route('watch.normal', [$episode->seasonid, $episode->id, $episode->episode]) }}"
                                   title="{{ $episode->heading ?: 'Episode ' . $episode->episode }}">
                                    <span>{{ str_pad($episode->episode, 2, '0', STR_PAD_LEFT) }}</span>
                                    <i class="fa-solid {{ $isAvailable ? 'fa-check' : 'fa-xmark' }}" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </section>
        </div>
    </main>
@endsection
