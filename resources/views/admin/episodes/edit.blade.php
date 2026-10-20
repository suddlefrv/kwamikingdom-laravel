@extends('admin.layouts.main-layout')

@section('title', 'Bölüm Düzenle')

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="main__title">
                        <h2>Bölüm Düzenle</h2>
                        <span class="main__title-stat">#{{ $episode->id }} · {{ $episode->heading }}</span>
                    </div>
                </div>
                <div class="col-12 col-xl-9">
                    @if(session('success'))
                        <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
                    @endif
                    @include('admin.episodes._form', ['episode' => $episode])
                </div>
                <div class="col-12 col-xl-3">
                    <aside class="episode-help-card episode-help-card--edit">
                        <span class="quick-panel__eyebrow">Düzenleme özeti</span>
                        <h3>Kaydı güncel tut</h3>
                        <p>Bu bölümün sezon, kaynak ve yayın bilgilerini buradan güncelleyebilirsin.</p>
                        <div class="episode-thumbnail-preview">
                            <span>Thumbnail önizlemesi</span>
                            <div class="episode-thumbnail-preview__frame">
                                <img id="episode-thumbnail-preview" src="" alt="Bölüm thumbnail önizlemesi" hidden>
                                <small id="episode-thumbnail-placeholder">Thumbnail anahtarını girince görsel burada görünür.</small>
                            </div>
                        </div>
                        <div class="episode-help-card__meta">
                            <span>Mevcut kaynak</span>
                            <strong>{{ $episode->videosource ?: 'Tanımlanmamış' }}</strong>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </main>
@endsection
