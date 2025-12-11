<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package meetAndEnjoy
 */

get_header();
?>

<?php $current_tax_id = get_queried_object()->term_id; ?>

<main id="primary" class="site-main">
	<?php
		$args = array(
			'post_type' => 'project',
			'posts_per_page' => get_option( 'posts_per_page' ),
			'orderby' => 'date',
			'order' => 'DESC',
			// 'orderby' => 'menu_order',
			// 'order' => 'DESC',
			'tax_query' => array(
				array(
					'taxonomy' => 'projects',
					'field'    => 'id',
					'terms'    => $current_tax_id
				)
			)
		);
		$project_post = new WP_Query( $args );
	?>
	<div class="taxonomy-projects" itemscope itemtype="http://schema.org/Blog">
		<div class="container-fluid">
			<?php if ( $project_post->have_posts() ) { ?>
				<div class="taxonomy-projects__heading">
					<div class="row g-0">
						<div class="col-lg-6">
							<?php the_archive_title( '<h1 class="taxonomy-projects__title">', '</h1>' ); ?>
						</div>
						<div class="col-lg-6">
							<?php the_archive_description( '<div class="taxonomy-projects__description" itemprop="description">', '</div>' ); ?>
						</div>
					</div>
				</div>
	
				<div id="loadmore-post" data-tax="projects" data-ppp="<?php echo get_option( 'posts_per_page' ); ?>" data-post_type="project" data-current_tax_id="<?php echo $current_tax_id; ?>" class="taxonomy-projects__row">
					<?php
						while( $project_post->have_posts() ) {
							$project_post->the_post();
						?>
							<?php get_template_part( 'template-parts/content', 'project' ); ?>
						<?php } wp_reset_postdata();
					?>
				</div>
	
			<?php } else {
				get_template_part( 'template-parts/content', 'none' );
			}
			?>	
		</div>	
	</div>
</main>

<?php get_footer(); ?>
