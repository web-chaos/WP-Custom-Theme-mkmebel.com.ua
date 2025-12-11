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
	<div class="taxonomy-catalog" itemscope itemtype="http://schema.org/Blog">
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
								<?php the_archive_description( '<div class="taxonomy-catalog__description" itemprop="description">', '</div>' ); ?>
							</div>
						</div>
					</div>
				</div>

				<?php if ( have_rows( 'menu', $term_id_prefixed ) ) : ?>
					<div class="taxonomy-catalog__tab-row">
						<?php while ( have_rows( 'menu', $term_id_prefixed ) ) : the_row(); ?>
							<?php $left_category = get_sub_field( 'left_category' ); ?>
							<?php $term = get_term_by( 'id', $left_category, 'catalog' ); ?>
							<?php 

							$args = array(
								'parent' => $left_category,
								'hide_empty' => 0,
								'exclude' => '1', // ID рубрики, которую нужно исключить
								'hierarchical' => 0,
								'orderby' => 'ID',
								'taxonomy' => 'catalog', // таксономия, для которой нужны изображения
								'pad_counts' => false
								);

							$catlistLeft = get_categories($args);
							?>

							<?php $left_is_active = in_array($current_tax_id, array_column($catlistLeft, 'term_id')); ?>
							<?php if ( $term ) : ?>
								<div class="taxonomy-catalog__tab-col <?php if( $current_tax_id == $left_category || $left_is_active ) echo 'taxonomy-catalog__tab-active'; ?>" data-tax_id="<?php echo $catlistLeft[0]->term_id . '+' . $current_tax_id; ?>">
									<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>

									<div class="taxonomy-catalog__tab-select">
										<button type="button">
											<?php 
												if( $left_is_active ) {
													echo the_archive_title();
												} else {
													echo esc_html__( "Filter", 'mk' ); 
												}
											?>
										</button>
										<ul>
										<?php foreach($catlistLeft as $categories_item){ ?>
											<li><a data-test="<?php echo $categories_item->term_id; ?>" class="<?php if( $current_tax_id === $categories_item->term_id ) echo "taxonomy-catalog__tab-select-active"; ?>" href="<?php echo get_term_link( $categories_item->term_id, 'catalog' ); ?>"><?php echo $categories_item->name; ?></a></li>
										<?php } ?>
											
										</ul>
									</div>
								</div>
							<?php endif; ?>
							<?php $right_category = get_sub_field( 'right_category' ); ?>
							<?php $term = get_term_by( 'id', $right_category, 'catalog' ); ?>
							<?php 

							$args = array(
								'parent' => $right_category,
								'hide_empty' => 0,
								'exclude' => '1', // ID рубрики, которую нужно исключить
								'hierarchical' => 0,
								'orderby' => 'ID',
								'taxonomy' => 'catalog', // таксономия, для которой нужны изображения
								'pad_counts' => false
								);

							$catlistRight = get_categories($args);
							?>
							<?php $right_is_active = in_array($current_tax_id, array_column($catlistRight, 'term_id')); ?>

							<?php if ( $term ) : ?>
								<div class="taxonomy-catalog__tab-col <?php if( $current_tax_id == $right_category || $right_is_active ) echo 'taxonomy-catalog__tab-active'; ?>" data-tax_id="<?php echo $current_tax_id; ?>">
									<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>

									<div class="taxonomy-catalog__tab-select">
										<button type="button">
											<?php 
												if( $right_is_active ) {
													echo the_archive_title();
												} else {
													echo esc_html__( "Filter", 'mk' ); 
												}
											?>
										</button>
										<ul>
										<?php foreach($catlistRight as $categories_item){ ?>
											<li><a data-test="<?php echo $categories_item->term_id; ?>" class="<?php if( $current_tax_id === $categories_item->term_id ) echo "taxonomy-catalog__tab-select-active"; ?>" href="<?php echo get_term_link( $categories_item->term_id, 'catalog' ); ?>"><?php echo $categories_item->name; ?></a></li>
										<?php } ?>
											
										</ul>
									</div>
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
