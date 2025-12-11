<?php
/**
 * Block template file: template-parts/gutenberg/mk_last_projects.php
 *
 * Mklastprojects Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mklastprojects-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mklastprojects';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<?php $link_to_category = get_field( 'link_to_category' ); ?>
<?php $term = get_term_by( 'id', $link_to_category, 'projects' ); ?>
<?php $catTerms = get_term_by( 'id', $link_to_category, 'projects' ); ?>

<?php
    $project_args = array(
        'post_type' => 'project',
        'posts_per_page' => 2,
        'orderby' => 'date',
		'order' => 'DESC',
        // 'tax_query' => array(
        //     array(
        //         'taxonomy' => 'projects',
        //         'field'    => 'id',
        //         'terms'    => $current_tax_id
        //     )
        // )
    );
    $project_post = new WP_Query( $project_args );
?>

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> section">
    <div class="block-mklastprojects__container">
        <h2 class="block-mklastprojects__title title"><span><?php the_field( 'title' ); ?><span class="block-mklastprojects__catcount"><?php if ( $catTerms->count > 9 ) { echo $catTerms->count; } else { echo "0" . $catTerms->count; } ?></span></span>
            <?php if ( $term ) : ?>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><span><?php echo esc_html__( 'All projects', 'mk' ); ?></span><svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L5 5L1 1" stroke="#B18765"/></svg></a>
            <?php endif; ?>
        </h2>
        <?php global $post; ?>
        <?php if ( $project_post->have_posts() ) { ?>
            <div class="block-mklastprojects__posts">
                <?php
                    while( $project_post->have_posts() ) {
                        $project_post->the_post();
                    ?>

                        <article class="block-mklastprojects__post element">
                        <?php $catCount = get_the_terms( get_the_ID() , 'projects' );; 

                        ?>


                        
                            <div class="block-mklastprojects__post-top">
                                <div>
                                    <a class="block-mklastprojects__post-title" href="<?php the_permalink(); ?>">
                                        <?php echo preg_replace('/^(\w+)/isux', '<span>$1</span>', get_the_title()); ?>
                                    </a>
                                    <div class="block-mklastprojects__post-counts">
                                        <?php $postCounter = get_post_meta( get_the_ID(), 'p_incr_number', true ); ?>
                                        <div class="block-mklastprojects__post-postorder"><?php if ( $postCounter > 9 ) { echo $postCounter; } else { echo "0" . $postCounter; } ?></div>
                                        <div class="block-mklastprojects__post-catcount">/ 
                                            <?php $postTermsCount = get_the_terms( $post->ID , 'projects' ); foreach ( $postTermsCount as $term ) { if ( $term->count > 9 ) { echo $term->count; } else { echo "0" . $term->count; } } ?>
                                        </div>
                                    </div>
                                </div>
                                <a class="block-mklastprojects__post-readmore" href="<?php the_permalink(); ?>"><span><?php echo esc_html__('Read more', 'mk'); ?></span> <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L5 5L1 1" stroke="#B18765"/></svg></a>
                            </div>
                            <div class="block-mklastprojects__post-image">
                                <a href="<?php the_permalink(); ?>">
                                <?php $project_preview = get_field( 'project_preview', get_the_ID() ); ?>
                                <?php if ( $project_preview ) : ?>
                                    <picture>
                                        <source media="(max-width: 768px)" srcset="<?php echo wp_get_attachment_image_url( $project_preview, 'mk_custom_image_637_296' ); ?>">
                                        <img 
                                            loading="lazy" 
                                            src="<?php echo wp_get_attachment_image_url( $project_preview, 'mk_custom_image_1902_888' ); ?>" 
                                            alt="<?php echo the_title(); ?>" 
                                        >
                                    </picture>
                                <?php endif; ?>
                                </a>
                            </div>
                        </article>
                    <?php } wp_reset_postdata();
                ?>
            </div>
        <?php } ?>
    </div>
</section>