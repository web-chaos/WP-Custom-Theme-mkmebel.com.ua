<?php
/**
 * Template Name: Home Page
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
	<?php if ( get_field( 'fullpagescroll' ) != 1 ) : ?>
		<div class="container-fluid">
			<div class="row g-0">
				<div class="col-12">
				<?php endif; ?>
					<div id="fullpage" class="is-animation">
						<?php
							while ( have_posts() ) :
								the_post();
								the_content();
							endwhile;
						?>
						<?php get_footer(); ?>
					</div>
	<?php if ( get_field( 'fullpagescroll' ) != 1 ) : ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
	</main>
	<?php if ( get_field( 'fullpagescroll' ) == 1 ) : ?>

		<script>
			document.addEventListener("DOMContentLoaded", function() {
				TweenMax.defaultEase = Linear.easeOut;
				
				var lastSection =- 1;
				new fullpage('#fullpage', {
					verticalCentered: true,
					licenseKey: '1A4E3E68-DD4943EB-B65EC6EE-7C639D0B',
					responsiveWidth: 768,
					// scrollingSpeed: 700,
					responsiveSlides: false,
					easingcss3: "ease",
					easingcss3: 'cubic-bezier(0.175, 0.885, 0.320, 1.05)',
					// easingcss3: 'cubic-bezier(0.175, 0.885, 0.320, 1.275)',

					// easing: "easeInOutCubic",
                    // easingcss3: "ease",					
					fitToSection: true,
					fitToSectionDelay: 1500,
					scrollingSpeed: 900,
					parallax: true,
                            parallaxOptions: {
                                type: "reveal",
                                percentage: 62,
                                property: "translate"
                            },
						afterRender: function(){

							let intViewportWidth = window.innerWidth;

							console.log('w1 ' + intViewportWidth);
							if( intViewportWidth > 768 ) {


								const title = document.querySelector(".block-mkbigimagetext .title");
								const dc = document.querySelector(".block-mkbigimagetext .dc");
								const desc = document.querySelector(".block-mkbigimagetext .desc");
								const bmb = document.querySelector(".block-mkbigimagetext .block-mkbigimagetext__buttons");

								const tl = new TimelineMax({ delay: 0.1 });
								setTimeout(function(){
										tl.fromTo(dc, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
											.fromTo(title, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
											.fromTo(desc, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
											.fromTo(bmb, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 });
								}, 1000);
							}
					},
					onLeave: function(origin, destination, direction){


						let intViewportWidth = window.innerWidth;

							console.log('w2 ' + intViewportWidth);

							if( intViewportWidth > 768 ) {


								const section = destination.item;
								const title = section.querySelectorAll(".title");
								const dc = section.querySelectorAll(".dc");
								const desc = section.querySelectorAll(".desc");
								const bmb = section.querySelectorAll(".block-mkbigimagetext__buttons");
								const play = section.querySelectorAll(".play");
								const link = section.querySelectorAll(".btn");
								const element = section.querySelectorAll(".element");

								const tl = new TimelineMax({ delay: 0.5 });
								const tl2 = new TimelineMax({ delay: 0.1 });

								if (destination.index === 0) {
									tl2.fromTo(dc, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
										.fromTo(title, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
										.fromTo(desc, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
										.fromTo(bmb, 0.1, { y: "50", opacity: 0 }, { y: "0", opacity: 1 });
								}

								if (destination.index === 1) {
									tl.fromTo(title, 0.25, { y: "50", opacity: 0 }, { y: "0", opacity: 1 });
								}

								if (destination.index === 2) {
									tl.fromTo(title, 0.25, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
										.fromTo(play, 0.25, { y: "50", opacity: 0 }, { y: "0", opacity: 1 })
										.fromTo(link, 0.25, { y: "50", opacity: 0 }, { y: "0", opacity: 1 });
								}
							}

						
						
					},
					afterSlideLoad: function(anchorLink, index, slideAnchor, slideIndex){
						console.log( 'anchorLink' + anchorLink );
						console.log( 'index' + index );
						console.log( 'slideAnchor' + slideAnchor );
						console.log( 'slideIndex' + slideIndex );
					},
					onSlideLeave: function(anchorLink, index, slideIndex, direction){
						console.log( 'anchorLink' + anchorLink );
						console.log( 'index' + index );
						console.log( 'slideAnchor' + slideAnchor );
						console.log( 'slideIndex' + slideIndex );
					}
				});

				jQuery(document).on('click', '.block-mkbigimagetext__next-section', function(e){
					e.preventDefault();
					fullpage_api.moveSectionDown();
				});
			});
		</script>
	<?php endif; ?>

