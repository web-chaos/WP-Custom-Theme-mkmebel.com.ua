<?php get_header(); ?>
<main itemscope itemtype="http://schema.org/Article">
    <div class="single-project__mainimage">
		<picture>
			<source media="(max-width: 768px)" srcset="<?php echo the_post_thumbnail_url( 'mk_custom_image_768_768'  ); ?>">
			<img 
				itemprop="image"
				loading="lazy" 
				src="<?php the_post_thumbnail_url( 'mk_custom_image_2880_1400' ); ?>" 
				alt="<?php the_title(); ?>"
			>
		</picture>
		<h1 itemprop="headline"><?php the_title(); ?>
			<span class="single-project__post-counts">
				<?php $postCounter = get_post_meta( get_the_ID(), 'p_incr_number', true ); ?>
				<span class="single-project__post-postorder"><?php if ( $postCounter > 9 ) { echo $postCounter; } else { echo "0" . $postCounter; } ?></span>
				<span class="single-project__post-catcount">/ 
					<?php $postTermsCount = get_the_terms( $post->ID , 'projects' ); foreach ( $postTermsCount as $term ) { if ( $term->count > 9 ) { echo $term->count; } else { echo "0" . $term->count; } } ?>
				</span>
			</span>
		</h1>
		<time itemprop="datePublished" datetime="<?php echo get_the_date('Y-m-d'); ?>"></time>
		<link itemprop="url" href="<?php the_permalink(); ?>">
		<svg width="9" height="30" viewBox="0 0 9 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.70703 25.3536L4.35348 29.7071L-7.64485e-05 25.3536L0.70703 24.6464L3.85348 27.7929L3.85348 -2.12156e-07L4.85348 -1.68444e-07L4.85348 27.7929L7.99992 24.6464L8.70703 25.3536Z" fill="#B18765"/></svg>
        <div class="single-project__nextproject">
			<?php if( get_theme_mod( 'mk_project_tax_page' ) ) { ?>
				<a href="<?php echo esc_html( get_theme_mod( 'mk_project_tax_page' ) ); ?>" ><?php echo esc_html__( 'All projects', 'mk' ); ?></a>
			<?php } ?>
		</div>
	</div>
    
	<div class="single-project__container" itemprop="articleBody">
		<section class="block-mkprojectinfo">
			<div class="block-mkprojectinfo__col">
				<?php if( get_field( 'title' ) ) { ?>
				<div class="block-mkprojectinfo__title">
					<?php the_field( 'title' ); ?>

					<?php if( get_theme_mod( 'mk_project_tax_page' ) ) { ?>
						<a href="<?php echo esc_html( get_theme_mod( 'mk_project_tax_page' ) ); ?>" ><?php echo esc_html__( 'All projects', 'mk' ); ?><svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L5 5L1 1" stroke="#B18765"/></svg></a>
					<?php } ?>
					
				</div>
				<?php } ?>
				<?php if( get_field( 'year' ) ) { ?>
				<div class="block-mkprojectinfo__year d-900"><?php the_field( 'year' ); ?></div>
				<?php } ?>
			</div>
			<div class="block-mkprojectinfo__col">
				<?php if( get_field( 'description' ) ){ ?>
				<div class="block-mkprojectinfo__text"><?php the_field( 'description' ); ?></div>
				<?php } ?>
				<div class="block-mkprojectinfo__info">
					<?php if( get_field( 'year' ) ){ ?>
					<div class="block-mkprojectinfo__year m-900"><?php the_field( 'year' ); ?></div>
					<?php } ?>
					<?php if( get_field( 'project_author' ) ){ ?>
					<div class="block-mkprojectinfo__author">
						<span><?php echo esc_html__( 'Project author:', 'mk' ); ?></span><br>
						<span itemprop="author"><?php the_field( 'project_author' ); ?></span>
					</div>
					<?php } ?>
					<?php if( get_field( 'project_area' ) ){ ?>
					<div class="block-mkprojectinfo__area">
						<span><?php echo esc_html__( 'Area:', 'mk' ); ?></span>
						<?php the_field( 'project_area' ); ?>
					</div>
					<?php } ?>
					<?php if( get_field( 'location' ) ){ ?>
					<div class="block-mkprojectinfo__location">
						<span><?php echo esc_html__( 'Location:', 'mk' ); ?></span>
						<?php the_field( 'location' ); ?>
					</div>
					<?php } ?>
					<?php if( get_field( 'project_term' ) ){ ?>
					<div class="block-mkprojectinfo__term">
						<span><?php echo esc_html__( 'The term of furniture production - ', 'mk' ); ?></span>
						<?php the_field( 'project_term' ); ?>
					</div>
					<?php } ?>
				</div>
			</div>
		</section>
		
