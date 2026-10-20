@php($editing = isset($episode) && $episode)
<form action="{{ $editing ? route('admin.episodes.update', $episode->id) : route('admin.episodes.store') }}" method="POST" class="form admin-form-card">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="admin-alert admin-alert--error">
            <strong>Formu kontrol et:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-form-card__heading">
        <span class="quick-panel__eyebrow">Bölüm bilgileri</span>
        <h3>{{ $editing ? 'Bölümü güncelle' : 'Yeni bölüm detayları' }}</h3>
        <p>İçerik, yayın ve video bilgilerini tek ekrandan yönet.</p>
    </div>

    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form__group">
                <label for="seasonid">Sezon</label>
                <select name="seasonid" id="seasonid" class="form__select js-example-basic-single" required>
                    @foreach($seasons as $seasonOption)
                        <option value="{{ $seasonOption->id }}" @selected((string) old('seasonid', optional($episode)->seasonid) === (string) $seasonOption->id)>
                            {{ $seasonOption->heading }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="form__group">
                <label for="episode">Bölüm numarası</label>
                <input type="number" name="episode" id="episode" class="form__input" value="{{ old('episode', optional($episode)->episode) }}" min="0" required>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="form__group">
                <label for="isspecial">İçerik türü</label>
                <select name="isspecial" id="isspecial" class="form__select" required>
                    <option value="false" @selected(old('isspecial', optional($episode)->isspecial ?: 'false') === 'false')>Normal bölüm</option>
                    <option value="true" @selected(old('isspecial', optional($episode)->isspecial) === 'true')>Özel bölüm</option>
                </select>
            </div>
        </div>

        <div class="col-12">
            <div class="form__group">
                <label for="heading">Bölüm başlığı</label>
                <input type="text" name="heading" id="heading" class="form__input" value="{{ old('heading', optional($episode)->heading) }}" placeholder="Örn: Origins - Part 1" required>
            </div>
        </div>

        <div class="col-12 col-md-7">
            <div class="form__group">
                <label for="videosource">Video kaynağı</label>
                <input type="text" name="videosource" id="videosource" class="form__input" value="{{ old('videosource', optional($episode)->videosource) }}" placeholder="Video kaynak anahtarı" required>
                <small class="admin-form-hint">CDN playlist bağlantısında kullanılan kaynak anahtarı.</small>
            </div>
        </div>
        <div class="col-12 col-md-5">
            <div class="form__group">
                <label for="thumbnail">Thumbnail anahtarı</label>
                <input type="text" name="thumbnail" id="thumbnail" class="form__input" value="{{ old('thumbnail', optional($episode)->thumbnail) }}" placeholder="Örn: ep101-thumb">
            </div>
        </div>

        <div class="col-12">
            <div class="form__group">
                <label for="sypnosis">Bölüm özeti</label>
                <textarea name="sypnosis" id="sypnosis" class="form__textarea" rows="5" maxlength="5000" placeholder="Bölümün kısa özetini yazın">{{ old('sypnosis', optional($episode)->sypnosis) }}</textarea>
                <small class="admin-form-hint">Bu özet, izleme sayfasında bölüm başlığının altında gösterilir.</small>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="form__group">
                <label for="releasedate">Yayın tarihi</label>
                <input type="date" name="releasedate" id="releasedate" class="form__input" value="{{ old('releasedate', optional($episode)->releasedate ? substr($episode->releasedate, 0, 10) : '') }}">
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="form__group">
                <label for="episodelong">Bölüm süresi</label>
                <input type="text" name="episodelong" id="episodelong" class="form__input" value="{{ old('episodelong', optional($episode)->episodelong) }}" placeholder="Örn: 24:00">
            </div>
        </div>
    </div>

    <div class="admin-form-card__footer">
        <a href="{{ route('admin.episodes.index') }}" class="admin-secondary-btn">Vazgeç</a>
        <button type="submit" class="form__btn">{{ $editing ? 'Değişiklikleri Kaydet' : 'Bölümü Kaydet' }}</button>
    </div>
</form>
