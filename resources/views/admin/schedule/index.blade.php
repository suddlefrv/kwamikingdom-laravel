@extends('admin.layouts.main-layout')

@section('title', 'Yayın Takvimi')

@section('content')
<main class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="main__title">
                    <h2>Yayın takvimi</h2>
                    <span class="main__title-stat">Ana sayfa schedule widget ve release calendar içerikleri</span>
                </div>
            </div>
            <div class="col-12">
                @if(session('success'))
                    <div class="admin-alert admin-alert--success"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ session('success') }}</div>
                @endif
                <div class="schedule-admin-toolbar">
                    <div>
                        <span class="quick-panel__eyebrow">İçerik planlama</span>
                        <p>Manuel yayın, canlı yayın ve duyuruları bölüm takvimine ekleyin.</p>
                    </div>
                    <a class="form__btn schedule-admin-toolbar__button" href="{{ route('admin.schedule.create') }}">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Yeni plan ekle
                    </a>
                </div>
            </div>
            <div class="col-12">
                <div class="admin-table-card schedule-table-card">
                    <div class="schedule-table-card__head">
                        <div>
                            <h3>Manuel yayın planları</h3>
                            <p>Pasif kayıtlar ana sayfada gösterilmez.</p>
                        </div>
                        <span class="schedule-count">{{ $items->total() }} kayıt</span>
                    </div>
                    <div class="main__table-wrap">
                        <table class="main__table">
                            <thead>
                            <tr>
                                <th>Başlık</th>
                                <th>Tür</th>
                                <th>Yayın zamanı</th>
                                <th>Durum</th>
                                <th class="schedule-actions-heading">İşlem</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>
                                        <strong class="schedule-title-cell">{{ $item->title }}</strong>
                                        @if($item->description)<small>{{ \Illuminate\Support\Str::limit($item->description, 75) }}</small>@endif
                                    </td>
                                    <td><span class="schedule-type-badge schedule-type-badge--{{ $item->type }}">{{ match($item->type) { 'episode' => 'Bölüm', 'special' => 'Özel', 'live' => 'Canlı', default => 'Duyuru' } }}</span></td>
                                    <td>{{ $item->release_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <span class="schedule-state {{ $item->is_active ? 'schedule-state--active' : 'schedule-state--off' }}">
                                            {{ $item->is_active ? 'Yayında' : 'Pasif' }}
                                        </span>
                                        @if($item->is_featured)<span class="schedule-featured"><i class="fa-solid fa-star" aria-hidden="true"></i> Öne çıkan</span>@endif
                                    </td>
                                    <td>
                                        <div class="main__table-btns">
                                            <a class="main__table-btn main__table-btn--edit" href="{{ route('admin.schedule.edit', ['schedule' => $item->id]) }}" title="Düzenle" aria-label="{{ $item->title }} planını düzenle"><i class="fa-solid fa-pen"></i></a>
                                            <form method="POST" action="{{ route('admin.schedule.destroy', ['schedule' => $item->id]) }}" onsubmit="return confirm('Bu yayın planını silmek istediğine emin misin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="main__table-btn main__table-btn--delete" type="submit" title="Sil" aria-label="{{ $item->title }} planını sil"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="schedule-empty-row">Henüz manuel yayın planı eklenmedi.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($items->hasPages())
                        <div class="schedule-pagination">{{ $items->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
