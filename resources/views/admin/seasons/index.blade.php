@extends('admin.layouts.main-layout')

@section('title', 'Sezonlar')

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row admin-page-heading">
                <div class="col-8">
                    <div class="main__title">
                        <h2>Sezonlar</h2>
                        <span class="main__title-stat">{{ $seasons->count() }} kayıt yönetiliyor</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="admin-page-heading__action">
                        <a href="{{ route('admin.seasons.create') }}" class="main__title-link">Sezon Ekle</a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
            @endif

            <div class="season-overview">
                <div class="season-overview__item">
                    <span>Toplam sezon</span>
                    <strong>{{ $seasons->where('isspecial', 'false')->count() }}</strong>
                </div>
                <div class="season-overview__item">
                    <span>Özel içerik</span>
                    <strong>{{ $seasons->where('isspecial', 'true')->count() }}</strong>
                </div>
                <div class="season-overview__item">
                    <span>Bakımda</span>
                    <strong>{{ $seasons->where('maintenance', '1')->count() }}</strong>
                </div>
            </div>

            <div class="admin-table-card">
                <table class="main__table" id="seasonstable">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Sezon</th>
                        <th>Orijinal Kod</th>
                        <th>Bölüm</th>
                        <th>Tür</th>
                        <th>Durum</th>
                        <th>Aksiyon</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($seasons as $season)
                        <tr>
                            <td><div class="main__table-text">{{ $season->id }}</div></td>
                            <td>
                                <div class="main__table-text season-name">
                                    <span class="season-name__thumb">{{ strtoupper(mb_substr($season->heading, 0, 1)) }}</span>
                                    <span>{{ $season->heading }}</span>
                                </div>
                            </td>
                            <td><div class="main__table-text main__table-text--grey">{{ $season->seasonorj }}</div></td>
                            <td><div class="main__table-text">{{ $season->episodes_count }}</div></td>
                            <td>
                                <div class="main__table-text">
                                    <span class="season-badge {{ $season->isspecial === 'true' ? 'season-badge--special' : 'season-badge--season' }}">
                                        {{ $season->isspecial === 'true' ? 'Özel' : 'Sezon' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="main__table-text">
                                    <span class="season-status {{ (string) $season->maintenance === '1' ? 'season-status--offline' : 'season-status--online' }}">
                                        <i></i>{{ (string) $season->maintenance === '1' ? 'Bakımda' : 'Yayında' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="main__table-btns">
                                    <a href="{{ route('admin.seasons.edit', $season->id) }}" class="main__table-btn main__table-btn--edit" title="Sezonu düzenle" aria-label="{{ $season->heading }} sezonunu düzenle">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22,7.24a1,1,0,0,0-.29-.71L17.47,2.29A1,1,0,0,0,16.76,2a1,1,0,0,0-.71.29L13.22,5.12h0L2.29,16.05a1,1,0,0,0-.29.71V21a1,1,0,0,0,1,1H7.24A1,1,0,0,0,8,21.71L18.87,10.78h0L21.71,8a1.19,1.19,0,0,0,.22-.33,1,1,0,0,0,0-.24.7.7,0,0,0,0-.14ZM6.83,20H4V17.17l9.93-9.93,2.83,2.83ZM18.17,8.66,15.34,5.83l1.42-1.41,2.82,2.82Z"/></svg>
                                    </a>
                                    @if($season->isspecial !== 'true')
                                        <a href="{{ route('season.show', $season->id) }}" target="_blank" class="main__table-btn main__table-btn--view" title="Sezonu görüntüle" aria-label="{{ $season->heading }} sezonunu görüntüle">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21.92,11.6C19.9,6.91,16.1,4,12,4S4.1,6.91,2.08,11.6a1,1,0,0,0,0,.8C4.1,17.09,7.9,20,12,20s6.17-2.29,7.9-6C18.17,8.29,15.17,6,12,6s-6.17,2.29-7.9,6C5.83,15.71,8.83,18,12,18a4,4,0,1,0-4-4,4,4,0,0,0,4,4Zm0,0"/></svg>
                                        </a>
                                    @endif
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
