@extends('admin.layouts.main-layout')

@section('title', __('messages.admin.comments.moderation_title'))

@section('content')
    @php
        $episode = $comment->episode;
        $season = $episode?->season;
        $episodeName = $season ? getEpName($episode->videosource, $season->seasonorj) : __('messages.admin.comments.missing_episode');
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
                        <h2>{{ __('messages.admin.comments.moderation_title') }}</h2>
                        <span class="main__title-stat">#{{ $comment->id }} · {{ $comment->email ?: __('messages.admin.comments.unknown_user') }}</span>
                    </div>
                </div>

                <div class="col-12 col-xl-8">
                    @if(session('success'))
                        <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="admin-alert admin-alert--error">
                            <strong>{{ __('messages.admin.comments.form_error') }}</strong>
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
                            <span class="quick-panel__eyebrow">{{ __('messages.admin.comments.content_control') }}</span>
                            <h3>{{ __('messages.admin.comments.edit_comment') }}</h3>
                            <p>{{ __('messages.admin.comments.edit_description') }}</p>
                        </div>

                        <div class="moderation-author">
                            <span class="comment-author__avatar">{{ strtoupper(mb_substr($comment->email ?: '?', 0, 1)) }}</span>
                            <div>
                                <strong>{{ $comment->name ?: __('messages.admin.comments.anonymous_user') }}</strong>
                                <small>{{ $comment->email ?: __('messages.admin.comments.no_email') }} · {{ $comment->created }}</small>
                            </div>
                        </div>

                        <div class="form__group">
                            <label for="content">{{ __('messages.admin.comments.comment_content') }}</label>
                            <textarea name="content" id="content" class="form__textarea moderation-form__content" rows="8" required>{{ old('content', $comment->content) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form__group">
                                    <label for="status">{{ __('messages.admin.comments.publication_status') }}</label>
                                    <select name="status" id="status" class="form__select" required>
                                        <option value="0" @selected((string) old('status', $comment->status) === '0')>{{ __('messages.admin.comments.hidden_pending') }}</option>
                                        <option value="1" @selected((string) old('status', $comment->status) === '1')>{{ __('messages.admin.comments.approved_published') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="moderation-toggle">
                                    <label for="sabitli">{{ __('messages.admin.comments.featured') }}</label>
                                    <label class="admin-switch">
                                        <input type="hidden" name="sabitli" value="0">
                                        <input type="checkbox" name="sabitli" id="sabitli" value="1" @checked(old('sabitli', $comment->sabitli))>
                                        <span></span>
                                    </label>
                                    <small>{{ __('messages.admin.comments.pin_comment') }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-card__footer">
                            <a href="{{ route('admin.comments.index') }}" class="admin-secondary-btn">{{ __('messages.admin.comments.back_to_list') }}</a>
                            <button type="submit" class="form__btn">{{ __('messages.admin.comments.save_moderation') }}</button>
                        </div>
                    </form>
                </div>

                <div class="col-12 col-xl-4">
                    <aside class="moderation-context-card">
                        <span class="quick-panel__eyebrow">{{ __('messages.admin.comments.linked_content') }}</span>
                        <h3>{{ $episodeName }}</h3>
                        <p>{{ $season?->heading ?: __('messages.admin.comments.season_info_missing') }}</p>
                        @if($watchUrl)
                            <a href="{{ $watchUrl }}" target="_blank" class="moderation-context-card__link">{{ __('messages.admin.comments.open_live_comment') }} <span>&rarr;</span></a>
                        @endif
                    </aside>

                    <section class="reply-panel">
                        <div class="reply-panel__heading">
                            <div>
                                <span class="quick-panel__eyebrow">{{ __('messages.admin.comments.conversation_history') }}</span>
                                <h3>{{ __('messages.admin.comments.replies_count', ['count' => $comment->replies->count()]) }}</h3>
                            </div>
                        </div>
                        @forelse($comment->replies as $reply)
                            <article class="reply-item">
                                <div class="reply-item__avatar">{{ strtoupper(mb_substr(optional($reply->user)->username ?: 'S', 0, 1)) }}</div>
                                <div>
                                    <strong>{{ optional($reply->user)->username ?: __('messages.admin.comments.system_user') }}</strong>
                                    <small>{{ $reply->date }}</small>
                                    <p>{{ $reply->reply }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="reply-panel__empty">{{ __('messages.admin.comments.no_replies') }}</p>
                        @endforelse
                    </section>
                </div>
            </div>
        </div>
    </main>
@endsection
