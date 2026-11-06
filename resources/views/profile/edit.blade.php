@php
    use Illuminate\Support\Facades\Auth;
    $availableLanguages = [
        'tr' => 'Türkçe', 'en' => 'English', 'de' => 'Deutsch', 'es' => 'Español',
        'fr' => 'Français', 'it' => 'Italiano', 'pt' => 'Português', 'ru' => 'Русский',
        'ar' => 'العربية', 'pl' => 'Polski', 'id' => 'Bahasa Indonesia',
    ];
    $selectedLanguage = $availableLanguages[$user->lang] ?? $availableLanguages['en'];
@endphp
@extends('layouts.app') {{-- Eğer bir layout varsa --}}
@section('content')
    <div class="catalog catalog--page {{ $experience['theme_unlocked'] ? 'profile--theme-unlocked profile-theme-' . ($user->profile_theme ?: 'nebula') : '' }}">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="profile">
                        <div class="profile__user">
                            <div class="profile__avatar">
                                <img src="{{ getAvatar(Auth::user()->email) }}" alt="">
                            </div>
                            <div class="profile__meta">
                                <h3>{{Auth::user()->username}}</h3>
                                <span>{{getBadge(Auth::user()->id)}}</span>
                            </div>
                        </div>
                        <ul class="nav nav-tabs profile__tabs" id="profile__tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab-1" role="tab" aria-controls="tab-1" aria-selected="true">{{getWord("profile", "profile")}}</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab-2" role="tab" aria-controls="tab-2" aria-selected="false">{{getWord("settings", "profile")}}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab-security" role="tab" aria-controls="tab-security" aria-selected="false">
                                    {{ __('account.profile.security') }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab-rewards" role="tab" aria-controls="tab-rewards" aria-selected="false">
                                    {{ __('account.profile.rewards') }}
                                </a>
                            </li>
                            @if(Auth::user()->permission > 0)
                                <li class="nav-item">
                                    <a class="nav-link" target="_blank"  href="/admin/dashboard"  aria-selected="false">{{ __('account.profile.admin') }}</a>
                                </li>
                            @endif
                        </ul>
                        <!-- end tabs nav -->

                        <button class="profile__logout" type="button" onclick="window.location.assign('/account/logout')">
                            <span>{{ getWord("signout", "profile")}}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M4,12a1,1,0,0,0,1,1h7.59l-2.3,2.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0l4-4a1,1,0,0,0,.21-.33,1,1,0,0,0,0-.76,1,1,0,0,0-.21-.33l-4-4a1,1,0,1,0-1.42,1.42L12.59,11H5A1,1,0,0,0,4,12ZM17,2H7A3,3,0,0,0,4,5V8A1,1,0,0,0,6,8V5A1,1,0,0,1,7,4H17a1,1,0,0,1,1,1V19a1,1,0,0,1-1,1H7a1,1,0,0,1-1-1V16a1,1,0,0,0-2,0v3a3,3,0,0,0,3,3H17a3,3,0,0,0,3-3V5A3,3,0,0,0,17,2Z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="container profile-tab-container">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-1" role="tabpanel">
                    <div class="profile-dashboard">
                        <div class="profile-hero-card">
                            <div>
                                <span class="profile-kicker">{{ __('account.profile.overview') }}</span>
                                <h2>{{ __('account.profile.welcome', ['name' => $user->username]) }}</h2>
                                <p>{{ __('account.profile.overview_text') }}</p>
                            </div>
                            <div class="profile-hero-badge">
                                <span class="profile-hero-badge__dot"></span>
                                <span>{{ getBadge($user->id) }}{{ $experience['vip_unlocked'] ? ' · VIP' : '' }}</span>
                            </div>
                        </div>

                        <div class="profile-stat-grid">
                            <article class="profile-stat-card profile-stat-card--accent">
                                <span class="profile-stat-card__label">{{ __('account.profile.episodes_watched') }}</span>
                                <strong>{{ $watchedCount }}</strong>
                                <span class="profile-stat-card__note"><i class="fa-solid fa-clapperboard"></i> {{ __('account.profile.watch_history') }}</span>
                            </article>
                            <article class="profile-stat-card">
                                <span class="profile-stat-card__label">{{ __('account.profile.comments_posted') }}</span>
                                <strong>{{ $commentCount }}</strong>
                                <span class="profile-stat-card__note"><i class="fa-regular fa-message"></i> {{ __('account.profile.your_voice') }}</span>
                            </article>
                            <article class="profile-stat-card">
                                <span class="profile-stat-card__label">{{ __('account.profile.likes_given') }}</span>
                                <strong>{{ $likeCount }}</strong>
                                <span class="profile-stat-card__note"><i class="fa-regular fa-heart"></i> {{ __('account.profile.community') }}</span>
                            </article>
                            <article class="profile-stat-card">
                                <span class="profile-stat-card__label">{{ __('account.profile.member_since') }}</span>
                                <strong>{{ $user->created ? \Carbon\Carbon::parse($user->created)->format('Y') : '2026' }}</strong>
                                <span class="profile-stat-card__note"><i class="fa-regular fa-calendar"></i> {{ __('account.profile.kingdom') }}</span>
                            </article>
                        </div>

                        <div class="profile-content-grid">
                            <section class="profile-panel profile-panel--watchlist">
                                <div class="profile-panel__header">
                                    <div>
                                        <span class="profile-kicker">{{ __('account.profile.continue_exploring') }}</span>
                                        <h3>{{ __('account.profile.latest_watched') }}</h3>
                                    </div>
                                    <span class="profile-panel__count">{{ __('account.profile.total', ['count' => $watchedCount]) }}</span>
                                </div>
                                <div class="profile-watch-list">
                                    @forelse($watchedEpisodes as $watched)
                                        @php
                                            $watchProgress = min(100, max(4, (int) (($watched->seconds / 1500) * 100)));
                                            $isSpecialEpisode = $watched->isspecial === 'true';
                                            $watchUrl = $isSpecialEpisode
                                                ? route('watch.special', [$watched->season_id, $watched->id])
                                                : route('watch.normal', [$watched->season_id, $watched->id, $watched->episode]);
                                            $posterUrl = $isSpecialEpisode
                                                ? asset("episodes/specials/{$watched->episode}.png")
                                                : asset("episodes/{$watched->thumbnail}/{$watched->thumbnail}.png");
                                        @endphp
                                        <a class="profile-watch-item" href="{{ $watchUrl }}">
                                            <div class="profile-watch-item__poster" style="background-image: url('{{ $posterUrl }}');">
                                                <span><i class="fa-solid fa-play"></i></span>
                                            </div>
                                            <div class="profile-watch-item__body">
                                                <span class="profile-watch-item__eyebrow">S{{ $watched->seasonorj }} · EP {{ $watched->episode }}</span>
                                                <h4>{{ strip_tags($watched->heading ?: 'Untitled episode') }}</h4>
                                                <div class="profile-progress"><span style="width: {{ $watchProgress }}%"></span></div>
                                                <small>{{ gmdate('i:s', max(0, (int) $watched->seconds)) }} watched</small>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square profile-watch-item__arrow"></i>
                                        </a>
                                    @empty
                                        <div class="profile-empty-state"><i class="fa-solid fa-hourglass-start"></i><strong>{{ __('account.profile.history_empty') }}</strong><span>{{ __('account.profile.history_empty_hint') }}</span></div>
                                    @endforelse
                                </div>
                            </section>

                            <aside class="profile-side-stack">
                                <section class="profile-panel profile-panel--identity">
                                    <div class="profile-panel__header"><div><span class="profile-kicker">{{ __('account.profile.profile_signal') }}</span><h3>{{ __('account.profile.your_space') }}</h3></div><i class="fa-solid fa-sparkles"></i></div>
                                    <div class="profile-identity-row"><div class="profile-mini-avatar"><img src="{{ getAvatar($user->email) }}" alt="{{ $user->username }} profile photo"></div><div><strong>{{ $user->username }}</strong><span>{{ $user->email }}</span></div></div>
                                    <div class="profile-detail-list"><div><span>{{ __('account.profile.language') }}</span><strong>{{ strtoupper($user->lang ?: 'EN') }}</strong></div><div><span>{{ __('account.profile.access') }}</span><strong>{{ $user->permission > 0 ? __('account.profile.staff') : __('account.profile.member') }}</strong></div></div>
                                </section>
                                <section class="profile-panel profile-panel--comments">
                                    <div class="profile-panel__header"><div><span class="profile-kicker">{{ __('account.profile.recent_signals') }}</span><h3>{{ __('account.profile.latest_comments') }}</h3></div><i class="fa-regular fa-message"></i></div>
                                    @forelse($recentComments as $comment)
                                        <div class="profile-comment-item"><span>{{ $comment->created ? \Carbon\Carbon::parse($comment->created)->diffForHumans() : 'Recently' }}</span><p>{{ \Illuminate\Support\Str::limit(strip_tags($comment->content), 76) }}</p></div>
                                    @empty
                                        <div class="profile-comment-item profile-comment-item--empty">{{ __('account.profile.no_comments') }}</div>
                                    @endforelse
                                </section>
                            </aside>
                        </div>

                        <div class="profile-action-strip">
                            <div><i class="fa-solid fa-sliders"></i><span><strong>{{ __('account.profile.shape_experience') }}</strong><small>{{ __('account.profile.preferences_hint') }}</small></span></div>
                            <a href="#tab-2" data-toggle="tab">{{ __('account.profile.open_settings') }} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="row row--grid profile-legacy-dashboard">
                        <div class="col-6 col-sm-6">
                            <div class="stats">
                                @php

                                    $comments = \App\Models\Comment::where("email", Auth::user()->email)

                                    @endphp
                                <span>{{getWord("commentcount", "profile")}}</span>
                                <p><a href="#">{{$comments->count()}}</a></p>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M8,11a1,1,0,1,0,1,1A1,1,0,0,0,8,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,12,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,16,11ZM12,2A10,10,0,0,0,2,12a9.89,9.89,0,0,0,2.26,6.33l-2,2a1,1,0,0,0-.21,1.09A1,1,0,0,0,3,22h9A10,10,0,0,0,12,2Zm0,18H5.41l.93-.93a1,1,0,0,0,.3-.71,1,1,0,0,0-.3-.7A8,8,0,1,1,12,20Z"></path></svg>
                            </div>
                        </div>
                        <div class="col-6 col-sm-6">
                            <div class="stats">
                                <span>{{getWord("subs", "profile")}}</span>
                                <p>Normal</p>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9,10a1,1,0,0,0-1,1v2a1,1,0,0,0,2,0V11A1,1,0,0,0,9,10Zm12,1a1,1,0,0,0,1-1V6a1,1,0,0,0-1-1H3A1,1,0,0,0,2,6v4a1,1,0,0,0,1,1,1,1,0,0,1,0,2,1,1,0,0,0-1,1v4a1,1,0,0,0,1,1H21a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1,1,1,0,0,1,0-2ZM20,9.18a3,3,0,0,0,0,5.64V17H10a1,1,0,0,0-2,0H4V14.82A3,3,0,0,0,4,9.18V7H8a1,1,0,0,0,2,0H20Z"/></svg>
                            </div>
                        </div>
                        <div class="col-12 col-xl-6">
                            <div class="dashbox">
                                <div class="dashbox__title">
                                    <h3><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21,2a1,1,0,0,0-1,1V5H18V3a1,1,0,0,0-2,0V4H8V3A1,1,0,0,0,6,3V5H4V3A1,1,0,0,0,2,3V21a1,1,0,0,0,2,0V19H6v2a1,1,0,0,0,2,0V20h8v1a1,1,0,0,0,2,0V19h2v2a1,1,0,0,0,2,0V3A1,1,0,0,0,21,2ZM6,17H4V15H6Zm0-4H4V11H6ZM6,9H4V7H6Zm10,9H8V13h8Zm0-7H8V6h8Zm4,6H18V15h2Zm0-4H18V11h2Zm0-4H18V7h2Z"/></svg> {{getWord("latestwatched", "profile")}}</h3>
                                </div>
                                <div class="dashbox__table-wrap dashbox__table-wrap--1">

                                </div>
                            </div>
                        </div>



                    </div>

                </div>


                <div class="tab-pane fade" id="tab-2" role="tabpanel">
                    <div class="profile-settings-layout">
                        <section class="profile-settings-summary">
                            <div class="profile-settings-avatar">
                                <img src="{{ getAvatar($user->email) }}" alt="{{ $user->username }} profile photo">
                            </div>
                            <span class="profile-kicker">ACCOUNT SETTINGS</span>
                            <h2>Make Kwami Kingdom yours</h2>
                            <p>Update your contact details, language and avatar preference from one place.</p>
                            <div class="profile-settings-facts">
                                <span><i class="fa-solid fa-at" aria-hidden="true"></i> {{ $user->email }}</span>
                                <span><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Member since {{ $user->created ? \Carbon\Carbon::parse($user->created)->format('Y') : '2026' }}</span>
                                <span><i class="fa-solid fa-id-card" aria-hidden="true"></i> Account #{{ $user->id }}</span>
                            </div>
                        </section>
                        <div class="profile-settings-content">
                            @if(session('status') === 'discord-linked')
                                <div class="profile-security-alert profile-security-alert--success">Discord was connected to your account.</div>
                            @elseif(session('status') === 'discord-unlinked')
                                <div class="profile-security-alert profile-security-alert--success">Discord was disconnected from your account.</div>
                            @endif
                            <form id="detailsForm" class="profile-settings-form">
                                @csrf
                                <div class="profile-settings-form__header">
                                    <div>
                                        <span class="profile-kicker">PERSONAL DETAILS</span>
                                        <h3>Profile preferences</h3>
                                    </div>
                                    <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                                </div>
                                <div class="profile-settings-fields">
                                    <!-- Profil Bilgileri -->
                                    <div class="sign__group">
                                        <label class="sign__label">{{ __('messages.settings.username') }}</label>
                                        <input type="text" class="sign__input" value="{{ $user->username }}" readonly>
                                        <small class="profile-settings-help">Your username is managed by the site team.</small>
                                    </div>
                                    <div class="sign__group">
                                        <label class="sign__label">{{ __('messages.settings.email') }}</label>
                                        <input type="email" name="email" class="sign__input" value="{{ $user->email }}" required autocomplete="email">
                                        <small class="profile-settings-help">{{ __('account.profile.email_notice') }}</small>
                                    </div>
                                    <div class="sign__group profile-select-group">
                                        <label class="sign__label">{{ __('messages.settings.preferlang') }}</label>
                                        <div class="profile-select-wrap">
                                            <i class="fa-solid fa-language" aria-hidden="true"></i>
                                            <select name="prefer" class="profile-select-native" tabindex="-1" aria-hidden="true">
                                                @foreach($availableLanguages as $code => $languageName)
                                                    <option value="{{ $code }}" @selected($user->lang == $code)>{{ $languageName }} ({{ strtoupper($code) }})</option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="profile-select-trigger" aria-expanded="false">
                                                <span class="profile-select-value">{{ $selectedLanguage }} ({{ strtoupper($user->lang ?: 'en') }})</span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                            </button>
                                            <div class="profile-select-menu" role="listbox">
                                                @foreach($availableLanguages as $code => $languageName)
                                                    <button type="button" data-value="{{ $code }}" role="option" @selected($user->lang == $code)>{{ $languageName }} ({{ strtoupper($code) }})</button>
                                                @endforeach
                                            </div>
                                        </div>
                                        <small class="profile-settings-help">{{ __('account.profile.avatar_hint') }}</small>
                                    </div>
                                    <div class="sign__group profile-select-group">
                                        <label class="sign__label">{{ __('messages.settings.avatarapi') }}</label>
                                        <div class="profile-select-wrap">
                                            <i class="fa-solid fa-image" aria-hidden="true"></i>
                                            <select name="gravatar" class="profile-select-native" tabindex="-1" aria-hidden="true">
                                                <option value="gr" @selected(($user->avatar_api ?? 'gr') == 'gr')>Gravatar</option>
                                                @if($user->discord_id && $user->discord_avatar)
                                                    <option value="dc" @selected($user->avatar_api == 'dc')>Discord{{ $user->discord_username ? ' · ' . $user->discord_username : '' }}</option>
                                                @endif
                                            </select>
                                            <button type="button" class="profile-select-trigger" aria-expanded="false">
                                                <span class="profile-select-value">{{ ($user->avatar_api ?? 'gr') == 'dc' ? 'Discord' . ($user->discord_username ? ' · ' . $user->discord_username : '') : 'Gravatar' }}</span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                            </button>
                                            <div class="profile-select-menu" role="listbox">
                                                <button type="button" data-value="gr" role="option" @selected(($user->avatar_api ?? 'gr') == 'gr')>Gravatar</button>
                                                @if($user->discord_id && $user->discord_avatar)
                                                    <button type="button" data-value="dc" role="option" @selected($user->avatar_api == 'dc')>Discord{{ $user->discord_username ? ' · ' . $user->discord_username : '' }}</button>
                                                @endif
                                            </div>
                                        </div>
                                        <small class="profile-settings-help">{{ $user->discord_id ? __('account.profile.avatar_hint') : __('account.profile.avatar_discord_hint') }}</small>
                                    </div>
                                </div>
                                <div class="profile-settings-form__footer">
                                    <span><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ __('account.profile.settings_private') }}</span>
                                    <button class="btn btn-special" type="submit">
                                        <span class="text">{{ __('messages.settings.save') }}</span>
                                        <span class="shimmer"></span>
                                    </button>
                                </div>
                            </form>
                            <div class="profile-settings-cards">
                                <article class="profile-settings-card">
                                    <i class="fa-solid fa-bell" aria-hidden="true"></i>
                                    <div><strong>{{ __('account.profile.stay_informed') }}</strong><p>{{ __('account.profile.email_notice') }}</p></div>
                                </article>
                                <article class="profile-settings-card">
                                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                    <div><strong>{{ __('account.profile.more_security') }}</strong><p>{{ __('account.profile.security_hint') }}</p></div>
                                </article>
                            </div>
                            <section class="profile-settings-discord">
                                <div>
                                    <span class="profile-kicker">{{ __('account.profile.connected_account') }}</span>
                                    <h3>Discord</h3>
                                    <p>{{ $user->discord_id ? __('account.profile.connected_as', ['name' => $user->discord_username]) : __('account.profile.connect_hint') }}</p>
                                </div>
                                @if($user->discord_id)
                                    <form method="POST" action="{{ route('discord.unlink') }}" class="security-inline-form">
                                        @csrf @method('DELETE')
                                        <input type="password" name="current_password" class="sign__input" placeholder="{{ __('account.profile.current_password') }}" required>
                                        <button class="security-device-revoke" type="submit">{{ __('account.profile.disconnect_discord') }}</button>
                                    </form>
                                @else
                                    <a href="{{ route('discord.redirect') }}" class="kk-auth-discord"><i class="fa-brands fa-discord" aria-hidden="true"></i> {{ __('account.profile.connect_discord') }}</a>
                                @endif
                            </section>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-rewards" role="tabpanel">
                    <div class="profile-rewards-layout">
                        <section class="profile-rewards-hero">
                            <span class="profile-kicker">{{ __('account.profile.rewards_kicker') }}</span>
                            <h2>{{ __('account.profile.level_title', ['level' => $experience['level']]) }}</h2>
                            <p>{{ __('account.profile.level_description') }}</p>
                            <div class="profile-level-progress">
                                <div class="profile-level-progress__bar"><span style="width: {{ $experience['percent'] }}%"></span></div>
                                <div class="profile-level-progress__meta">
                                    <span>{{ $experience['experience'] }} XP</span>
                                    <span>{{ $experience['current'] }} / {{ $experience['needed'] }} XP</span>
                                </div>
                            </div>
                            <div class="profile-checkin-bar">
                                <div>
                                    <strong>{{ $experience['daily_streak'] }} günlük seri</strong>
                                    <span>Her gün giriş yaparak bonus XP kazan.</span>
                                </div>
                                <form method="POST" action="{{ route('community.checkin') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-special">Bugün giriş yap</button>
                                </form>
                            </div>
                        </section>
                        @if($achievements->isNotEmpty())
                            <section class="profile-achievements-panel">
                                <div class="profile-panel__header">
                                    <div><span class="profile-kicker">ACHIEVEMENTS</span><h3>Başarımların</h3></div>
                                    <a href="{{ route('community.achievements') }}">Tümünü gör <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                                <div class="profile-achievement-list">
                                    @foreach($achievements->take(4) as $userAchievement)
                                        <article>
                                            <i class="fa-solid {{ $userAchievement->achievement->icon }}"></i>
                                            <div><strong>{{ $userAchievement->achievement->title }}</strong><span>{{ $userAchievement->achievement->description }}</span></div>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                        @if($notifications->isNotEmpty())
                            <section class="profile-achievements-panel">
                                <div class="profile-panel__header">
                                    <div><span class="profile-kicker">NOTIFICATIONS</span><h3>Son bildirimler</h3></div>
                                </div>
                                <div class="profile-notification-list">
                                    @foreach($notifications as $notification)
                                        <article>
                                            <i class="fa-solid fa-bell"></i>
                                            <div><strong>{{ $notification->data['title'] ?? 'Yeni bildirim' }}</strong><span>{{ $notification->data['achievement'] ?? '' }} · {{ $notification->created_at->diffForHumans() }}</span></div>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                        <div class="profile-reward-list">
                            @foreach($experience['rewards'] as $reward)
                                <article class="profile-reward-card {{ $reward['unlocked'] ? 'is-unlocked' : '' }}">
                                    <i class="fa-solid {{ $reward['icon'] }}" aria-hidden="true"></i>
                                    <div>
                                        <strong>{{ $reward['title'] }}</strong>
                                        <p>{{ $reward['description'] }}</p>
                                    </div>
                                    <span>{{ $reward['unlocked'] ? '✓ Açık' : 'Lv. ' . $reward['level'] }}</span>
                                </article>
                            @endforeach
                        </div>
                        @if($experience['level'] >= 3)
                            <form method="POST" action="{{ route('profile.rewards.update') }}" class="profile-reward-color-form">
                                @csrf @method('PATCH')
                                @if($experience['color_unlocked'])
                                    <label for="name_color">{{ __('account.profile.choose_name_color') }}</label>
                                    <div class="profile-color-options">
                                        @foreach($nameColors as $color)
                                            <label class="profile-color-option" style="--reward-color: {{ $color }}">
                                                <input type="radio" name="name_color" value="{{ $color }}" @checked(strtolower((string) $user->name_color) === strtolower($color))>
                                                <span aria-label="{{ $color }}"></span>
                                            </label>
                                        @endforeach
                                        <label class="profile-color-option profile-color-option--reset">
                                            <input type="radio" name="name_color" value="" @checked(!$user->name_color)>
                                            <span>×</span>
                                        </label>
                                    </div>
                                    @error('name_color')<small class="text-danger">{{ $message }}</small>@enderror
                                @endif
                                @if($experience['frame_unlocked'])
                                    <label class="profile-reward-form-label" for="profile_frame">Profil çerçevesi</label>
                                    <div class="profile-frame-options">
                                        @foreach($profileFrames as $frame)
                                            <label class="profile-frame-option profile-frame-option--{{ $frame }}">
                                                <input type="radio" name="profile_frame" value="{{ $frame }}" @checked($user->profile_frame === $frame)>
                                                <span>{{ ucfirst($frame) }}</span>
                                            </label>
                                        @endforeach
                                        <label class="profile-frame-option profile-frame-option--reset">
                                            <input type="radio" name="profile_frame" value="" @checked(!$user->profile_frame)>
                                            <span>Yok</span>
                                        </label>
                                    </div>
                                @endif
                                @error('profile_frame')<small class="text-danger">{{ $message }}</small>@enderror
                                <div class="profile-reward-choice">
                                    <label for="profile_title">Yorum unvanı</label>
                                    <select id="profile_title" name="profile_title">
                                        <option value="">Otomatik seviye unvanı</option>
                                        @foreach($profileTitles as $key => $title)
                                            @if($experience['level'] >= $title['level'])
                                                <option value="{{ $key }}" @selected($user->profile_title === $key)>{{ $title['label'] }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="profile-reward-choice">
                                    <label for="profile_badge">Yorum rozeti</label>
                                    <select id="profile_badge" name="profile_badge">
                                        <option value="">Otomatik seviye rozeti</option>
                                        @foreach($profileBadges as $key => $badge)
                                            @if($experience['level'] >= $badge['level'])
                                                <option value="{{ $key }}" @selected($user->profile_badge === $key)>{{ $badge['label'] }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                @if($experience['theme_unlocked'])
                                    <div class="profile-reward-choice">
                                        <label for="profile_theme">Profil teması</label>
                                        <select id="profile_theme" name="profile_theme">
                                            <option value="">Nebula teması</option>
                                            @foreach($profileThemes as $key => $theme)
                                                <option value="{{ $key }}" @selected($user->profile_theme === $key)>{{ $theme['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                                <button class="btn btn-special" type="submit">{{ __('messages.settings.save') }}</button>
                            </form>
                        @endif
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-security" role="tabpanel">
                    <div class="profile-security-layout">
                        <section class="profile-security-intro">
                            <span class="profile-kicker">{{ __('account.profile.account_protection') }}</span>
                            <h2>{{ __('account.profile.secure_account') }}</h2>
                            <p>{{ __('account.profile.secure_intro') }}</p>
                            <div class="profile-security-checklist">
                                <span><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('account.profile.current_required') }}</span>
                                <span><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('account.profile.sessions_signed_out') }}</span>
                                <span><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('account.profile.strong_rules') }}</span>
                            </div>
                        </section>
                        <form action="{{ route('account.security', ['tab' => 'security']) }}" method="POST" class="sign__form sign__form--profile profile-security-form">
                            @csrf
                            <h3>{{ __('account.profile.change_password') }}</h3>
                            @if(session('success'))
                                <div class="profile-security-alert profile-security-alert--success">{{ session('success') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="profile-security-alert profile-security-alert--error">
                                    {{ $errors->first() }}
                                </div>
                            @endif
                            <div class="sign__group">
                                <label class="sign__label" for="current_password">{{ __('account.profile.current_password') }}</label>
                                <input id="current_password" type="password" name="current_password" class="sign__input" autocomplete="current-password" required>
                            </div>
                            <div class="sign__group">
                                <label class="sign__label" for="password">{{ __('messages.settings.newpassword') }}</label>
                                <input id="password" type="password" name="password" class="sign__input" autocomplete="new-password" minlength="8" required>
                            </div>
                            <div class="sign__group">
                                <label class="sign__label" for="password_confirmation">{{ __('messages.settings.newpasswordre') }}</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="sign__input" autocomplete="new-password" minlength="8" required>
                            </div>
                            <p class="profile-security-form__hint">{{ __('account.profile.security_key_hint') }}</p>
                            <button class="btn btn-special" type="submit">
                                <span class="text">{{ __('account.profile.security') }}</span>
                                <span class="shimmer"></span>
                            </button>
                        </form>
                    </div>
                    <div class="profile-security-tools">
                        @if(session('security_success'))
                            <div class="profile-security-alert profile-security-alert--success">{{ session('security_success') }}</div>
                        @endif
                        <section class="profile-security-tool">
                            <div>
                                <span class="profile-kicker">{{ __('account.two_factor.verification') }}</span>
                                <h3>{{ __('account.profile.security') }} / 2FA</h3>
                                <p>{{ $user->two_factor_enabled_at ? __('account.two_factor.protected') : __('account.two_factor.details') }}</p>
                            </div>
                            @if($user->two_factor_enabled_at)
                                <form method="POST" action="{{ route('account.security.2fa.disable') }}">
                                    @csrf
                                    <input type="password" name="current_password" class="sign__input" placeholder="{{ __('account.profile.current_password') }}" required>
                                    <button class="btn btn-special" type="submit"><span class="text">{{ __('account.profile.disable_2fa') }}</span></button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('account.security.2fa.enable') }}" class="security-inline-form">
                                    @csrf
                                    <div class="security-qr">
                                        <img src="{{ $twoFactorQrCode }}" alt="Scan this QR code with your authenticator app">
                                        <span>{{ __('account.profile.security_key_hint') }}</span>
                                    </div>
                                    <code>{{ $user->two_factor_secret }}</code>
                                    <input type="password" name="current_password" class="sign__input" placeholder="{{ __('account.profile.current_password') }}" required>
                                    <input type="text" name="two_factor_code" class="sign__input" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="{{ __('account.two_factor.code') }}" required>
                                    <small>{{ __('account.profile.security_key_hint') }}</small>
                                    <button class="btn btn-special" type="submit"><span class="text">{{ __('account.profile.enable_2fa') }}</span></button>
                                </form>
                            @endif
                        </section>
                        <section class="profile-security-tool">
                            <div>
                                <span class="profile-kicker">{{ __('account.profile.connected_account') }}</span>
                                <h3>{{ __('account.profile.security_question') }}</h3>
                                <p>{{ __('account.profile.security_question_hint') }}</p>
                            </div>
                            <form method="POST" action="{{ route('account.security.question') }}" class="security-inline-form">
                                @csrf
                                <input type="text" name="security_question" class="sign__input" value="{{ $user->security_question }}" placeholder="{{ __('account.profile.security_question') }}" required>
                                <input type="text" name="security_answer" class="sign__input" placeholder="{{ __('account.two_factor.code') }}" required>
                                <input type="password" name="current_password" class="sign__input" placeholder="{{ __('account.profile.current_password') }}" required>
                                <button class="btn btn-special" type="submit"><span class="text">{{ __('account.profile.save_question') }}</span></button>
                            </form>
                        </section>
                        <section class="profile-security-tool">
                            <div>
                                <span class="profile-kicker">{{ __('account.profile.active_sessions') }}</span>
                                <h3>{{ __('account.profile.devices') }}</h3>
                                <p>{{ __('account.profile.devices_hint') }}</p>
                            </div>
                            <div class="security-device-list">
                                @foreach($devices as $device)
                                    <div class="security-device">
                                        <span><strong>{{ $device->device_name }}</strong><small>{{ $device->ip_address }} · {{ $device->last_seen_at->diffForHumans() }}</small></span>
                                        @if($device->session_id !== request()->session()->getId())
                                            <form method="POST" action="{{ route('account.security.device.revoke', $device) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="security-device-revoke">{{ __('account.profile.remove') }}</button>
                                            </form>
                                        @else
                                            <em>{{ __('account.profile.current_device') }}</em>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(function () {
                var activeTab = new URLSearchParams(window.location.search).get('tab');
                if (activeTab === 'security') {
                    $('a[href="#tab-security"]').tab('show');
                } else if (activeTab === 'rewards') {
                    $('a[href="#tab-rewards"]').tab('show');
                }
            });

            $('#detailsForm').submit(function (e) {
                e.preventDefault();
                var toastMixin = Swal.mixin({
                    toast: true,
                    icon: 'success',
                    title: 'Tit',
                    animation: false,
                    position: 'top-right',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,

                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }

                });
                $.ajax({
                    type: "POST",
                    url: '{{ route('account.update') }}',
                    data: $(this).serialize(),
                    success: function (res) {


                        if (res.status) {
                            toastMixin.fire({
                                icon: 'success',
                                animation: true,
                                title: res.message,
                            });

                        }

                    },
                    error: function () {
                        toastMixin.fire({
                            icon: 'error',
                            animation: true,
                            title: '{{getWord("system", "words")}}'
                        });

                    }
                });
            });

            $('.profile-select-wrap').each(function () {
                const wrap = $(this);
                const nativeSelect = wrap.find('.profile-select-native');
                const trigger = wrap.find('.profile-select-trigger');
                const menu = wrap.find('.profile-select-menu');

                trigger.on('click', function () {
                    const willOpen = !wrap.hasClass('is-open');
                    $('.profile-select-wrap.is-open').not(wrap).removeClass('is-open')
                        .find('.profile-select-trigger').attr('aria-expanded', 'false');
                    wrap.toggleClass('is-open', willOpen);
                    trigger.attr('aria-expanded', willOpen ? 'true' : 'false');
                });

                menu.on('click', 'button', function () {
                    const option = $(this);
                    nativeSelect.val(option.data('value')).trigger('change');
                    wrap.find('.profile-select-value').text(option.text().trim());
                    menu.find('button').removeClass('is-selected').attr('aria-selected', 'false');
                    option.addClass('is-selected').attr('aria-selected', 'true');
                    wrap.removeClass('is-open');
                    trigger.attr('aria-expanded', 'false');
                });
            });

            $(document).on('click', function (event) {
                if (!$(event.target).closest('.profile-select-wrap').length) {
                    $('.profile-select-wrap.is-open').removeClass('is-open')
                        .find('.profile-select-trigger').attr('aria-expanded', 'false');
                }
            });
        </script>
    </div>
@endsection
