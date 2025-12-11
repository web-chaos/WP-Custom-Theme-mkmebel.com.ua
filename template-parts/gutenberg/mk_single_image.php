<?php
/**
 * Block template file: template-parts/gutenberg/mk_single_image.php
 *
 * Mksingeimage Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mksingeimage-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mksingeimage';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>


<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?>">
	<?php $single_image = get_field( 'single_image' ); ?>
	<?php if ( $single_image ) : ?>
        <div class="block-mksingeimage__image">
            <?php if( is_admin() ){ ?>
                <img 
                    src="<?php echo esc_url( $single_image['url'] ); ?>" 
                    alt="<?php echo esc_attr( $single_image['alt'] ); ?>"
                    title="<?php echo esc_attr( $single_image['title'] ); ?>"
                >
            <?php } else { ?>
                <a data-fancybox href="<?php if ( $single_image['original_image'] != NULL ){ echo $single_image['original_image']['url']; } else { echo $single_image['url']; } ?>">
                    <picture>
                        <source media="(max-width: 768px)" srcset="<?php echo esc_url( $single_image['sizes']['mk_custom_image_776_374'] ); ?>">
                        <img 
                            loading="lazy" 
                            src="<?php echo esc_url( $single_image['sizes']['mk_custom_image_2666_1240'] ); ?>" 
                            alt="<?php echo esc_attr( $single_image['alt'] ); ?>"
                            title="<?php echo esc_attr( $single_image['title'] ); ?>"
                        >
                    </picture>
                </a>
            <?php } ?>
        </div>
	<?php endif; ?>
</section>