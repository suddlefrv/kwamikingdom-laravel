function replyComment($commentid){
    $("#reply_" + $commentid).slideToggle();
}

$(document).on('click', '.comment-like', function () {
    const button = $(this);
    const commentId = button.data('comment-id');
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!token) {
        return;
    }

    button.prop('disabled', true).addClass('is-loading');
    $.ajax({
        type: 'POST',
        url: '/comment/' + commentId + '/like',
        headers: { 'X-CSRF-TOKEN': token },
        dataType: 'json',
        success: function (response) {
            button.toggleClass('is-liked', response.liked);
            button.attr('aria-pressed', response.liked ? 'true' : 'false');
            button.find('.comment-like__count').text(response.count);
        },
        error: function (xhr) {
            if (xhr.status === 401) {
                window.location.href = '/login';
            }
        },
        complete: function () {
            button.prop('disabled', false).removeClass('is-loading');
        }
    });
});

$(document).on('keydown', '.synopsis', function (event) {
    if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        $(this).trigger('click');
    }
});