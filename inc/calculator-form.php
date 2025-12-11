<div class="calc-form">
    <div class="calc-form__top">
        <div class="calc-form__top-title"><?php echo esc_html( get_theme_mod( 'mk_contact_form_title' ) ); ?></div>
        <button class="calc-form__top-close"><svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1.41406" y="3.05176e-05" width="22" height="2" transform="rotate(45 1.41406 3.05176e-05)" fill="#B18765"/><rect x="16.9707" y="1.41422" width="22" height="2" transform="rotate(135 16.9707 1.41422)" fill="#B18765"/></svg></button>
    </div>
    <div class="calc-form__container">
        <div class="calc-form__container-col">
            <p><?php echo esc_html( get_theme_mod( 'mk_header_contactformtext' ) ); ?></p>
            <div class="calc-form__links">
                <?php if( get_theme_mod( 'mk_contact_telegram' ) ) { ?>
                    <a href="<?php echo esc_html( get_theme_mod( 'mk_contact_telegram' ) ); ?>">telegram</a>
                <?php } ?>
                <?php if( get_theme_mod( 'mk_contact_vider' ) ) { ?>
                    <a href="viber://chat?number=<?php echo esc_html( get_theme_mod( 'mk_contact_vider' ) ); ?>">viber</a>
                <?php } ?>
                <?php if( get_theme_mod( 'mk_contact_email' ) ) { ?>
                    <a href="mailto:<?php echo esc_html( get_theme_mod( 'mk_contact_email' ) ); ?>">e-mail</a>
                <?php } ?>
            </div>
        </div>
        <div class="calc-form__container-col">
            <form method="post" enctype="multipart/form-data" action="<?php echo admin_url('admin-ajax.php?action=send_mail'); ?>" id='mkform' class="calc-form__form form-send-mail">
                
                <div class="calc-form__form-group">
                    <input class='req-field' type="text" name="name" value="" placeholder="<?php echo esc_html__( 'Your name*', 'mk' ); ?>">
                    <span><?php echo esc_html__( 'Enter your name', 'mk' ); ?></span>
                </div>
                <div class="calc-form__form-group">
                    <input class='req-field' type="tel" name="tel" value="" placeholder="<?php echo esc_html__( 'Phone*', 'mk' ); ?>">
                    <span><?php echo esc_html__( 'The phone was entered incorrectly', 'mk' ); ?></span>
                </div>
                <div class="calc-form__form-group">
                    <input class='req-field' type="email" name="email" value="" placeholder="<?php echo esc_html__( 'E-mail*', 'mk' ); ?>">
                    <span><?php echo esc_html__( 'The e-mail address was entered incorrectly', 'mk' ); ?></span>
                </div>
                <div class="calc-form__form-group">
                    <textarea  name="message" id="" cols="30" rows="5" placeholder="<?php echo esc_html__( 'Add a comment*', 'mk' ); ?>"></textarea>
                </div>
                <div class="calc-form__form-file">
                    <div>
                        <label for="file"><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.82609 0L7.82609 7.82609M7.82609 7.82609V15M7.82609 7.82609L15 7.82609M7.82609 7.82609L0 7.82609" stroke="#B18765"/></svg><?php echo esc_html__( 'Add a file', 'mk' ); ?></label>
                        <input type="file" id="file" name="file" multiple accept=".jpg, .jpeg, .png, .pdf, .doc, .docx, .xls, .xlsx" data-max-size="18432" >
                    </div>
                    <span><?php echo esc_html__( 'up to 18 MB in size', 'mk' ); ?></span>
                </div>
                <div class="calc-form__form-file-name"></div>
                <div class="calc-form__form-file-error"></div>
                <div class="calc-form__form-file-size"></div>
                <input type="hidden" name="title" value="<?php if( is_single() && 'object' == get_post_type() ) echo 'Продукт - '; if( is_single() && 'project' == get_post_type() ) echo 'Проект - ';  the_title(); ?>" >
                <input type="hidden" name="page_link" value="<?php echo home_url($_SERVER['REQUEST_URI']); ?>" >
                <input type="hidden" name="token" id="token">
                <button type="submit" id="submit" class="calc-form__form-submit def-btn"><span><?php echo esc_html__( 'Application for miscalculation', 'mk' ); ?></span> <svg width="30" height="9" viewBox="0 0 30 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M25.3536 0L29.7071 4.35355L25.3536 8.70711L24.6464 8L27.7929 4.85355L0 4.85355V3.85355L27.7929 3.85355L24.6464 0.707107L25.3536 0Z" fill="#B18765"/></svg></button>
            </form>
        </div>
    </div>
    <div class="loader"></div>
</div>

<style>
    .grecaptcha-badge {
        visibility: hidden;
    }
</style>