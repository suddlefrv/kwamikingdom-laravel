@extends('admin.layouts.main-layout')

@php($editing = (bool) $item)
@php($scheduleId = $item?->id)
@php($isActive = old('is_active', $item?->is_active ?? true))
@php($isFeatured = old('is_featured', $item?->is_featured ?? false))

@section('title', $editing ? 'Yayın Planını Düzenle' : 'Yeni Yayın Planı')

@section('content')
<main class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="main__title">
                    <h2>{{ $editing ? 'Yayın planını düzenle' : 'Yeni yayın planı' }}</h2>
                    <span class="main__title-stat">Schedule widget ve release calendar için detaylı içerik</span>
                </div>
            </div>
            <div class="col-12 col-xl-8">
                <form method="POST" action="{{ $scheduleId ? route('admin.schedule.update', ['schedule' => $scheduleId]) : route('admin.schedule.store') }}" class="form admin-form-card schedule-form">
                    @csrf
                    @if($editing) @method('PUT') @endif
                    @if($errors->any())
                        <div class="admin-alert admin-alert--error">
                            <strong>Formu kontrol et:</strong>
                            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <div class="admin-form-card__heading">
                        <span class="quick-panel__eyebrow">Yayın içeriği</span>
                        <h3>{{ $editing ? 'Plan detayları' : 'Takvime içerik ekle' }}</h3>
                        <p>Bu alanlar ana sayfadaki geri sayım, günlük takvim ve yayın listesini besler.</p>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form__group">
                                <label for="title">Başlık</label>
                                <input class="form__input" id="title" name="title" value="{{ old('title', $item?->title) }}" placeholder="Örn: Yeni bölüm yayınlanıyor" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form__group">
                                <label for="release_at">Yayın tarihi ve saati</label>
                                <input class="form__input" type="datetime-local" id="release_at" name="release_at" value="{{ old('release_at', $item?->release_at?->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form__group">
                                <label for="type">İçerik türü</label>
                                <select class="form__select" id="type" name="type" required>
                                    @foreach(['episode' => 'Bölüm', 'special' => 'Özel içerik', 'live' => 'Canlı yayın', 'announcement' => 'Duyuru'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('type', $item?->type ?: 'episode') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form__group">
                                <label for="description">Açıklama</label>
                                <textarea class="form__textarea" id="description" name="description" rows="5" maxlength="1000" placeholder="Takvim kartında gösterilecek kısa açıklama">{{ old('description', $item?->description) }}</textarea>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form__group">
                                <label for="link_url">Yönlendirme URL'si</label>
                                <input class="form__input" type="url" id="link_url" name="link_url" value="{{ old('link_url', $item?->link_url) }}" placeholder="https://...">
                                <small class="admin-form-hint">Boş bırakılırsa kart tıklanamaz.</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form__group">
                                <label for="image_url">Görsel URL'si</label>
                                <input class="form__input" type="url" id="image_url" name="image_url" value="{{ old('image_url', $item?->image_url) }}" placeholder="https://...">
                                <small class="admin-form-hint">Kart görseli için doğrudan görsel adresi.</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form__group">
                                <label for="sort_order">Sıralama önceliği</label>
                                <input class="form__input" type="number" id="sort_order" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="schedule-checks">
                                <label for="is_active">
                                    <input type="hidden" name="is_active" value="0">
                                    <input id="is_active" type="checkbox" name="is_active" value="1" @checked($isActive === true || $isActive === 1 || $isActive === '1')>
                                    <span>Takvimde göster</span>
                                </label>
                                <label for="is_featured">
                                    <input type="hidden" name="is_featured" value="0">
                                    <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked($isFeatured === true || $isFeatured === 1 || $isFeatured === '1')>
                                    <span>Geri sayımda öne çıkar</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="admin-form-card__footer">
                        <a href="{{ route('admin.schedule.index') }}" class="admin-secondary-btn">Vazgeç</a>
                        <button class="form__btn" type="submit">{{ $editing ? 'Değişiklikleri kaydet' : 'Yayın planını kaydet' }}</button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-xl-4">
                <aside class="schedule-help-card">
                    <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                    <span class="quick-panel__eyebrow">İpucu</span>
                    <h3>Takvimi kontrol altında tut</h3>
                    <p>Aktif kayıtlar tarih aralığına göre ana sayfada görünür. Öne çıkan kayıt, yaklaşan yayın ve geri sayım alanında kullanılabilir.</p>
                </aside>
            </div>
        </div>
    </div>
</main>
@endsection
