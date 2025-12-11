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
<?php
	$taxonomy_prefix = 'catalog';
	$term_id = $current_tax_id;
	$term_id_prefixed = $taxonomy_prefix .'_'. $term_id;
?>

<?php 

	$args = array(
		'parent' => $term_id,
		'hide_empty' => 0,
		'exclude' => '1', // ID рубрики, которую нужно исключить
		'hierarchical' => 0,
		'orderby' => 'ID',
		'taxonomy' => 'catalog', // таксономия, для которой нужны изображения
		'pad_counts' => false
		);

	$catlist = get_categories($args); ?>

	<select name="" id="">
		<?php foreach($catlist as $categories_item){ ?>

			<option value="<?php echo $categories_item->term_id; ?>"><?php echo $categories_item->name; ?></option>

		<?php } ?>
	</select>

<main id="primary" class="site-main">
	<?php
		$args = array(
			'post_type' => 'object',
			'posts_per_page' => get_option( 'posts_per_page' ),
			'orderby' => 'date',
			'order' => 'DESC',
			'tax_query' => array(
				array(
					'taxonomy' => 'catalog',
					'field'    => 'id',
					'terms'    => $current_tax_id
				)
			)
		);
		$project_post = new WP_Query( $args );
	?>
	<div class="taxonomy-catalog">
		<div class="container-fluid">

			<?php if ( $project_post->have_posts() ) { ?>
				<div class="taxonomy-catalog__heading">
					<div class="taxonomy-catalog__heading-row">
						<div class="row g-0">
							<div class="col-lg-6 col-md-6">
								<?php if( get_field( 'catalog_h1', $term_id_prefixed ) ){ ?>
									<h1 class="taxonomy-catalog__title"><?php the_field( 'catalog_h1', $term_id_prefixed ); ?></h1>
								<?php } else { ?>
									<?php the_archive_title( '<h1 class="taxonomy-catalog__title">', '</h1>' ); ?>
								<?php } ?>
							</div>
							<div class="col-lg-6 col-md-6">
								<?php the_archive_description( '<div class="taxonomy-catalog__description">', '</div>' ); ?>
							</div>
						</div>
					</div>
				</div>

				<?php if ( have_rows( 'menu', $term_id_prefixed ) ) : ?>
					<div class="taxonomy-catalog__tab-row">
						<?php while ( have_rows( 'menu', $term_id_prefixed ) ) : the_row(); ?>
							<?php $left_category = get_sub_field( 'left_category' ); ?>
							<?php $term = get_term_by( 'id', $left_category, 'catalog' ); ?>
							<?php if ( $term ) : ?>
								<div class="taxonomy-catalog__tab-col <?php if( $current_tax_id == $left_category ) echo 'taxonomy-catalog__tab-active'; ?>" data-tax_id="<?php echo $current_tax_id; ?>">
									<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>

									<select class="tax-filter__list" <?php if( $current_tax_id != $left_category ) echo 'disabled'; ?>>
										<option class="tax-filter__item"  value=""><?php echo esc_html__( "Filter", 'mk' ); ?></option>
										
										<?php
											$taxonomy = get_queried_object();
											$leftcol_ids = get_objects_in_term( $left_category, 'catalog' );
											if ( ! empty( $leftcol_ids ) && ! is_wp_error( $leftcol_ids ) ) {
												$tour_tags = wp_get_object_terms( $leftcol_ids, 'post_tag' );

												if ( ! empty( $tour_tags ) && ! is_wp_error( $tour_tags ) ) {
													foreach( $tour_tags as $tag ) { ?>
														<option class="tax-filter__item" data-tax_id="<?php echo $current_tax_id; ?>"  value="<?php echo $tag->slug; ?>"><?php echo $tag->name; ?></option>
													<?php } ?>
												<?php } ?>
										<?php } ?>

									</select>
								</div>
							<?php endif; ?>
							<?php $right_category = get_sub_field( 'right_category' ); ?>
							<?php $term = get_term_by( 'id', $right_category, 'catalog' ); ?>
							<?php if ( $term ) : ?>
								<div class="taxonomy-catalog__tab-col <?php if( $current_tax_id == $right_category ) echo 'taxonomy-catalog__tab-active'; ?>" data-tax_id="<?php echo $current_tax_id; ?>">
									<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>

									<select class="tax-filter__list" <?php if( $current_tax_id != $right_category ) echo 'disabled'; ?>>
										<option class="tax-filter__item" data-tax_id="" value=""><?php echo esc_html__( "Filter", 'mk' ); ?></option>
										<?php
											$taxonomy = get_queried_object();
											$rightcol_ids = get_objects_in_term( $right_category, 'catalog' );
											if ( ! empty( $rightcol_ids ) && ! is_wp_error( $rightcol_ids ) ) {
												$tour_tags = wp_get_object_terms( $rightcol_ids, 'post_tag' );

												if ( ! empty( $tour_tags ) && ! is_wp_error( $tour_tags ) ) {
													foreach( $tour_tags as $tag ) { ?>
														<option class="tax-filter__item" data-tax_id="<?php echo $current_tax_id; ?>" value="<?php echo $tag->slug; ?>">
															<?php echo $tag->name; ?>
														</option>
													<?php } ?>
												<?php } ?>
										<?php } ?>
									</select>
								</div>
							<?php endif; ?>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>
	
				<div id="loadmore-post" data-tax="catalog" data-ppp="<?php echo get_option( 'posts_per_page' ); ?>" data-post_type="object" data-current_tax_id="<?php echo $current_tax_id; ?>" class="taxonomy-catalog__row">
					<?php
						while( $project_post->have_posts() ) {
							$project_post->the_post();
						?>
							<?php get_template_part( 'template-parts/content', 'object' ); ?>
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
