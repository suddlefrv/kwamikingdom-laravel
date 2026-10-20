@extends('layouts.app')

@section('content')
<main class="shorts-page">
    <div class="container">
        <section class="shorts-hero">
            <span class="shorts-kicker"><i class="fa-solid fa-bolt"></i> Kwami Shorts</span>
            <h1>Kısa, hızlı, eğlenceli.</h1>
            <p>Kwami Kingdom dünyasından en iyi anları dikey videolarla keşfet.</p>
        </section>
        <div class="shorts-grid">
            @forelse($shorts as $short)
                <a class="short-card" href="{{ route('shorts.show', $short) }}">
                    <div class="short-card__media">
                        @if($short->thumbnail_url)<img src="{{ $short->thumbnail_url }}" alt="{{ $short->title }}" loading="lazy">@else<video src="{{ $short->video_url }}" muted preload="metadata" playsinline></video>@endif
                        <span class="short-card__play"><i class="fa-solid fa-play"></i></span><span class="short-card__badge">SHORT</span>
                    </div>
                    <div class="short-card__body"><h2>{{ $short->title }}</h2>@if($short->description)<p>{{ \Illuminate\Support\Str::limit($short->description, 100) }}</p>@endif<span><i class="fa-regular fa-eye"></i> {{ number_format($short->views) }} görüntülenme</span></div>
                </a>
            @empty
                <div class="shorts-empty"><i class="fa-solid fa-film"></i><h2>Henüz shorts eklenmedi</h2><p>Yeni kısa videolar yakında burada olacak.</p></div>
            @endforelse
        </div>
        @if($shorts->hasPages())<div class="shorts-pagination">{{ $shorts->links() }}</div>@endif
    </div>
</main>
<style>
.shorts-page{padding:72px 0 110px}.shorts-hero{max-width:720px;margin:0 auto 42px;text-align:center}.shorts-kicker{color:#c084fc;text-transform:uppercase;letter-spacing:.16em;font-size:12px;font-weight:800}.shorts-hero h1{font-size:clamp(34px,6vw,64px);margin:16px 0 10px;color:#fff}.shorts-hero p{color:#9ca3af;font-size:17px}.shorts-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}.short-card{background:linear-gradient(150deg,#171628,#0d101b);border:1px solid rgba(192,132,252,.16);border-radius:20px;overflow:hidden;color:#fff;transition:transform .25s,border-color .25s}.short-card:hover{transform:translateY(-7px);border-color:#c084fc;text-decoration:none}.short-card__media{height:390px;position:relative;background:#090c14;overflow:hidden}.short-card__media img,.short-card__media video{width:100%;height:100%;object-fit:cover}.short-card__media:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(0,0,0,.72))}.short-card__play{position:absolute;z-index:2;left:50%;top:50%;transform:translate(-50%,-50%);width:48px;height:48px;border-radius:50%;display:grid;place-items:center;background:#a855f7;color:#fff;box-shadow:0 0 30px #a855f7aa}.short-card__badge{position:absolute;z-index:2;top:14px;left:14px;background:#a855f7;color:#fff;border-radius:6px;padding:5px 8px;font-size:10px;font-weight:800;letter-spacing:.12em}.short-card__body{padding:16px}.short-card__body h2{font-size:16px;margin:0 0 8px}.short-card__body p{font-size:13px;color:#9ca3af;margin:0 0 12px}.short-card__body span{font-size:12px;color:#8b91a1}.shorts-empty{grid-column:1/-1;text-align:center;padding:90px 20px;color:#9ca3af}.shorts-empty i{font-size:42px;color:#a855f7}.shorts-empty h2{color:#fff}.shorts-pagination{margin-top:34px}.shorts-pagination nav{display:flex;justify-content:center}@media(max-width:992px){.shorts-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:640px){.shorts-page{padding-top:42px}.shorts-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.short-card__media{height:270px}.short-card__body{padding:12px}.short-card__body h2{font-size:14px}.short-card__body p{display:none}}
</style>
@endsection
