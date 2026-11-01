<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('admin/libraries/css/magnific-popup.css')}}">
    <style>
        a {
            text-decoration: none;
        }
    </style>
    <link rel="stylesheet" href="{{asset('admin/libraries/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('admin/libraries/css/admin.css')}}">
    <link rel="stylesheet" href="{{ asset('css/miraculous-identity.css') }}">
    <link rel="stylesheet" href="//cdn.datatables.net/2.1.3/css/dataTables.dataTables.min.css">
    <script src="{{asset('admin/libraries/js/jquery-3.5.1.min.js')}}"></script>
    <script src="{{asset('admin/libraries/js/ajaxlar.js')}}"></script>
    <script src="//cdn.datatables.net/2.1.3/js/dataTables.min.js"></script>
    <!--<script src="/helper/ajax/ajaxlar.js"></script>-->
    <script src="https://kit.fontawesome.com/50fc98abf4.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.0.0/crypto-js.min.js"></script>
    <style>
        table.dataTable>tbody>tr>td {
            padding: 0;
        }
        div.dt-container .dt-input {
            color: #fff!important;
        }
        div.dt-container .dt-length, div.dt-container .dt-search, div.dt-container .dt-info, div.dt-container .dt-processing, div.dt-container .dt-paging {
            color: #fff;
        }
        div.dt-container .dt-paging .dt-paging-button.disabled, div.dt-container .dt-paging .dt-paging-button.disabled:hover, div.dt-container .dt-paging .dt-paging-button.disabled:active {
            color: inherit!important;
        }
    </style>
    <!-- Favicons -->
    <meta name="description" content="Kwami Kingdom yönetim paneli">
    <meta name="keywords" content="">
    <meta name="author" content="Polemic">
    <title>Kwami Kingdom - Admin</title>

