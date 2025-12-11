jQuery(document).ready(function ($) {

  
       
    //   $( "select" ).change( function(){
    //     console.log($(this).val());
    //   });




    $('.taxonomy-catalog__tab-active .tax-filter__list').change( function(event) {

        // $('.portfolio-taxonomy__filter a').removeClass('active');
        $(this).prop('selected', true);

        // Prevent default action - opening tag page
        if (event.preventDefault) {
            event.preventDefault();
        } else {
            event.returnValue = false;
        }

        // Get tag slug from title attirbute
        var selecetd_taxonomy = $(this).val(),
            selected_cat = $(this).parent().data('tax_id');

        // console.log($(this).data('tax_id'));
        console.log($(this).parent().data('tax_id'));

        // After user click on tag, fade out list of posts
        // $('.portfolio-taxonomy__folio-posts').fadeOut();
        $('.taxonomy-catalog__row > article').fadeOut();
        $('.taxonomy-catalog__row').addClass('spinner');

        data = {
            action: 'filter_posts', // function to execute
            afp_nonce: afp_vars.afp_nonce, // wp_nonce
            taxonomy: selecetd_taxonomy, // selected tag
            term: selected_cat, // selected tag
            };

        $.post( afp_vars.afp_ajax_url, data, function(response) {

            if( response ) {
                // Display posts on page
                $('.taxonomy-catalog__row').html( response );
                // Restore div visibility
                // $('.portfolio-taxonomy__folio-posts').fadeIn();
                $('.taxonomy-catalog__row').removeClass('spinner');
            };
        });
    });
});