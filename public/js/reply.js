$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$(document).ready(function() {
    $(".submit_reply").click(function () {
        var form = $(this).closest('form');
        var $phps = "/comment/reply"; // doğru route burası
        var commentId = form.find('#comid').val();
        var replyText = form.find('#replyfield').val();
        var toastMixin = Swal.mixin({
            toast: true,
            icon: 'success',
            title: 'Tit',
            animation: false,
            position: 'top-right',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        $.ajax({
            type: "POST",
            url: $phps,
            data: {
                commentId: commentId,
                reply: replyText,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json', // ÖNEMLİ: JSON olarak bekle
            success: function (ajaxData) {
                if (ajaxData.status == false) {
                    toastMixin.fire({
                        icon: 'error',
                        animation: true,
                        title: ajaxData.message
                    });
                    return;
                }

                if (ajaxData.status == true) {
                    toastMixin.fire({
                        icon: 'success',
                        animation: true,
                        title: ajaxData.message
                    });

                    var sufData = ajaxData.data;

                    var hazirlanan = '' +
                        '<div class="divider"></div>\n' +
                        '<li class="comments__item comments__item--answer" id="reply-' + sufData.id + '">\n' +
                        '  <div class="comments__autor">\n' +
                        '    <img class="comments__avatar" src="' + sufData.avatar + '" loading="lazy" decoding="async" width="40" height="40" alt="' + sufData.username + ' profil fotoğrafı">\n' +
                        '    <span class="comments__time">' + sufData.date + '</span>\n' +
                        '    <span class="comments__name">' + sufData.username +
                        '      <p class="mt-2 col-1 sufbadge ' + (sufData.isStaff ? 'staff' : '') + '" style="font-size: 12px;' + (sufData.isStaff ? ' color: red;' : '') + '">' + sufData.role + '</p>' +
                        '    </span>\n' +
                        '  </div>\n' +
                        '  <p class="comments__text">' + sufData.reply + '</p>\n' +
                        '</li>';


                    $("#replyfields-" + sufData.commentid).append(hazirlanan);

                    $("#reply_" + commentId).slideToggle();
                    form[0].reset();
                    return;
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                toastMixin.fire({
                    icon: 'error',
                    animation: true,
                    title: 'Bir hata oluştu.'
                });
            }
        });
    });
});

$(document).ready(function() {
    $(".load-replies-btn").click(function () {
        var btn = $(this);
        var commentId = btn.data('comment-id');
        var container = $("#replyfields-" + commentId);

        // Zaten yüklenmişse sadece toggle yap
        if (btn.data('loaded')) {
            container.slideToggle();
            return;
        }

        $.ajax({
            type: "POST",
            url: "/replies/fetch",
            data: {
                commentId: commentId
            },
            success: function (response) {
                if (response.status) {
                    container.hide(); // İlk başta kapalı tut
                    container.empty(); // Temizle

                    $.each(response.data, function (index, reply) {
                        var replyHTML = '' +
                            '<div class="divider"></div>\n' +
                            '<li class="comments__item comments__item--answer" id="reply-' + reply.id + '">\n' +
                            '  <div class="comments__autor">\n' +
                            '    <img class="comments__avatar" src="' + reply.avatar + '" loading="lazy" decoding="async" width="40" height="40" alt="' + reply.username + ' profil fotoğrafı">\n' +
                            '    <span class="comments__time">' + reply.date + '</span>\n' +
                            '    <span class="comments__name">' + reply.username +
                            '      <p class="mt-2 col-1 sufbadge ' + (reply.isStaff ? 'staff' : '') + '" style="font-size: 12px;' + (reply.isStaff ? ' color: red;' : '') + '">' + reply.roleText + '</p>' +
                            '    </span>\n' +
                            '  </div>\n' +
                            '  <p class="comments__text">' + reply.reply + '</p>\n' +
                            '</li>';
                        container.append(replyHTML);
                    });

                    btn.data('loaded', true); // Bir daha ajax yapmasın
                    container.slideDown(); // Güzelce açsın
                }
            }
        });
    });
});