<?php if ( have_rows( 'steps' ) ){ ?>
	<?php $id = 0; while ( have_rows( 'steps' ) ) : the_row(); $id++; ?>
		<?php if ( get_row_layout() == 'step_content' ) { ?>

		<?php $big_photo = get_sub_field( 'big_photo' ); ?>
		<?php if ( $big_photo ) { ?>
			<div class="block-mksingeimage">
				<div class="block-mksingeimage__image">
					<?php if( is_admin() ){ ?>
						<img 
							src="<?php echo esc_url( $big_photo['url'] ); ?>" 
							alt="<?php echo esc_attr( $big_photo['alt'] ); ?>"
							title="<?php echo esc_attr( $big_photo['title'] ); ?>"
						>
					<?php } else { ?>
						<a data-fancybox href="<?php if ( $big_photo['original_image'] != NULL ){ echo $big_photo['original_image']['url']; } else { echo $big_photo['url']; } ?>">
							<picture>
								<source media="(max-width: 768px)" srcset="<?php echo esc_url( $big_photo['sizes']['mk_custom_image_776_374'] ); ?>">
								<img 
									loading="lazy" 
									src="<?php echo esc_url( $big_photo['sizes']['mk_custom_image_2666_1240'] ); ?>" 
									alt="<?php echo esc_attr( $big_photo['alt'] ); ?>"
									title="<?php echo esc_attr( $big_photo['title'] ); ?>"
								>
							</picture>
						</a>
					<?php } ?>
				</div>
			</div>
		<?php } ?>
		
		<?php $video = get_sub_field( 'video' ); ?>
		<?php if ( $video ){ ?>
		<?php $video_poster = get_sub_field( 'video_poster' ); ?>
		<section class="block-mkvideo" style="background-image: url(<?php if ( $video_poster ) echo wp_get_attachment_image_url( $video_poster, 'full' ); ?>)">
			<div class="block-mkvideo__poster">
				<svg class="block-mkvideo__play"  data-fancybox data-width="1000" data-height="563" href="<?php echo '#block-mkvideo-video' . $id; ?>" width="90" height="90" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="45" cy="45" r="44.5" stroke="#B18765"/><path d="M54 45L40.5 52.7942L40.5 37.2058L54 45Z" fill="#B18765"/></svg>
			</div>
		</section>
			<?php $url = wp_get_attachment_url( $video ); ?>
			<div id="<?php echo 'block-mkvideo-video' . $id; ?>" class="block-mkvideo__video" style="display:none">
				<video width="100%" height="100%" preload="auto" muted="muted" controls="controls" autoplay loop>
					<source src="<?php echo esc_url( $url ); ?>" type="video/mp4">
				</video>
			</div>
		<?php } ?>

		<div class="block-mkprojectsteps">
			<div class="block-mkprojectsteps__col">
				<?php $first_photo = get_sub_field( 'first_photo' ); ?>
				<?php if ( $first_photo ) { ?>
					<div class="block-mkprojectsteps__bigimage">
						<?php if( is_admin() ){ ?>
							<img 
								src="<?php echo esc_url( $first_photo['url'] ); ?>" 
								alt="<?php echo esc_attr( $first_photo['alt'] ); ?>"
								title="<?php echo esc_attr( $first_photo['title'] ); ?>"
							>
						<?php } else { ?>
							<a data-fancybox href="<?php if ( $first_photo['original_image'] != NULL ){ echo $first_photo['original_image']['url']; } else { echo $first_photo['url']; } ?>">
								<picture>
									<source media="(max-width: 768px)" srcset="<?php echo esc_url( $first_photo['sizes']['mk_custom_image_768_768'] ); ?>">
									<img 
										loading="lazy" 
										src="<?php echo esc_url( $first_photo['sizes']['mk_custom_image_1272_1248'] ); ?>" 
										alt="<?php echo esc_attr( $first_photo['alt'] ); ?>"
										title="<?php echo esc_attr( $first_photo['title'] ); ?>"
									>
								</picture>
							</a>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
			<div class="block-mkprojectsteps__col">
				<div class="block-mkprojectsteps__text">
					<?php if( get_sub_field( 'step_number' ) ) { ?>
					<span><?php the_sub_field( 'step_number' ); ?></span>
					<?php } ?>
					<?php if( get_sub_field( 'text_1' ) ) { ?>
					<div class="block-mkprojectsteps__text1"><?php the_sub_field( 'text_1' ); ?></div>
					<?php } ?>
				</div>
				<?php $photo_under_text_1 = get_sub_field( 'photo_under_text_1' ); ?>
				<?php if ( $photo_under_text_1 ) { ?>
					<div class="block-mkprojectsteps__underimage">
						<?php if( is_admin() ){ ?>
							<img 
								src="<?php echo esc_url( $photo_under_text_1['url'] ); ?>" 
								alt="<?php echo esc_attr( $photo_under_text_1['alt'] ); ?>"
								title="<?php echo esc_attr( $photo_under_text_1['title'] ); ?>"
							>
						<?php } else { ?>
							<a data-fancybox href="<?php if ( $photo_under_text_1['original_image'] != NULL ){ echo $photo_under_text_1['original_image']['url']; } else { echo $photo_under_text_1['url']; } ?>">
								<picture>
									<source media="(max-width: 768px)" srcset="<?php echo esc_url( $photo_under_text_1['sizes']['mk_custom_image_776_374'] ); ?>">
									<img 
										loading="lazy" 
										src="<?php echo esc_url( $photo_under_text_1['sizes']['mk_custom_image_855_401'] ); ?>" 
										alt="<?php echo esc_attr( $photo_under_text_1['alt'] ); ?>"
										title="<?php echo esc_attr( $photo_under_text_1['title'] ); ?>"
									>
								</picture>
							</a>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
			<div class="block-mkprojectsteps__col col-reverse">
				<div class="block-mkprojectsteps__text">
					<?php if( get_sub_field( 'next_step_number' ) ) { ?>
					<span><?php the_sub_field( 'next_step_number' ); ?></span>
					<?php } ?>
					<?php if( get_sub_field( 'text_2' ) ) { ?>
					<div class="block-mkprojectsteps__text2"><?php the_sub_field( 'text_2' ); ?></div>
					<?php } ?>
				</div>
					
			</div>
			<div class="block-mkprojectsteps__col">
			<?php $small_photo = get_sub_field( 'small_photo' ); ?>
				<?php if ( $small_photo ) { ?>
					<div class="block-mkprojectsteps__smallimage">
						<?php if( is_admin() ){ ?>
							<img 
								src="<?php echo esc_url( $small_photo['url'] ); ?>" 
								alt="<?php echo esc_attr( $small_photo['alt'] ); ?>"
								title="<?php echo esc_attr( $small_photo['title'] ); ?>"
							>
						<?php } else { ?>
							<a data-fancybox href="<?php if ( $small_photo['original_image'] != NULL ){ echo $small_photo['original_image']['url']; } else { echo $small_photo['url']; } ?>">
								<picture>
									<source media="(max-width: 768px)" srcset="<?php echo esc_url( $small_photo['sizes']['mk_custom_image_776_374'] ); ?>">
									<img 
										loading="lazy" 
										src="<?php echo esc_url( $small_photo['sizes']['mk_custom_image_1902_888'] ); ?>" 
										alt="<?php echo esc_attr( $small_photo['alt'] ); ?>"
										title="<?php echo esc_attr( $small_photo['title'] ); ?>"
									>
								</picture>
							</a>
						<?php } ?>
					</div>
				<?php } ?>
				
			</div>
		</div>
		<?php } ?>
	<?php endwhile; ?>
		<div class="block-mkprojectsteps__other">
			<?php echo get_next_post_link( '%link', esc_html__( 'Next project', 'mk' ), '', '', 'projects' ); ?>
		</div>
<?php } ?>


















		<div class="single-project__bottom">
			<div class="single-project__bottom-col">
				<div class="single-project__bottom-more">
					<p><?php echo htmlspecialchars_decode( esc_html__( 'More about <br>MK production', 'mk' ) ); ?></p>
					<?php if( get_theme_mod( 'mk_project_production_page' ) ) { ?>
						<a class="single-project__bottom-morelink" href="<?php echo get_permalink( esc_html( get_theme_mod( 'mk_project_production_page' ) ) ); ?>"><?php echo esc_html__( 'More single project', 'mk' ); ?> <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L5 5L1 1" stroke="#B18765"/></svg></a>
						<?php } ?>
				</div>
			</div>
			<div class="single-project__bottom-col">
				<p><?php echo esc_html__( 'We make cabinet and upholstered furniture according to the individual design of the client, taking into account all the wishes of the customer. We provide a full range of interior furnishing services: furniture design, development of drawings, measurement of premises, production of products, delivery, assembly and installation.', 'mk' ); ?></p>
				<button id='calculationBtn' class="single-project__bottom-button def-btn"><span><?php echo esc_html__( 'Send a request for a miscalculation', 'mk' ); ?></span> <svg width="30" height="9" viewBox="0 0 30 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M25.3536 0L29.7071 4.35355L25.3536 8.70711L24.6464 8L27.7929 4.85355L0 4.85355V3.85355L27.7929 3.85355L24.6464 0.707107L25.3536 0Z" fill="#B18765"/></svg></button>
					<button class="single-project__bottom-up"><?php echo esc_html__( 'To top', 'mk' ); ?> <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 16L14 12L10 16" stroke="#B18765"/><circle cx="14" cy="14" r="13.5" stroke="#B18765"/></svg></button>
			</div>
		</div>
	</div>
</main>

<?php get_footer(); ?>