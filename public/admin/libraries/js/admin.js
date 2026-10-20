$(document).ready(function () {
	"use strict"; // start of use strict

	/*==============================
	Menu
	==============================*/
	$('.header__btn').on('click', function() {
		$(this).toggleClass('header__btn--active');
		$('.header').toggleClass('header--active');
		$('.sidebar').toggleClass('sidebar--active');
		$(this).attr('aria-expanded', $('.sidebar').hasClass('sidebar--active'));
	});

	$('.sidebar__nav-link:not([data-toggle="collapse"])').on('click', function() {
		$('.header__btn').removeClass('header__btn--active').attr('aria-expanded', 'false');
		$('.header').removeClass('header--active');
		$('.sidebar').removeClass('sidebar--active');
	});

	/*==============================
	Filter
	==============================*/
	$('.filter__item-menu li').each( function() {
		$(this).attr('data-value', $(this).text().toLowerCase());
	});

	$('.filter__item-menu li').on('click', function() {
		var text = $(this).text();
		var item = $(this);
		var id = item.closest('.filter').attr('id');
		$('#'+id).find('.filter__item-btn input').val(text);
	});

	/*==============================
	Tabs
	==============================*/
	$('.profile__mobile-tabs-menu li').each( function() {
		$(this).attr('data-value', $(this).text().toLowerCase());
	});

	$('.profile__mobile-tabs-menu li').on('click', function() {
		var text = $(this).text();
		var item = $(this);
		var id = item.closest('.profile__mobile-tabs').attr('id');
		$('#'+id).find('.profile__mobile-tabs-btn input').val(text);
	});

	/*==============================
	Modal
	==============================*/
	$('.open-modal').magnificPopup({
		fixedContentPos: true,
		fixedBgPos: true,
		overflowY: 'auto',
		type: 'inline',
		preloader: false,
		focus: '#username',
		modal: false,
		removalDelay: 300,
		mainClass: 'my-mfp-zoom-in',
	});

	$('.modal__btn--dismiss').on('click', function (e) {
		e.preventDefault();
		$.magnificPopup.close();
	});

	/*==============================
	Select2
	==============================*/
	$('#quality').select2({
		placeholder: "Choose quality",
		allowClear: true
	});
	$("#yetki").select2({
		placeholder: "Yetki Seç",
		allowClear: true
	});
	$('#season').select2({
		placeholder: "Choose quality",
		allowClear: true
	});
	$('#country').select2({
		placeholder: "Choose country / countries"
	});

	$('#genre').select2({
		placeholder: "Choose genre / genres"
	});

	$('#subscription, #rights').select2();

	/*==============================
	Upload cover
	==============================*/
	function readURL(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();

			reader.onload = function(e) {
				$('#form__img').attr('src', e.target.result);
			}
		
			reader.readAsDataURL(input.files[0]);
		}
	}

	$('#form__img-upload').on('change', function() {
		readURL(this);
	});

	$('#thumb').on('input', function() {
		var thumb = $.trim($(this).val());
		var preview = $('#season-cover-preview');
		var placeholder = $('#season-cover-placeholder');

		if (!preview.length) {
			return;
		}

		if (!thumb) {
			preview.attr('src', '').prop('hidden', true);
			placeholder.prop('hidden', false);
			return;
		}

		preview.attr('src', '/seasons/' + encodeURIComponent(thumb) + '.png')
			.off('load error')
			.on('load', function() {
				preview.prop('hidden', false);
				placeholder.prop('hidden', true);
			})
			.on('error', function() {
				preview.prop('hidden', true);
				placeholder.text('Bu anahtarla eşleşen kapak bulunamadı.').prop('hidden', false);
			});
	});

	$('#thumb').trigger('input');

	$('#thumbnail').on('input', function() {
		var thumbnail = $.trim($(this).val());
		var preview = $('#episode-thumbnail-preview');
		var placeholder = $('#episode-thumbnail-placeholder');

		if (!preview.length) {
			return;
		}

		if (!thumbnail) {
			preview.attr('src', '').prop('hidden', true);
			placeholder.text('Thumbnail anahtarını girince görsel burada görünür.').prop('hidden', false);
			return;
		}

		var previewPath = '/episodes/' + encodeURIComponent(thumbnail) + '/' + encodeURIComponent(thumbnail) + '.png';
		preview.attr('src', previewPath)
			.off('load error')
			.on('load', function() {
				preview.prop('hidden', false);
				placeholder.prop('hidden', true);
			})
			.on('error', function() {
				preview.prop('hidden', true);
				placeholder.text('Bu anahtarla eşleşen thumbnail bulunamadı.').prop('hidden', false);
			});
	});

	$('#thumbnail').trigger('input');

	/*==============================
	Upload video
	==============================*/
	$('.form__video-upload').on('change', function() {
		var videoLabel  = $(this).attr('data-name');

		if ($(this).val() != '') {
			$(videoLabel).text($(this)[0].files[0].name);
		} else {
			$(videoLabel).text('Upload video');
		}
	});

	/*==============================
	Upload gallery
	==============================*/
	$('.form__gallery-upload').on('change', function() {
		var length = $(this).get(0).files.length;
		var galleryLabel  = $(this).attr('data-name');

		if( length > 1 ){
			$(galleryLabel).text(length + " files selected");
		} else {
			$(galleryLabel).text($(this)[0].files[0].name);
		}
	});

	/*==============================
	Scrollbar
	==============================*/
	var Scrollbar = window.Scrollbar;

	if ($('.sidebar__nav').length) {
		Scrollbar.init(document.querySelector('.sidebar__nav'), {
			damping: 0.1,
			renderByPixels: true,
			alwaysShowTracks: true,
			continuousScrolling: true
		});
	}

	if ($('.dashbox__table-wrap--1').length) {
		Scrollbar.init(document.querySelector('.dashbox__table-wrap--1'), {
			damping: 0.1,
			renderByPixels: true,
			alwaysShowTracks: true,
			continuousScrolling: true
		});
	}

	if ($('.dashbox__table-wrap--2').length) {
		Scrollbar.init(document.querySelector('.dashbox__table-wrap--2'), {
			damping: 0.1,
			renderByPixels: true,
			alwaysShowTracks: true,
			continuousScrolling: true
		});
	}

	if ($('.dashbox__table-wrap--3').length) {
		Scrollbar.init(document.querySelector('.dashbox__table-wrap--3'), {
			damping: 0.1,
			renderByPixels: true,
			alwaysShowTracks: true,
			continuousScrolling: true
		});
	}

	if ($('.dashbox__table-wrap--4').length) {
		Scrollbar.init(document.querySelector('.dashbox__table-wrap--4'), {
			damping: 0.1,
			renderByPixels: true,
			alwaysShowTracks: true,
			continuousScrolling: true
		});
	}

	if ($('.main__table-wrap').length) {
		Scrollbar.init(document.querySelector('.main__table-wrap'), {
			damping: 0.1,
			renderByPixels: true,
			alwaysShowTracks: true,
			continuousScrolling: true
		});
	}

	/*==============================
	Bg
	==============================*/
	$('.section--bg').each( function() {
		if ($(this).attr("data-bg")){
			$(this).css({
				'background': 'url(' + $(this).data('bg') + ')',
				'background-position': 'center center',
				'background-repeat': 'no-repeat',
				'background-size': 'cover'
			});
		}
	});

});