<?php
/**
 * Block template file: template-parts/gutenberg/mk_partner.php
 *
 * Mkpartner Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkpartner-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkpartner';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> <?php if ( get_field( 'margin_bottom' ) == 1 ) echo "block-mkpartner__bm"; ?>">
    <div class="block-mkpartner__container">
        <?php if( !get_field( 'title' ) || !get_field( 'list' ) ) { ?>
            <?php echo esc_html__( 'Add info partner', 'mk' ); ?>
        <?php } else { ?>
        <div class="block-mkpartner__col">
            <h2 class="block-mkpartner__title"><?php the_field( 'title' ); ?></h2>
        </div>
        <div class="block-mkpartner__col">
            <ul class="block-mkpartner__list"><?php echo '<li>'. str_replace('<br />', '</li><li>', get_field( 'list' )).'</li>'; ?></ul>
        </div>
        <?php } ?>
    </div>
</section>