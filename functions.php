<?php
/**
 * mk functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package mk
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

if ( ! function_exists( 'mk_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function mk_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on mk, use a find and replace
		 * to change 'mk' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'mk', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary', 'mk' ),
				'menu-2' => esc_html__( 'Language', 'mk' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'mk_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
		add_theme_support( 'html5', array(
			'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
		) );


		// Add support for default block styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		add_theme_support( 'responsive-embeds' );

		add_image_size( 'mk_custom_image_2880_1400', 2880, 1400, true );
		add_image_size( 'mk_custom_image_2666_1240', 2666, 1240, true );
		add_image_size( 'mk_custom_image_2664_620', 2664, 620, true );
		add_image_size( 'mk_custom_image_1908_1872', 1908, 1872, true );
		add_image_size( 'mk_custom_image_1902_888', 1902, 888, true );
		add_image_size( 'mk_custom_image_1440_1440', 1440, 1440, true );
		add_image_size( 'mk_custom_image_1272_1248', 1272, 1248, true );
		add_image_size( 'mk_custom_image_1140_535', 1140, 535, true );
		add_image_size( 'mk_custom_image_855_401', 855, 401, true );

		add_image_size( 'mk_custom_image_776_374', 776, 374, true );

		add_image_size( 'mk_custom_image_768_768', 768, 768, true );
		add_image_size( 'mk_custom_image_637_296', 637, 296, true );
		add_image_size( 'mk_custom_image_572_268', 572, 268, true );

	}
endif;
add_action( 'after_setup_theme', 'mk_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function mk_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'mk_content_width', 640 );
}
add_action( 'after_setup_theme', 'mk_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function mk_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'mk' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'mk' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'mk_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function mk_scripts() {

	global $wp_query; 

	wp_enqueue_style( 'mk-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION );
	wp_style_add_data( 'mk-style', 'rtl', 'replace' );

	// if( is_front_page() ){
		wp_enqueue_script( 'mk-TimelineMax', get_template_directory_uri() . '/js/TimelineMax.min.js', array(), _S_VERSION, true );
		wp_enqueue_script( 'mk-TweenMax', get_template_directory_uri() . '/js/TweenMax.min.js', array(), _S_VERSION, true );
	// }

	wp_enqueue_script( 'mk-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'mk-form', get_template_directory_uri() . '/js/form.js', array('jquery-core'), _S_VERSION, true );
	wp_enqueue_script( 'mk-app', get_template_directory_uri() . '/assets/js/app.js', array('jquery-core'), _S_VERSION, true );
	wp_localize_script( 'mk-app', 'misha', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ) ) );

	

	// wp_register_script( 'mk-loadmore', get_stylesheet_directory_uri() . '/js/project_loadmore_scroll.js', array('jquery-core'), _S_VERSION, true );
	// wp_localize_script( 'mk-loadmore', 'mk_project_loadmore_params', array(
	// 	'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php', // WordPress AJAX
	// 	'posts' => json_encode( $wp_query->query_vars ), // everything about your loop is here
	// 	'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
	// 	'max_page' => $wp_query->max_num_pages
	// ) );
	// wp_enqueue_script( 'mk-loadmore' );


	// wp_register_script( 
	// 	'true_loadmore', 
	// 	get_stylesheet_directory_uri() . '/js/loadmore.js', 
	// 	array( 'jquery' ),
	// 	time() // не кэшируем файл, убираем эту строчку после завершение разработки
	// );
 
	// wp_localize_script( 
	// 	'true_loadmore', 
	// 	'misha', 
	// 	array( 'ajaxurl' => admin_url( 'admin-ajax.php' ) )
	// );
 
	// wp_enqueue_script( 'true_loadmore' );




	// Enqueue script
	wp_register_script('mk-filter', get_template_directory_uri() . '/js/filter.js', array('jquery-core'), _S_VERSION, true);
	wp_enqueue_script('mk-filter');

	wp_localize_script( 'mk-filter', 'afp_vars', array(
			'afp_nonce' => wp_create_nonce( 'afp_nonce' ), // Create nonce which we later will use to verify AJAX request
			'afp_ajax_url' => admin_url( 'admin-ajax.php' ),
		)
	);


	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mk_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Customizer MK.
 */
require get_template_directory() . '/inc/theme-customizer.php';


/**
 * Gutenberg blocks
 */
require get_template_directory() . '/inc/gutenberg.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Post type Projects
 */
require get_template_directory() . '/inc/custom-post-type-projects.php';

/**
 * Post type Projects
 */
require get_template_directory() . '/inc/custom-post-type-catalog.php';

/**
 * Post type Projects
 */
require get_template_directory() . '/inc/send-mail.php';

require get_template_directory() . '/inc/og.php';


remove_action('wp_head', 'wp_generator');

