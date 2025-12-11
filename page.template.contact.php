<?php
/**
 * Template Name: Contact Page
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mk
 */

get_header();
?>

<main id="primary" class="site-main">
    <div id="fullpage">
        <?php the_content(); ?>

        <?php get_footer(); ?>
    </div>
</main>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    

        new fullpage('#fullpage', {
            verticalCentered: true,
            responsiveWidth: 800,
            // responsiveHeight: 0,
            responsiveSlides: false,
            // anchors: ['anchor1', 'anchor2', 'anchor3'],
            // menu: '#menu',
            // sectionsColor: ['#1bbc9b', '#4BBFC3', '#7BAABE']
        });
    });
</script>