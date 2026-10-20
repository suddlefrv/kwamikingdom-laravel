@extends('admin.layouts.main-layout')

@section('title', 'Bölüm Ekle')

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="main__title">
                        <h2>Bölüm Ekle</h2>
                        <span class="main__title-stat">Yeni bir içerik kaydı oluştur</span>
                    </div>
                </div>
                <div class="col-12 col-xl-9">
                    @include('admin.episodes._form', ['episode' => null])
                </div>
                <div class="col-12 col-xl-3">
                    <aside class="episode-help-card">
                        <span class="quick-panel__eyebrow">Kontrol listesi</span>
                        <h3>Yayınlamadan önce</h3>
                        <div class="episode-thumbnail-preview">
                            <span>Thumbnail önizlemesi</span>
                            <div class="episode-thumbnail-preview__frame">
                                <img id="episode-thumbnail-preview" src="" alt="Bölüm thumbnail önizlemesi" hidden>
                                <small id="episode-thumbnail-placeholder">Thumbnail anahtarını girince görsel burada görünür.</small>
                            </div>
                        </div>
                        <ul>
                            <li><i></i>Doğru sezonu seç</li>
                            <li><i></i>Video kaynak anahtarını kontrol et</li>
                            <li><i></i>Bölüm numarasını doğrula</li>
                            <li><i></i>Özel içerik türünü işaretle</li>
                        </ul>
                    </aside>
                </div>
            </div>
        </div>
    </main>
@endsection