</head>
<body>
<header class="header">
    <div class="header__content">
        <!-- header logo -->
        <a href="{{ auth()->user()->permission >= 1 ? route('admin.dashboard') : route('admin.comments.index') }}" class="header__logo" aria-label="Kwami Kingdom yönetim paneli">
            <img src="{{asset('img/kwamik.png')}}" alt="Kwami Kingdom">
        </a>
        <!-- header menu btn -->
        <button class="header__btn" type="button" aria-label="Menüyü aç veya kapat" aria-controls="admin-sidebar" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<div class="sidebar" id="admin-sidebar">
    <!-- sidebar logo -->
    <a href="{{ auth()->user()->permission >= 1 ? route('admin.dashboard') : route('admin.comments.index') }}" class="sidebar__logo" aria-label="Kontrol paneline git">
        <img src="{{asset('img/kwamik.png')}}" alt="Kwami Kingdom">
    </a>

    <!-- sidebar user -->
    <div class="sidebar__user">
        <div class="sidebar__user-img">
            <img src="{{ getAvatar(auth()->user()->email) }}" alt="{{ auth()->user()->username }} profil fotoğrafı">
        </div>

        <div class="sidebar__user-title">
            <p>{{ auth()->user()->username }}</p>
        </div>
    </div>

    <!-- sidebar nav -->
    <ul class="sidebar__nav">
        @if(auth()->user()->permission >= 1)
        <li class="sidebar__nav-item">
            <a href="/admin/dashboard" class="sidebar__nav-link {{ isPageActive('admin.dashboard') ? 'sidebar__nav-link--active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20,8h0L14,2.74a3,3,0,0,0-4,0L4,8a3,3,0,0,0-1,2.26V19a3,3,0,0,0,3,3H18a3,3,0,0,0,3-3V10.25A3,3,0,0,0,20,8ZM14,20H10V15a1,1,0,0,1,1-1h2a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H16V15a3,3,0,0,0-3-3H11a3,3,0,0,0-3,3v5H6a1,1,0,0,1-1-1V10.25a1,1,0,0,1,.34-.75l6-5.25a1,1,0,0,1,1.32,0l6,5.25a1,1,0,0,1,.34.75Z"/></svg>
                <span>Kontrol Paneli</span>
            </a>
        </li>
        @endif

        @if(auth()->user()->permission >= 2)
        <li class="sidebar__nav-item">
            <a data-toggle="collapse" href="#seasons" role="button" aria-expanded="{{ request()->routeIs('admin.seasons.*') ? 'true' : 'false' }}" class="sidebar__nav-link {{ request()->routeIs('admin.seasons.*') ? 'sidebar__nav-link--active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,13H3a1,1,0,0,0-1,1v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V14A1,1,0,0,0,10,13ZM9,20H4V15H9ZM21,2H14a1,1,0,0,0-1,1v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V3A1,1,0,0,0,21,2ZM20,9H15V4h5Zm1,4H14a1,1,0,0,0-1,1v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V14A1,1,0,0,0,21,13Zm-1,7H15V15h5ZM10,2H3A1,1,0,0,0,2,3v7a1,1,0,0,0,1,1h7a1,1,0,0,0,1-1V3A1,1,0,0,0,10,2ZM9,9H4V4H9Z"/></svg> <span>Sezonlar</span> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17,9.17a1,1,0,0,0-1.41,0L12,12.71,8.46,9.17a1,1,0,0,0-1.41,0,1,1,0,0,0,0,1.42l4.24,4.24a1,1,0,0,0,1.42,0L17,10.59A1,1,0,0,0,17,9.17Z"/></svg>
            </a>
            <ul class="collapse sidebar__menu" id="seasons">
                <li><a href="{{ route('admin.seasons.index') }}" class="{{ request()->routeIs('admin.seasons.index') ? 'active' : '' }}">Sezonlar</a></li>
                <li><a href="{{ route('admin.seasons.create') }}" class="{{ request()->routeIs('admin.seasons.create') ? 'active' : '' }}">Sezon Ekle</a></li>
            </ul>
        </li>
        @endif

        @if(auth()->user()->permission >= 2)
        <li class="sidebar__nav-item">
            <a data-toggle="collapse" href="#episodes" role="button" aria-expanded="{{ isPageActive('episode') ? 'true' : 'false' }}" class="sidebar__nav-link {{ isPageActive('episode') ? 'sidebar__nav-link--active' : '' }}">
                <svg viewBox="0 -2 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <g id="Page-1" stroke="none" stroke-width="1" fill-rule="evenodd">
                        <g id="Icon-Set" transform="translate(-256.000000, -465.000000)">
                            <path d="M272,487 C268.687,487 266,484.313 266,481 C266,477.687 268.687,475 272,475 C275.313,475 278,477.687 278,481 C278,484.313 275.313,487 272,487 L272,487 Z M272,473 C267.582,473 264,476.582 264,481 C264,485.418 267.582,489 272,489 C276.418,489 280,485.418 280,481 C280,476.582 276.418,473 272,473 L272,473 Z M286,489 C286,490.104 285.104,491 284,491 L260,491 C258.896,491 258,490.104 258,489 L258,473 C258,471.896 258.896,471 260,471 L264,471 L265,469 C265.707,467.837 265.896,467 267,467 L277,467 C278.104,467 278.293,467.837 279,469 L280,471 L284,471 C285.104,471 286,471.896 286,473 L286,489 L286,489 Z M284,469 L281,469 L280,467 C279.411,465.837 279.104,465 278,465 L266,465 C264.896,465 264.53,465.954 264,467 L263,469 L260,469 C257.791,469 256,470.791 256,473 L256,489 C256,491.209 257.791,493 260,493 L284,493 C286.209,493 288,491.209 288,489 L288,473 C288,470.791 286.209,469 284,469 L284,469 Z" id="camera" sketch:type="MSShapeGroup">

                            </path>
                        </g>
                    </g>
                </svg> <span>Bölüm Sistemi</span>
            </a>
            <ul class="collapse sidebar__menu" id="episodes">
                <li><a href="/admin/episodes">Bölümler</a></li>
                <li><a href="/admin/episodes/add">Bölüm Ekle</a></li>
            </ul>
        </li>
        @endif

        @if(auth()->user()->permission >= 3)
        <li class="sidebar__nav-item">
            <a href="/admin/users" class="sidebar__nav-link {{ isPageActive('admin.users') ? 'sidebar__nav-link--active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12.3,12.22A4.92,4.92,0,0,0,14,8.5a5,5,0,0,0-10,0,4.92,4.92,0,0,0,1.7,3.72A8,8,0,0,0,1,19.5a1,1,0,0,0,2,0,6,6,0,0,1,12,0,1,1,0,0,0,2,0A8,8,0,0,0,12.3,12.22ZM9,11.5a3,3,0,1,1,3-3A3,3,0,0,1,9,11.5Zm9.74.32A5,5,0,0,0,15,3.5a1,1,0,0,0,0,2,3,3,0,0,1,3,3,3,3,0,0,1-1.5,2.59,1,1,0,0,0-.5.84,1,1,0,0,0,.45.86l.39.26.13.07a7,7,0,0,1,4,6.38,1,1,0,0,0,2,0A9,9,0,0,0,18.74,11.82Z"/>
                </svg> <span>Kullanıcılar</span>
            </a>
        </li>
        @endif

        @if(auth()->user()->permission >= 2)
        <li class="sidebar__nav-item">
            <a data-toggle="collapse" href="#shorts" role="button" aria-expanded="{{ request()->routeIs('admin.shorts.*') ? 'true' : 'false' }}" class="sidebar__nav-link {{ request()->routeIs('admin.shorts.*') ? 'sidebar__nav-link--active' : '' }}">
                <i class="fa-solid fa-mobile-screen-button"></i> <span>Shorts</span>
            </a>
            <ul class="collapse sidebar__menu" id="shorts">
                <li><a href="{{ route('admin.shorts.index') }}">Shorts içerikleri</a></li>
                <li><a href="{{ route('admin.shorts.create') }}">Shorts ekle</a></li>
            </ul>
        </li>
        @endif

        <li class="sidebar__nav-item">
            <a href="/admin/comments" class="sidebar__nav-link {{ isPageActive('comment') ? 'sidebar__nav-link--active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M8,11a1,1,0,1,0,1,1A1,1,0,0,0,8,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,12,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,16,11ZM12,2A10,10,0,0,0,2,12a9.89,9.89,0,0,0,2.26,6.33l-2,2a1,1,0,0,0-.21,1.09A1,1,0,0,0,3,22h9A10,10,0,0,0,12,2Zm0,18H5.41l.93-.93a1,1,0,0,0,.3-.71,1,1,0,0,0-.3-.7A8,8,0,1,1,12,20Z"/></svg> <span>Yorumlar</span>
            </a>
        </li>

        @if(auth()->user()->permission >= 3)
        <li class="sidebar__nav-item">
            <a href="{{ route('admin.maintenance.edit') }}" class="sidebar__nav-link {{ request()->routeIs('admin.maintenance.*') ? 'sidebar__nav-link--active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.7 19.3 14.6 12.2a6.5 6.5 0 0 0-8.3-8.3l3.2 3.2-2.4 2.4-3.2-3.2a6.5 6.5 0 0 0 8.3 8.3l7.1 7.1a1.7 1.7 0 0 0 2.4-2.4ZM6.3 12.6a4.5 4.5 0 0 1-1-3.2l2.1 2.1a1 1 0 0 0 1.4 0l3.8-3.8a1 1 0 0 0 0-1.4l-2.1-2.1a4.5 4.5 0 0 1 4.8 5.9l-.3.7 7.6 7.6-1 1-7.6-7.6-.7.3a4.5 4.5 0 0 1-5-1.5Z"/></svg>
                <span>Bakım Modu</span>
            </a>
        </li>
        <li class="sidebar__nav-item">
            <a href="{{ route('admin.schedule.index') }}" class="sidebar__nav-link {{ request()->routeIs('admin.schedule.*') ? 'sidebar__nav-link--active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v11a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Zm11 7H4v9a1 1 0 0 0 1 1h13a1 1 0 0 0 1-1V9ZM6 6H5a1 1 0 0 0-1 1v0h16V7a1 1 0 0 0-1-1h-1v1a1 1 0 1 1-2 0V6H8v1a1 1 0 1 1-2 0V6Z"/></svg>
                <span>Yayın Takvimi</span>
            </a>
        </li>
        @endif

        <li class="sidebar__nav-item">
            <a href="/" class="sidebar__nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17,11H9.41l3.3-3.29a1,1,0,1,0-1.42-1.42l-5,5a1,1,0,0,0-.21.33,1,1,0,0,0,0,.76,1,1,0,0,0,.21.33l5,5a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42L9.41,13H17a1,1,0,0,0,0-2Z"/></svg> <span>Ana Sayfaya Dön</span>
            </a>
        </li>
    </ul>

    <div class="sidebar__copyright">
        © KwamiKingdom, 2024. <br>Bu script polemic tarafından desturlanmıştır.
    </div>
