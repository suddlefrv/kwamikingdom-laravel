@extends('admin.layouts.main-layout')

@section('title', 'Yorum Moderasyonu')

@section('content')
    @php
        $episode = $comment->episode;
        $season = $episode?->season;
        $episodeName = $season ? getEpName($episode->videosource, $season->seasonorj) : 'Bölüm bulunamadı';
        $watchUrl = $season && $episode
            ? ($season->isspecial === 'true'
                ? url('/watch/special/' . $season->id . '/' . $episode->id . '#comment-' . $comment->id)
                : url('/watch/' . $season->id . '/' . $episode->id . '/' . $episode->episode . '#comment-' . $comment->id))
            : null;
    @endphp

    <main class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="main__title">
                        <h2>Yorum Moderasyonu</h2>
                        <span class="main__title-stat">#{{ $comment->id }} · {{ $comment->email ?: 'Bilinmeyen kullanıcı' }}</span>
                    </div>
                </div>

                <div class="col-12 col-xl-8">
                    @if(session('success'))
                        <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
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

                    <form action="{{ route('admin.comments.update', $comment->id) }}" method="POST" class="form admin-form-card moderation-form">
                        @csrf
                        @method('PUT')
                        <div class="admin-form-card__heading">
                            <span class="quick-panel__eyebrow">İçerik kontrolü</span>
                            <h3>Yorumu düzenle</h3>
                            <p>İçeriği temizle, yayın durumunu belirle ve önemli yorumları sabitle.</p>
                        </div>

                        <div class="moderation-author">
                            <span class="comment-author__avatar">{{ strtoupper(mb_substr($comment->email ?: '?', 0, 1)) }}</span>
                            <div>
                                <strong>{{ $comment->name ?: 'İsimsiz kullanıcı' }}</strong>
                                <small>{{ $comment->email ?: 'E-posta yok' }} · {{ $comment->created }}</small>
                            </div>
                        </div>

                        <div class="form__group">
                            <label for="content">Yorum içeriği</label>
                            <textarea name="content" id="content" class="form__textarea moderation-form__content" rows="8" required>{{ old('content', $comment->content) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form__group">
                                    <label for="status">Yayın durumu</label>
                                    <select name="status" id="status" class="form__select" required>
                                        <option value="0" @selected((string) old('status', $comment->status) === '0')>Beklemede / gizli</option>
                                        <option value="1" @selected((string) old('status', $comment->status) === '1')>Yayında / onaylı</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="moderation-toggle">
                                    <label for="sabitli">Öne çıkar</label>
                                    <label class="admin-switch">
                                        <input type="hidden" name="sabitli" value="0">
                                        <input type="checkbox" name="sabitli" id="sabitli" value="1" @checked(old('sabitli', $comment->sabitli))>
                                        <span></span>
                                    </label>
                                    <small>Yorumu bölüm sayfasında sabitle.</small>
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-card__footer">
                            <a href="{{ route('admin.comments.index') }}" class="admin-secondary-btn">Listeye dön</a>
                            <button type="submit" class="form__btn">Moderasyonu Kaydet</button>
                        </div>
                    </form>
                </div>

                <div class="col-12 col-xl-4">
                    <aside class="moderation-context-card">
                        <span class="quick-panel__eyebrow">Bağlı içerik</span>
                        <h3>{{ $episodeName }}</h3>
                        <p>{{ $season?->heading ?: 'Sezon bilgisi yok' }}</p>
                        @if($watchUrl)
                            <a href="{{ $watchUrl }}" target="_blank" class="moderation-context-card__link">Yorumu canlı sayfada aç <span>&rarr;</span></a>
                        @endif
                    </aside>

                    <section class="reply-panel">
                        <div class="reply-panel__heading">
                            <div>
                                <span class="quick-panel__eyebrow">Konuşma geçmişi</span>
                                <h3>{{ $comment->replies->count() }} cevap</h3>
                            </div>
                        </div>
                        @forelse($comment->replies as $reply)
                            <article class="reply-item">
                                <div class="reply-item__avatar">{{ strtoupper(mb_substr(optional($reply->user)->username ?: 'S', 0, 1)) }}</div>
                                <div>
                                    <strong>{{ optional($reply->user)->username ?: 'Sistem kullanıcısı' }}</strong>
                                    <small>{{ $reply->date }}</small>
                                    <p>{{ $reply->reply }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="reply-panel__empty">Bu yoruma henüz cevap verilmemiş.</p>
                        @endforelse
                    </section>
                </div>
            </div>
        </div>
    </main>
@endsection
