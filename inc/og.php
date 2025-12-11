<?php

// Поддержка Open Graph в WordPress

function add_opengraph_doctype( $output ) {
    return $output . ' xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml"';
}
add_filter('language_attributes', 'add_opengraph_doctype');

function insert_fb_in_head() {
    global $post;

   // og:site_name
   echo '<meta property="og:site_name" content="' . get_bloginfo('name') . '" />';
    // og:title
    if ( is_home() || is_front_page() ) {
		$title = get_the_title() . ' - ' . get_bloginfo( 'name' );
        echo '<meta property="og:title" content="' . $title . '" />';
	} elseif ( is_singular() ) {
		$title = get_the_title( get_queried_object_id() ) . ' - ' . get_bloginfo( 'name' );
		// fall back to description
		if ( empty( $title ) ) {
			$title = opengraph_default_description( null, 5 );
		}
        echo '<meta property="og:title" content="' . $title . '" />';
	} elseif ( is_author() ) {
		$author = get_queried_object();
		$title  = $author->display_name;
        echo '<meta property="og:title" content="' . $title . '" />';
	} elseif ( is_category() && single_cat_title( '', false ) ) {
		$title = single_cat_title( '', false ) . ' - ' . get_bloginfo( 'name' );
        echo '<meta property="og:title" content="' . $title . '" />';
	} elseif ( is_tag() && single_tag_title( '', false ) ) {
		$title = single_tag_title( '', false ) . ' - ' . get_bloginfo( 'name' );
        echo '<meta property="og:title" content="' . $title . '" />';
	} elseif ( is_archive() && get_post_format() ) {
		$title = get_post_format_string( get_post_format() ) . ' - ' . get_bloginfo( 'name' );
        echo '<meta property="og:title" content="' . $title . '" />';
	} elseif ( is_archive() && function_exists( 'get_the_archive_title' ) && get_the_archive_title() ) { // new in version 4.1 to get all other archive titles
		$title = get_the_archive_title() . ' - ' . get_bloginfo( 'name' );
        echo '<meta property="og:title" content="' . $title . '" />';
	}

    
    // og:url
    $url = ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    echo '<meta property="og:url" content="' . $url . '" />';

    

    if(is_page() || is_single() && has_post_thumbnail( $post->ID )) {
        $thumbnail_src = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), array(300, 300 ) );
        // echo '<meta property="og:image" itemprop="image" content="' . esc_attr( $thumbnail_src[0] ) . '" />';
        echo '<meta property="og:image" itemprop="image" content="' . esc_attr( $thumbnail_src[0] ) . '" />';
    }

    $taxonomy_prefix_catalog = 'catalog'; 
    $term_id_catalog = get_queried_object()->term_id;
    $term_id_prefixed_catalog = $taxonomy_prefix_catalog .'_'. $term_id_catalog;

    $image_catalog = get_field( 'image_catalog', $term_id_prefixed_catalog ); 

    if ( $image_catalog ) {
        echo '<meta property="og:image" itemprop="image" content="' . $image_catalog . '" />';
    }


    $taxonomy_prefix_projects = 'projects'; 
    $term_id_projects = get_queried_object()->term_id;
    $term_id_prefixed_projects = $taxonomy_prefix_projects .'_'. $term_id_projects;

    $image_projects = get_field( 'image_projects', $term_id_prefixed_projects );  
    if ( $image_projects ) {
        echo '<meta property="og:image" itemprop="image" content="' . esc_attr( $image_projects ) . '" />';
    }

// og:type
    // if ( is_singular( array( 'post', 'page' ) ) ) {
    //     echo '<meta property="og:type" content="article" />';
	// } elseif ( is_author() ) {
    //     echo '<meta property="og:type" content="profile" />';
	// } else {
        echo '<meta property="og:type" content="website" />';
	// }

    if(is_page() || is_single() && get_the_excerpt( $post->ID )) {
        echo '<meta property="og:description" content="' . strip_tags( strip_shortcodes( get_the_excerpt() ) ) . '" />';
    } elseif( is_archive() && function_exists( 'get_the_archive_description' ) && get_the_archive_description() ){
        echo '<meta property="og:description" content="' . strip_tags( strip_shortcodes( get_the_archive_description() ) ) . '" />';
    } elseif( is_category() && category_description() ){
        echo '<meta property="og:description" content="' . strip_tags( strip_shortcodes( category_description() ) ) . '" />';
    } else {
        echo '<meta property="og:description" content="' . strip_tags( strip_shortcodes( get_bloginfo( 'description' ) ) ) . '" />';
    }

    echo '<meta property="og:locale" content="' . get_locale() . '" />';
    echo '<meta property="twitter:card" name="twitter:card" content="summary_large_image">';


    echo '<meta property="og:updated_time" content="' . time() . '" />';

    echo '<meta property="article:published_time" name="article:published_time" content="' . get_the_time( 'c', $post->ID ) . '">';
    echo '<meta property="article:modified_time" name="article:modified_time" content="' . get_the_modified_time( 'c', $post->ID ) . '">';

}
add_action( 'wp_head', 'insert_fb_in_head', 5 );
// Источник: https://danilin.biz/open-graph-wordpress.htm