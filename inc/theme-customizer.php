<?php

add_action( 'customize_register', 'mk_theme_customize' );
function mk_theme_customize( $wp_customize ){

    $wp_customize->add_panel( 
        'mk_theme_settings',
            array(
                'priority' => 10, 
                'capability' => '',
                'title' => __('MK Theme Settings', 'mk'),
                'description' => '',
        ) 
    );

    // contact Settings
    $wp_customize->add_section(
        'mk_header_settings', // id секции
        array(
            'title'     => __('Header Settings', 'mk'),
            'priority'  => 20,
            'panel' => 'mk_theme_settings', 
        )
    );

    $wp_customize->add_setting( 'mk_header_contact_page', array(
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'mk_sanitize_dropdown_pages',
    ));
    
    $wp_customize->add_control( 'mk_header_contact_page', array(
        'type' => 'dropdown-pages',
        'section' => 'mk_header_settings', // Add a default or your own section
        'label' => __( 'Choose Contact Page', 'mk' ),
    ));
    
    function mk_sanitize_dropdown_pages( $page_id, $setting ) {
        $page_id = absint( $page_id );
        return ( 'publish' == get_post_status( $page_id ) ? $page_id : $setting->default );
    }

    // contact Settings
    $wp_customize->add_section(
        'mk_contact_form_settings', // id секции
        array(
            'title'     => __('Contact form settings', 'mk'),
            'priority'  => 20,
            'panel' => 'mk_theme_settings', 
        )
    );

    $wp_customize->add_setting( 'mk_header_show_popup', array(
        'default'        => false,
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_header_show_popup', array(
        'label' => __( 'Show contact form popup', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'checkbox'
    ) );

    $wp_customize->add_setting( 'mk_contact_form_title', array(
        'default'        => '',
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_contact_form_title', array(
        'label' => __( 'Form title', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'text'
    ) );

    $wp_customize->add_setting( 'mk_header_contactformtext', array(
        'default'        => '',
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_header_contactformtext', array(
        'label' => __( 'Add text for popup', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'textarea'
    ) );


    $wp_customize->add_setting( 'mk_contact_form_success_title', array(
        'default'        => '',
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_contact_form_success_title', array(
        'label' => __( 'Form success title', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'text'
    ) );

    $wp_customize->add_setting( 'mk_header_success_contactformtext', array(
        'default'        => '',
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_header_success_contactformtext', array(
        'label' => __( 'Add text for success popup', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'textarea'
    ) );

    $wp_customize->add_setting( 'mk_contact_form_bot_title', array(
        'default'        => '',
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_contact_form_bot_title', array(
        'label' => __( 'Form Bot title', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'text'
    ) );

    $wp_customize->add_setting( 'mk_header_bot_contactformtext', array(
        'default'        => '',
        'capability'     => 'edit_theme_options'
    ) );
    
    $wp_customize->add_control( 'mk_header_bot_contactformtext', array(
        'label' => __( 'Add text for Bot popup', 'mk' ),
        'section'  => 'mk_contact_form_settings',
        'type'     => 'textarea'
    ) );


    // contact Settings
    $wp_customize->add_section(
        'mk_contact_settings', // id секции
        array(
            'title'     => __('Contacts Settings', 'mk'),
            'priority'  => 20,
            'panel' => 'mk_theme_settings', 
        )
    );


    //email
    $wp_customize->add_setting(
        'mk_contact_email',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'mk_contact_email',
        array(
            'label' => __( 'Email', 'mk' ),
            'description' => '',
            'section' => 'mk_contact_settings',
            'type' => 'text',
        )
    );

    //phone
    $wp_customize->add_setting(
        'mk_contact_phone',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'mk_contact_phone',
        array(
            'label' => __( 'Phone', 'mk' ),
            'description' => '',
            'section' => 'mk_contact_settings',
            'type' => 'text',
        )
    );

    //vider
    $wp_customize->add_setting(
        'mk_contact_vider',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'mk_contact_vider',
        array(
            'label' => __( 'Vider', 'mk' ),
            'description' => '',
            'section' => 'mk_contact_settings',
            'type' => 'text',
        )
    );

    //telegram
    $wp_customize->add_setting(
        'mk_contact_telegram',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'mk_contact_telegram',
        array(
            'label' => __( 'Telegram', 'mk' ),
            'description' => '',
            'section' => 'mk_contact_settings',
            'type' => 'text',
        )
    );

    //instagram
    $wp_customize->add_setting(
        'mk_contact_instagram',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'mk_contact_instagram',
        array(
            'label' => __( 'Instagram', 'mk' ),
            'description' => '',
            'section' => 'mk_contact_settings',
            'type' => 'text',
        )
    );

    //facebook
    $wp_customize->add_setting(
        'mk_contact_facebook',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'mk_contact_facebook',
        array(
            'label' => __( 'Facebook', 'mk' ),
            'description' => '',
            'section' => 'mk_contact_settings',
            'type' => 'text',
        )
    );


    // contact Settings
    $wp_customize->add_section(
        'mk_project_settings', // id секции
        array(
            'title'     => __('Project Settings', 'mk'),
            'priority'  => 20,
            'panel' => 'mk_theme_settings', 
        )
    );

    $wp_customize->add_setting( 'mk_project_production_page', array(
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'mk_sanitize_dropdown_project_pages',
    ));
    
    $wp_customize->add_control( 'mk_project_production_page', array(
        'type' => 'dropdown-pages',
        'section' => 'mk_project_settings', // Add a default or your own section
        'label' => __( 'Choose Production page', 'mk' ),
    ));
    
    function mk_sanitize_dropdown_project_pages( $page_id, $setting ) {
        $page_id = absint( $page_id );
        return ( 'publish' == get_post_status( $page_id ) ? $page_id : $setting->default );
    }

    $wp_customize->add_setting( 'mk_project_tax_page', array(
        'default'      => '', 
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_attr',
    ));
    
    $wp_customize->add_control( 'mk_project_tax_page', array(
        'type' => 'text',
        'section' => 'mk_project_settings', // Add a default or your own section
        'label' => __( 'Add category link project', 'mk' ),
    ));

}