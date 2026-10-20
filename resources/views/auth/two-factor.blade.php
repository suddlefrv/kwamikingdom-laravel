@extends('layouts.headscript')

@section('content')
    <main class="kk-auth-page">
        <div class="kk-auth-orb kk-auth-orb--one"></div>
        <div class="kk-auth-orb kk-auth-orb--two"></div>
        <div class="kk-auth-shell kk-auth-shell--compact">
            <section class="kk-auth-intro">
                <a href="/" class="kk-auth-brand">
                    <img src="{{ asset('img/kwamim.png') }}" alt="Kwami Kingdom">
                    <span>KWAMI<br><strong>KINGDOM</strong></span>
                </a>
                <span class="profile-kicker">{{ __('account.two_factor.protection') }}</span>
                <h1>{!! __('account.two_factor.title') !!}</h1>
                <p>{{ __('account.two_factor.intro') }}</p>
                <div class="kk-auth-points">
                    <span><i class="fa-solid fa-clock" aria-hidden="true"></i> {{ __('account.two_factor.refresh') }}</span>
                    <span><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ __('account.two_factor.protected') }}</span>
                </div>
            </section>
            <section class="kk-auth-card kk-auth-card--verify">
                <div class="kk-auth-verify-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
                <div class="kk-auth-card__header">
                    <span class="profile-kicker">{{ __('account.two_factor.verification') }}</span>
                    <h2>{{ __('account.two_factor.verify_identity') }}</h2>
                    <p>{{ __('account.two_factor.details') }}</p>
                </div>
                <form method="POST" action="{{ route('login.2fa') }}" class="kk-auth-form">
                    @csrf
                    <label for="two_factor_code">{{ __('account.two_factor.code') }}</label>
                    <div class="kk-auth-field kk-auth-field--code">
                        <i class="fa-solid fa-key" aria-hidden="true"></i>
                        <input type="text" name="code" id="two_factor_code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="000000" autocomplete="one-time-code" autofocus required>
                    </div>
                    <button class="kk-auth-submit" type="submit"><span>{{ __('account.two_factor.submit') }}</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                    @if($errors->any())
                        <div class="kk-auth-error">{{ $errors->first() }}</div>
                    @endif
                </form>
                <a href="{{ route('login') }}" class="kk-auth-home"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('account.two_factor.back_signin') }}</a>
            </section>
        </div>
    </main>
@endsection
