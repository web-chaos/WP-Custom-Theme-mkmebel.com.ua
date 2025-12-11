<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mk
 */

?>

	<article id="post-<?php the_ID(); ?>" <?php post_class('taxonomy-projects__post'); ?> itemprop="blogPosts" itemscope itemtype="http://schema.org/BlogPosting">
		<div>
			<header class="taxonomy-projects__image">
				<a href="<?php the_permalink(); ?>">
				<?php $project_preview = get_field( 'project_preview', get_the_ID() ); ?>
				<?php if ( $project_preview ) : ?>
					<picture>
						<source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $project_preview, 'mk_custom_image_637_296' ); ?>">
						<img
							itemprop="image"  
							loading="lazy" 
							src="<?php echo wp_get_attachment_image_url( $project_preview, 'mk_custom_image_1902_888' ); ?>" 
							alt="<?php echo the_title(); ?>" 
						>
					</picture>
				<?php endif; ?>
				</a>
			</header>
			<time itemprop="datePublished" datetime="<?php echo get_the_date('Y-m-d'); ?>"></time>
			<?php if( get_field( 'project_author' ) ){ ?>
				<div style="display: none;" itemprop="author">
					<?php the_field( 'project_author' ); ?>
				</div>
			<?php } ?>
			<div class="taxonomy-projects__content">
				<div>
					<a class="taxonomy-projects__content-title" href="<?php the_permalink(); ?>" itemprop="headline">
						<?php echo preg_replace('/^(\w+)/isux', '<span>$1</span>', get_the_title()); ?>
					</a>
				</div>
				
				<div itemprop="description">
					<?php the_field( 'short_description_for_preview' ); ?>
				</div>
			</div>
		</div>
		<footer class="taxonomy-projects__footer">
			<?php $postCounter = get_post_meta( get_the_ID(), 'p_incr_number', true ); ?>
			<div class="taxonomy-projects__post-postorder"><?php if ( $postCounter > 9 ) { echo $postCounter; } else { echo "0" . $postCounter; } ?></div>
			<a class="taxonomy-projects__post-readmore" href="<?php the_permalink(); ?>"><?php echo esc_html__('Read more', 'mk'); ?> <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L5 5L1 1" stroke="#B18765"/></svg></a>
		</footer>
	</article>