function projectUpdateNumbers() {
    global $wpdb;
    $querystr = "SELECT $wpdb->posts.* FROM $wpdb->posts WHERE $wpdb->posts.post_status = 'publish' AND $wpdb->posts.post_type = 'project' ";
    $pageposts = $wpdb->get_results($querystr, OBJECT);
        $counts = 0 ;
if ($pageposts):
    foreach ($pageposts as $post):
        setup_postdata($post);
        $counts++;
        add_post_meta($post->ID, 'p_incr_number', $counts, true);
        update_post_meta($post->ID, 'p_incr_number', $counts);
    endforeach;
endif;
} 
 
add_action ( 'publish_post', 'projectUpdateNumbers' );
add_action ( 'deleted_post', 'projectUpdateNumbers' );
add_action ( 'edit_post', 'projectUpdateNumbers' );


add_filter( 'get_the_archive_title', 'mk_theme_archive_title' );
function mk_theme_archive_title( $title ) {
    if ( is_category() ) {
        $title = single_cat_title( '', false );
    } elseif ( is_tag() ) {
        $title = single_tag_title( '', false );
    } elseif ( is_author() ) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif ( is_post_type_archive() ) {
        $title = post_type_archive_title( '', false );
    } elseif ( is_tax() ) {
        $title = single_term_title( '', false );
    }

    return $title;
}

function mk_excerpt_length($length){
	return 80;
}
add_filter('excerpt_length', 'mk_excerpt_length');

add_filter('excerpt_more', function($more) {
	return '...';
});



// function true_loadmore() {
 
// 	$paged = ! empty( $_POST[ 'paged' ] ) ? $_POST[ 'paged' ] : 1;
// 	$paged++;
 
// 	$args = array(
// 		'post_type' => 'object',
// 		'paged' => $paged,
// 		'post_status' => 'publish'
// 	);
 
// 	query_posts( $args );
 
// 	while( have_posts() ) : the_post();
 
// 		get_template_part( 'template-parts/content', 'object' );
 
// 	endwhile;
 
// 	die;
 
// }



































function mk_project_loadmore_ajax_handler(){
 
	// prepare our arguments for the query
	// $args = json_decode( stripslashes( $_POST['query'] ), true );
	// $args['paged'] = $_POST['page'] + 1; // we need next page to be loaded
	// $args['post_status'] = 'publish';
	// // $args['post_type'] = $_POST['post_type'];

 
	// // it is always better to use WP_Query but not here
	// query_posts( $args );

	// $offset = $_POST["offset"];
	
	$args = array(
		'post_type' => $_POST["post_type"],
		'orderby' => 'date',
		'order' => 'DESC',
		'paged' => $_POST['page'] + 1,
		'offset ' => $_POST['page'] * $_POST['ppp'],
		'post_status' => 'publish',
		'tax_query' => array(
			array(
				'taxonomy' => $_POST["tax"],
				'field'    => 'id',
				'terms'    => $_POST["current_tax_id"]
			)
		)
	);

	$project_post = new WP_Query( $args );

		while( $project_post->have_posts() ): $project_post->the_post();
 
			get_template_part( 'template-parts/content', get_post_type() ); 
 
		endwhile;
		wp_reset_postdata();
	die;
}

add_action('wp_ajax_loadmore', 'mk_project_loadmore_ajax_handler'); // wp_ajax_{action}
add_action('wp_ajax_nopriv_loadmore', 'mk_project_loadmore_ajax_handler'); 



// Script for getting posts
function ajax_filter_get_posts( $taxonomy ) {

// Verify nonce
if( !isset( $_POST['afp_nonce'] ) || !wp_verify_nonce( $_POST['afp_nonce'], 'afp_nonce' ) )
	die('Permission denied');

$taxonomy = $_POST['taxonomy'];

if( $taxonomy ){
	// WP Query
	$args = array(
		// 'post_parent' => 14,
		'post_type' => 'object',
		'posts_per_page' => -1,
		'orderby' => 'date',
		'order' => 'DESC',
		'tax_query' => array(
			array(
				'taxonomy' => 'catalog',
				'field'    => 'id',
				'terms'    => $taxonomy
			)
		)
	);

} else {
	$args = array(
		'post_type' => 'object',
		'posts_per_page' => 10,
		'orderby' => 'date',
		'order' => 'DESC',
		// 'tax_query' => array(
		// 	array(
		// 		'taxonomy' => 'catalog',
		// 		'field'    => 'id',
		// 		'terms'    => $_POST["childcat"]
		// 	)
		// )
	);
}

$query = new WP_Query( $args );

if ( $query->have_posts() ) : while ( $query->have_posts() ) : $query->the_post(); ?>

<?php get_template_part( 'template-parts/content', 'object' ); ?>

<?php endwhile; ?>
<?php else: ?>
	ssss
<?php endif;

die();
}

add_action('wp_ajax_filter_posts', 'ajax_filter_get_posts');
add_action('wp_ajax_nopriv_filter_posts', 'ajax_filter_get_posts');

