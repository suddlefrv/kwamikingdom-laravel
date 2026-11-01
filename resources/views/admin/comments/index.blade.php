@extends('admin.layouts.main-layout')

@section('title', __('messages.admin.comments.title'))

@section('content')
    <main class="main">
        <div class="container-fluid">
            <div class="row admin-page-heading">
                <div class="col-12">
                    <div class="main__title">
                        <h2>{{ __('messages.admin.comments.title') }}</h2>
                        <span class="main__title-stat">{{ __('messages.admin.comments.managed_count', ['count' => $comments->count()]) }}</span>
                    </div>
                    <div class="admin-page-heading__action">
                        <a href="{{ route('admin.comments.trash') }}" class="main__title-link">{{ __('messages.admin.comments.trash') }}</a>
                    </div>
                </div>
            </div>

            <div class="season-overview comments-overview">
                <div class="season-overview__item">
                    <span>{{ __('messages.admin.comments.total') }}</span>
                    <strong>{{ $comments->count() }}</strong>
                </div>
                <div class="season-overview__item">
                    <span>{{ __('messages.admin.comments.active_authors') }}</span>
                    <strong>{{ $comments->pluck('email')->filter()->unique()->count() }}</strong>
                </div>
                <div class="season-overview__item">
                    <span>{{ __('messages.admin.comments.linked_episodes') }}</span>
                    <strong>{{ $comments->pluck('episodeid')->filter()->unique()->count() }}</strong>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.comments.index') }}" class="comments-filter">
                <select name="status" aria-label="{{ __('messages.admin.comments.status') }}">
                    <option value="">{{ __('messages.admin.comments.all_statuses') }}</option>
                    <option value="0" @selected(($filters['status'] ?? '') === '0')>{{ __('messages.admin.comments.pending') }}</option>
                    <option value="1" @selected(($filters['status'] ?? '') === '1')>{{ __('messages.admin.comments.published') }}</option>
                </select>
                <input type="search" name="author" value="{{ $filters['author'] ?? '' }}" placeholder="{{ __('messages.admin.comments.author_or_email') }}">
                <input type="number" name="episode_id" value="{{ $filters['episode_id'] ?? '' }}" min="1" placeholder="{{ __('messages.admin.comments.episode_id') }}">
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" aria-label="{{ __('messages.admin.comments.from_date') }}">
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" aria-label="{{ __('messages.admin.comments.to_date') }}">
                <button type="submit">{{ __('messages.admin.comments.filter') }}</button>
                @if(array_filter($filters))
                    <a href="{{ route('admin.comments.index') }}">{{ __('messages.admin.comments.clear_filters') }}</a>
                @endif
            </form>

            <div class="admin-table-card comments-table-card">
                <table class="main__table" id="commentstable">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>{{ __('messages.admin.comments.comment') }}</th>
                        <th>{{ __('messages.admin.comments.author') }}</th>
                        <th>{{ __('messages.admin.comments.episode') }}</th>
                        <th>{{ __('messages.admin.comments.date') }}</th>
                        <th>{{ __('messages.admin.comments.status') }}</th>
                        <th>{{ __('messages.admin.comments.action') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($comments as $comment)
                        @php
                            $episode = $comment->episode;
                            $season = $episode?->season;
                            $episodeName = $season ? getEpName($episode->videosource, $season->seasonorj) : __('messages.admin.comments.missing_episode');
                            $link = $season && $season->isspecial === 'true'
                                ? url('/watch/special/' . $season->id . '/' . $episode->id . '#comment-' . $comment->id)
                                : ($season ? url('/watch/' . $season->id . '/' . $episode->id . '/' . $episode->episode . '#comment-' . $comment->id) : null);
                        @endphp
                        <tr>
                            <td><div class="main__table-text main__table-text--grey">#{{ $comment->id }}</div></td>
                            <td>
                                <div class="main__table-text comment-content">
                                    <span class="comment-content__mark">“</span>
                                    <span>{{ kisalt($comment->content) }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="main__table-text comment-author">
                                    <span class="comment-author__avatar">{{ strtoupper(mb_substr($comment->email ?: '?', 0, 1)) }}</span>
                                    <span>{{ $comment->email ?: 'Bilinmiyor' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="main__table-text comment-episode-name" title="{{ $episodeName }}">
                                    {{ $episodeName }}
                                </div>
                            </td>
                            <td><div class="main__table-text main__table-text--grey">{{ $comment->created }}</div></td>
                            <td>
                                <div class="main__table-text">
                                    <span class="moderation-status {{ (int) $comment->status === 1 ? 'moderation-status--published' : 'moderation-status--pending' }}">
                                        <i></i>{{ (int) $comment->status === 1 ? __('messages.admin.comments.published') : __('messages.admin.comments.pending') }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="main__table-btns">
                                    <a href="{{ route('admin.comments.edit', $comment->id) }}" class="main__table-btn main__table-btn--edit" title="{{ __('messages.admin.comments.moderate') }}" aria-label="{{ __('messages.admin.comments.moderate') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12,2A10,10,0,1,0,22,12,10,10,0,0,0,12,2Zm1,15H11V11h2Zm0-8H11V7h2Z"/></svg>
                                    </a>
                                    @if($link)
                                        <a href="{{ $link }}" target="_blank" class="main__table-btn main__table-btn--view" title="{{ __('messages.admin.comments.view') }}" aria-label="{{ __('messages.admin.comments.view') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21.92,11.6C19.9,6.91,16.1,4,12,4S4.1,6.91,2.08,11.6a1,1,0,0,0,0,.8C4.1,17.09,7.9,20,12,20s6.17-2.29,7.9-6C18.17,8.29,15.17,6,12,6s-6.17,2.29-7.9,6C5.83,15.71,8.83,18,12,18a4,4,0,1,0-4-4,4,4,0,0,0,4,4Z"/></svg>
                                        </a>
                                    @endif
                                    <button type="button" onclick="deleteComment('{{ $comment->id }}');" class="main__table-btn main__table-btn--delete" title="{{ __('messages.admin.comments.delete') }}" aria-label="{{ __('messages.admin.comments.delete') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2Z"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
