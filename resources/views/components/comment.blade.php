@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;
@endphp
<script src="{{ asset('js/reply.js') }}"></script>
<div class="row">
    <div class="col-12 col-xl-8">


<div class="comments">
    <ul class="nav nav-tabs comments__title comments__title--tabs" id="comments__tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#tab-1" role="tab" aria-controls="tab-1" aria-selected="true">
                <h4>{{ __('messages.words.comments') }}</h4>
                <span>{{ $comments->count() }}</span>
            </a>
        </li>

    </ul>
    <div class="tab-content">

        <script src="{{ asset('js/yorum.js') }}"></script>

        <div class="tab-pane fade show active" id="tab-1" role="tabpanel">
            <style>
                .sufbadge{
                    position: relative;
                    background-color: rgba(18,18,18,0.3);
                    padding: 5px;
                    border-radius: 10px;
                    text-align: center;
                }
                .staff{
                    background-color: rgba(197, 123, 123, 0.3);
                }
            </style>
    @if(session('comment_success'))
        @php echo alert("success", session('comment_success')); @endphp
        <div class="alert alert-success"></div>
    @endif

    @auth
        <form action="{{ route('comment.post') }}" method="POST" class="reviews__form mb-5">
            <div class="row">
            @csrf
            <input type="hidden" name="episode_id" value="{{ $episodeId }}">
                <div class="col-12">
                <div class="sign__group">
                <textarea name="message" class="sign__textarea" placeholder="{{ __('messages.words.your-reply') }}" required></textarea>
            </div>
                </div>
                <div class="col-12 mt-2 mb-2 justify-content-center" style="text-align: center;">
                    <x-turnstile-widget
                        theme="dark"
                        language="en-US"
                        size="normal"
                        callback="callbackFunction"
                        errorCallback="errorCallbackFunction"
                    />                </div>

                <div class="col-12">
                    <button type="submit" class="sign__btn">{{ __('messages.words.reply') }}</button>

                </div>
            </div>
        </form>
    @else
        <div class="mb-5">
        @php
            echo alert("danger",__('messages.words.pleaselogin'));
        @endphp
        </div>
    @endauth

    <div class="comments__list">
        @forelse($comments as $comment)
            <li class="comments__item {{ $comment->sabitli ? 'comment--featured' : '' }}" id="comment-{{$comment->id}}">
            <div class="comments__autor">
@php
    // Legacy comments may not have user_id; resolve those by their email.
    $author = $comment->author ?: $comment->getUserAttribute();
    $staff = $author?->permission > 2;
    $experience = app(\App\Support\ExperienceService::class);
    $nameColor = $author?->name_color;
    $level = $author ? $experience->levelFor((int) $author->experience_points) : 1;
    $profileFrame = $level >= \App\Support\ExperienceService::PROFILE_FRAME_LEVEL ? $author?->profile_frame : null;
    $commentReward = $author ? $experience->commentRewardForUser($author) : $experience->commentReward($level);
    if ($level < \App\Support\ExperienceService::NAME_COLOR_LEVEL) {
        $nameColor = null;
    }
@endphp
                <img class="comments__avatar {{ $profileFrame ? 'comments__avatar--' . $profileFrame : '' }}" src="@php echo getAvatar($comment->email); @endphp" loading="lazy" decoding="async" width="40" height="40" alt="{{ $comment->name ?: 'Kullanıcı' }} profil fotoğrafı">
                <span class="comments__time">{{ $comment->created ? \Carbon\Carbon::parse($comment->created)->diffForHumans() : '' }}</span>
                @if($comment->sabitli)
                    <span class="comment-featured-badge">Öne çıkarıldı</span>
                @endif
                <span class="comments__name" style="{{ $nameColor ? 'color: ' . e($nameColor) . ';' : '' }}">
                    {{ $author?->username ?? $comment->name }}
                    <span class="comment-level-badge sufbadge {{ $commentReward['class'] }} @if($staff) staff @endif" style="font-size: 12px; @if($staff) color: red; @endif">{{ $staff ? __('messages.words.staff') : $commentReward['label'] }} · Lv. {{ $level }}</span>
                </span>

            </div>


                <p class="comments__text">{{ $comment->content }}</p>
                <div class="comments__actions">
                    @php
                        $liked = auth()->check()
                            && $comment->likes->contains('user_id', auth()->id());
                    @endphp
                    <button class="comment-like {{ $liked ? 'is-liked' : '' }}" data-comment-id="{{ $comment->id }}" type="button" aria-pressed="{{ $liked ? 'true' : 'false' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 21H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3m0 11h9.5a2 2 0 0 0 1.94-1.52l1.5-6A2 2 0 0 0 18 11h-4l.55-3.31A2.29 2.29 0 0 0 12.29 5L7 10v11Z"/></svg>
                        <span class="comment-like__label">Beğen</span>
                        <strong class="comment-like__count">{{ $comment->likes_count }}</strong>
                    </button>
                    <button id="reply" onclick="replyComment({{$comment->id}})" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><polyline points="400 160 464 224 400 288" style="fill:none;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"></polyline><path d="M448,224H154C95.24,224,48,273.33,48,332v20" style="fill:none;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"></path></svg><span>{{ __('messages.words.reply') }}</span></button>
                    <button class="load-replies-btn" data-comment-id="{{$comment->id}}" type="button"><svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 4L12 20M12 20L18 14M12 20L6 14" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg><span>{{ getWord("showreplies", "words") }} ({{$comment->replies->count()}})</span></button>
                </div>
                <div id="reply_{{$comment->id}}" style="display: none;">
                    <form class="reviews__form mt-1 reply-form" style="background-color: rgba(18,18,18,0.2)">
                        <div class="row">
                            <input type="hidden" value="{{$comment->id}}" id="comid">
                            <div class="col-12">
                                <div class="sign__group">
                                    <textarea id="replyfield" name="reply" class="sign__textarea" placeholder="{{ __('messages.words.your-reply')  }}" required></textarea>
                                </div>
                            </div>
                            <div class="col-6">
                                <button type="button" class="sign__btn submit_reply">{{ __('messages.words.reply')  }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </li>
            <style>
                .divider{
                    border-left: 3px solid #f8f9fa;
                    height: 20px;
                    left: 50%;
                    position: relative;
                    margin-left: -3px;
                    top: 0;
                    margin-bottom: 20px;
                }
            </style>
            <div id="replyfields-<?=$comment["id"];?>">

            </div>
        @empty
            @php
                echo alert("warning",__('messages.words.nocomment'));
            @endphp
        @endforelse
    </div>
</div>
    </div>
    </div>
</div>
    </div>
