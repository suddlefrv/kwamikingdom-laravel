@extends('layouts.headscript')

@section('content')
    <main class="kk-page kk-error-page">
        <div class="container kk-wrap">
            <section class="kk-panel kk-error-card">
                <span class="kk-kicker"><i class="fa-solid fa-compass"></i> SIGNAL LOST</span>
                <strong class="kk-error-card__code">404</strong>
                <h1>Bu sayfa galakside yok.</h1>
                <p>{{ getWord('message', '404') }}</p>
                <a class="kk-btn kk-btn--primary" href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> {{ getWord('goback', '404') }}</a>
            </section>
        </div>
    </main>
@endsection
