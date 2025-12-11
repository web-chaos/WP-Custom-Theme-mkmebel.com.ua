jQuery(document).ready(function($){

	var form = $('.form-send-mail'),
	action = form.attr('action'),
	pattern = /^([a-z0-9_\.-])+@[a-z0-9-]+\.([a-z]{2,4}\.)?[a-z]{2,4}$/i;

	form.find('.req-field').addClass('empty-field');

	$("input[name=file]").on( 'change', function () {
		var thisName = $(this)[0].files;
		if( thisName.length > 0 && thisName[0].size < 18874368 ){
			$('.calc-form__form-file-name').text( thisName[0].name );
		} else {
			$('html[lang="uk-UA"] .calc-form__form-file-name').html('<span>Перевищено розмір файлу</span>');
			$('html[lang="en-US"] .calc-form__form-file-name').html('<span>File size exceeded</span>');
			
			return;
		}
	});

	function checkInput() {
		form.find('.req-field').each(function () {
			var el = $(this);
			if (el.hasClass('rf-mail')) {
				if (pattern.test(el.val())) {
					el.removeClass('empty-field');
				} else {
					el.addClass('empty-field');
				}
			} else if (el.val() != '') {
				el.removeClass('empty-field');
				el.parents('.field').removeClass('error');
                if (el.is ('select')) {
                    el.parents('.field').find('.select2-selection--single').removeClass('empty-field');
                }
			} else {
				el.addClass('empty-field');
				el.parents('.field').addClass('error');
                if (el.is ('select')) {
                	el.parents('.field').find('.select2-selection--single').addClass('empty-field');
                }
			}
		});
	}

	function lightEmpty() {
		form.find('.empty-field').addClass('rf-error');
		setTimeout(function () {
			form.find('.rf-error').removeClass('rf-error');
		}, 3000);
	}

	$(document).on('submit', '.form-send-mail', function (e) {
		e.preventDefault();

		var formData = new FormData();

		var titleInput = $("input[name=title]").val();
		if(titleInput.length > 0 ){
			formData.append('title', titleInput);
		}
		var linkInput = $("input[name=page_link]").val();
		if(linkInput.length > 0 ){
			formData.append('page_link', linkInput);
		}

		var nameInput = $("input[name=name]").val();
		if(nameInput.length > 0 ){
			formData.append('name', nameInput);
		} else {
			$("input[name=name]").addClass('notvalid');
		}

		var telInput = $("input[name=tel]").val();
		if(telInput.length > 0 ){
			formData.append('tel', telInput);
		} else {
			$("input[name=tel]").addClass('notvalid');
		}

		var emailInput = $("input[name=email]").val();
		if(emailInput.length > 0 ){
			formData.append('email', emailInput);
		} else {
			$("input[name=email]").addClass('notvalid');
		}

		var messageInput = $("textarea[name=message]").val();
		if(messageInput.length > 0 ){
			formData.append('message', messageInput);
		} else {
			$("textarea[name=message]").addClass('notvalid');
		}

		var fileInput = $("input[name=file]")[0].files;
		if( fileInput.length > 0 ){
			if( fileInput.length > 0 && fileInput[0].size < 18874368 ){
				$('.calc-form__form-file-name').text( fileInput[0].name );
				formData.append('file', fileInput[0]);
			} else {
				$('html[lang="uk"] .errorfile').text('Перевищено розмір файлу');
				$('html[lang="en-US"] .errorfile').text('File size exceeded');
	
				return;
			}
		} 
		// console.log(fileInput[0]);

		$.ajax({
			type: 'POST',
			url: action,
			data: formData,
			contentType: false,
            processData: false,
			beforeSend: function () {
				// form.addClass('is-sending');
			},
			error: function (request, txtstatus, errorThrown) {
				console.log(request);
				console.log(txtstatus);
				console.log(errorThrown);
			},
			success: function (data, textStatus, jqXHR) {
                clearField();
				showPopupGood();
			}
		});
	});

	function clearField() {
		form.find('input').val('');
		form.find('textarea').val('');
		form.removeClass('notvalid');
		$('.calc-form__form-file-name').text( '' );
	}

	function showPopupGood() {
		$('.calc-form').removeClass('open');
        $('.overlay').removeClass('open');
		$('.popupSuccess').addClass('open');

		setTimeout(function(){
			$('.popupSuccess').removeClass('open');
		}, 5000);
	}


	$(document).on('click', '.form-send-mail button[type="submit"]', function (e) {

		checkInput();

		var errorNum = form.find('.empty-field').length;

		if (errorNum > 0) {
			lightEmpty();
			e.preventDefault();
		}

	});




	// $(document).on('click', '.form-is-more button', function () {

	// 	form.find('input').val('');

	// 	form.find('textarea').val('');

	// 	form.removeClass('is-sending-complete');

	// });

});