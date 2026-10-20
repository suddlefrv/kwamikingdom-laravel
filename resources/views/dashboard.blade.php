@extends('layouts.app') {{-- Eğer bir layout varsa --}}
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="sign__wrap">
                <div class="row">
                    <!-- Profil Bilgileri -->
                    <div class="col-12 col-lg-6">
                        <form method="POST" action="{{ route('profile.update') }}" class="sign__form sign__form--profile sign__form--first">
                            @csrf
                            @method('PATCH')

                            <div class="row">
                                <div class="col-12">
                                    <h4 class="sign__title text-center">Profil Detayları</h4>
                                </div>

                                <div class="col-lg-12 d-flex mb-3">
                                    <img src="{{ getAvatar(Auth::user()->id) }}" class="infos">
                                    <img src="https://ui-avatars.com/api/?background=random" class="infos" style="filter: blur(2px)">
                                </div>

                                <div class="col-12 col-md-6 col-lg-12 col-xl-6">
                                    <div class="sign__group">
                                        <label class="sign__label">Kullanıcı Adı</label>
                                        <input type="text" name="username" class="sign__input" value="{{ Auth::user()->username }}" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-12 col-xl-6">
                                    <div class="sign__group">
                                        <label class="sign__label">Email</label>
                                        <input type="email" name="email" class="sign__input" value="{{ Auth::user()->email }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-12 col-xl-6">
                                    <div class="sign__group">
                                        <label class="sign__label">Tercih Edilen Dil</label>
                                        <select name="lang" class="sign__select">
                                            <option value="tr" {{ Auth::user()->lang === 'tr' ? 'selected' : '' }}>TR (Türkçe)</option>
                                            <option value="en" {{ Auth::user()->lang === 'en' ? 'selected' : '' }}>EN (English)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12" style="text-align: center; margin-top: 50px;">
                                    <button class="btn btn-special" type="submit">
                                        <span class="text">Değişiklikleri Kaydet</span>
                                        <span class="shimmer"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Şifre Değiştir -->
                    <div class="col-12 col-lg-6">
                        <form method="POST" action="{{ route('profile.update') }}" class="sign__form sign__form--profile">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-12">
                                    <h4 class="sign__title text-center">Şifre Değiştir</h4>
                                </div>

                                <div class="col-12 col-md-6 col-lg-12 col-xl-6">
                                    <div class="sign__group">
                                        <label class="sign__label">Yeni Şifre</label>
                                        <input type="password" name="password" class="sign__input" placeholder="Yeni Şifre">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-12 col-xl-6">
                                    <div class="sign__group">
                                        <label class="sign__label">Yeni Şifre (Tekrar)</label>
                                        <input type="password" name="password_confirmation" class="sign__input" placeholder="Yeni Şifre (Tekrar)">
                                    </div>
                                </div>

                                <div class="col-12 col-lg-12">
                                    <div class="sign__group">
                                        <label class="sign__label">Mevcut Şifre</label>
                                        <input type="password" name="current_password" class="sign__input" placeholder="Mevcut Şifreniz">
                                    </div>
                                </div>

                                <div class="col-12 text-center mt-4">
                                    <button class="btn btn-special" type="submit">
                                        <span class="text">Şifreyi Güncelle</span>
                                        <span class="shimmer"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

