@extends('admin.layouts.main-layout')

@php($editing = (bool) $short)
@section('title', $editing ? 'Shorts düzenle' : 'Yeni short')
@section('content')
<main class="main"><div class="container-fluid"><div class="row"><div class="col-12"><div class="main__title"><h2>{{ $editing ? 'Shorts içeriğini düzenle' : 'Yeni shorts içeriği' }}</h2></div></div><div class="col-12 col-xl-8">
<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.shorts.update', $short) : route('admin.shorts.store') }}" class="form admin-form-card">@csrf @if($editing) @method('PUT') @endif
@if($errors->any())<div class="admin-alert admin-alert--error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="admin-form-card__heading"><span class="quick-panel__eyebrow">Shorts içeriği</span><h3>{{ $editing ? 'İçeriği güncelle' : 'Kısa video ekle' }}</h3><p>Dikey videolar için MP4, WebM veya OGG dosyası yükleyebilir ya da URL kullanabilirsin.</p></div>
<div class="form__group"><label for="title">Başlık</label><input class="form__input" id="title" name="title" value="{{ old('title', $short?->title) }}" required></div>
<div class="form__group"><label for="description">Açıklama</label><textarea class="form__textarea" id="description" name="description" rows="4">{{ old('description', $short?->description) }}</textarea></div>
<div class="row"><div class="col-12 col-md-6"><div class="form__group"><label for="video_url">Video URL'si</label><input class="form__input" type="url" id="video_url" name="video_url" value="{{ old('video_url', $short?->video_url) }}" placeholder="https://.../video.mp4"><small class="admin-form-hint">Dosya yüklemezsen zorunludur.</small></div></div><div class="col-12 col-md-6"><div class="form__group"><label for="video_file">Video dosyası</label><input class="form__input" type="file" id="video_file" name="video_file" accept="video/mp4,video/webm,video/ogg"><small class="admin-form-hint">Maksimum 100 MB.</small></div></div></div>
<div class="row"><div class="col-12 col-md-6"><div class="form__group"><label for="thumbnail_url">Kapak URL'si</label><input class="form__input" type="url" id="thumbnail_url" name="thumbnail_url" value="{{ old('thumbnail_url', $short?->thumbnail_url) }}"></div></div><div class="col-12 col-md-6"><div class="form__group"><label for="thumbnail_file">Kapak dosyası</label><input class="form__input" type="file" id="thumbnail_file" name="thumbnail_file" accept="image/jpeg,image/png,image/webp"></div></div></div>
<div class="row"><div class="col-12 col-md-6"><div class="form__group"><label for="sort_order">Sıralama</label><input class="form__input" type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $short?->sort_order ?? 0) }}" required></div></div><div class="col-12 col-md-6"><div class="schedule-checks"><label><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $short?->is_active ?? true))> Yayında göster</label></div></div></div>
<div class="admin-form-card__footer"><a href="{{ route('admin.shorts.index') }}" class="admin-secondary-btn">Vazgeç</a><button class="form__btn" type="submit">{{ $editing ? 'Değişiklikleri kaydet' : 'Shorts kaydet' }}</button></div>
</form></div></div></div></main>
@endsection
