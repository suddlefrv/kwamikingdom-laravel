@extends('layouts.headscript')

@section('content')
    <div class="sign section--full-bg" data-bg="{{ asset('img/bg.png') }}">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sign__content">
                        <!-- authorization form -->
                        <form  method="POST" action="{{ route('password.email') }}" class="sign__form">
                            @csrf
                            <a href="/" class="sign__logo">
                                <img src="{{ asset('img/logoi.png') }}" alt="">

                            </a>
                            <h1 class="mt-3 mb-3" style="color:#fff;">{{ __('messages.pagetitle.forget') }}</h1>
                            <small class="mb-3" style="color:#fff;">                        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                            </small>

                            <div class="sign__group">
                                <input type="email" name="email" id="usernamefield" class="sign__input" placeholder="{{ __('Email') }}" required autofocus autocomplete="username" >
                                <x-input-error :messages="$errors->get('email')" class="mt-2 ozelmsj" />
                            </div>

                            <button class="sign__btn" type="submit" id="loginbtn">{{ __('messages.login.forget') }}</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
