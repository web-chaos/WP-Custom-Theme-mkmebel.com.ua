<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mk
 */

?>

	<footer id="colophon" class="footer section fp-auto-height">
		<div class="container-fluid">
			<div class="footer__top">
				<div class="row g-0">
					<div class="col-6">
						<div class="footer__top-left">
							<?php if( get_theme_mod( 'mk_contact_instagram' ) ) { ?>
								<a target="_blank" href="<?php echo esc_html( get_theme_mod( 'mk_contact_instagram' ) ); ?>">instagram</a>
							<?php } ?>
							<?php if( get_theme_mod( 'mk_contact_facebook' ) ) { ?>
								<a target="_blank" href="<?php echo esc_html( get_theme_mod( 'mk_contact_facebook' ) ); ?>">facebook</a>
							<?php } ?>
						</div>
					</div>
					<div class="col-6">
						<div class="footer__top-right">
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
							<?php if( get_theme_mod( 'mk_contact_phone' ) ) { ?>
								<?php $phone = preg_replace("/[^0-9]/", "", get_theme_mod( 'mk_contact_phone' )); ?>
								<div>
									<a href="tel:<?php echo $phone; ?>"><?php echo esc_html( get_theme_mod( 'mk_contact_phone' ) ); ?></a>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
			<div class="footer__bottom">
				<div class="row g-0">
					<div class="col-md-6 footer__bottom-col">
						<div class="footer__bottom-copy">
							<span>© <?php echo date('Y'); ?> <?php echo esc_html__( 'MK. ALL RIGHTS RESERVED.', 'mk' ); ?></span>
							<span><?php echo esc_html__( 'EST. 2009', 'mk' ); ?></span>
						</div>
					</div>
					<div class="col-md-6 footer__bottom-col">
						<div class="footer__bottom-dev">
							<span><?php echo htmlspecialchars_decode( esc_html__( 'Furniture atelier <br>by Mykyta Kuznetsov', 'mk' ) ); ?></span>
							<span><?php echo esc_html__( 'design by go design', 'mk' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
</div>

<?php require get_template_directory() . '/inc/calculator-form.php'; ?>
<nav class="nav">
			<div class="nav__top">
				<div>
					<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-2',
								'menu_id'        => 'lang-menu',
							)
						);
					?>
				</div>
				<div>
					<span><?php echo esc_html__( 'Menu', 'mk' ); ?></span>
					<button class="nav__close"><svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1.41422" width="22" height="2" transform="rotate(45 1.41422 0)" fill="#B18765"/><rect x="16.9709" y="1.41418" width="22" height="2" transform="rotate(135 16.9709 1.41418)" fill="#B18765"/></svg></button>
				</div>
			</div>
			<div class="nav__content">
				<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
						)
					);
				?>
			</div>
			<div class="nav__bottom">
				<div class="nav__bottom-contact">
					<div>
						<?php if( get_theme_mod( 'mk_contact_email' ) ) { ?>
							<a href="mailto:<?php echo esc_html( get_theme_mod( 'mk_contact_email' ) ); ?>"><?php echo esc_html( get_theme_mod( 'mk_contact_email' ) ); ?></a>
						<?php } ?>
						<?php if( get_theme_mod( 'mk_contact_phone' ) ) { ?>
							<?php $phone = preg_replace("/[^0-9]/", "", get_theme_mod( 'mk_contact_phone' )); ?>
							<br><a href="tel:<?php echo $phone; ?>"><?php echo esc_html( get_theme_mod( 'mk_contact_phone' ) ); ?></a>
						<?php } ?>
					</div>
					<div>
						<?php if( get_theme_mod( 'mk_contact_instagram' ) ) { ?>
							<span class="nav__width"><a target="_blank" href="<?php echo esc_html( get_theme_mod( 'mk_contact_instagram' ) ); ?>">instagram</a></span>
						<?php } ?>
						<?php if( get_theme_mod( 'mk_contact_facebook' ) ) { ?>
							<span><a target="_blank" href="<?php echo esc_html( get_theme_mod( 'mk_contact_facebook' ) ); ?>">facebook</a></span>
						<?php } ?>
					</div>
				</div>
				<div class="nav__bottom-info">
					<div>
						<?php if( get_theme_mod( 'mk_contact_telegram' ) ) { ?>
							<a href="<?php echo esc_html( get_theme_mod( 'mk_contact_telegram' ) ); ?>">telegram</a>
						<?php } ?>
						<?php if( get_theme_mod( 'mk_contact_vider' ) ) { ?>
							<a href="viber://chat?number=<?php echo esc_html( get_theme_mod( 'mk_contact_vider' ) ); ?>">viber</a>
						<?php } ?>
					</div>
					<div class="nav__bottom-dev">
						<span class="nav__width"><?php echo esc_html__( 'EST. 2009', 'mk' ); ?></span>
						<span><?php echo htmlspecialchars_decode( esc_html__( 'Furniture atelier <br>by Mykyta Kuznetsov', 'mk' ) ); ?></span>
					</div>
				</div>
			</div>
		</nav>
<div class="overlay"></div>
<div class="overlay-nav"></div>
<?php if( get_theme_mod( 'mk_contact_form_success_title' ) || get_theme_mod( 'mk_header_success_contactformtext' ) ) { ?>
	<div class="popupSuccess">
		<div class="popupSuccess__container">
			<?php if( get_theme_mod( 'mk_contact_form_success_title' ) ) { ?>
				<div><?php echo htmlspecialchars_decode( get_theme_mod( 'mk_contact_form_success_title' ) ); ?></div>
			<?php } ?>
			<?php if( get_theme_mod( 'mk_header_success_contactformtext' ) ) { ?>
				<span><?php echo esc_html( get_theme_mod( 'mk_header_success_contactformtext' ) ); ?></div>
			<?php } ?>
		</div>
	</div>
<?php } ?>
<?php if( get_theme_mod( 'mk_contact_form_bot_title' ) || get_theme_mod( 'mk_header_bot_contactformtext' ) ) { ?>
	<div class="popupBot">
		<div class="popupBot__container">
			<?php if( get_theme_mod( 'mk_contact_form_bot_title' ) ) { ?>
				<div><?php echo htmlspecialchars_decode( get_theme_mod( 'mk_contact_form_bot_title' ) ); ?></div>
			<?php } ?>
			<?php if( get_theme_mod( 'mk_header_bot_contactformtext' ) ) { ?>
				<span><?php echo htmlspecialchars_decode( get_theme_mod( 'mk_header_bot_contactformtext' ) ); ?></div>
			<?php } ?>
		</div>
	</div>
<?php } ?>

<?php wp_footer(); ?>

</body>
</html>
