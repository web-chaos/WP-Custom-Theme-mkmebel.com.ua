<?php
/**
 * Template Name: About Page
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

<main id="primary" class="site-main" itemscope itemtype="http://schema.org/Article">
	<div class="about-page__mainimage">
		<picture>
			<source media="(max-width: 720px)" srcset="<?php echo the_post_thumbnail_url( 'aboutMainImage720' ); ?>">
			<source srcset="<?php the_post_thumbnail_url( 'aboutMainImage1k' ); ?> 1x">
			<source srcset="<?php the_post_thumbnail_url( 'aboutMainImage2k' ); ?> 2x">
			<source srcset="<?php the_post_thumbnail_url( 'aboutMainImage3k' ); ?> 3x">
			<source srcset="<?php the_post_thumbnail_url( 'aboutMainImage4k' ); ?> 4x">
			<img 
				itemprop="image"
				loading="lazy" 
				src="<?php the_post_thumbnail_url( 'aboutMainImage2k' ); ?>" 
				alt="<?php the_title(); ?>"
			>
		</picture>
		<h1 itemprop="headline"><?php the_title(); ?></h1>
		<svg width="9" height="30" viewBox="0 0 9 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.70703 25.3536L4.35348 29.7071L-7.64485e-05 25.3536L0.70703 24.6464L3.85348 27.7929L3.85348 -2.12156e-07L4.85348 -1.68444e-07L4.85348 27.7929L7.99992 24.6464L8.70703 25.3536Z" fill="#B18765"/></svg>
	</div>
	<div itemprop="articleBody">
		<time itemprop="datePublished" datetime="<?php echo get_the_date('Y-m-d'); ?>"></time>
		<link itemprop="url" href="<?php the_permalink(); ?>">
		<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
		?>
	</div>
</main>

<?php get_footer(); ?>