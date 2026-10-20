function refreshUsers(){
    var $phps = "/admin/ajax/refresh-users";
    $("#userrefresh").html('<i class="fas fa-circle-notch fa-spin" style="color:#fff;"></i>');
    $("#userinsert").html("");
    $.ajax({
        type: "POST",
        url: $phps,
        data: {apikey: "fd3e5b6e6ca5882aad0be46bd6c1a36583ccee44"},
        dataType: 'json', // ÖNEMLİ: JSON olarak bekle
        success: function(ajaxData){
             setTimeout(() => {
                $("#userrefresh").html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21,11a1,1,0,0,0-1,1,8.05,8.05,0,1,1-2.22-5.5h-2.4a1,1,0,0,0,0,2h4.53a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4.77A10,10,0,1,0,22,12,1,1,0,0,0,21,11Z"></path></svg>');
                 if(ajaxData.status == false){
                     console.log("Minor Error");
                 }
                 ajaxData.array.forEach((e) =>
                     $("#userinsert").append('<tr>\n' +
                     '                                <td>\n' +
                     '                                    <div class="main__table-text">\n' +
                     '                                        <div class="sidebar__user-img">\n' +
                     '                                            <img src="https://gravatar.com/avatar/' + CryptoJS.MD5(e.email) + '" alt="">\n' +
                     '                                        </div>\n' +
                     '                                    </div>\n' +
                     '                                </td>\n' +
                     '                                <td>\n' +
                     '                                    <div class="main__table-text"><a href="#">' + e.username +  '</a></div>\n' +
                     '                                </td>\n' +
                     '                                <td>\n' +
                     '                                    <div class="main__table-text main__table-text--grey">' + e.email + '</div>\n' +
                     '                                </td>\n' +
                     '                                <td>\n' +
                     '                                    <div class="main__table-text">' + e.created + '</div>\n' +
                     '                                </td>\n' +
                     '                            </tr>'));
             }, 1000);

        }
    })
}
function deleteComment($id){
    var $phps = "/admin/ajax/deleteComment";
    if (confirm("Emin misiniz?")) {
        $.ajax({
            type: "POST",
            url: $phps,
            data: {id: $id},
            dataType: 'json', // ÖNEMLİ: JSON olarak bekle
            success: function (ajaxData) {
                if(ajaxData.status == false){
                    console.log("Bir Hata Var");
                    console.log("Err Description: " + ajaxData.message);
                }
                if(ajaxData.status == true){
                    window.location.assign("/admin/comments");
                }
            }
        });
        alert("İşlem gerçekleştirildi!");
    } else {
        alert("İşlem iptal edildi.");
    }
}



function deleteUser($id){
    var $phps = "../admin/helper/ajax/php/deleteUser.php";
    if (confirm("Emin misiniz?")) {
        $.ajax({
            type: "POST",
            url: $phps,
            data: {id: $id},
            success: function (results) {
                var ajaxData = jQuery.parseJSON(results);
                if(ajaxData.status == false){
                    console.log("Bir Hata Var");
                    console.log("Err Description: " + ajaxData.message);
                }
                if(ajaxData.status == true){
                    window.location.assign("/admin/users");
                }
            }
        });
        alert("İşlem gerçekleştirildi!");
    }
}
function deleteEpisode($id){
    $("#modal-delete").html(
        '<h6 class="modal__title">Bölüm Silinsin Mi?</h6>\n' +
        '\n' +
        '        <p class="modal__text">Bu bölüm tamamen silinecek! Emin Misin?</p>\n' +
        '\n' +
        '        <div class="modal__btns">\n' +
        '            <button class="modal__btn modal__btn--apply" onclick="confirmDelete(' + $id + ');" type="button">Sil Gitsin</button>\n' +
        '            <button class="modal__btn modal__btn--dismiss" type="button">Hayır Vazgeçtim</button>\n' +
        '        </div>'
    );
}

function deleteSeason($id){
    $("#modal-delete").html(
        '<h6 class="modal__title">Sezon Silinsin Mi?</h6>\n' +
        '\n' +
        '        <p class="modal__text">Bu Sezon tamamen silinecek! Emin Misin?</p>\n' +
        '\n' +
        '        <div class="modal__btns">\n' +
        '            <button class="modal__btn modal__btn--apply" onclick="confirmSeasonDelete(' + $id + ');" type="button">Sil Gitsin</button>\n' +
        '            <button class="modal__btn modal__btn--dismiss" type="button">Hayır Vazgeçtim</button>\n' +
        '        </div>'
    );
}

function confirmSeasonDelete($id){

    var $phps = "../admin/helper/ajax/php/deleteSeason.php";
    $.ajax({
        type: "POST",
        url: $phps,
        data: {id: $id},
        success: function (results) {
            var ajaxData = jQuery.parseJSON(results);
            if(ajaxData.status == false){
                console.log("Bir Hata Var");
                console.log("Err Description: " + ajaxData.message);
            }
            if(ajaxData.status == true){
                window.location.assign("/admin/seasons");
            }
        }
    });
}
function confirmDelete($id){

    var $phps = "../admin/helper/ajax/php/deleteEpisode.php";
    $.ajax({
        type: "POST",
        url: $phps,
        data: {id: $id},
        success: function (results) {
            var ajaxData = jQuery.parseJSON(results);
            if(ajaxData.status == false){
                console.log("Bir Hata Var");
                console.log("Err Description: " + ajaxData.message);
            }
            if(ajaxData.status == true){
                window.location.assign("/admin/episodes");
            }
        }
    });
}
function refreshEpisodes(){
    var $phps = "/admin/ajax/refresh-episodes";
    $("#episoderefresh").html('<i class="fas fa-circle-notch fa-spin" style="color:#fff;"></i>');
    $("#episodeinsert").html("");
    $.ajax({
        type: "POST",
        url: $phps,
        data: {apikey: "fd3e5b6e6ca5882aad0be46bd6c1a36583ccee44"},
        dataType: 'json', // ÖNEMLİ: JSON olarak bekle
        success: function(ajaxData){
            setTimeout(() => {
                $("#episoderefresh").html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21,11a1,1,0,0,0-1,1,8.05,8.05,0,1,1-2.22-5.5h-2.4a1,1,0,0,0,0,2h4.53a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4.77A10,10,0,1,0,22,12,1,1,0,0,0,21,11Z"></path></svg>');
                if(ajaxData.status == false){
                    console.log("Minor Error");
                }
                ajaxData.array.forEach((e) => $("#episodeinsert").append('<tr>\n' +
                    '                                <td>\n' +
                    '                                    <div class="main__table-text">' + e.id + '</div>\n' +
                    '                                </td>\n' +
                    '                                <td>\n' +
                    '                                    <div class="main__table-text"><a href="#">' + e.heading + '</a></div>\n' +
                    '                                </td>\n' +
                    '                                <td>\n' +
                    '                                    <div class="main__table-text">' + e.season + '</div>\n' +
                    '                                </td>\n' +
                    '                                <td>\n' +
                    '                                    ' + e.status + '\n' +
                    '                                </td>\n' +
                    '                            </tr>'));
            }, 1000);

        }
    });
}
