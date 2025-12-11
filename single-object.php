<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package mk
 */

get_header();
?>
	<main class="single-object__container" itemscope itemtype="http://schema.org/Article">
		<div class="single-object__header">
			<time itemprop="datePublished" datetime="<?php echo get_the_date('Y-m-d'); ?>"></time>
			<div class="row g-0">
				<div class="col-6">
					<div class="single-object__header-logo"><?php the_custom_logo(); ?> </div>
				</div>
				<div class="col-6">
					<div class="single-object__header-right">
						<h1 itemprop="headline" class="single-object__header-title"><?php the_title(); ?></h1>
						<a href="<?php $cl = get_the_terms( get_the_ID(), 'catalog' ); echo get_term_link( $cl[0]->term_id ); ?>"class="single-object__header-btn"><svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1.41406" width="22" height="2" transform="rotate(45 1.41406 0)" fill="#B18765"/><rect x="16.9707" y="1.41418" width="22" height="2" transform="rotate(135 16.9707 1.41418)" fill="#B18765"/></svg></a>
					</div>
				</div>
			</div>
		</div>
		<div class="single-object__content">
			<div class="row g-0">
				<div class="col-md-6">
					<?php $gallery_ids = get_field( 'gallery' ); ?>
					<?php if ( $gallery_ids ) :  ?>
						<div class="single-object__gallery swiper-container">
							<div class="swiper-wrapper">
								<?php foreach ( $gallery_ids as $gallery_id ): ?>
									<div class="single-object__gallery-item swiper-slide">
										<a data-fancybox="gallery" href="<?php echo wp_get_attachment_image_url( $gallery_id, 'full' ); ?>">
											<picture>
												<source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $gallery_id, 'mk_custom_image_768_768' ); ?>">
												<img 
													itemprop="image"
													loading="lazy" 
													src="<?php echo wp_get_attachment_image_url( $gallery_id, 'mk_custom_image_1440_1440' ); ?>" 
													alt="<?php echo the_title(); ?>" 
												>
											</picture>
										</a>
									</div>
								<?php endforeach; ?>
							</div>
							<div class="swiper-pagination"></div>
							<div class="swiper-button-prev"></div>
							<div class="swiper-button-next"></div>
						</div>
						<script>
							document.addEventListener("DOMContentLoaded", function() {
								new Swiper('.swiper-container', {
									pagination: {
										el: '.swiper-pagination',
										clickable: true
									},
									navigation: {
										nextEl: '.swiper-button-next',
										prevEl: '.swiper-button-prev',
									},
								});
							});
						</script>
					<?php endif; ?>
				</div>
				<div class="col-md-6">
					<div class="single-object__product" itemprop="articleBody">
						<link itemprop="url" href="<?php the_permalink(); ?>">
						<div class="single-object__product-titlemob"><?php the_title(); ?></div>
						<div class="single-object__product-content">
							<div class="single-object__product-col">
								<?php if( get_field( 'size' ) ){ ?>
									<div class="single-object__product-size">
										<h2><?php echo esc_html__( 'Sizes:', 'mk' ); ?></h2>
										<p><?php the_field( 'size' ); ?></p>
									</div>
								<?php } ?>
								<div>
									<?php if( get_field( 'design_by' ) ){ ?>
										<div class="single-object__product-design single-object__desc">
											<h2><?php echo esc_html__( 'Product design:', 'mk' ); ?></h2>
											<p itemprop="author"><?php the_field( 'design_by' ); ?></p>
										</div>
									<?php } ?>
									<?php $project = get_field( 'project' ); ?>
									<?php if ( $project ) : ?>
										<div class="single-object__product-project single-object__desc">
											<h2><?php echo esc_html__( 'Implemented within the project:', 'mk' ); ?></h2>
											<a href="<?php echo esc_url( $project['url'] ); ?>" target="<?php echo esc_attr( $project['target'] ); ?>"><?php echo esc_html( $project['title'] ); ?></a>
										</div>
									<?php endif; ?>
								</div>
								</div>
								<div class="single-object__product-col">
									<?php if ( have_rows( 'attributes' ) ): ?>
										<div class="single-object__product-features">
										<h2><?php echo esc_html__( 'Product features:', 'mk' ); ?></h2>
										<?php while ( have_rows( 'attributes' ) ) : the_row(); ?>
											<?php if ( get_row_layout() == 'attribute' ) : ?>
												<p class="single-object__product-paragraf"><?php the_sub_field( 'text' ); ?></p>
											<?php endif; ?>
										<?php endwhile; ?>
									</div>
									<?php if( get_field( 'design_by' ) ){ ?>
										<div class="single-object__product-design single-object__mob">
											<h2><?php echo esc_html__( 'Product design:', 'mk' ); ?></h2>
											<p><?php the_field( 'design_by' ); ?></p>
										</div>
									<?php } ?>
									<?php $project = get_field( 'project' ); ?>
									<?php if ( $project ) : ?>
										<div class="single-object__product-project single-object__mob">
											<h2><?php echo esc_html__( 'Implemented within the project:', 'mk' ); ?></h2>
											<a href="<?php echo esc_url( $project['url'] ); ?>" target="<?php echo esc_attr( $project['target'] ); ?>"><?php echo esc_html( $project['title'] ); ?></a>
										</div>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						</div>
						<div class="single-object__product-bottom">
							<div>
								<?php if( get_theme_mod( 'mk_contact_telegram' ) ) { ?>
									<a href="<?php echo esc_html( get_theme_mod( 'mk_contact_telegram' ) ); ?>">telegram</a>
								<?php } ?>
								<?php if( get_theme_mod( 'mk_contact_vider' ) ) { ?>
									<a href="viber://chat?number=<?php echo esc_html( get_theme_mod( 'mk_contact_vider' ) ); ?>">viber</a>
								<?php } ?>
								<?php if( get_theme_mod( 'mk_contact_email' ) ) { ?>
									<a href="mailto:<?php echo esc_html( get_theme_mod( 'mk_contact_email' ) ); ?>">e-mail</a>
								<?php } ?>
							</div>
							<div>
								<button id='calculationBtn' class="single-object__product-button def-btn"><span><?php echo esc_html__( 'Application for miscalculation', 'mk' ); ?></span> <svg width="30" height="9" viewBox="0 0 30 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M25.3536 0L29.7071 4.35355L25.3536 8.70711L24.6464 8L27.7929 4.85355L0 4.85355V3.85355L27.7929 3.85355L24.6464 0.707107L25.3536 0Z" fill="#B18765"/></svg></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

<?php get_footer(); ?>