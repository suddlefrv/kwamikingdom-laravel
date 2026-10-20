@extends('admin.layouts.main-layout')

@section('title', 'Bölümler')

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row admin-page-heading">
                <div class="col-8">
                    <div class="main__title">
                        <h2>Bölüm Sistemi</h2>
                        <span class="main__title-stat">{{ $episodes->count() }} bölüm yönetiliyor</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="admin-page-heading__action">
                        <a href="{{ route('admin.episodes.create') }}" class="main__title-link">Bölüm Ekle</a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
            @endif

            <div class="season-overview episode-overview">
                <div class="season-overview__item">
                    <span>Toplam bölüm</span>
                    <strong>{{ $episodes->count() }}</strong>
                </div>
                <div class="season-overview__item">
                    <span>Normal bölüm</span>
                    <strong>{{ $episodes->where('isspecial', 'false')->count() }}</strong>
                </div>
                <div class="season-overview__item">
                    <span>Özel bölüm</span>
                    <strong>{{ $episodes->where('isspecial', 'true')->count() }}</strong>
                </div>
            </div>

            <div class="admin-table-card">
                <table class="main__table" id="episodetable">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bölüm</th>
                        <th>Sezon</th>
                        <th>Yayın tarihi</th>
                        <th>Tür</th>
                        <th>Aksiyon</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($episodes as $episode)
                        @php
                            $season = $episode->season;
                            $watchUrl = ($season && $episode->isspecial === 'true')
                                ? url('/watch/special/' . $season->id . '/' . $episode->id)
                                : ($season ? url('/watch/' . $season->id . '/' . $episode->id . '/' . $episode->episode) : null);
                        @endphp
                        <tr>
                            <td><div class="main__table-text main__table-text--grey">#{{ $episode->id }}</div></td>
                            <td>
                                <div class="main__table-text episode-name">
                                    <span class="episode-name__number">{{ $episode->episode }}</span>
                                    <span>
                                        <strong>{{ $episode->heading }}</strong>
                                        <small>{{ $episode->videosource }}</small>
                                    </span>
                                </div>
                            </td>
                            <td><div class="main__table-text">{{ $season->heading ?? 'Sezon bulunamadı' }}</div></td>
                            <td><div class="main__table-text main__table-text--grey">{{ $episode->releasedate ?: 'Tarih yok' }}</div></td>
                            <td>
                                <div class="main__table-text">
                                    <span class="season-badge {{ $episode->isspecial === 'true' ? 'season-badge--special' : 'season-badge--season' }}">
                                        {{ $episode->isspecial === 'true' ? 'Özel' : 'Normal' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="main__table-btns">
                                    @if($watchUrl)
                                        <a href="{{ $watchUrl }}" target="_blank" class="main__table-btn main__table-btn--view" title="Bölümü görüntüle" aria-label="{{ $episode->heading }} bölümünü görüntüle">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21.92,11.6C19.9,6.91,16.1,4,12,4S4.1,6.91,2.08,11.6a1,1,0,0,0,0,.8C4.1,17.09,7.9,20,12,20s6.17-2.29,7.9-6C18.17,8.29,15.17,6,12,6s-6.17,2.29-7.9,6C5.83,15.71,8.83,18,12,18a4,4,0,1,0-4-4,4,4,0,0,0,4,4Z"/></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.episodes.edit', $episode->id) }}" class="main__table-btn main__table-btn--edit" title="Bölümü düzenle" aria-label="{{ $episode->heading }} bölümünü düzenle">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22,7.24a1,1,0,0,0-.29-.71L17.47,2.29A1,1,0,0,0,16.76,2a1,1,0,0,0-.71.29L13.22,5.12h0L2.29,16.05a1,1,0,0,0-.29.71V21a1,1,0,0,0,1,1H7.24A1,1,0,0,0,8,21.71L18.87,10.78h0L21.71,8a1.19,1.19,0,0,0,.22-.33,1,1,0,0,0,0-.24.7.7,0,0,0,0-.14ZM6.83,20H4V17.17l9.93-9.93,2.83,2.83ZM18.17,8.66,15.34,5.83l1.42-1.41,2.82,2.82Z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.episodes.destroy', $episode->id) }}" method="POST" class="episode-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="main__table-btn main__table-btn--delete" title="Bölümü sil" aria-label="{{ $episode->heading }} bölümünü sil" onclick="return confirm('Bu bölümü silmek istediğine emin misin?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2Z"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
