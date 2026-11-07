@php
    $availableLanguages = [
        'tr' => 'Türkçe', 'en' => 'English', 'de' => 'Deutsch', 'es' => 'Español',
        'fr' => 'Français', 'it' => 'Italiano', 'pt' => 'Português', 'ru' => 'Русский',
        'ar' => 'العربية', 'pl' => 'Polski', 'id' => 'Bahasa Indonesia',
    ];
    $memberSince = $user->created ? \Carbon\Carbon::parse($user->created)->format('Y') : '2026';
    $ui = fn (string $key, array $replace = []) => __('account.profile.ui.' . $key, $replace);
@endphp
@extends('layouts.app')

@section('content')
<div class="catalog catalog--page kk-profile {{ $experience['theme_unlocked'] ? 'kk-profile--theme-' . ($user->profile_theme ?: 'nebula') : '' }}">
    <div class="container">
        <header class="kk-profile__masthead">
            <div class="kk-profile__identity">
                <div class="kk-profile__avatar"><img src="{{ getAvatar($user->email) }}" alt="{{ $user->username }}"></div>
                <div><span class="kk-profile__eyebrow">KWAMI KINGDOM / ACCOUNT</span><h1>{{ $user->username }}</h1><p>{{ getBadge($user->id) }} <span>·</span> Seviye {{ $experience['level'] }}</p></div>
            </div>
            <div class="kk-profile__masthead-actions"><span class="kk-profile__member">{{ $memberSince }}'den beri üye</span><a href="{{ route('profile.logout') }}" class="kk-profile__logout">{{ getWord('signout', 'profile') }} <i class="fa-solid fa-arrow-right-from-bracket"></i></a></div>
        </header>
        <nav class="kk-profile__nav" aria-label="Profil bölümleri">
            <a class="is-active" href="#kk-overview" data-kk-tab="kk-overview"><i class="fa-regular fa-grid-2"></i><span>{{ getWord('profile', 'profile') }}</span></a>
            <a href="#kk-settings" data-kk-tab="kk-settings"><i class="fa-solid fa-sliders"></i><span>{{ getWord('settings', 'profile') }}</span></a>
            <a href="#kk-rewards" data-kk-tab="kk-rewards"><i class="fa-solid fa-sparkles"></i><span>{{ __('account.profile.rewards') }}</span></a>
            <a href="#kk-security" data-kk-tab="kk-security"><i class="fa-solid fa-shield-halved"></i><span>{{ __('account.profile.security') }}</span></a>
            @if($user->permission > 0)
                <a href="/admin/dashboard" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i><span>{{ __('account.profile.admin') }}</span></a>
            @endif
        </nav>

        <main class="kk-profile__content">
            <section id="kk-overview" class="kk-profile__section is-active">
                <div class="kk-profile__hero"><div><span class="kk-profile__eyebrow">{{ __('account.profile.overview') }}</span><h2>{{ __('account.profile.welcome', ['name' => $user->username]) }}</h2><p>{{ __('account.profile.overview_text') }}</p></div><div class="kk-profile__hero-level"><strong>LV {{ $experience['level'] }}</strong><span>{{ $experience['experience'] }} XP</span></div></div>
                <div class="kk-profile__stats">
                    <div><span>{{ $ui('stats_episode') }}</span><strong>{{ $watchedCount }}</strong><small>{{ $ui('stats_episode_note') }}</small></div>
                    <div><span>{{ $ui('stats_comment') }}</span><strong>{{ $commentCount }}</strong><small>{{ $ui('stats_comment_note') }}</small></div>
                    <div><span>{{ $ui('stats_like') }}</span><strong>{{ $likeCount }}</strong><small>{{ $ui('stats_like_note') }}</small></div>
                    <div><span>{{ $ui('stats_streak') }}</span><strong>{{ $experience['daily_streak'] }}</strong><small>{{ $ui('stats_streak_note') }}</small></div>
                </div>
                <div class="kk-profile__grid">
                    <section class="kk-profile__panel kk-profile__panel--wide"><div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">{{ __('account.profile.continue_exploring') }}</span><h3>{{ __('account.profile.latest_watched') }}</h3></div><span>{{ $ui('total_count', ['count' => $watchedCount]) }}</span></div><div class="kk-profile__watch-list">
                        @forelse($watchedEpisodes as $watched)
                            @php
                                $watchProgress = min(100, max(4, (int) (($watched->seconds / 1500) * 100)));
                                $isSpecial = $watched->isspecial === 'true';
                                $watchUrl = $isSpecial ? route('watch.special', [$watched->season_id, $watched->id]) : route('watch.normal', [$watched->season_id, $watched->id, $watched->episode]);
                                $poster = $isSpecial ? asset("episodes/specials/{$watched->episode}.png") : asset("episodes/{$watched->thumbnail}/{$watched->thumbnail}.png");
                            @endphp
                            <a class="kk-watch" href="{{ $watchUrl }}"><span class="kk-watch__poster" style="background-image:url('{{ $poster }}')"><i class="fa-solid fa-play"></i></span><span class="kk-watch__body"><small>S{{ $watched->seasonorj }} · EP {{ $watched->episode }}</small><strong>{{ strip_tags($watched->heading ?: 'Untitled episode') }}</strong><span class="kk-watch__progress"><i style="width:{{ $watchProgress }}%"></i></span><em>{{ gmdate('i:s', max(0, (int) $watched->seconds)) }} watched</em></span><i class="fa-solid fa-arrow-up-right-from-square kk-watch__arrow"></i></a>
                        @empty
                            <div class="kk-profile__empty"><i class="fa-solid fa-hourglass-start"></i><strong>{{ __('account.profile.history_empty') }}</strong><span>{{ __('account.profile.history_empty_hint') }}</span></div>
                        @endforelse
                    </div></section>
                    <aside class="kk-profile__stack">
                        <section class="kk-profile__panel"><div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">YOUR SPACE</span><h3>{{ $ui('profile_summary') }}</h3></div><i class="fa-regular fa-user"></i></div><dl class="kk-profile__details"><div><dt>{{ $ui('email') }}</dt><dd>{{ $user->email }}</dd></div><div><dt>{{ $ui('language') }}</dt><dd>{{ strtoupper($user->lang ?: 'EN') }}</dd></div><div><dt>{{ $ui('account') }}</dt><dd>{{ $user->permission > 0 ? __('account.profile.staff') : __('account.profile.member') }}</dd></div></dl></section>
                        <section class="kk-profile__panel"><div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">RECENT SIGNALS</span><h3>{{ __('account.profile.latest_comments') }}</h3></div><i class="fa-regular fa-message"></i></div>@forelse($recentComments as $comment)<article class="kk-comment"><small>{{ $comment->created ? \Carbon\Carbon::parse($comment->created)->diffForHumans() : 'Recently' }}</small><p>{{ \Illuminate\Support\Str::limit(strip_tags($comment->content), 84) }}</p></article>@empty<p class="kk-profile__muted">{{ __('account.profile.no_comments') }}</p>@endforelse</section>
                    </aside>
                </div>
            </section>

            <section id="kk-settings" class="kk-profile__section"><div class="kk-profile__section-intro"><span class="kk-profile__eyebrow">{{ __('account.profile.account_settings') }}</span><h2>{{ $ui('settings_title') }}</h2><p>{{ $ui('settings_intro') }}</p></div><div class="kk-profile__settings-grid">
                <form id="detailsForm" class="kk-profile__panel kk-form">@csrf<div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">{{ $ui('personal_details') }}</span><h3>{{ $ui('profile_preferences') }}</h3></div><i class="fa-solid fa-sliders"></i></div><label>{{ $ui('username') }}<input class="kk-input" value="{{ $user->username }}" readonly></label><label>{{ $ui('email') }}<input class="kk-input" type="email" name="email" value="{{ $user->email }}" required autocomplete="email"></label><label>{{ $ui('language') }}<select class="kk-input" name="prefer">@foreach($availableLanguages as $code => $languageName)<option value="{{ $code }}" @selected($user->lang == $code)>{{ $languageName }} ({{ strtoupper($code) }})</option>@endforeach</select></label><label>{{ $ui('avatar_source') }}<select class="kk-input" name="gravatar"><option value="gr">Gravatar</option>@if($user->discord_id && $user->discord_avatar)<option value="dc" @selected($user->avatar_api == 'dc')>Discord{{ $user->discord_username ? ' · ' . $user->discord_username : '' }}</option>@endif</select></label><div class="kk-form__footer"><small><i class="fa-solid fa-lock"></i> {{ $ui('private_settings') }}</small><button class="kk-button" type="submit">{{ $ui('save') }} <i class="fa-solid fa-arrow-right"></i></button></div></form>
                <section class="kk-profile__panel kk-discord-card"><span class="kk-profile__eyebrow">{{ __('account.profile.connected_account') }}</span><h3>{{ $ui('discord') }}</h3><p>{{ $user->discord_id ? __('account.profile.connected_as', ['name' => $user->discord_username]) : __('account.profile.connect_hint') }}</p>@if($user->discord_id)<form method="POST" action="{{ route('discord.unlink') }}">@csrf @method('DELETE')<input class="kk-input" type="password" name="current_password" placeholder="{{ $ui('current_password') }}" required><button class="kk-button kk-button--quiet" type="submit">{{ $ui('disconnect_discord') }}</button></form>@else<a class="kk-button kk-button--discord" href="{{ route('discord.redirect') }}"><i class="fa-brands fa-discord"></i> {{ $ui('connect_discord') }}</a>@endif</section>
            </div></section>

            <section id="kk-rewards" class="kk-profile__section"><div class="kk-profile__section-intro"><span class="kk-profile__eyebrow">{{ $ui('progression') }}</span><h2>{{ $ui('progression_title') }}</h2><p>{{ $ui('progression_text') }}</p></div><div class="kk-profile__level-card"><div><span class="kk-profile__eyebrow">{{ $ui('current_level') }}</span><h3>{{ __('account.profile.level_title', ['level' => $experience['level']]) }}</h3><p>{{ $ui('total_xp_next', ['xp' => $experience['experience'], 'level' => $experience['next_level']]) }}</p></div><strong>%{{ $experience['percent'] }}</strong><div class="kk-level-bar"><i style="width:{{ $experience['percent'] }}%"></i></div></div><div class="kk-profile__checkin"><div><strong>{{ $ui('daily_streak', ['count' => $experience['daily_streak']]) }}</strong><span>{{ $ui('daily_streak_hint') }}</span></div><form method="POST" action="{{ route('community.checkin') }}">@csrf<button class="kk-button" type="submit">{{ $ui('check_in') }}</button></form></div>
                @if($achievements->isNotEmpty())<section class="kk-profile__panel"><div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">{{ $ui('achievements') }}</span><h3>{{ $ui('your_achievements') }}</h3></div><a href="{{ route('community.achievements') }}">{{ $ui('view_all') }} <i class="fa-solid fa-arrow-right"></i></a></div><div class="kk-achievements">@foreach($achievements->take(4) as $achievement)<article><i class="fa-solid {{ $achievement->achievement->icon }}"></i><div><strong>{{ $achievement->achievement->title }}</strong><span>{{ $achievement->achievement->description }}</span></div></article>@endforeach</div></section>@endif
                <div class="kk-reward-grid">@foreach($experience['rewards'] as $reward)<article class="kk-reward {{ $reward['unlocked'] ? 'is-unlocked' : '' }}"><i class="fa-solid {{ $reward['icon'] }}"></i><div><strong>{{ $reward['title'] }}</strong><span>{{ $reward['description'] }}</span></div><b>{{ $reward['unlocked'] ? __('account.profile.unlocked') : __('account.profile.unlock_at_level', ['level' => $reward['level']]) }}</b></article>@endforeach</div>
                @if($experience['level'] >= 3)<form method="POST" action="{{ route('profile.rewards.update') }}" class="kk-profile__panel kk-form kk-reward-form">@csrf @method('PATCH')<div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">PERSONAL SIGNAL</span><h3>{{ $ui('select_rewards') }}</h3></div><i class="fa-solid fa-wand-magic-sparkles"></i></div>@if($experience['color_unlocked'])<label>{{ __('account.profile.choose_name_color') }}<div class="kk-colors">@foreach($nameColors as $color)<label style="--kk-color:{{ $color }}"><input type="radio" name="name_color" value="{{ $color }}" @checked(strtolower((string) $user->name_color) === strtolower($color))><i></i></label>@endforeach<label class="kk-color-reset"><input type="radio" name="name_color" value="" @checked(!$user->name_color)>×</label></div></label>@endif<div class="kk-reward-fields"><label>{{ $ui('profile_frame') }}<select class="kk-input" name="profile_frame"><option value="">{{ $ui('none') }}</option>@foreach($profileFrames as $frame)<option value="{{ $frame }}" @selected($user->profile_frame === $frame)>{{ ucfirst($frame) }}</option>@endforeach</select></label><label>{{ $ui('comment_title') }}<select class="kk-input" name="profile_title"><option value="">{{ $ui('automatic') }}</option>@foreach($profileTitles as $key => $title)@if($experience['level'] >= $title['level'])<option value="{{ $key }}" @selected($user->profile_title === $key)>{{ $title['label'] }}</option>@endif @endforeach</select></label><label>{{ $ui('comment_badge') }}<select class="kk-input" name="profile_badge"><option value="">{{ $ui('automatic') }}</option>@foreach($profileBadges as $key => $badge)@if($experience['level'] >= $badge['level'])<option value="{{ $key }}" @selected($user->profile_badge === $key)>{{ $badge['label'] }}</option>@endif @endforeach</select></label>@if($experience['theme_unlocked'])<label>{{ $ui('profile_theme') }}<select class="kk-input" name="profile_theme"><option value="">Nebula</option>@foreach($profileThemes as $key => $theme)<option value="{{ $key }}" @selected($user->profile_theme === $key)>{{ $theme['label'] }}</option>@endforeach</select></label>@endif</div><button class="kk-button" type="submit">{{ $ui('save_rewards') }}</button></form>@endif
            </section>

            <section id="kk-security" class="kk-profile__section"><div class="kk-profile__section-intro"><span class="kk-profile__eyebrow">{{ __('account.profile.account_protection') }}</span><h2>{{ $ui('security_title') }}</h2><p>{{ $ui('security_intro') }}</p></div><div class="kk-profile__security-grid">
                <form action="{{ route('account.security', ['tab' => 'security']) }}" method="POST" class="kk-profile__panel kk-form">
                    @csrf
                    <h3>{{ $ui('change_password') }}</h3>
                    @if(session('success'))
                        <div class="kk-alert kk-alert--success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="kk-alert kk-alert--error">{{ $errors->first() }}</div>
                    @endif
                    <label>{{ $ui('current_password') }}<input class="kk-input" type="password" name="current_password" required autocomplete="current-password"></label>
                    <label>{{ $ui('new_password') }}<input class="kk-input" type="password" name="password" required minlength="8" autocomplete="new-password"></label>
                    <label>{{ $ui('confirm_password') }}<input class="kk-input" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
                    <button class="kk-button" type="submit">{{ $ui('update_password') }}</button>
                </form>
                <section class="kk-profile__panel"><span class="kk-profile__eyebrow">TWO-FACTOR</span><h3>{{ $ui('two_factor') }}</h3><p>{{ $user->two_factor_enabled_at ? __('account.two_factor.protected') : __('account.two_factor.details') }}</p>@if($user->two_factor_enabled_at)<form method="POST" action="{{ route('account.security.2fa.disable') }}">@csrf<input class="kk-input" type="password" name="current_password" placeholder="{{ $ui('current_password') }}" required><button class="kk-button kk-button--quiet" type="submit">{{ $ui('disable_two_factor') }}</button></form>@else<form method="POST" action="{{ route('account.security.2fa.enable') }}">@csrf<img class="kk-qr" src="{{ $twoFactorQrCode }}" alt="2FA QR code"><code class="kk-secret">{{ $user->two_factor_secret }}</code><input class="kk-input" type="password" name="current_password" placeholder="{{ $ui('current_password') }}" required><input class="kk-input" type="text" name="two_factor_code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="{{ __('account.two_factor.code') }}" required><button class="kk-button" type="submit">{{ $ui('enable_two_factor') }}</button></form>@endif</section>
                <section class="kk-profile__panel"><span class="kk-profile__eyebrow">SECURITY QUESTION</span><h3>{{ $ui('security_question') }}</h3><p>{{ __('account.profile.security_question_hint') }}</p><form method="POST" action="{{ route('account.security.question') }}">@csrf<input class="kk-input" type="text" name="security_question" value="{{ $user->security_question }}" placeholder="{{ $ui('security_question') }}" required><input class="kk-input" type="text" name="security_answer" placeholder="{{ $ui('answer') }}" required><input class="kk-input" type="password" name="current_password" placeholder="{{ $ui('current_password') }}" required><button class="kk-button kk-button--quiet" type="submit">{{ $ui('save_question') }}</button></form></section>
            </div><section class="kk-profile__panel kk-devices"><div class="kk-profile__panel-heading"><div><span class="kk-profile__eyebrow">{{ $ui('active_sessions') }}</span><h3>{{ $ui('devices') }}</h3></div></div>@foreach($devices as $device)<div class="kk-device"><div><strong>{{ $device->device_name }}</strong><span>{{ $device->ip_address }} · {{ $device->last_seen_at->diffForHumans() }}</span></div>@if($device->session_id !== request()->session()->getId())<form method="POST" action="{{ route('account.security.device.revoke', $device) }}">@csrf @method('DELETE')<button type="submit">{{ $ui('remove') }}</button></form>@else<strong class="kk-device__current">{{ $ui('current_device') }}</strong>@endif</div>@endforeach</section><section class="kk-danger-zone"><div><span class="kk-profile__eyebrow">{{ $ui('danger_zone') }}</span><h3>{{ $ui('delete_account') }}</h3><p>{{ $ui('delete_warning') }}</p></div><form method="POST" action="{{ route('profile.destroy') }}">@csrf @method('DELETE')<input class="kk-input" type="password" name="password" placeholder="{{ $ui('current_password') }}" required><button class="kk-button kk-button--danger" type="submit" onclick="return confirm(@js($ui('delete_confirm'))) ">{{ $ui('delete_account') }}</button></form></section></section>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = [...document.querySelectorAll('[data-kk-tab]')];
    const sections = [...document.querySelectorAll('.kk-profile__section')];
    const activate = (id, updateUrl = true) => {
        tabs.forEach(tab => tab.classList.toggle('is-active', tab.dataset.kkTab === id));
        sections.forEach(section => section.classList.toggle('is-active', section.id === id));
        if (updateUrl) history.replaceState(null, '', '#' + id);
    };
    const initial = window.location.hash.replace('#', '');
    activate(sections.some(section => section.id === initial) ? initial : 'kk-overview', false);
    tabs.forEach(tab => tab.addEventListener('click', event => { if (tab.dataset.kkTab) { event.preventDefault(); activate(tab.dataset.kkTab); } }));
    const detailsForm = document.getElementById('detailsForm');
    detailsForm?.addEventListener('submit', async function (event) {
        event.preventDefault();
        const response = await fetch('{{ route('account.update') }}', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, body: new FormData(detailsForm) });
        const data = await response.json().catch(() => ({}));
        alert(response.ok && data.status ? (data.message || 'Profile saved.') : (data.message || 'Profile could not be saved.'));
    });
});
</script>
@endsection
