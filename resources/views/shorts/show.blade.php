@extends('layouts.app')

@section('content')
<main class="short-view-page"><div class="container"><a class="short-back" href="{{ route('shorts.index') }}"><i class="fa-solid fa-arrow-left"></i> Tüm shorts</a><div class="short-view"><div class="short-view__player"><video controls autoplay playsinline poster="{{ $short->thumbnail_url ?: '' }}"><source src="{{ $short->video_url }}"></video></div><div class="short-view__info"><span class="shorts-kicker">KWAMI SHORTS</span><h1>{{ $short->title }}</h1>@if($short->description)<p>{{ $short->description }}</p>@endif<span class="short-view__views"><i class="fa-regular fa-eye"></i> {{ number_format($short->views) }} görüntülenme</span></div></div></div></main>
<style>
.short-view-page{padding:44px 0 110px}.short-back{display:inline-flex;gap:9px;align-items:center;color:#c084fc;margin-bottom:24px}.short-view{max-width:980px;margin:auto;display:grid;grid-template-columns:minmax(280px,480px) 1fr;gap:46px;align-items:center}.short-view__player{background:#05060b;border-radius:24px;overflow:hidden;box-shadow:0 0 70px rgba(168,85,247,.18)}.short-view__player video{display:block;width:100%;max-height:80vh;aspect-ratio:9/16;object-fit:contain}.short-view__info h1{font-size:clamp(30px,5vw,54px);color:#fff;margin:14px 0}.short-view__info p{color:#adb1bd;line-height:1.7}.short-view__views{color:#8b91a1;font-size:13px}@media(max-width:700px){.short-view{grid-template-columns:1fr;gap:26px}.short-view__player{max-width:430px;margin:auto;width:100%}}
</style>
@endsection
