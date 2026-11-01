@extends('layouts.app')

@section('content')
    @php
        $featuredTitle = optional($featured)->display_title ?: (optional($featured)->heading ?: __('messages.words.recommended_episode'));
        $featuredImage = optional($featured)->image ?: optimizedAsset('img/kwami.png');
        $featuredUrl = optional($featured)->watch_url ?: url('/');
        $nextAt = optional($nextDrop)->releasedate;
    @endphp

    <div class="kk-page">
        <div class="container kk-wrap">
            <section class="kk-hero">
                <div class="kk-panel kk-hero-main">
                    <div>
                        <div class="kk-kicker"><i class="fa-solid fa-magic"></i> Kwami Kingdom</div>
                        <h1>{!! __('messages.homeui.hero_title') !!}</h1>
                        <p>{{ __('messages.homeui.hero_sub') }}</p>
                        <div class="kk-actions">
                            <a class="kk-btn kk-btn--primary" href="{{ $featuredUrl }}">
                                <i class="fa-solid fa-play"></i> {{ __('messages.homeui.watch_now') }}
                            </a>
                            <a class="kk-btn kk-btn--ghost" href="#schedule">
                                <i class="fa-regular fa-calendar"></i> {{ __('messages.homeui.schedule') }}
                            </a>
                        </div>
                    </div>
                    <a class="kk-hero-art" href="{{ $featuredUrl }}">
                        <img src="{{ $featuredImage }}" alt="{{ $featuredTitle }}" width="640" height="360" fetchpriority="high" decoding="async">
                        <span>{{ $featuredTitle }}</span>
                    </a>
                </div>

                <div class="kk-panel kk-countdown" data-next="{{ $nextAt ? \Carbon\Carbon::parse($nextAt)->toIso8601String() : '' }}">
                    <div>
                        <div class="kk-kicker"><i class="fa-regular fa-clock"></i> {{ __('messages.homeui.upcoming') }}</div>
                        <h3>{{ $nextDrop->display_title ?? __('messages.homeui.no_schedule') }}</h3>
                        <div class="kk-meta">
                            @if($nextDrop)
                                {{ \Carbon\Carbon::parse($nextDrop->releasedate)->format('d.m.Y') }}
                                @if($nextDrop->season)
                                    · {{ __('messages.words.season') }} {{ $nextDrop->season->seasonorj }}
                                @endif
                            @else
                                {{ __('messages.homeui.schedule_sub') }}
                            @endif
                        </div>
                    </div>
                    <div class="kk-clock" id="kk-clock">
                        <div><strong data-unit="d">00</strong><small>{{ __('messages.homeui.days') }}</small></div>
                        <div><strong data-unit="h">00</strong><small>{{ __('messages.homeui.hours') }}</small></div>
                        <div><strong data-unit="m">00</strong><small>{{ __('messages.homeui.minutes') }}</small></div>
                        <div><strong data-unit="s">00</strong><small>{{ __('messages.homeui.seconds') }}</small></div>
                    </div>
                    @if($nextDrop && $nextDrop->watch_url !== '#schedule')
                        <a class="kk-btn kk-btn--ghost" href="{{ $nextDrop->watch_url }}">{{ __('messages.homeui.see_episode') }}</a>
                    @endif
                </div>
            </section>

            <section class="kk-stats">
                <div class="kk-panel kk-stat">
                    <i class="fa-solid fa-layer-group"></i>
                    <b>{{ $stats['seasons'] }}</b>
                    <span>{{ __('messages.homeui.stats_seasons') }}</span>
                </div>
                <div class="kk-panel kk-stat">
                    <i class="fa-solid fa-clapperboard"></i>
                    <b>{{ $stats['episodes'] }}</b>
                    <span>{{ __('messages.homeui.stats_episodes') }}</span>
                </div>
                <div class="kk-panel kk-stat">
                    <i class="fa-solid fa-star"></i>
                    <b>{{ $stats['specials'] }}</b>
                    <span>{{ __('messages.homeui.stats_specials') }}</span>
                </div>
            </section>

            @if(count($episodes))
                <section class="kk-section">
                    <div class="kk-head">
                        <div>
                            <h2>{{ __('messages.words.continuewatching') }}</h2>
                            <p>{{ __('messages.homeui.continue_sub') }}</p>
                        </div>
                    </div>
                    <div class="row row--grid">
                        @foreach($episodes as $ep)
                            @php
                                $e = $ep->data;
                                $s = $ep->season;
                                $link = ($e->isspecial == 'true')
                                    ? url("watch/special/{$e->seasonid}/{$e->id}")
                                    : url("watch/{$e->seasonid}/{$e->id}/{$e->episode}");
                                $image = ($e->isspecial == 'true')
                                    ? optimizedAsset("episodes/specials/{$e->episode}.png")
                                    : optimizedAsset("episodes/{$s->seasonorj}{$e->episode}/{$s->seasonorj}{$e->episode}.png");
                            @endphp
                            <div class="col-6 col-sm-4 col-lg-4 col-xl-4">
                                <div class="card">
                                    <a href="{{ $link }}" class="card__cover">
                                        <img loading="lazy" class="epID" src="{{ $image }}" alt="{{ strip_tags($e->heading) }}" width="320" height="180" decoding="async">
                                        <p class="ep_title_index bottom-right" style="font-weight: bold;">{{ $ep->time }} / {{ $e->episodelong }}</p>
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M11 1C16.5228 1 21 5.47716 21 11C21 16.5228 16.5228 21 11 21C5.47716 21 1 16.5228 1 11C1 5.47716 5.47716 1 11 1Z" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.05 11.467c-.73.786-2.713 2.116-3.728 2.543-.162.068-.575.212-.664.214-.189.006-.371-.1-.459-.27C9.165 13.888 9.065 13.457 9.033 13.265 8.938 12.681 8.889 11.774 8.89 10.862c-.001-.957.052-1.907.158-2.485.028-.156.11-.515.134-.573.045-.108.127-.193.226-.246.076-.041.163-.063.25-.06.089.002.451.129.575.178.978.38 3.047 1.758 3.807 2.568.068.073.255.269.286.309.071.09.106.199.106.309 0 .102-.031.206-.095.293-.033.045-.224.245-.287.312Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                    <h3 class="card__title"><a href="{{ $link }}">{{ strip_tags($e->heading) }}</a></h3>
                                    <ul class="card__list">
                                        @if($e->isspecial != 'true' && $s)
                                            <li>({{ $s->seasonorj }}. {{ __('messages.words.season') }} / {{ __('messages.words.episode') }} {{ $e->episode }})</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="kk-section" id="schedule">
                <div class="kk-head">
                    <div>
                        <h2>{{ __('messages.homeui.schedule') }}</h2>
                        <p>{{ __('messages.homeui.schedule_sub') }}</p>
                    </div>
                </div>
                <div class="kk-cal">
                    <div class="kk-panel kk-calendar-panel">
                        <div class="kk-calendar-toolbar">
                            <div>
                                <span class="kk-calendar-eyebrow"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> Release calendar</span>
                                <strong id="kk-selected-date">{{ now()->locale(app()->getLocale())->isoFormat('D MMMM') }}</strong>
                            </div>
                            <button type="button" class="kk-today-button" data-today="{{ now()->toDateString() }}">
                                <i class="fa-solid fa-crosshairs" aria-hidden="true"></i> {{ __('messages.homeui.today') }}
                            </button>
                        </div>
                        <div class="kk-days" role="tablist" aria-label="Release dates">
                            @foreach($calendarDays as $day)
                                <button type="button" class="kk-day {{ $day['isToday'] ? 'is-today is-active' : '' }}" data-day="{{ $day['key'] }}" data-label="{{ $day['date']->locale(app()->getLocale())->isoFormat('D MMMM') }}" role="tab" aria-selected="{{ $day['isToday'] ? 'true' : 'false' }}">
                                    <em>{{ $day['date']->locale(app()->getLocale())->isoFormat('dd') }}</em>
                                    <strong>{{ $day['date']->format('d') }}</strong>
                                    @if($day['count'])<span class="kk-dot"></span><small>{{ $day['count'] }}</small>@endif
                                </button>
                            @endforeach
                        </div>
                        <div class="kk-calendar-legend">
                            <span><i class="kk-legend-dot"></i> {{ __('messages.homeui.schedule') }}</span>
                            <span><i class="kk-legend-today"></i> {{ __('messages.homeui.today') }}</span>
                        </div>
                    </div>
                    <div class="kk-panel kk-timeline-panel">
                        <div class="kk-timeline-heading">
                            <div>
                                <span class="kk-calendar-eyebrow"><i class="fa-solid fa-list-check" aria-hidden="true"></i> {{ __('messages.homeui.upcoming_releases') }}</span>
                                <strong id="kk-release-count">{{ $upcoming->count() }} {{ __('messages.homeui.schedule') }}</strong>
                            </div>
                            <span class="kk-live-indicator"><i></i> {{ __('messages.homeui.live_updates') }}</span>
                        </div>
                        <div class="kk-timeline" id="kk-timeline">
                        @forelse($upcoming as $item)
                            <a class="kk-item {{ !empty($item->is_manual) ? 'kk-item--manual' : '' }}" href="{{ $item->watch_url }}" data-day="{{ \Carbon\Carbon::parse($item->releasedate)->toDateString() }}">
                                <img src="{{ $item->image_min ?? $item->image }}" alt="{{ $item->display_title }}" loading="lazy" decoding="async" width="320" height="180">
                                <div>
                                    <h4>{{ $item->display_title }}</h4>
                                    @if(!empty($item->description))
                                        <p>{{ $item->description }}</p>
                                    @endif
                                    <small>{{ \Carbon\Carbon::parse($item->releasedate)->format('d.m.Y') }}
                                        @if($item->season) · S{{ $item->season->seasonorj }}E{{ $item->episode }} @endif
                                    </small>
                                </div>
                                <span class="kk-badge {{ \Carbon\Carbon::parse($item->releasedate)->isToday() ? '' : 'is-soon' }}">
                                    {{ \Carbon\Carbon::parse($item->releasedate)->isToday() ? __('messages.homeui.today') : __('messages.homeui.soon') }}
                                </span>
                            </a>
                        @empty
                            <div class="kk-empty">{{ __('messages.homeui.no_schedule') }}</div>
                        @endforelse
                        <div class="kk-calendar-empty" id="kk-calendar-empty" hidden>
                            <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
                            <strong>{{ __('messages.homeui.no_schedule') }}</strong>
                            <span>{{ __('messages.homeui.try_another_date') }}</span>
                        </div>
                        </div>
                    </div>
                </div>
            </section>

            @if(count($latestEpisodes))
                <section class="kk-section">
                    <div class="kk-head">
                        <div>
                            <h2>{{ __('messages.words.latestwpisode') }}</h2>
                            <p>{{ __('messages.homeui.latest_sub') }}</p>
                        </div>
                    </div>
                    <div class="row row--grid">
                        @foreach($latestEpisodes as $ep)
                            @php $s = $ep->season; @endphp
                            <div class="col-6 col-sm-4 col-lg-4 col-xl-4">
                                <div class="card">
                                    <a href="{{ $ep->watch_url }}" class="card__cover">
                                        <img alt="{{ $ep->display_title }}" class="lazy" src="{{ $ep->image_min }}" data-src="{{ $ep->image }}" loading="lazy" decoding="async" width="320" height="180" />
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M11 1C16.5228 1 21 5.47716 21 11C21 16.5228 16.5228 21 11 21C5.47716 21 1 16.5228 1 11C1 5.47716 5.47716 1 11 1Z" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.05 11.467c-.73.786-2.713 2.116-3.728 2.543-.162.068-.575.212-.664.214-.189.006-.371-.1-.459-.27C9.165 13.888 9.065 13.457 9.033 13.265 8.938 12.681 8.889 11.774 8.89 10.862c-.001-.957.052-1.907.158-2.485.028-.156.11-.515.134-.573.045-.108.127-.193.226-.246.076-.041.163-.063.25-.06.089.002.451.129.575.178.978.38 3.047 1.758 3.807 2.568.068.073.255.269.286.309.071.09.106.199.106.309 0 .102-.031.206-.095.293-.033.045-.224.245-.287.312Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                    <h3 class="card__title"><a href="{{ $ep->watch_url }}">{{ $ep->display_title }}</a></h3>
                                    <ul class="card__list">
                                        @if($s)
                                            <li>({{ __('messages.words.season') }} {{ $s->seasonorj }} / {{ __('messages.words.episode') }} {{ $ep->episode }})</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($footerSeasons->count())
                <section class="kk-section">
                    <div class="kk-head">
                        <div>
                            <h2>{{ __('messages.homeui.explore_seasons') }}</h2>
                            <p>{{ __('messages.homeui.all_seasons') }}</p>
                        </div>
                    </div>
                    <div class="kk-seasons">
                        @foreach($footerSeasons as $season)
                            <a class="kk-panel kk-season" href="/season/{{ $season->id }}">
                                <b>{{ __('messages.words.season') }} {{ $season->seasonorj }}</b>
                                <span>{{ $season->heading }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

        @if($specials->count())
            <section class="kk-section">
                <div class="kk-head">
                    <div>
                        <h2>{{ __('messages.words.recommended_episode') }}</h2>
                        <p>{{ __('messages.homeui.latest_sub') }}</p>
                    </div>
                </div>
                <div class="row row--grid">
                    @foreach($specials as $special)
                        @if(!$special->season) @continue @endif
                        <div class="col-6 col-sm-4 col-lg-4 col-xl-4">
                            <div class="card">
                                <a href="{{ $special->watch_url }}" class="card__cover">
                                    <img
                                        loading="lazy"
                                        decoding="async"
                                        fetchpriority="low"
                                        class="lazy kk-recommended-image"
                                        src="{{ $special->image_min }}"
                                        data-src="{{ $special->image }}"
                                        data-expand="240"
                                        alt="{{ $special->display_title }}"
                                    >
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M11 1C16.5228 1 21 5.47716 21 11C21 16.5228 16.5228 21 11 21C5.47716 21 1 16.52216 1 11C1 5.47716 5.47716 1 11 1Z" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.05 11.467c-.73.786-2.713 2.116-3.728 2.543-.162.068-.575.212-.664.214-.189.006-.371-.1-.459-.27C9.165 13.888 9.065 13.457 9.033 13.265 8.938 12.681 8.889 11.774 8.89 10.862c-.001-.957.052-1.907.158-2.485.028-.156.11-.515.134-.573.045-.108.127-.193.226-.246.076-.041.163-.063.25-.06.089.002.451.129.575.178.978.38 3.047 1.758 3.807 2.568.068.073.255.269.286.309.071.09.106.199.106.309 0 .102-.031.206-.095.293-.033.045-.224.245-.287.312Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </a>
                                <h3 class="card__title"><a href="{{ $special->watch_url }}">{{ $special->display_title }}</a></h3>
                                <ul class="card__list">
                                    @if($special->releasedate)
                                        <li>{{ \Carbon\Carbon::parse($special->releasedate)->format('d.m.Y') }}</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
        </div>
    </div>
@endsection
