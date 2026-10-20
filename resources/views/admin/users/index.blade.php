@extends('admin.layouts.main-layout')


@section('title', 'Kullanıcılar')


@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row admin-page-heading">
                <div class="col-9">
                    <div class="main__title">
                        <h2>Kullanıcılar</h2>
                        <span class="main__title-stat">Toplam {{ $users->count() }} Adet Bulundu</span>
                    </div>
                </div>
                <div class="col-3">
                    <div class="admin-page-heading__action">
                        <a href="/admin/users/add" class="main__title-link">Kullanıcı Ekle</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="main__table-wrap admin-table-card">
                        <table class="main__table" id="userstable">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Kullanıcı Adı</th>
                                <th>E-Posta</th>
                                <th>Son IP</th>
                                <th>Kayıt Tarihi</th>
                                <th>Aksiyon</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td><div class="main__table-text"><img src="{{ getAvatar($user->email) }}" class="user-table-avatar" loading="lazy" decoding="async" alt="{{ $user->username }} profil fotoğrafı"></div></td>
                                    <td><div class="main__table-text">{{ $user->username }}</div></td>
                                    <td><div class="main__table-text"><span class="gizlemece">{{ $user->email }}</span></div></td>
                                    <td><div class="main__table-text"><span class="gizlemece">{{ $user->lastip }}</span></div></td>
                                    <td><div class="main__table-text">{{ $user->created }}</div></td>
                                    <td>
                                        <div class="main__table-btns">
                                            @if (auth()->user()->permission == 3)
                                                <a onclick="deleteUser('{{ $user->id }}');" style="cursor:pointer;" class="main__table-btn main__table-btn--delete">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2ZM10,5a1,1,0,0,1,1-1h2a1,1,0,0,1,1,1V6H10Zm7,14a1,1,0,0,1-1,1H8a1,1,0,0,1-1-1V8H17Zm-3-1a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,14,18Z"/></svg>
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="main__table-btn main__table-btn--edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22,7.24a1,1,0,0,0-.29-.71L17.47,2.29A1,1,0,0,0,16.76,2a1,1,0,0,0-.71.29L13.22,5.12h0L2.29,16.05a1,1,0,0,0-.29.71V21a1,1,0,0,0,1,1H7.24A1,1,0,0,0,8,21.71L18.87,10.78h0L21.71,8a1.19,1.19,0,0,0,.22-.33,1,1,0,0,0,0-.24.7.7,0,0,0,0-.14ZM6.83,20H4V17.17l9.93-9.93,2.83,2.83ZM18.17,8.66,15.34,5.83l1.42-1.41,2.82,2.82Z"/></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>



@endsection
