<?php
/**
 * Block template file: template-parts/gutenberg/mk_video.php
 *
 * Mkvideo Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkvideo-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkvideo';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $classes .= ' align' . $block['align'];
}
?>

<style type="text/css">
	<?php echo '#' . $id; ?> {
		/* Add styles that use ACF values here */
	}
</style>

<?php $poster = get_field( 'poster' ); ?>
<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> section" style="background-image: url(<?php if ( $poster ) echo wp_get_attachment_image_url( $poster, 'full' ); ?>)">
    <div class="block-mkvideo__poster">
        <svg class="block-mkvideo__play play"  data-fancybox data-width="1000" data-height="563" href="<?php echo '#block-mkvideo-video' . $id; ?>" width="90" height="90" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="45" cy="45" r="44.5" stroke="#B18765"/><path d="M54 45L40.5 52.7942L40.5 37.2058L54 45Z" fill="#B18765"/></svg>
        <div class="block-mkvideo__bottom">
            <div class="block-mkvideo__title title"><?php the_field( 'title' ); ?></div>
            <?php $link = get_field( 'link' ); ?>
            <?php if ( $link ) : ?>
                <a class="btn" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>"><span><?php echo esc_html( $link['title'] ); ?></span><svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L5 5L1 1" stroke="#B18765"/></svg></a>
            <?php endif; ?>
        </div>
	</div>
</section>
<?php $video = get_field( 'video' ); ?>
<?php if ( $video ) : ?>
    <?php $url = wp_get_attachment_url( $video ); ?>
    <div id="<?php echo 'block-mkvideo-video' . $id; ?>" class="block-mkvideo__video" style="display:none">
        <video width="100%" height="100%" preload="auto" muted="muted" controls="controls" autoplay loop>
            <source src="<?php echo esc_url( $url ); ?>" type="video/mp4">
        </video>
    </div>
<?php endif; ?>