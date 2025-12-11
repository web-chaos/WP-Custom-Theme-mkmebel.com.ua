<?php
/**
 * Block template file: template-parts/gutenberg/mk_contact.php
 *
 * Mkcontact Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'mkcontact-' . $block['id'];
if ( ! empty($block['anchor'] ) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$classes = 'block-mkcontact';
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

<section id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $classes ); ?> section">
    <div class="block-mkcontact__container">
        <div class="row g-0">
            <div class="col-md-6">
                <h1 class="block-mkcontact__title"><?php echo the_title(); ?></h1>
            </div>
            <div class="col-md-6">
                <div class="block-mkcontact__contacts">
                    <div class="block-mkcontact__contacts-left col-md-6">
                        <div class="block-mkcontact__contacts-left-address">
                            <h2><?php echo esc_html__( 'Showroom address:', 'mk' )?></h2>
                            <p><?php the_field( 'address' ); ?></p>
                            <?php if( get_field( 'map_link' ) ){ ?>
                                <a target="_blank" href="<?php the_field( 'map_link' ); ?>" class="block-mkcontact__contacts-map"><?php echo esc_html__( 'Get directions', 'mk' )?></a>
                            <?php } ?>
                        </div>
                        <?php if( get_field( 'phone1' ) ) { ?>
                            <?php $phone1 = preg_replace("/[^0-9]/", "", get_field( 'phone1' )); ?>
                            <div class="block-mkcontact__contacts-phone">
                                <a href="tel:<?php echo $phone1; ?>"><?php echo esc_html( the_field( 'phone1' ) ); ?></a>
                            </div>
                        <?php } ?>
                        <?php if( get_field( 'phone2' ) ) { ?>
                            <?php $phone2 = preg_replace("/[^0-9]/", "", get_field( 'phone1' )); ?>
                            <div class="block-mkcontact__contacts-phone">
                                <a href="tel:<?php echo $phone2; ?>"><?php echo esc_html( the_field( 'phone2' ) ); ?></a>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="block-mkcontact__contacts-right col-md-6">
                        <div class="block-mkcontact__contacts-worktime">
                            <h2><?php echo esc_html__( 'Work schedule:', 'mk' )?></h2>
                            <p><?php the_field( 'work_time' ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-0 block-mkcontact__links">
            <div class="col-md-6 block-mkcontact__links-left">
                <?php if( get_field( 'instagram' ) ) { ?>
                    <a target="_blank" href="<?php echo esc_html( the_field( 'instagram' ) ); ?>">instagram</a>
                <?php } ?>
                <?php if( get_field( 'facebook' ) ) { ?>
                    <a target="_blank" href="<?php echo esc_html( the_field( 'facebook' ) ); ?>">facebook</a>
                <?php } ?>
                <?php if( get_field( 'telegram' ) ) { ?>
                    <a class="block-mkcontact__hidden" href="<?php echo esc_html( the_field( 'telegram' ) ); ?>">telegram</a>
                <?php } ?>
                <?php if( get_field( 'viber' ) ) { ?>
                    <a class="block-mkcontact__hidden" href="viber://chat?number=<?php echo esc_html( the_field( 'viber' ) ); ?>">viber</a>
                <?php } ?>
                <?php if( get_field( 'email' ) ) { ?>
                    <a class="block-mkcontact__hidden" href="mailto:<?php echo esc_html( the_field( 'email' ) ); ?>"><?php echo esc_html( the_field( 'email' ) ); ?></a>
                <?php } ?>
            </div>
            <div class="col-md-6">
                <div class="block-mkcontact__links-right">
                    <div class="col-md-6">
                        <?php if( get_field( 'telegram' ) ) { ?>
                            <a href="<?php echo esc_html( the_field( 'telegram' ) ); ?>">telegram</a>
                        <?php } ?>
                        <?php if( get_field( 'viber' ) ) { ?>
                            <a href="viber://chat?number=<?php echo esc_html( the_field( 'viber' ) ); ?>">viber</a>
                        <?php } ?>
                    </div>
                    <div class="col-md-6">
                        <?php if( get_field( 'email' ) ) { ?>
                            <a href="mailto:<?php echo esc_html( the_field( 'email' ) ); ?>"><?php echo esc_html( the_field( 'email' ) ); ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php $image = get_field( 'image' ); ?>
	<?php if ( $image ) : ?>
		<div class="row g-0">
            <div class="block-mkcontact__image">
                <?php $contact_image_attributes = wp_get_attachment_image_src( $image, 'mk_custom_image_2664_620' ); ?>
                <picture>
                    <source media="(max-width: 414px)" srcset="<?php echo wp_get_attachment_image_url( $image, 'mk_custom_image_768_768' ); ?>">
                    <img 
                        loading="lazy" 
                        src="<?php echo wp_get_attachment_image_url( $image, 'mk_custom_image_2664_620' ); ?>" 
                        alt="<?php echo the_title(); ?>" 
                        width="<?php echo $contact_image_attributes[1]; ?>" 
                        height="<?php echo $contact_image_attributes[2]; ?>"
                    >
                </picture>
            </div>
        </div>
	<?php endif; ?>
    </div>
	
	
</section>