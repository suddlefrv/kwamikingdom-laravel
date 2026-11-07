@extends('layouts.app')

@section('content')
    @php($user = Auth::user())
    <main class="kk-page kk-dashboard-page">
        <div class="container kk-wrap">
            <section class="kk-profile-masthead kk-dashboard-masthead">
                <div class="kk-profile-masthead__identity">
                    <img src="{{ getAvatar($user->email) }}" alt="{{ $user->username }}">
                    <div>
                        <span class="kk-kicker"><i class="fa-solid fa-sparkles"></i> Kwami Kingdom</span>
                        <h1>Hoş geldin, {{ $user->username }}</h1>
                        <p>Profilini, topluluk ilerlemeni ve hesabını tek yerden yönet.</p>
                    </div>
                </div>
                <a class="kk-btn kk-btn--primary" href="{{ route('profile.edit') }}"><i class="fa-regular fa-user"></i> Profili düzenle</a>
            </section>
            <section class="kk-dashboard-grid">
                <article class="kk-panel kk-dashboard-card kk-dashboard-card--feature">
                    <span class="kk-kicker">YOUR SPACE</span>
                    <h2>Kwami Kingdom yolculuğuna devam et.</h2>
                    <p>İzlediğin bölümleri takip et, yorumlarınla topluluğa katıl ve profilini kişiselleştir.</p>
                    <div class="kk-actions"><a class="kk-btn kk-btn--primary" href="{{ url('/') }}"><i class="fa-solid fa-play"></i> Bölümlere git</a><a class="kk-btn kk-btn--ghost" href="{{ route('profile.edit') }}#rewards"><i class="fa-solid fa-award"></i> Ödüller</a></div>
                </article>
                <article class="kk-panel kk-dashboard-card">
                    <span class="kk-dashboard-card__icon"><i class="fa-solid fa-shield-halved"></i></span>
                    <span class="kk-kicker">ACCOUNT</span>
                    <h2>Hesabın güvende</h2>
                    <p>E-posta, şifre ve güvenlik ayarlarını güncel tut.</p>
                    <a class="kk-text-link" href="{{ route('profile.edit') }}#security">Güvenlik ayarlarını aç <i class="fa-solid fa-arrow-right"></i></a>
                </article>
            </section>
            <section class="kk-panel kk-dashboard-links">
                <div class="kk-section-heading"><div><span class="kk-kicker">QUICK ACCESS</span><h2>Hızlı erişim</h2></div></div>
                <div class="kk-dashboard-links__grid">
                    <a href="{{ url('/community/leaderboard') }}"><i class="fa-solid fa-ranking-star"></i><span>Liderlik tablosu</span><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    <a href="{{ url('/community/achievements') }}"><i class="fa-solid fa-medal"></i><span>Başarımlar</span><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    <a href="{{ url('/shorts') }}"><i class="fa-solid fa-bolt"></i><span>Kwami Shorts</span><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    <a href="{{ url('/live') }}"><i class="fa-solid fa-tower-broadcast"></i><span>Canlı yayın</span><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                </div>
            </section>
        </div>
    </main>
@endsection
