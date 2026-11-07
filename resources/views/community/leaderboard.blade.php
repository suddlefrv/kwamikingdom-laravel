@extends('layouts.app')

@section('content')
    <main class="kk-page kk-community-page">
        <div class="container kk-wrap">
            <section class="kk-info-hero kk-community-hero">
                <span class="kk-kicker"><i class="fa-solid fa-ranking-star"></i> COMMUNITY</span>
                <h1>Liderlik tablosu</h1>
                <p>Kwami Kingdom topluluğunun en aktif üyelerini keşfet.</p>
            </section>
            <section class="kk-panel kk-community-list">
                @forelse($leaders as $index => $leader)
                    <article class="kk-community-row {{ $index === 0 ? 'is-first' : '' }}">
                        <strong class="kk-community-row__rank">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</strong>
                        <img src="{{ getAvatar($leader->email) }}" alt="{{ $leader->username }}">
                        <div class="kk-community-row__identity"><strong style="{{ $leader->name_color ? 'color:' . e($leader->name_color) : '' }}">{{ $leader->username }}</strong><span>Seviye {{ $experience->levelFor((int) $leader->experience_points) }}</span></div>
                        <b>{{ number_format($leader->experience_points) }} <small>XP</small></b>
                    </article>
                @empty
                    <div class="kk-empty-state"><i class="fa-solid fa-ranking-star"></i><h2>Henüz veri yok</h2><p>Liderlik tablosu yakında burada görünecek.</p></div>
                @endforelse
            </section>
        </div>
    </main>
@endsection
