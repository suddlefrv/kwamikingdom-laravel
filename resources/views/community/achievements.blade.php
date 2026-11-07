@extends('layouts.app')

@section('content')
    <main class="kk-page kk-community-page">
        <div class="container kk-wrap">
            <section class="kk-info-hero kk-community-hero">
                <span class="kk-kicker"><i class="fa-solid fa-medal"></i> COMMUNITY</span>
                <h1>Başarımlar</h1>
                <p>Toplulukta yaptığın ilerlemeleri ve açtığın ödülleri keşfet.</p>
            </section>
            <section class="kk-achievement-grid">
                @foreach($achievements as $achievement)
                    @php($isUnlocked = $unlocked->has($achievement->id))
                    <article class="kk-panel kk-achievement-card {{ $isUnlocked ? 'is-unlocked' : '' }}">
                        <div class="kk-achievement-card__icon"><i class="fa-solid {{ $achievement->icon }}"></i></div>
                        <div><span class="kk-kicker">{{ $isUnlocked ? 'UNLOCKED' : 'ACHIEVEMENT' }}</span><h2>{{ $achievement->title }}</h2><p>{{ $achievement->description }}</p></div>
                        <strong>{{ $isUnlocked ? 'Açık' : $achievement->points . ' XP' }}</strong>
                    </article>
                @endforeach
            </section>
        </div>
    </main>
@endsection
