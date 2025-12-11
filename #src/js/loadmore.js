jQuery(function($){
	$('#loadmore').click(function(){
		if($(this).text() == "Еще статьи" || $(this).text() == "Загрузить ещё") {
		var tmptext = "Загружаю...";
		var newText = "Загрузить ещё";
		}
		else {
			var tmptext = "Завантажую...";
			var newText = "Завантажити більше";
		}
			$(this).text(tmptext); // изменяем текст кнопки, вы также можете добавить прелоадер
			var data = {
				'action': 'loadmore',
				'query': true_posts,
				'page': current_page
			};
			$.ajax({
				url: ajaxurl, // обработчик
				data: data, // данные
				type: 'POST', // тип запроса
				success: function (data) {
					if (data) {
						$('#loadmore').text(newText).before(data); // вставляем новые посты
						current_page++; // увеличиваем номер страницы на единицу
						const observer = lozad('[data-lazy]');
						observer.observe();
						if (current_page == max_pages) $("#loadmore").remove(); // если последняя страница, удаляем кнопку
					} else {
						$('#loadmore').remove(); // если мы дошли до последней страницы постов, скроем кнопку
					}
				}
			});
	});
});