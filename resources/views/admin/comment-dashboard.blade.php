@extends('admin.layouts.main-layout')

@section('title', __('messages.admin.comments.dashboard_title'))

@section('content')
<main class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="main__title">
                    <h2>{{ __('messages.admin.comments.dashboard_title') }}</h2>
                    <span class="main__title-stat">{{ __('messages.admin.comments.dashboard_subtitle') }}</span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>{{ __('messages.admin.comments.total') }}</span>
                    <p>{{ $comments->count() }}</p>
                    <i class="fa-regular fa-comments" aria-hidden="true"></i>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>{{ __('messages.admin.comments.waiting') }}</span>
                    <p>{{ $comments->where('status', 0)->count() }}</p>
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>{{ __('messages.admin.comments.published_count') }}</span>
                    <p>{{ $comments->where('status', 1)->count() }}</p>
                    <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stats">
                    <span>{{ __('messages.admin.comments.linked_episodes') }}</span>
                    <p>{{ $comments->pluck('episodeid')->filter()->unique()->count() }}</p>
                    <i class="fa-solid fa-film" aria-hidden="true"></i>
                </div>
            </div>

            <div class="col-12">
                <section class="quick-panel" aria-labelledby="comment-dashboard-actions">
                    <div class="quick-panel__intro">
                        <span class="quick-panel__eyebrow">{{ __('messages.admin.comments.moderation') }}</span>
                        <h3 id="comment-dashboard-actions">{{ __('messages.admin.comments.next_comment') }}</h3>
                        <p>{{ __('messages.admin.comments.dashboard_description') }}</p>
                    </div>
                    <div class="quick-panel__actions">
                        <a href="{{ route('admin.comments.index') }}" class="quick-action">
                            <span class="quick-action__icon quick-action__icon--arrow" aria-hidden="true">&rarr;</span>
                            <span><strong>{{ __('messages.admin.comments.review_comments') }}</strong><small>{{ __('messages.admin.comments.active_comments') }}</small></span>
                        </a>
                        <a href="{{ route('admin.comments.trash') }}" class="quick-action">
                            <span class="quick-action__icon" aria-hidden="true">↻</span>
                            <span><strong>{{ __('messages.admin.comments.trash') }}</strong><small>{{ __('messages.admin.comments.deleted_comments') }}</small></span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection
