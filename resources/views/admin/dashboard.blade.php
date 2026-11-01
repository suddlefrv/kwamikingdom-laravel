@extends('admin.layouts.main-layout')

@section('content')
<main class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="main__title">
                    <h2>Kontrol Paneli</h2>
                </div>

            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>Aktif Kullanıcı</span>
                    <p id="shitcodesufle">0</p>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21.92,11.6C19.9,6.91,16.1,4,12,4S4.1,6.91,2.08,11.6a1,1,0,0,0,0,.8C4.1,17.09,7.9,20,12,20s7.9-2.91,9.92-7.6A1,1,0,0,0,21.92,11.6ZM12,18c-3.17,0-6.17-2.29-7.9-6C5.83,8.29,8.83,6,12,6s6.17,2.29,7.9,6C18.17,15.71,15.17,18,12,18ZM12,8a4,4,0,1,0,4,4A4,4,0,0,0,12,8Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,12,14Z"/></svg>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>Toplam Bölüm Sayısı</span>
                    <p>{{ $episodes->count() }}</p>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,13H4a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V14A1,1,0,0,0,10,13ZM9,19H5V15H9ZM20,3H14a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,20,3ZM19,9H15V5h4Zm1,7H18V14a1,1,0,0,0-2,0v2H14a1,1,0,0,0,0,2h2v2a1,1,0,0,0,2,0V18h2a1,1,0,0,0,0-2ZM10,3H4A1,1,0,0,0,3,4v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,10,3ZM9,9H5V5H9Z"/></svg>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>Toplam Kullanıcı</span>
                    <p>
                        {{ $users->count() }}
                    </p>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12.3,12.22A4.92,4.92,0,0,0,14,8.5a5,5,0,0,0-10,0,4.92,4.92,0,0,0,1.7,3.72A8,8,0,0,0,1,19.5a1,1,0,0,0,2,0,6,6,0,0,1,12,0,1,1,0,0,0,2,0A8,8,0,0,0,12.3,12.22ZM9,11.5a3,3,0,1,1,3-3A3,3,0,0,1,9,11.5Zm9.74.32A5,5,0,0,0,15,3.5a1,1,0,0,0,0,2,3,3,0,0,1,3,3,3,3,0,0,1-1.5,2.59,1,1,0,0,0-.5.84,1,1,0,0,0,.45.86l.39.26.13.07a7,7,0,0,1,4,6.38,1,1,0,0,0,2,0A9,9,0,0,0,18.74,11.82Z"/>
                    </svg>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>Toplam Yorumlar</span>
                    <p>{{ $comments->count() }}</p>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M8,11a1,1,0,1,0,1,1A1,1,0,0,0,8,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,12,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,16,11ZM12,2A10,10,0,0,0,2,12a9.89,9.89,0,0,0,2.26,6.33l-2,2a1,1,0,0,0-.21,1.09A1,1,0,0,0,3,22h9A10,10,0,0,0,12,2Zm0,18H5.41l.93-.93a1,1,0,0,0,.3-.71,1,1,0,0,0-.3-.7A8,8,0,1,1,12,20Z"/></svg>
                </div>
            </div>
            <div class="col-12">
                <section class="quick-panel" aria-labelledby="quick-panel-title">
                    <div class="quick-panel__intro">
                        <span class="quick-panel__eyebrow">Yönetim kısayolları</span>
                        <h3 id="quick-panel-title">Bugün ne yapmak istiyorsun?</h3>
                        <p>En sık kullandığın işlemlere dashboard üzerinden hızlıca ulaş.</p>
                    </div>
                    <div class="quick-panel__actions">
                        <a href="/admin/episodes/add" class="quick-action">
                            <span class="quick-action__icon" aria-hidden="true">+</span>
                            <span><strong>Yeni bölüm</strong><small>İçerik ekle</small></span>
                        </a>
                        <a href="/admin/users/add" class="quick-action">
                            <span class="quick-action__icon" aria-hidden="true">+</span>
                            <span><strong>Yeni kullanıcı</strong><small>Hesap oluştur</small></span>
                        </a>
                        <a href="/admin/comments" class="quick-action">
                            <span class="quick-action__icon quick-action__icon--arrow" aria-hidden="true">&rarr;</span>
                            <span><strong>Yorumları incele</strong><small>Moderasyona git</small></span>
                        </a>
                    </div>
                </section>
            </div>
            <div class="col-12">
                <section class="dashbox active-visitors" aria-labelledby="active-visitors-title">
                    <div class="dashbox__title">
                        <div>
                            <h3 id="active-visitors-title">
                                <span class="active-visitors__dot" aria-hidden="true"></span>
                                Şu an aktif ziyaretçiler
                            </h3>
                            <p class="active-visitors__hint">Son 5 dakika içindeki oturumlar · ülke bilgisi tahminidir</p>
                        </div>
                        <strong class="active-visitors__total">{{ $activeVisitors->sum('visitors') }}</strong>
                    </div>
                    <div class="active-visitors__chart" role="list" aria-label="Ülkelere göre aktif ziyaretçiler">
                        @forelse($activeVisitors as $visitor)
                            @php
                                $maxVisitors = max(1, (int) $activeVisitors->max('visitors'));
                                $countryName = $visitor->country_code === 'UN' ? 'Bilinmeyen ülke' : $visitor->country_code;
                                $width = round(((int) $visitor->visitors / $maxVisitors) * 100);
                            @endphp
                            <div class="active-visitors__row" role="listitem" title="{{ $countryName }}: {{ $visitor->visitors }} aktif ziyaretçi">
                                <span class="active-visitors__country">{{ $countryName }}</span>
                                <span class="active-visitors__bar" aria-hidden="true"><i style="width: {{ $width }}%"></i></span>
                                <strong>{{ $visitor->visitors }}</strong>
                                <span class="active-visitors__tooltip" role="tooltip">{{ $countryName }} · {{ $visitor->visitors }} aktif</span>
                            </div>
                        @empty
                            <p class="active-visitors__empty">Şu anda aktif ziyaretçi görünmüyor.</p>
                        @endforelse
                    </div>
                </section>
            </div>
            <div class="col-12 col-xl-6">
                <div class="dashbox">
                    <div class="dashbox__title">
                        <h3><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12.3,12.22A4.92,4.92,0,0,0,14,8.5a5,5,0,0,0-10,0,4.92,4.92,0,0,0,1.7,3.72A8,8,0,0,0,1,19.5a1,1,0,0,0,2,0,6,6,0,0,1,12,0,1,1,0,0,0,2,0A8,8,0,0,0,12.3,12.22ZM9,11.5a3,3,0,1,1,3-3A3,3,0,0,1,9,11.5Zm9.74.32A5,5,0,0,0,15,3.5a1,1,0,0,0,0,2,3,3,0,0,1,3,3,3,3,0,0,1-1.5,2.59,1,1,0,0,0-.5.84,1,1,0,0,0,.45.86l.39.26.13.07a7,7,0,0,1,4,6.38,1,1,0,0,0,2,0A9,9,0,0,0,18.74,11.82Z"/></svg> Son Kayıt Olan Kullanıcılar</h3>

                        <div class="dashbox__wrap">
                            <button class="dashbox__refresh" id="userrefresh" onclick="refreshUsers();"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21,11a1,1,0,0,0-1,1,8.05,8.05,0,1,1-2.22-5.5h-2.4a1,1,0,0,0,0,2h4.53a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4.77A10,10,0,1,0,22,12,1,1,0,0,0,21,11Z"/></svg></button>
                            <a class="dashbox__more" href="/admin/users">Hepsini Görüntüle</a>
                        </div>
                    </div>

                    <div class="dashbox__table-wrap dashbox__table-wrap--3">
                        <table class="main__table main__table--dash">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Kullanıcı Adı</th>
                                <th>E-Posta</th>
                                <th>Kayıt Zamanı</th>
                            </tr>
                            </thead>
                            <tbody id="userinsert">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="dashbox">
                    <div class="dashbox__title">
                        <h3><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,13H3a1,1,0,0,0-1,1v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V14A1,1,0,0,0,10,13ZM9,20H4V15H9ZM21,2H14a1,1,0,0,0-1,1v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V3A1,1,0,0,0,21,2ZM20,9H15V4h5Zm1,4H14a1,1,0,0,0-1,1v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V14A1,1,0,0,0,21,13Zm-1,7H15V15h5ZM10,2H3A1,1,0,0,0,2,3v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V3A1,1,0,0,0,10,2ZM9,9H4V4H9Z"/></svg> Son Eklenen Bölümler</h3>

                        <div class="dashbox__wrap">
                            <button class="dashbox__refresh" id="episoderefresh" onclick="refreshEpisodes();"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21,11a1,1,0,0,0-1,1,8.05,8.05,0,1,1-2.22-5.5h-2.4a1,1,0,0,0,0,2h4.53a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4.77A10,10,0,1,0,22,12,1,1,0,0,0,21,11Z"/></svg></button>
                            <a class="dashbox__more" href="/admin/episodes">Hepsini Görüntüle</a>
                        </div>
                    </div>

                    <div class="dashbox__table-wrap dashbox__table-wrap--2">
                        <table class="main__table main__table--dash">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Bölüm Adı</th>
                                <th>Sezon</th>
                                <th>Durumu</th>
                            </tr>
                            </thead>
                            <tbody id="episodeinsert">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
