@extends('layouts.app')

@section('content')
<div class="catalog catalog--page">
    <div class="container">
        <section class="community-page-card">
            <span class="profile-kicker">ACHIEVEMENTS</span>
            <h1>Başarımlar</h1>
            <p>Toplulukta yaptığın ilerlemeleri keşfet.</p>
            <div class="community-achievements">
                @foreach($achievements as $achievement)
                    @php
                        $isUnlocked = $unlocked->has($achievement->id);
                    @endphp
                    <article class="community-achievement {{ $isUnlocked ? 'is-unlocked' : '' }}">
                        <i class="fa-solid {{ $achievement->icon }}"></i>
                        <div>
                            <strong>{{ $achievement->title }}</strong>
                            <p>{{ $achievement->description }}</p>
                        </div>
                        <span>{{ $isUnlocked ? 'Açık' : $achievement->points . ' XP' }}</span>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
