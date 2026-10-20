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
                <span class="profile-kicker">{{ __('messages.words.register') }}</span>
                <h1>Build your<br>kingdom profile.</h1>
                <p>Create an account to keep your watch history, comments and favorite episodes together.</p>
                <div class="kk-auth-points">
                    <span><i class="fa-solid fa-bookmark" aria-hidden="true"></i> Save your progress</span>
                    <span><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> Make the experience yours</span>
                </div>
            </section>
            <section class="kk-auth-card">
                <div class="kk-auth-card__header">
                    <span class="profile-kicker">{{ __('messages.words.register') }}</span>
                    <h2>{{ __('messages.words.register') }}</h2>
                    <p>Set up your free Kwami Kingdom account in a few seconds.</p>
                </div>
                <form onsubmit="register(); return false;" class="kk-auth-form">
                    @csrf
                    <label for="usernamefield">{{ __('messages.login.username') }}</label>
                    <div class="kk-auth-field">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                        <input type="text" name="username" id="usernamefield" placeholder="{{ __('messages.login.username') }}" autocomplete="username" required>
                    </div>
                    <label for="emailfield">{{ __('messages.words.email') }}</label>
                    <div class="kk-auth-field">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <input type="email" name="email" id="emailfield" placeholder="{{ __('messages.words.email') }}" autocomplete="email" required>
                    </div>
                    <label for="passfield">{{ __('messages.login.password') }}</label>
                    <div class="kk-auth-field">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        <input type="password" name="password" id="passfield" placeholder="{{ __('messages.login.password') }}" autocomplete="new-password" minlength="8" required>
                        <button type="button" class="kk-auth-password-toggle" aria-label="Show password"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <label class="kk-auth-check"><input id="rememberme" name="remember" type="checkbox" checked><span>{{ __('messages.login.rememberme') }}</span></label>
                    <label class="kk-auth-check kk-auth-check--policy"><input id="policy" name="policy" type="checkbox" required><span>{!! __('messages.words.sozlesme') !!}</span></label>
                    <button class="kk-auth-submit" type="submit" id="regbtn"><span>{{ __('messages.words.register') }}</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>
                <div class="kk-auth-divider"><span>{{ __('messages.words.or') }}</span></div>
                <a href="{{ route('discord.register') }}" class="kk-auth-discord"><i class="fa-brands fa-discord" aria-hidden="true"></i> {{ __('messages.words.register') }} Discord</a>
                <div class="kk-auth-register">{!! __('messages.words.have') !!}</div>
                <a href="{{ route('login') }}" class="kk-auth-home"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('messages.login.signin') }}</a>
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
            this.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
            this.querySelector('i').className = visible ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
        });
    </script>
@endsection
