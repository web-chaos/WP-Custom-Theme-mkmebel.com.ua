jQuery(document).ready(function($){
	var canBeLoaded = true, // this param allows to initiate the AJAX call only if necessary
		post_type = $('#loadmore-post').data( 'post_type' ),
		current_tax_id = $('#loadmore-post').data( 'current_tax_id' ),
		tax = $('#loadmore-post').data( 'tax' ),
		ppp = $('#loadmore-post').data( 'ppp' ),
	    bottomOffset = 2000; // the distance (in px) from the page bottom when you want to load more posts
		console.log(post_type);

	$(window).scroll(function(){
		var data = {
			'action': 'loadmore',
			'query': mk_project_loadmore_params.posts,
			'page' : mk_project_loadmore_params.current_page,
			'post_type' : post_type,
			'current_tax_id' : current_tax_id,
			'tax' : tax,
			'ppp' : ppp
		};
		if( $(document).scrollTop() > ( $(document).height() - bottomOffset ) && canBeLoaded == true ){
			$.ajax({
				url : mk_project_loadmore_params.ajaxurl,
				data:data,
				type:'POST',
				beforeSend: function( xhr ){
					// you can also add your own preloader here
					// you see, the AJAX call is in process, we shouldn't run it again until complete
					canBeLoaded = false; 
				},
				success:function(data){
					console.log('1');
					if( data ) {
						$('#loadmore-post').append( data ); // where to insert posts
						// $('#loadmore-post').find('article:last-of-type').after( data ); // where to insert posts
						canBeLoaded = true; // the ajax is completed, now we can run it again
						mk_project_loadmore_params.current_page++;

						console.log('2');
					}
					console.log('3');
				}
			});
		}
	});
});