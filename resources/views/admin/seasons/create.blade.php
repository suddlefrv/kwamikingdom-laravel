@extends('admin.layouts.main-layout')

@section('title', 'Sezon Ekle')

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="main__title">
                        <h2>Sezon Ekle</h2>
                        <span class="main__title-stat">Yeni bir sezon veya özel içerik oluştur</span>
                    </div>
                </div>

                <div class="col-12 col-xl-9">
                    <form action="{{ route('admin.seasons.store') }}" method="POST" class="form admin-form-card">
                        @csrf
                        @if($errors->any())
                            <div class="admin-alert admin-alert--error">
                                <strong>Formu kontrol et:</strong>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="admin-form-card__heading">
                            <span class="quick-panel__eyebrow">İçerik bilgileri</span>
                            <h3>Sezon detayları</h3>
                            <p>Panelde ve izleyici tarafında görünecek bilgileri tanımla.</p>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-8">
                                <div class="form__group">
                                    <label for="heading">Başlık</label>
                                    <input type="text" name="heading" id="heading" class="form__input" value="{{ old('heading') }}" placeholder="Örn: Sezon 7" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form__group">
                                    <label for="seasonorj">Orijinal kod</label>
                                    <input type="text" name="seasonorj" id="seasonorj" class="form__input" value="{{ old('seasonorj') }}" placeholder="Örn: 7" required>
                                    <small class="admin-form-hint">URL ve bölüm eşleştirmelerinde kullanılır.</small>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form__group">
                                    <label for="description">Açıklama</label>
                                    <textarea name="description" id="description" class="form__textarea" rows="5" placeholder="Sezon hakkında kısa bilgi">{{ old('description') }}</textarea>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form__group">
                                    <label for="thumb">Kapak anahtarı</label>
                                    <input type="text" name="thumb" id="thumb" class="form__input" value="{{ old('thumb') }}" placeholder="Örn: season-7">
                                    <small class="admin-form-hint">`public/seasons` içindeki görsel adı, uzantısız.</small>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="form__group">
                                    <label for="isspecial">İçerik türü</label>
                                    <select name="isspecial" id="isspecial" class="form__select" required>
                                        <option value="false" @selected(old('isspecial', 'false') === 'false')>Normal sezon</option>
                                        <option value="true" @selected(old('isspecial') === 'true')>Özel içerik</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="form__group">
                                    <label for="maintenance">Yayın durumu</label>
                                    <select name="maintenance" id="maintenance" class="form__select" required>
                                        <option value="0" @selected(old('maintenance', '0') === '0')>Yayında</option>
                                        <option value="1" @selected(old('maintenance') === '1')>Bakımda</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-card__footer">
                            <a href="{{ route('admin.seasons.index') }}" class="admin-secondary-btn">Vazgeç</a>
                            <button type="submit" class="form__btn">Sezonu Kaydet</button>
                        </div>
                    </form>
                </div>
                <div class="col-12 col-xl-3">
                    <div class="season-cover-preview">
                        <span class="quick-panel__eyebrow">Kapak önizlemesi</span>
                        <div class="season-cover-preview__frame">
                            <img id="season-cover-preview" src="" alt="Sezon kapağı önizlemesi" hidden>
                            <span id="season-cover-placeholder">Kapak anahtarını girince görsel burada görünecek.</span>
                        </div>
                        <small>/seasons/{anahtar}.png</small>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
