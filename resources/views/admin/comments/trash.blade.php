@extends('admin.layouts.main-layout')

@section('title', __('messages.admin.comments.trash_title'))

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row admin-page-heading">
                <div class="col-9">
                    <div class="main__title">
                        <h2>{{ __('messages.admin.comments.trash_title') }}</h2>
                        <span class="main__title-stat">{{ __('messages.admin.comments.deleted_count', ['count' => $comments->count()]) }}</span>
                    </div>
                </div>
                <div class="col-3">
                    <div class="admin-page-heading__action">
                        <a href="{{ route('admin.comments.index') }}" class="main__title-link">{{ __('messages.admin.comments.back_to_comments') }}</a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
            @endif

            <div class="admin-table-card comments-table-card">
                <table class="main__table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>{{ __('messages.admin.comments.comment') }}</th>
                        <th>{{ __('messages.admin.comments.author') }}</th>
                        <th>{{ __('messages.admin.comments.deleted_at') }}</th>
                        <th>{{ __('messages.admin.comments.action') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($comments as $comment)
                        <tr>
                            <td><div class="main__table-text main__table-text--grey">#{{ $comment->id }}</div></td>
                            <td><div class="main__table-text comment-content">{{ kisalt($comment->content) }}</div></td>
                            <td><div class="main__table-text">{{ $comment->email ?: 'Bilinmiyor' }}</div></td>
                            <td><div class="main__table-text main__table-text--grey">{{ $comment->deleted_at }}</div></td>
                            <td>
                                <form method="POST" action="{{ route('admin.comments.restore', $comment->id) }}">
                                    @csrf
                                    <button type="submit" class="main__table-btn main__table-btn--edit" title="{{ __('messages.admin.comments.restore') }}" aria-label="{{ __('messages.admin.comments.restore') }}">
                                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="main__table-text">{{ __('messages.admin.comments.empty_trash') }}</div></td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
