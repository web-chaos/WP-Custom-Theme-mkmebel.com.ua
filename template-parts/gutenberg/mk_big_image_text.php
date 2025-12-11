<?php
/**
 * Block template file: template-parts/gutenberg/mk_big_image_text.php
 *
 * Mkbigimagetext Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkbigimagetext-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkbigimagetext';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> section">
	<?php $image = get_field( 'image' ); ?>
	<?php if ( $image ) echo wp_get_attachment_image( $image, 'full' ); ?>
	<div class="block-mkbigimagetext__container">
		<div class="block-mkbigimagetext__col"></div>
		<div class="block-mkbigimagetext__col">
			<div class="block-mkbigimagetext__col-inner">
				<div class="block-mkbigimagetext__dc dc"><?php echo esc_html__( 'EST. 2009', 'mk' ); ?></div>
				<h1 class="block-mkbigimagetext__title title"><?php the_field( 'title_h1' ); ?></h1>
				<div class="block-mkbigimagetext__text desc"><?php the_field( 'text' ); ?></div>
			</div>

			<?php $link_left = get_field( 'link_left' ); ?>
			<?php $link_right = get_field( 'link_right' ); ?>

			<?php if ( $link_left || $link_left ) : ?>
			<div class="block-mkbigimagetext__buttons">
				<?php if ( $link_left ) : ?>
					<a class="def-btn" href="<?php echo esc_url( $link_left['url'] ); ?>" target="<?php echo esc_attr( $link_left['target'] ); ?>"><?php echo esc_html( $link_left['title'] ); ?><svg width="30" height="9" viewBox="0 0 30 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M25.3536 6.10352e-05L29.7071 4.35361L25.3536 8.70717L24.6464 8.00006L27.7929 4.85361L0 4.85361V3.85361L27.7929 3.85361L24.6464 0.707168L25.3536 6.10352e-05Z" fill="#B18765"/></svg></a></a>
				<?php endif; ?>
				<?php if ( $link_right ) : ?>
					<a class="def-btn" href="<?php echo esc_url( $link_right['url'] ); ?>" target="<?php echo esc_attr( $link_right['target'] ); ?>"><?php echo esc_html( $link_right['title'] ); ?><svg width="30" height="9" viewBox="0 0 30 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M25.3536 6.10352e-05L29.7071 4.35361L25.3536 8.70717L24.6464 8.00006L27.7929 4.85361L0 4.85361V3.85361L27.7929 3.85361L24.6464 0.707168L25.3536 6.10352e-05Z" fill="#B18765"/></svg></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( get_field( 'scroll_to_next_section' ) == 1 ) : ?>
		<button class="block-mkbigimagetext__next-section"><svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 1L6 6L11 1" stroke="#B18765" stroke-width="2"/></svg></button>
	<?php endif; ?>
</section>