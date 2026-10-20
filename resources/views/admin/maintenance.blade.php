@extends('admin.layouts.main-layout')

@section('title', 'Bakım Modu')

@section('content')
<main class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="main__title">
                    <h2>Bakım modu</h2>
                    <span class="main__title-stat">Site erişimini ve ziyaretçi mesajını yönet</span>
                </div>
            </div>
            <div class="col-12 col-xl-8">
                @if(session('status'))
                    <div class="admin-alert admin-alert--success" role="status">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="admin-alert admin-alert--error" role="alert">
                        <strong>Formu kontrol et:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.maintenance.update') }}" class="form admin-form-card maintenance-form">
                    @csrf
                    @method('PUT')

                    <div class="admin-form-card__heading">
                        <span class="quick-panel__eyebrow">Site kontrolü</span>
                        <h3>Bakım ayarları</h3>
                        <p>Bakım modu açıkken normal ziyaretçiler bakım ekranını görür. Staff kullanıcıları ve admin paneli erişilebilir kalır.</p>
                    </div>

                    <div class="maintenance-status {{ $enabled ? 'maintenance-status--active' : 'maintenance-status--idle' }}">
                        <span class="maintenance-status__icon" aria-hidden="true">
                            <i class="fa-solid {{ $enabled ? 'fa-lock' : 'fa-lock-open' }}"></i>
                        </span>
                        <span>
                            <strong>{{ $enabled ? 'Bakım modu aktif' : 'Site yayında' }}</strong>
                            <small>{{ $enabled ? 'Ziyaretçiler bakım mesajını görüyor.' : 'Ziyaretçiler siteye normal şekilde erişebiliyor.' }}</small>
                        </span>
                        <span class="maintenance-status__badge">{{ $enabled ? 'AKTİF' : 'KAPALI' }}</span>
                    </div>

                    <div class="maintenance-form__section">
                        <div class="maintenance-form__section-heading">
                            <span class="maintenance-form__number">01</span>
                            <div>
                                <h4>Erişim durumu</h4>
                                <p>Bakım ekranını ziyaretçiler için açıp kapat.</p>
                            </div>
                        </div>
                        <label class="maintenance-switch" for="maintenance_enabled">
                            <span class="maintenance-switch__track">
                                <input id="maintenance_enabled" type="checkbox" name="maintenance_enabled" value="1" @checked($enabled)>
                                <span class="maintenance-switch__thumb"></span>
                            </span>
                            <span class="maintenance-switch__copy">
                                <strong>Bakım modunu etkinleştir</strong>
                                <small>Staff ve admin kullanıcıları siteyi kullanmaya devam eder.</small>
                            </span>
                        </label>
                    </div>

                    <div class="maintenance-form__section">
                        <div class="maintenance-form__section-heading">
                            <span class="maintenance-form__number">02</span>
                            <div>
                                <h4>Ziyaretçi mesajı</h4>
                                <p>Bakım sayfasında gösterilecek açıklamayı yaz.</p>
                            </div>
                        </div>
                        <div class="form__group maintenance-message-field">
                            <label for="maintenance_message">Mesaj</label>
                            <textarea id="maintenance_message" name="maintenance_message" class="form__textarea" rows="5" maxlength="500" required>{{ old('maintenance_message', $message) }}</textarea>
                            <small class="admin-form-hint">En fazla 500 karakter. Kullanıcıya kısa ve açıklayıcı bir mesaj gösterilmesi önerilir.</small>
                        </div>
                    </div>

                    <div class="admin-form-card__footer">
                        <span class="maintenance-form__hint"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Ayarlar anında uygulanır.</span>
                        <button class="form__btn maintenance-form__submit" type="submit">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            Ayarları kaydet
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-xl-4">
                <aside class="maintenance-info-card">
                    <div class="maintenance-info-card__icon"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></div>
                    <span class="quick-panel__eyebrow">Nasıl çalışır?</span>
                    <h3>Kontrollü bakım deneyimi</h3>
                    <p>Bakım modu yalnızca site ziyaretçilerini etkiler. Yetkili staff hesapları içerikleri kontrol etmeye ve yönetmeye devam edebilir.</p>
                    <ul>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Normal kullanıcılar özel bakım sayfasını görür.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Staff kullanıcıları siteye erişebilir.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Admin paneli her zaman kullanılabilir.</span></li>
                    </ul>
                </aside>
            </div>
        </div>
    </div>
</main>
@endsection
