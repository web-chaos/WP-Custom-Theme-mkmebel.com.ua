jQuery(document).ready(function($){

	var form = $('.form-send-mail'),
	action = form.attr('action'),
	pattern = /^([a-z0-9_\.-])+@[a-z0-9-]+\.([a-z]{2,4}\.)?[a-z]{2,4}$/i;

	form.find('.req-field').addClass('empty-field');



	const Store = {
		files: [], // какое-то хранищие файлов, для примера так
	}

	function addFiles(files) {
		// добавляем файлы в общую кучу
		Store.files = Store.files.concat(files);

		console.log(Store.files);
	}


	function checkFileSize(files) {
		let total = 0;
		
		$.each(files, function (index, file){
			total += file.size;
		});

		return total <= 18874368;
	}

	function checkFileCount(files) {
		if (files.length >= 10) {
			return true;
		}
	}

	function clearText() {
		$('.calc-form__form-file-size').text('');
		$('.calc-form__form-file-error').text('');
		$('.calc-form__form-file-name').text('');
	}

	$("input[name=file]").on( 'change', function (e) {

		// если не выбрали файл и нажали отмену, то ничего не делать
		if (!e.target.files.length) {
			return;
		}
	
		
		
		// создаем новый массив с нашими файлами
		const files = Object.keys(e.target.files).map((i) => e.target.files[i]);
		addFiles(files); //добавляем файлы в хранилище

		// очищаем input, т.к. файл мы сохранили
		e.target.value = '';

		$.each(files, function (index, value){
			html = '<a data-index="' + index + '"><svg width="9" height="8" viewBox="0 0 9 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.32813 0.541019L4.78711 4.08204M4.78711 4.08204L1.54117 7.32797M4.78711 4.08204L8.03304 7.32797M4.78711 4.08204L1.24609 0.541019" stroke="#E5C1A4"/></svg>' + value.name + '</a>';
			$('.calc-form__form-file-name').append(html);
		});

		if ( !checkFileSize(files) ){
			$('html[lang="uk-UA"] .calc-form__form-file-error').html('<span>Перевищено розмір файлу</span>');
			$('html[lang="en-US"] .calc-form__form-file-error').html('<span>File size exceeded</span>');
			return;
		} else {
			$('.calc-form__form-file-error').text('');
		}
		
		
		if ( checkFileCount(Store.files) ){
			$('html[lang="uk-UA"] .calc-form__form-file-size').html('<span>Максимум 10 файлів</span>');
			$('html[lang="en-US"] .calc-form__form-file-size').html('<span>Maximum 10 files</span>');
			return;
		} else {
			$('.calc-form__form-file-size').text('');
		}
		

	});






	$(document).on('click', '.calc-form__form-file-name a', function(e){
		e.preventDefault();
		e.stopPropagation();

		Store.files.splice($(this).data('index'), 1);
		$(this).remove();

		if ( !checkFileSize(Store.files) ){
			$('html[lang="uk-UA"] .calc-form__form-file-error').html('<span>Перевищено розмір файлу</span>');
			$('html[lang="en-US"] .calc-form__form-file-error').html('<span>File size exceeded</span>');
		} else {
			$('.calc-form__form-file-error').text('');
		}
		
		
		if ( checkFileCount(Store.files) ){
			$('html[lang="uk-UA"] .calc-form__form-file-size').html('<span>Максимум 10 файлів</span>');
			$('html[lang="en-US"] .calc-form__form-file-size').html('<span>Maximum 10 files</span>');
		} else {
			$('.calc-form__form-file-size').text('');
		}
		

		console.log(Store.files);
	});

	function getFilesFormData(formData, files) {
		// const formData = new FormData();
	
		files.map((file, index) => {
			formData.append(`file${index + 1}`, file);
		});
	
		return formData;
	}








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

		if ( !checkFileSize(Store.files) ){
			$('html[lang="uk-UA"] .calc-form__form-file-error').html('<span>Перевищено розмір файлу</span>');
			$('html[lang="en-US"] .calc-form__form-file-error').html('<span>File size exceeded</span>');

			return;
		} else {
			$('.calc-form__form-file-error').text('');
		}
		
		if ( checkFileCount(Store.files) ){
			$('html[lang="uk-UA"] .calc-form__form-file-size').html('<span>Максимум 10 файлів</span>');
			$('html[lang="en-US"] .calc-form__form-file-size').html('<span>Maximum 10 files</span>');

			return;
		} else {
			$('.calc-form__form-file-size').text('');
		}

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

		getFilesFormData(formData, Store.files);


		console.log(formData);

		grecaptcha.ready(function () {
			grecaptcha.execute('6LcOopwdAAAAAAMl8eAM_Xzsuh2P8WwdSt0sse_E', { action: 'submit' }).then(function (token) {
				var recaptchaResponse = document.getElementById('token');
				recaptchaResponse.value = token;

						formData.append('token', token);

						$.ajax({
							type: 'POST',
							url: action,
							data: formData,
							contentType: false,
							processData: false,
							beforeSend: function (data) {
								// form.addClass('is-sending');
								$('.loader').addClass('open');
								$('.calc-form__form-submit').attr('disabled', 'disabled');
							},
							error: function (request, txtstatus, errorThrown) {
								console.log(request);
								console.log(txtstatus);
								console.log(errorThrown);
							},
							success: function (data, textStatus, jqXHR) {

								if ( data.success && data.om_score >= 0.9 ){
									console.log(data.success);
									console.log(data.om_score);
									clearField();
									clearText();
									$('.calc-form__form-submit').removeAttr('disabled');
									$('.loader').removeClass('open');
									showPopupGood();
								} else {
									console.log(data.success);
									console.log(data.om_score);
									clearField();
									clearText();
									$('.loader').removeClass('open');
									showPopupBot();
								}
								
							}
						});
						
		
			});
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

	function showPopupBot() {
		$('.calc-form').removeClass('open');
        $('.overlay').removeClass('open');
		$('.popupBot').addClass('open');

		setTimeout(function(){
			$('.popupBot').removeClass('open');
		}, 5000);
	}

	function hidePopupBot() {
		$('.calc-form').removeClass('open');
        $('.overlay').removeClass('open');
	}


	$(document).on('click', '.form-send-mail button[type="submit"]', function (e) {

		checkInput();

		var errorNum = form.find('.empty-field').length;

		if (errorNum > 0) {
			lightEmpty();
			e.preventDefault();
		}

	});

});