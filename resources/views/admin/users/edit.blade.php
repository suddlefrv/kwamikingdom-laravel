@extends('admin.layouts.main-layout')


@section('title', 'Kullanıcılar')


@section('content')
    <style>
        .eklearea{
            float: right;
            margin-top: 15px;
        }
        .gizlemece{
            filter: blur(15px);
            transition: 0.3s;
            cursor: pointer;
        }
        .gizlemece:hover{
            filter: blur(0px);
        }
    </style>
    <style>
        .imgfl{
            justify-content: center;
            align-content: center;
            text-align: center;
        }
        .user-info{
            justify-content: center;
            align-content: center;
            text-align: center;
            margin-bottom: 15px;
            margin-top: 5px;
        }
        .user-info span{
            font-size: 21px;
            color: #fafafa;
        }
        .user-info p{
            font-size: 13px;
            color:#fafafa;
        }
        .user-info sub{
            color: #fafafa;
            font-size: 13px;
        }
        .user-info h6{
            color: #fafafa;
            margin-top: 5px;
            font-size: 13px;
        }
        .form-avatar{
            border-radius: 100%;
            min-height: 120px;
            box-shadow: 0px 0px 50px rgba(223, 49,49, 0.50);
        }
        .form__group label{
            margin-bottom: 10px;
            margin-left: 5px;
        }
        .infocuk{
            text-align: center;
            color: red;
        }
        .info{
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(47,128,237,0.1);
        }
        .commentsite{
            background-color: #131720;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
            border: 1px solid rgba(47, 128, 237, 0.1);

        }
        .heading{
            text-align: center;
            color: #fff;
            padding: 5px;
            border-bottom: 1px solid rgba(47,128,237,0.1);

        }
        .heading h2{
            font-size: 25px;
        }
        .admin-level-control {
            padding: 16px;
            border: 1px solid rgba(168, 85, 247, .2);
            border-radius: 14px;
            background: rgba(168, 85, 247, .06);
        }
        .admin-level-control__input {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-level-control__input .form__input {
            width: 110px;
            margin: 0;
            text-align: center;
        }
        .admin-level-control__unit,
        .admin-level-control__xp {
            color: rgba(255, 255, 255, .7);
            font-size: 12px;
        }
        .admin-level-control__xp {
            display: block;
            margin-top: 9px;
            color: #c4b5fd;
        }
        .admin-level-presets {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }
        .admin-level-preset {
            padding: 5px 9px;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 999px;
            background: rgba(255, 255, 255, .05);
            color: rgba(255, 255, 255, .78);
            cursor: pointer;
            font-size: 11px;
        }
        .admin-level-preset:hover,
        .admin-level-preset.is-active {
            border-color: #c084fc;
            background: rgba(192, 132, 252, .16);
            color: #fff;
        }
    </style>
    <main class="main">
        <div class="container-fluid">
            <div class="row">
                <!-- Başlık -->
                <div class="col-12">
                    <div class="main__title">
                        <h2>Kullanıcı Düzenle</h2>
                        <span class="main__title-stat">{{ $user->username }} adlı kullanıcıyı düzenle</span>
                    </div>
                </div>

                <!-- Güncelleme Başarılı Uyarı -->
                @if(session('message'))
                    {!! session('message') !!}
                @endif

                <!-- Form -->
                <div class="col-12">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="form">
                        @csrf
                        @method('PUT')

                        <!-- Kullanıcı Bilgisi -->
                        <div class="imgfl text-center">
                            <img src="{{ getAvatar($user->email) }}" class="form-avatar" alt="">
                        </div>
                        <div class="user-info text-center">
                            <span>{{ $user->username }}</span>
                            <p>{!! getBadge($user->id) !!}</p>
                            <sub>Hesap {{ $user->created }} tarihinde oluşturuldu ({{ \Carbon\Carbon::parse($user->created)->diffForHumans() }})</sub>
                            <h6>Son Giriş: {{ $user->lastupdate }} ({{ \Carbon\Carbon::parse($user->lastupdate)->diffForHumans() }})</h6>
                        </div>

                        <!-- Genel Bilgiler -->
                        <div class="container">
                            <div class="col-lg-12 form__content">
                                <div class="col-12 info"><span class="infocuk">Genel Bilgiler</span></div>

                                <div class="row mt-3">
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="username">Kullanıcı Adı</label>
                                            <input type="text" name="username" id="username" class="form__input" value="{{ old('username', $user->username) }}">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email" class="form__input" value="{{ old('email', $user->email) }}">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="yetki">Yetki</label>
                                            <select name="permission" id="yetki" class="js-example-basic-single">
                                                <option value="0" {{ $user->permission == 0 ? 'selected' : '' }}>Üye</option>
                                                <option value="1" {{ $user->permission == 1 ? 'selected' : '' }}>Yorum Kontrolcüsü</option>
                                                <option value="2" {{ $user->permission == 2 ? 'selected' : '' }}>Yetkili</option>
                                                <option value="3" {{ $user->permission == 3 ? 'selected' : '' }}>Yönetici</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="experience_level">Seviye yükselt</label>
                                            @php
                                                $selectedExperienceLevel = (int) old('experience_level', $experience['level']);
                                            @endphp
                                            <div class="admin-level-control">
                                                <div class="admin-level-control__input">
                                                    <input type="number" name="experience_level" id="experience_level" class="form__input" min="1" max="100" step="1" value="{{ $selectedExperienceLevel }}" required>
                                                    <span class="admin-level-control__unit">/ 100 seviye</span>
                                                </div>
                                                <small id="experience-level-xp" class="admin-level-control__xp"></small>
                                                <div class="admin-level-presets" aria-label="Hızlı seviye seçimi">
                                                    @foreach([1, 5, 7, 10, 15, 20, 30, 40, 50, 75, 100] as $presetLevel)
                                                        <button type="button" class="admin-level-preset" data-level="{{ $presetLevel }}">Lv. {{ $presetLevel }}</button>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <small class="text-muted">Mevcut: {{ $user->experience_points }} XP · {{ $experience['percent'] }}% ilerleme</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Şifre -->
                                <div class="col-12 info mt-3">
                                    <span class="infocuk">Güvenlik Bölümü</span>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="password">Yeni Şifre</label>
                                            <input type="password" name="password" id="password" class="form__input">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="password_confirmation">Yeni Şifre (Tekrar)</label>
                                            <input type="password" name="password_confirmation" id="password_confirmation" class="form__input">
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="form__btn">Kaydet</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-12 mt-4">
                    <div class="commentsite">
                        <div class="heading text-center"><h2>XP Geçmişi</h2></div>
                        <div class="table-responsive mt-3">
                            <table class="main__table">
                                <thead><tr><th>İşlem</th><th>XP</th><th>Tarih</th></tr></thead>
                                <tbody>
                                @forelse($experienceEvents as $event)
                                    <tr>
                                        <td><div class="main__table-text">{{ $event->event_type }}</div></td>
                                        <td><div class="main__table-text">{{ $event->points > 0 ? '+' : '' }}{{ $event->points }} XP</div></td>
                                        <td><div class="main__table-text">{{ optional($event->created_at)->diffForHumans() }}</div></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3"><div class="main__table-text">Henüz XP hareketi yok.</div></td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Yorumlar -->
                <div class="col-12 mt-4">
                    <div class="commentsite">
                        <div class="heading text-center">
                            <h2>Yapılan Yorumlar</h2>
                        </div>

                        @if($comments->isEmpty())
                            <div class="mt-3">
                                {!! alertAdmin('warning', 'Bu kullanıcının hiç yorumu yok.') !!}
                            </div>
                        @else
                            <table class="main__table mt-4">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Yorum</th>
                                    <th>Bölüm</th>
                                    <th>Yazım Tarihi</th>
                                    <th>Aksiyon</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($comments as $key => $comment)
                                    @php
                                        $ep = $comment->episode;
                                        $season = $ep->season ?? null;
                                        $epName = $season ? getEpName($ep->videosource, $season->seasonorj) : 'Unknown';
                                        $link = $season && $season->isspecial === 'true'
                                            ? "/watch/special/{$season->id}/{$ep->id}#comment-{$comment->id}"
                                            : "/watch/{$season->id}/{$ep->id}/{$ep->episode}#comment-{$comment->id}";
                                    @endphp
                                    <tr>
                                        <td><div class="main__table-text">{{ $key + 1 }}</div></td>
                                        <td><div class="main__table-text">{{ kisalt($comment->content) }}</div></td>
                                        <td><div class="main__table-text">{{ $epName }}</div></td>
                                        <td><div class="main__table-text">{{ $comment->created }}</div></td>
                                        <td>
                                            <div class="main__table-btns">
                                                <a onclick="deleteComment('{{ $comment->id }}');" class="main__table-btn main__table-btn--delete">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2ZM10,5a1,1,0,0,1,1-1h2a1,1,0,0,1,1,1V6H10Zm7,14a1,1,0,0,1-1,1H8a1,1,0,0,1-1-1V8H17Zm-3-1a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,14,18Z"/></svg>
                                                </a>
                                                <a href="{{ $link }}" target="_blank" class="main__table-btn main__table-btn--view">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21.92,11.6C19.9,6.91,16.1,4,12,4S4.1,6.91,2.08,11.6a1,1,0,0,0,0,.8C4.1,17.09,7.9,20,12,20s7.9-2.91,9.92-7.6A1,1,0,0,0,21.92,11.6ZM12,18c-3.17,0-6.17-2.29-7.9-6C5.83,8.29,8.83,6,12,6s6.17,2.29,7.9,6C18.17,15.71,15.17,18,12,18ZM12,8a4,4,0,1,0,4,4A4,4,0,0,0,12,8Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,12,14Z"/></svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        $(function () {
            const levelInput = $('#experience_level');
            const xpOutput = $('#experience-level-xp');
            const presets = $('.admin-level-preset');

            function pointsForLevel(level) {
                return Math.max(0, (level - 1) * level * 50);
            }

            function syncLevelPreview() {
                const level = Math.min(100, Math.max(1, parseInt(levelInput.val(), 10) || 1));
                levelInput.val(level);
                xpOutput.text('Bu seviye için toplam XP: ' + pointsForLevel(level).toLocaleString('tr-TR') + ' XP');
                presets.removeClass('is-active');
                presets.filter('[data-level="' + level + '"]').addClass('is-active');
            }

            levelInput.on('input change', syncLevelPreview);
            presets.on('click', function () {
                levelInput.val($(this).data('level')).trigger('change');
            });
            syncLevelPreview();
        });
    </script>
@endsection
