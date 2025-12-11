<?php
/**
 * Block template file: template-parts/gutenberg/mk_project_info.php
 *
 * Mkprojectinfo Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkprojectinfo-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkprojectinfo';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?>">
    <div class="block-mkprojectinfo__col">
        <div class="block-mkprojectinfo__title"><?php the_field( 'title' ); ?></div>
        <div class="block-mkprojectinfo__year d-900"><?php the_field( 'year' ); ?></div>
    </div>
    <div class="block-mkprojectinfo__col">
        <div class="block-mkprojectinfo__text"><?php the_field( 'text' ); ?></div>
        <div class="block-mkprojectinfo__info">
            <div class="block-mkprojectinfo__year m-900"><?php the_field( 'year' ); ?></div>
            <div class="block-mkprojectinfo__author">
                <span><?php echo esc_html__( 'Project author:', 'mk' ); ?></span><br>
                <?php the_field( 'project_author' ); ?>
            </div>
            <div class="block-mkprojectinfo__area">
                <span><?php echo esc_html__( 'Area:', 'mk' ); ?></span>
                <?php the_field( 'project_area' ); ?>
            </div>
            <div class="block-mkprojectinfo__location">
                <span><?php echo esc_html__( 'Location:', 'mk' ); ?></span>
                <?php the_field( 'project_location' ); ?>
            </div>
            <div class="block-mkprojectinfo__term">
                <span><?php echo esc_html__( 'The term of furniture production - ', 'mk' ); ?></span>
                <?php the_field( 'project_production_term' ); ?>
            </div>
        </div>
    </div>
</section>