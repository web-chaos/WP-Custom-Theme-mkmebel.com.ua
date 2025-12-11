<?php
/**
 * Block template file: template-parts/gutenberg/mk_about_photo_text_block.php
 *
 * Mkaboutphototextblock Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkaboutphototextblock-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkaboutphototextblock';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> <?php if ( get_field( 'margin_bottom' ) == 1 ) echo 'block-mkaboutphototextblock__mb'; ?>">
    <div class="block-mkaboutphototextblock__container">
        <div class="block-mkaboutphototextblock__col" <?php if( !get_field( 'title' ) ) echo 'style="height: 0; min-height: 0;"';  ?>>
            <?php if( get_field( 'title' ) ){ ?>
                <div class="block-mkaboutphototextblock__title"><?php the_field( 'title' ); ?></div>
            <?php } ?>
        </div>
        <div class="block-mkaboutphototextblock__col" <?php if( !get_field( 'text_1' ) ) echo 'style="height: 0; min-height: 0;"';  ?>>
            <?php if( get_field( 'text_1' ) ){ ?>
                <div class="block-mkaboutphototextblock__text1"><?php the_field( 'text_1' ); ?></div>
            <?php } ?>
        </div>
        <?php $big_image = get_field( 'big_image' ); ?>
        <div class="block-mkaboutphototextblock__col" <?php if( !get_field( 'block_number' ) && !$big_image) echo 'style="height: 0; min-height: 0;"';  ?>>
            <?php if( get_field( 'block_number' ) ){ ?>
                <div class="block-mkaboutphototextblock__num"><?php the_field( 'block_number' ); ?></div>
            <?php } ?>
            <?php if ( $big_image ) : ?>
                <div class="block-mkaboutphototextblock__big-image">
                <?php if( is_admin() ) { ?>
                    <?php echo wp_get_attachment_image( $big_image, 'mk_custom_image_1902_888' ); ?>
                <?php } else { ?>
                    <?php $bigimage_image_attributes = wp_get_attachment_image_src( $big_image, 'mk_custom_image_1902_888' ); ?>
                    <picture>
                        <?php if ( get_field( 'material' ) == 1 ) : ?>
                            <source media="(max-width: 570px)" srcset="<?php echo wp_get_attachment_image_url( $big_image, 'mk_custom_image_572_268' ); ?>">
                        <?php else : ?>
                            <source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $big_image, 'mk_custom_image_776_374' ); ?>">
                        <?php endif; ?>
                        <img 
                            loading="lazy" 
                            src="<?php echo wp_get_attachment_image_url( $big_image, 'mk_custom_image_1902_888' ); ?>" 
                            width="<?php echo $bigimage_image_attributes[1]; ?>" 
                            height="<?php echo $bigimage_image_attributes[2]; ?>"
                        >
                    </picture>
                    <?php } ?>
                </div>
            <?php endif; ?>
        </div>
        <?php $small_image = get_field( 'small_image' ); ?>
        <div class="block-mkaboutphototextblock__col" <?php if( !$small_image ) echo 'style="height: 0; min-height: 0;"';  ?>>
            <?php if ( $small_image ) : ?>
                <div class="block-mkaboutphototextblock__small-image">
                <?php if( is_admin() ) { ?>
                    <?php echo wp_get_attachment_image( $small_image, 'mk_custom_image_1140_535' ); ?>
                <?php } else { ?>
                    <?php $smallimage_image_attributes = wp_get_attachment_image_src( $small_image, 'mk_custom_image_1140_535' ); ?>
                    <picture>
                        <?php if ( get_field( 'material' ) == 1 ) : ?>
                            <source media="(max-width: 570px)" srcset="<?php echo wp_get_attachment_image_url( $small_image, 'mk_custom_image_572_268' ); ?>">
                        <?php else : ?>
                            <source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $small_image, 'mk_custom_image_776_374' ); ?>">
                        <?php endif; ?>
                        <img 
                            loading="lazy" 
                            src="<?php echo wp_get_attachment_image_url( $small_image, 'mk_custom_image_1140_535' ); ?>" 
                            width="<?php echo $smallimage_image_attributes[1]; ?>" 
                            height="<?php echo $smallimage_image_attributes[2]; ?>"
                        >
                    </picture>
                    <?php } ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="block-mkaboutphototextblock__col" <?php if( !get_field( 'text_2' ) ) echo 'style="height: 0; min-height: 0;"';  ?>></div>
        <div class="block-mkaboutphototextblock__col" <?php if( !get_field( 'text_2' ) ) echo 'style="height: 0; min-height: 0;"';  ?>>
            <?php if( get_field( 'text_2' ) ){ ?>
                <div class="block-mkaboutphototextblock__text2"><?php the_field( 'text_2' ); ?></div>
            <?php } ?>
        </div>
    </div>
</section>