<?php 

add_action('acf/init', 'ravart_acf_init_block_types');
function ravart_acf_init_block_types() {

	// register a slider block.
	acf_register_block_type(array(
		'name'              => 'mkbigimagetext',
		'title'             => __('MK Big Image and Text'),
		'description'       => __('A custom slider block.'),
		'render_template'   => 'template-parts/gutenberg/mk_big_image_text.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'image', 'text', 'mk' ),
        // 'enqueue_assets' 	=> function(){
		// 	wp_enqueue_style( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1' );
		// 		wp_enqueue_style( 'slick-theme', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1' );
		// 		wp_enqueue_script( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true );

		// 	wp_enqueue_script( 'block-slider', get_template_directory_uri() . '/template-parts/blocks/homeslider/homeslider.js', array('jquery'), '1.0.0', true );
        // }
	));


	//video
	acf_register_block_type(array(
		'name'              => 'mkvideo',
		'title'             => __('MK Video'),
		'description'       => __('A custom video block.'),
		'render_template'   => 'template-parts/gutenberg/mk_video.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'video', 'mk' ),
        // 'enqueue_assets' 	=> function(){
		// 	wp_enqueue_style( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1' );
		// 		wp_enqueue_style( 'slick-theme', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1' );
		// 		wp_enqueue_script( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true );

		// 	wp_enqueue_script( 'block-slider', get_template_directory_uri() . '/template-parts/blocks/homeslider/homeslider.js', array('jquery'), '1.0.0', true );
        // }
	));

	// last projects
	acf_register_block_type(array(
		'name'              => 'mklastprojects',
		'title'             => __('MK Last projects'),
		'description'       => __('A custom last projects block.'),
		'render_template'   => 'template-parts/gutenberg/mk_last_projects.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'project', 'проекты', 'mk' ),
        // 'enqueue_assets' 	=> function(){
		// 	wp_enqueue_style( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1' );
		// 		wp_enqueue_style( 'slick-theme', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1' );
		// 		wp_enqueue_script( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true );

		// 	wp_enqueue_script( 'block-slider', get_template_directory_uri() . '/template-parts/blocks/homeslider/homeslider.js', array('jquery'), '1.0.0', true );
        // }
	));


	// contact
	acf_register_block_type(array(
		'name'              => 'mkcontact',
		'title'             => __('MK Contact Block'),
		'description'       => __('A custom contact block.'),
		'render_template'   => 'template-parts/gutenberg/mk_contact.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'contact', 'контакты', 'mk' ),
        // 'enqueue_assets' 	=> function(){
		// 	wp_enqueue_style( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1' );
		// 		wp_enqueue_style( 'slick-theme', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1' );
		// 		wp_enqueue_script( 'slick', 'http://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true );

		// 	wp_enqueue_script( 'block-slider', get_template_directory_uri() . '/template-parts/blocks/homeslider/homeslider.js', array('jquery'), '1.0.0', true );
        // }
	));

	// mk_about_photo_text_block
	acf_register_block_type(array(
		'name'              => 'mkaboutphototextblock',
		'title'             => __('MK About text and photo'),
		'description'       => __('A custom text and photo block.'),
		'render_template'   => 'template-parts/gutenberg/mk_about_photo_text_block.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'text', 'about', 'photo', 'фото', 'текст', 'mk' ),
	)); 

	// single image
	acf_register_block_type(array(
		'name'              => 'mksingeimage',
		'title'             => __('MK Single Image'),
		'description'       => __('A custom image block.'),
		'render_template'   => 'template-parts/gutenberg/mk_single_image.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'image', 'photo', 'фото', 'mk' ),
	)); 

	// mk_project_info
	acf_register_block_type(array(
		'name'              => 'mkprojectinfo',
		'title'             => __('MK Project info'),
		'description'       => __('A custom project block.'),
		'render_template'   => 'template-parts/gutenberg/mk_project_info.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'info', 'project', 'инфо', 'проект', 'mk' ),
	)); 

	// mk_project_steps
	acf_register_block_type(array(
		'name'              => 'mkprojectsteps',
		'title'             => __('MK Project steps'),
		'description'       => __('A custom project steps block.'),
		'render_template'   => 'template-parts/gutenberg/mk_project_steps.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'step', 'project', 'шаги', 'проект', 'mk' ),
	)); 

	acf_register_block_type(array(
		'name'              => 'mkpartner',
		'title'             => __('MK Partners'),
		'description'       => __('A custom partner block.'),
		'render_template'   => 'template-parts/gutenberg/mk_partner.php',
		'category'          => 'mkblocks',
		'icon'              => '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 20 20"><path d="M2.2 1h15.5c.7 0 1.3.6 1.3 1.2v11.5c0 .7-.6 1.2-1.2 1.2H2.2c-.6.1-1.2-.5-1.2-1.1V2.2C1 1.6 1.6 1 2.2 1zM17 13V3H3v10h14zm-4-4s0-5 3-5v7c0 .6-.4 1-1 1H5c-.6 0-1-.4-1-1V7c2 0 3 4 3 4s1-4 3-4s3 2 3 2z" fill="#626262"/><path d="M4 17h12v2H4z" fill="#626262"/></svg>',
		'keywords'          => array( 'partners', 'партнеры', 'mk' ),
	)); 
}