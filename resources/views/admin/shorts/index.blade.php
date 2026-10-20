@extends('admin.layouts.main-layout')

@section('title', 'Shorts')

@section('content')
<main class="main"><div class="container-fluid"><div class="row"><div class="col-12"><div class="main__title"><h2>Shorts</h2><span class="main__title-stat">Kısa video içeriklerini yönetin</span></div></div><div class="col-12">
@if(session('success'))<div class="admin-alert admin-alert--success">{{ session('success') }}</div>@endif
<div class="schedule-admin-toolbar"><div><span class="quick-panel__eyebrow">Kısa videolar</span><p>Video, kapak, başlık ve yayın durumunu tek yerden yönetin.</p></div><a class="form__btn" href="{{ route('admin.shorts.create') }}"><i class="fa-solid fa-plus"></i> Yeni short ekle</a></div>
<div class="admin-table-card schedule-table-card"><div class="main__table-wrap"><table class="main__table"><thead><tr><th>İçerik</th><th>Video</th><th>Görüntülenme</th><th>Durum</th><th>İşlem</th></tr></thead><tbody>
@forelse($shorts as $short)<tr><td><strong>{{ $short->title }}</strong>@if($short->description)<small>{{ \Illuminate\Support\Str::limit($short->description, 70) }}</small>@endif</td><td><a href="{{ $short->video_url }}" target="_blank" rel="noopener">Videoyu aç</a></td><td>{{ number_format($short->views) }}</td><td>{{ $short->is_active ? 'Yayında' : 'Pasif' }}</td><td><div class="main__table-btns"><a class="main__table-btn main__table-btn--edit" href="{{ route('admin.shorts.edit', $short) }}" aria-label="Düzenle"><i class="fa-solid fa-pen"></i></a><form method="POST" action="{{ route('admin.shorts.destroy', $short) }}" onsubmit="return confirm('Bu short içeriğini silmek istediğine emin misin?')">@csrf @method('DELETE')<button class="main__table-btn main__table-btn--delete" type="submit" aria-label="Sil"><i class="fa-solid fa-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="5">Henüz shorts içeriği eklenmedi.</td></tr>@endforelse</tbody></table></div>@if($shorts->hasPages())<div class="schedule-pagination">{{ $shorts->links() }}</div>@endif</div></div></div></div></main>
@endsection