</div>

@yield('content')


<script src="{{asset('admin/libraries/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('admin/libraries/js/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset('admin/libraries/js/smooth-scrollbar.js')}}"></script>
<script src="{{asset('admin/libraries/js/select2.min.js')}}"></script>
<script src="{{asset('admin/libraries/js/admin.js')}}"></script>
<script>
    $(document).ready(function() {
        if ($('#userinsert').length && typeof refreshUsers === 'function') {
            refreshUsers();
        }
        if ($('#episodeinsert').length && typeof refreshEpisodes === 'function') {
            refreshEpisodes();
        }
        const dataTableLanguage = {
            emptyTable: 'Tabloda kayıt bulunmuyor',
            info: '_TOTAL_ kayıttan _START_ - _END_ arası gösteriliyor',
            infoEmpty: 'Kayıt bulunmuyor',
            infoFiltered: '(_MAX_ kayıt içinden filtrelendi)',
            lengthMenu: '_MENU_ kayıt göster',
            loadingRecords: 'Yükleniyor...',
            processing: 'İşleniyor...',
            search: 'Ara:',
            zeroRecords: 'Eşleşen kayıt bulunamadı',
            paginate: { first: 'İlk', last: 'Son', next: 'İleri', previous: 'Geri' },
        };
        const dataTableOptions = {
            autoWidth: false,
            deferRender: true,
            language: dataTableLanguage,
            pageLength: 25,
        };
        if ($('#episodetable').length) {
            new DataTable('#episodetable', { ...dataTableOptions, order: [[0, 'desc']] });
        }
        if ($('#userstable').length) {
            new DataTable('#userstable', { ...dataTableOptions, order: [[4, 'desc']] });
        }
        if ($('#seasonstable').length) {
            new DataTable('#seasonstable', { ...dataTableOptions, order: [[0, 'desc']] });
        }
        if ($('#commentstable').length) {
            new DataTable('#commentstable', { ...dataTableOptions, order: [[5, 'asc'], [0, 'desc']] });
        }
    });
</script>
</body>
</html>
