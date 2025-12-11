<?php
/**
 * Block template file: template-parts/gutenberg/mk_project_steps.php
 *
 * Mkprojectsteps Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkprojectsteps-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkprojectsteps';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?>">
    <div class="block-mkprojectsteps__col">
        <?php $big_photo = get_field( 'big_photo' ); ?>
        <?php if ( $big_photo ) : ?>
            <div class="block-mkprojectsteps__bigimage">
                <?php if( is_admin() ) { ?>
                    <?php echo wp_get_attachment_image( $big_photo, 'mk_custom_image_1908_1872' ); ?>
                <?php } else { ?>
                <?php $bigimage_image_attributes = wp_get_attachment_image_src( $big_photo, 'mk_custom_image_1908_1872' ); ?>
                    <a data-fancybox href="<?php echo wp_get_attachment_image_url( $big_photo, 'full' ); ?>">
                        <picture>
                            <source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $big_photo, 'mk_custom_image_768_768' ); ?>">
                            <img 
                                loading="lazy" 
                                src="<?php echo wp_get_attachment_image_url( $big_photo, 'mk_custom_image_1908_1872' ); ?>" 
                                width="<?php echo $bigimage_image_attributes[1]; ?>" 
                                height="<?php echo $bigimage_image_attributes[2]; ?>"
                            >
                        </picture>
                    </a>
                <?php } ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="block-mkprojectsteps__col">
        <div class="block-mkprojectsteps__text">
            <span><?php the_field( 'step_number' ); ?></span>
            <div class="block-mkprojectsteps__text1"><?php the_field( 'text_1' ); ?></div>
        </div>
        <?php $photo_under_text_1 = get_field( 'photo_under_text_1' ); ?>
        <?php if ( $photo_under_text_1 ) : ?>
            <div class="block-mkprojectsteps__underimage">
                <?php if( is_admin() ) { ?>
                    <?php echo wp_get_attachment_image( $photo_under_text_1, 'mk_custom_image_1140_535' ); ?>
                <?php } else { ?>
                <?php $underimage_image_attributes = wp_get_attachment_image_src( $photo_under_text_1, 'mk_custom_image_1140_535' ); ?>
                    <a data-fancybox href="<?php echo wp_get_attachment_image_url( $photo_under_text_1, 'full' ); ?>">
                        <picture>
                            <source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $photo_under_text_1, 'mk_custom_image_768_768' ); ?>">
                            <img 
                                loading="lazy" 
                                src="<?php echo wp_get_attachment_image_url( $photo_under_text_1, 'mk_custom_image_1140_535' ); ?>" 
                                width="<?php echo $underimage_image_attributes[1]; ?>" 
                                height="<?php echo $underimage_image_attributes[2]; ?>"
                            >
                        </picture>
                    </a>
                <?php } ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="block-mkprojectsteps__col">
        <div class="block-mkprojectsteps__text">
            <span><?php the_field( 'next_step_number' ); ?></span>
            <div class="block-mkprojectsteps__text2"><?php the_field( 'text_2' ); ?></div>
        </div>
        <?php $category_link = get_field( 'category_link' ); ?>
        <?php if ( $category_link ) : ?>
            <div class="block-mkprojectsteps__other d-900"><a href="<?php echo esc_url( $category_link['url'] ); ?>" target="<?php echo esc_attr( $category_link['target'] ); ?>"><?php echo esc_html( $category_link['title'] ); ?></a></div>
        <?php endif; ?>
    </div>
    <div class="block-mkprojectsteps__col">
    <?php $small_photo = get_field( 'small_photo' ); ?>
        <?php if ( $small_photo ) : ?>
            <div class="block-mkprojectsteps__smallimage">
                <?php if( is_admin() ) { ?>
                    <?php echo wp_get_attachment_image( $small_photo, 'mk_custom_image_1902_888' ); ?>
                <?php } else { ?>
                <?php $smallimage_image_attributes = wp_get_attachment_image_src( $small_photo, 'mk_custom_image_1902_888' ); ?>
                    <a data-fancybox href="<?php echo wp_get_attachment_image_url( $small_photo, 'full' ); ?>">
                        <picture>
                            <source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $small_photo, 'mk_custom_image_768_768' ); ?>">
                            <img 
                                loading="lazy" 
                                src="<?php echo wp_get_attachment_image_url( $small_photo, 'mk_custom_image_1902_888' ); ?>" 
                                width="<?php echo $smallimage_image_attributes[1]; ?>" 
                                height="<?php echo $smallimage_image_attributes[2]; ?>"
                            >
                        </picture>
                    </a>
                <?php } ?>
            </div>
        <?php endif; ?>
        <?php $category_link = get_field( 'category_link' ); ?>
        <?php if ( $category_link ) : ?>
            <div class="block-mkprojectsteps__other m-900"><a href="<?php echo esc_url( $category_link['url'] ); ?>" target="<?php echo esc_attr( $category_link['target'] ); ?>"><?php echo esc_html( $category_link['title'] ); ?></a></div>
        <?php endif; ?>
    </div>
</div>