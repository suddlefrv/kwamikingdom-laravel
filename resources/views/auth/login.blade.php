@extends('layouts.headscript')

@section('content')
    <main class="kk-auth-page">
        <div class="kk-auth-orb kk-auth-orb--one"></div>
        <div class="kk-auth-orb kk-auth-orb--two"></div>
        <div class="kk-auth-shell">
            <section class="kk-auth-intro">
                <a href="/" class="kk-auth-brand">
                    <img src="{{ asset('img/kwamim.png') }}" alt="Kwami Kingdom">
                    <span>KWAMI<br><strong>KINGDOM</strong></span>
                </a>
                <span class="profile-kicker">{{ __('account.login.welcome') }}</span>
                <h1>{!! __('account.login.hero_title') !!}</h1>
                <p>{{ __('account.login.hero_text') }}</p>
                <div class="kk-auth-points">
                    <span><i class="fa-solid fa-play" aria-hidden="true"></i> {{ __('account.login.continue_watching') }}</span>
                    <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ __('account.login.secure_access') }}</span>
                </div>
            </section>
            <section class="kk-auth-card">
                <div class="kk-auth-card__header">
                    <span class="profile-kicker">{{ __('account.login.access') }}</span>
                    <h2>{{ __('account.login.sign_in') }}</h2>
                    <p>{{ __('account.login.details') }}</p>
                </div>
                <form onsubmit="login(); return false;" class="kk-auth-form">
                    @csrf
                    <label for="usernamefield">{{ __('account.login.username') }}</label>
                    <div class="kk-auth-field">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                        <input type="text" name="username" id="usernamefield" placeholder="{{ __('account.login.username_placeholder') }}" autocomplete="username" required>
                    </div>
                    <label for="passfield">{{ __('account.login.password') }}</label>
                    <div class="kk-auth-field">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        <input type="password" name="password" id="passfield" placeholder="{{ __('account.login.password_placeholder') }}" autocomplete="current-password" required>
                        <button type="button" class="kk-auth-password-toggle" aria-label="{{ __('account.login.show_password') }}"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <div class="kk-auth-options">
                        <label class="kk-auth-check"><input id="rememberme" name="remember" type="checkbox" checked><span>{{ __('account.login.remember') }}</span></label>
                        <a href="{{ route('password.request') }}">{{ __('account.login.forgot') }}</a>
                    </div>
                    <button class="kk-auth-submit" type="submit" id="loginbtn"><span>{{ __('account.login.secure_submit') }}</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>
                <a href="{{ route('discord.redirect') }}" class="kk-auth-discord"><i class="fa-brands fa-discord" aria-hidden="true"></i> {{ __('account.login.discord') }}</a>
                <div class="kk-auth-register">{!! getWord("register", "login") !!}</div>
                <a href="/" class="kk-auth-home"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('account.login.back_home') }}</a>
            </section>
        </div>
    </main>
    @include('auth.partials.toast')
    <script src="{{ asset('js/login.js') }}"></script>
    <script>
        document.querySelector('.kk-auth-password-toggle')?.addEventListener('click', function () {
            const input = document.getElementById('passfield');
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            this.setAttribute('aria-label', visible ? @json(__('account.login.show_password')) : @json(__('account.login.hide_password')));
            this.querySelector('i').className = visible ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
        });
    </script>
@endsection