add_filter( 'big_image_size_threshold', '__return_false' );








// Add the custom columns to the book post type:
add_filter( 'manage_project_posts_columns', 'set_custom_edit_project_columns' );
function set_custom_edit_project_columns($columns) {
    unset( $columns['author'] );
    // $columns['project_code'] = __( 'Code', 'mk' );
	$columns = array(
		'cb' => $columns['cb'],
		'project_code' => __( 'Code' ),
		'title' => __( 'Title' ),
		'tags' => __( 'Tags' ),
		'taxonomy-projects' => __( 'Категория' ),
		'date' => __( 'Date' ),
	);

    return $columns;
}

// Add the data to the custom columns for the book post type:
add_action( 'manage_project_posts_custom_column' , 'custom_project_column', 10, 2 );
function custom_project_column( $column, $post_id ) {
    switch ( $column ) {

        case 'project_code' :
            $terms = get_field( 'procject_code_num', $post_id );
            if ( $terms )
                echo $terms;
            else
                _e( 'Добавьте код проекту' );
            break;

    }
}



// Add the custom columns to the book post type:
add_filter( 'manage_object_posts_columns', 'set_custom_edit_object_columns' );
function set_custom_edit_object_columns($columns) {
    unset( $columns['author'] );
    // $columns['project_code'] = __( 'Code', 'mk' );
	$columns = array(
		'cb' => $columns['cb'],
		'object_code' => __( 'Code' ),
		'title' => __( 'Title' ),
		'tags' => __( 'Tags' ),
		'taxonomy-catalog' => __( 'Категория' ),
		'date' => __( 'Date' ),
	);

    return $columns;
}

// Add the data to the custom columns for the book post type:
add_action( 'manage_object_posts_custom_column' , 'custom_object_column', 10, 2 );
function custom_object_column( $column, $post_id ) {
    switch ( $column ) {

        case 'object_code' :
            $terms = get_field( 'object_code_num', $post_id );
            if ( $terms )
                echo $terms;
            else
                _e( 'Добавьте код объекту' );
            break;

    }
}



//join postmeta for search
add_filter( 'posts_join', 'mk_post_object_posts_join');
function mk_post_object_posts_join($join){
    global $wpdb;
    if(is_search() && is_admin() && $_GET['post_type'] == 'object')
    {
     $join .= " LEFT JOIN $wpdb->postmeta ON $wpdb->posts.ID = $wpdb->postmeta.post_id ";
    }
     return $join;
}

//search [your_postmeta_key] for search string
add_filter( 'posts_where', 'mk_post_object_posts_where');
function mk_post_object_posts_where( $where )
{
    global $wpdb;
    if(is_search() && is_admin() && $_GET['post_type'] == 'object')
    {
        $searchstring = '%' . $wpdb->esc_like( $_GET['s'] ) . '%';
        //search [your_postmeta_key] as well
        $where .= $wpdb->prepare(" OR ($wpdb->postmeta.meta_key = 'object_code_num' AND $wpdb->postmeta.meta_value LIKE %s) ", $searchstring);   
    }
    return $where;
}

//group by post ID
add_filter( 'posts_groupby', 'mk_post_object_groupby', 10, 2 );
function mk_post_object_groupby ($groupby, $query) {

    global $wpdb;
    if(is_search() && is_admin() && $_GET['post_type'] == 'object')
    {
        $groupby = "{$wpdb->posts}.ID";
    }
    return $groupby;

}



//join postmeta for search
add_filter( 'posts_join', 'mk_post_project_posts_join');
function mk_post_project_posts_join($join){
    global $wpdb;
    if(is_search() && is_admin() && $_GET['post_type'] == 'project')
    {
     $join .= " LEFT JOIN $wpdb->postmeta ON $wpdb->posts.ID = $wpdb->postmeta.post_id ";
    }
     return $join;
}

//search [your_postmeta_key] for search string
add_filter( 'posts_where', 'mk_post_project_posts_where');
function mk_post_project_posts_where( $where )
{
    global $wpdb;
    if(is_search() && is_admin() && $_GET['post_type'] == 'project')
    {
        $searchstring = '%' . $wpdb->esc_like( $_GET['s'] ) . '%';
        //search [your_postmeta_key] as well
        $where .= $wpdb->prepare(" OR ($wpdb->postmeta.meta_key = 'procject_code_num' AND $wpdb->postmeta.meta_value LIKE %s) ", $searchstring);   
    }
    return $where;
}

//group by post ID
add_filter( 'posts_groupby', 'mk_post_project_groupby', 10, 2 );
function mk_post_project_groupby ($groupby, $query) {

    global $wpdb;
    if(is_search() && is_admin() && $_GET['post_type'] == 'project')
    {
        $groupby = "{$wpdb->posts}.ID";
    }
    return $groupby;

}