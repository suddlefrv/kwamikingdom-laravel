@extends('admin.layouts.main-layout')

@section('title', 'Kullanıcı Ekle')

@section('content')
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
    </style>
    <main class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="main__title">
                        <h2>Kullanıcı Ekle</h2>
                        <span class="main__title-stat">Yeni kullanıcı oluştur</span>
                    </div>
                </div>

                <div class="col-12">
                    <form action="{{ route('admin.users.store') }}" method="POST" class="form">
                        @csrf
                        <div class="container">
                            <div class="col-lg-12 form__content">
                                <div class="col-12 info">
                                    <span class="infocuk">Genel Bilgiler</span>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="username">Kullanıcı Adı</label>
                                            <input type="text" name="username" class="form__input" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" class="form__input" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="yetki">Yetki</label>
                                            <select name="permission" id="yetki" class="js-example-basic-single" required>
                                                <option value="0">Üye</option>
                                                <option value="1">Yorum Kontrolcüsü</option>
                                                <option value="2">Yetkili</option>
                                                <option value="3">Yönetici</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 info mt-3">
                                    <span class="infocuk">Güvenlik Bilgileri</span>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="password">Şifre</label>
                                            <input type="password" name="password" class="form__input" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form__group">
                                            <label for="password_confirmation">Şifre (Tekrar)</label>
                                            <input type="password" name="password_confirmation" class="form__input" required>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="form__btn">Kullanıcı Oluştur</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
