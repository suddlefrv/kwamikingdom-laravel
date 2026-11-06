@extends('layouts.app')

@section('content')
<div class="catalog catalog--page">
    <div class="container">
        <section class="community-page-card">
            <span class="profile-kicker">COMMUNITY</span>
            <h1>Liderlik Tablosu</h1>
            <p>Kwami Kingdom topluluğunun en aktif üyeleri.</p>
            <div class="community-leaderboard">
                @forelse($leaders as $index => $leader)
                    <article class="community-leaderboard__row">
                        <strong class="community-leaderboard__rank">#{{ $index + 1 }}</strong>
                        <img src="{{ getAvatar($leader->email) }}" alt="{{ $leader->username }}">
                        <div>
                            <strong style="{{ $leader->name_color ? 'color:' . e($leader->name_color) : '' }}">{{ $leader->username }}</strong>
                            <small>Seviye {{ $experience->levelFor((int) $leader->experience_points) }}</small>
                        </div>
                        <span>{{ number_format($leader->experience_points) }} XP</span>
                    </article>
                @empty
                    <p>Henüz liderlik tablosu oluşmadı.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
