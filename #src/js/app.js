@@include('_jquery.fancybox.min.js');
@@include('_swiper-bundle.min.js');
@@include('_fullpage.min.js');
@@include('_select2.full.min.js');

document.addEventListener("DOMContentLoaded", function() {
    const $ = jQuery;
    console.log("DOM fully loaded and parsed");



    // var header = $('.header'),
	// scrollPrev = 0;

    // $(window).scroll(function() {
    //     var scrolled = $(window).scrollTop();
    
    //     if ( scrolled > 150 && scrolled > scrollPrev ) {
    //         header.addClass('out');
    //     } else {
    //         header.removeClass('out');
    //     }
    //     scrollPrev = scrolled;
    // });


    // var mywindow = $(window);
    // var mypos = mywindow.scrollTop();
    // var up = false;
    // var newscroll;
    // mywindow.scroll(function () {
    //     newscroll = mywindow.scrollTop();
    //     if (newscroll > mypos && !up) {
    //         // $('.header').stop().fadeOut(400);
    //         $('.header').addClass('hide');
    //         up = !up;
    //         console.log(up);
    //     } else if(newscroll < mypos && up) {
    //         // $('.header').stop().fadeIn(400);
    //         $('.header').removeClass('hide');
    //         up = !up;
    //     }
    //     mypos = newscroll;
    // });


    $(window).scroll(function() {
        var sticky = $('.header'),
            scroll = $(window).scrollTop();
            
        if (scroll >= 90) { 
            sticky.addClass('fixed'); }
        else { 
            sticky.removeClass('fixed');
        }
    });

    $(window).scroll(function() {
        var sticky = $('.single-object__header'),
            scroll = $(window).scrollTop();
            
        if (scroll >= 90) { 
            sticky.addClass('fixed'); }
        else { 
            sticky.removeClass('fixed');
        }
    });

    $('.single-project__bottom-up').on( 'click', function () {
        $('body,html').animate({
            scrollTop: 0
        }, 400);
        return false;
    });

    // $('.tax-filter__list').select2({
    //     minimumResultsForSearch: -1
    // });

    





    $(document).on('click', '.taxonomy-catalog__tab-active button', function (e) {
        e.preventDefault(); 
        $(this).next().slideToggle('fast');
    });

    $(document).on('click', '.taxonomy-catalog__tab-active ul li a', function (e) {
        // e.preventDefault(); 
        $('.taxonomy-catalog__tab-active ul').slideUp('fast');
    });

    $(document).on('click', function (e){ 
        var div = $(".taxonomy-catalog__tab-active .taxonomy-catalog__tab-select"); 
            if ( !div.is(e.target) && div.has(e.target).length === 0 && !e.target.matches('.taxonomy-catalog__tab-active .taxonomy-catalog__tab-select, .taxonomy-catalog__tab-active .taxonomy-catalog__tab-select *') ) {
            $('.taxonomy-catalog__tab-active ul').slideUp('fast');
        }
    });

    $(document).on('click', '.menu-toggle', function (e) {
        e.preventDefault(); 
        $('.overlay-nav').addClass('open');
        $('.nav').addClass('open');
    });

    $(document).on('click', '.nav__close', function (e) {
        e.preventDefault();
        $('.overlay-nav').removeClass('open');
        $('.nav').removeClass('open');
    });


    $('#calculationBtn-header').on('click', function (e) {
        e.preventDefault();
        $('.calc-form').addClass('open');
        $('.overlay').addClass('open');
    });
    
    $('#calculationBtn').on('click', function (e) {
        e.preventDefault();
        $('.calc-form').addClass('open');
        $('.overlay').addClass('open');
    });

    $('.calc-form__top-close').on('click', function (e) {
        e.preventDefault();
        $('.calc-form').removeClass('open');
        $('.overlay').removeClass('open');
    });

    $(document).on('click', function (e){ 
        var div = $(".calc-form"); 
            if ( !div.is(e.target) && div.has(e.target).length === 0 && !e.target.matches('.calc-form__container, .calc-form__container *') && !e.target.matches('#calculationBtn, #calculationBtn *') && !e.target.matches('#calculationBtn-header, #calculationBtn-header *') && !e.target.matches('.menu-toggle, .menu-toggle *') ) {
            div.removeClass('open');
            $('.overlay').removeClass('open');
        }
    });


    $(document).on('click', function (e){ 
        var div = $(".nav"); 
            if ( !div.is(e.target) && div.has(e.target).length === 0 && !e.target.matches('.nav, .nav *') && !e.target.matches('.menu-toggle, .menu-toggle *') ) {
            div.removeClass('open');
            $('.overlay-nav').removeClass('open');
        }
    });

    $(document).on('click', function (e){ 
        var div = $(".popupSuccess"); 
            if ( div.is(e.target) && div.has(e.target).length === 0 ) {
            div.removeClass('open');
        }
    });

    $('[data-fancybox]').fancybox({
        clickContent: false,
        mobile : {
            clickContent : "close",
            clickSlide : "close"
        },
        helpers:  {
            overlay: {
                closeClick: true
            }
        }
    });
    
    $('[data-fancybox="gallery"]').fancybox({
        thumbs : {
            autoStart   : true,                  // Display thumbnails on opening
            hideOnClose : true,                   // Hide thumbnail grid when closing animation starts
            //parentEl    : '.fancybox-thumbs',  // Container is injected into this element
            axis        : 'x'                     // Vertical (y) or horizontal (x) scrolling
        },
        clickContent: false,
        mobile : {
            clickContent : "close",
            clickSlide : "close"
        },
        helpers:  {
            overlay: {
                closeClick: true
            }
        },
        buttons: [
            "zoom",
            //"share",
            // "slideShow",
            //"fullScreen",
            //"download",
            // "thumbs",
            "close"
        ],
    });

});
