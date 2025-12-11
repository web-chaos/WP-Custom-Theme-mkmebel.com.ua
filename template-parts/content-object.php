<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mk
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class('taxonomy-catalog__post'); ?> itemprop="blogPosts" itemscope itemtype="http://schema.org/BlogPosting">
	<header class="taxonomy-catalog__image">
		<a href="<?php the_permalink(); ?>">
		<?php $object_preveiw = get_field( 'object_preveiw', get_the_ID() ); ?>
			<?php if ( $object_preveiw ) : ?>
				<picture>
					<source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $object_preveiw, 'mk_custom_image_637_296' ); ?>">
					<img 
						itemprop="image" 
						loading="lazy" 
						src="<?php echo wp_get_attachment_image_url( $object_preveiw, 'mk_custom_image_1902_888' ); ?>" 
						alt="<?php echo the_title(); ?>" 
					>
				</picture>
			<?php endif; ?>
		</a>
	</header>
	<time itemprop="datePublished" datetime="<?php echo get_the_date('Y-m-d'); ?>"></time>
	<?php if( get_field( 'design_by' ) ){ ?>
		<div style="display: none;" itemprop="author">
			<?php the_field( 'design_by' ); ?>
		</div>
	<?php } ?>
	<div class="taxonomy-catalog__content">
		<a class="taxonomy-catalog__content-title" href="<?php the_permalink(); ?>" itemprop="headline">
			<?php the_title(); ?>
		</a>
	</div>
</article>
