<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mk
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<script async src="https://www.google.com/recaptcha/api.js?render=6LcOopwdAAAAAAMl8eAM_Xzsuh2P8WwdSt0sse_E"  defer></script>
	<meta name="theme-color" content="#212025">
	<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Formular-Bold.woff2" as="font" type="font/woff2" crossorigin="">
	<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Formular-Light.woff2" as="font" type="font/woff2" crossorigin="">
	<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Formular-Medium.woff2" as="font" type="font/woff2" crossorigin="">
	<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Formular.woff2" as="font" type="font/woff2" crossorigin="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="wrapper">
	<header id="masthead" class="header">
		<div class="container-fluid">
			<div class="row align-items-center">
				<div class="col-6 header__col">
					<div class="header__logo"><?php the_custom_logo(); ?></div>
				</div>
				<div class="col-6 header__col <?php if( !get_theme_mod( 'mk_header_show_popup' ) ) echo 'header__col-right'; ?>">
					<div class="header__info">
						<?php if( get_theme_mod( 'mk_header_show_popup' ) ) { ?>
							<div><button id="calculationBtn-header" class="header__info-showpopup button-line"><?php echo esc_html__( 'Submit an application', 'mk' ); ?></button></div>
						<?php } ?>
						<div>
							<?php if( get_theme_mod( 'mk_header_show_popup' ) ){ ?>
								<a href="<?php echo get_the_permalink( get_theme_mod( 'mk_header_contact_page' ) ); ?>"><?php echo get_the_title( get_theme_mod( 'mk_header_contact_page' ) ); ?></a>
							<?php } ?>
							<button class="menu-toggle" >
								<span>
									<span></span>
									<span></span>
								</span>
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	
	<?php if( get_theme_mod( 'mk_header_contactform' ) ){ ?>
		<div class="mk_header_contactform">
			<div class="mk_header_contactform__top">
				<div class="mk_header_contactform__top-title"></div>
				<button class="mk_header_contactform__close"><svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1.41422" width="22" height="2" transform="rotate(45 1.41422 0)" fill="#B18765"/><rect x="16.9709" y="1.41418" width="22" height="2" transform="rotate(135 16.9709 1.41418)" fill="#B18765"/></svg></button>
			</div>
			<div class="mk_header_contactform__container">
				<div class="mk_header_contactform__col">
					<div class="mk_header_contactform__col-text"><?php echo esc_html( get_theme_mod( 'mk_header_contactformtext' ) ); ?></div>
					<div class="mk_header_contactform__col-soc">
						<?php if( get_theme_mod( 'mk_contact_telegram' ) ) { ?>
							<a href="<?php echo esc_html( get_theme_mod( 'mk_contact_telegram' ) ); ?>">telegram</a>
						<?php } ?>
						<?php if( get_theme_mod( 'mk_contact_vider' ) ) { ?>
							<a href="viber://chat?number=<?php echo esc_html( get_theme_mod( 'mk_contact_vider' ) ); ?>">viber</a>
						<?php } ?>
						<?php if( get_theme_mod( 'mk_contact_email' ) ) { ?>
							<a href="mailto:<?php echo esc_html( get_theme_mod( 'mk_contact_email' ) ); ?>"><?php echo esc_html( get_theme_mod( 'mk_contact_email' ) ); ?></a>
						<?php } ?>
					</div>
				</div>
				<div class="mk_header_contactform__col"><?php echo do_shortcode( esc_html( get_theme_mod( 'mk_header_contactformtext' ) ) ) ?></div>
			</div>
		</div>
	<?php } ?>