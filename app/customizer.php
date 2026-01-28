<?php

/**
 * Theme Customizer
 */

add_action('customize_register', function ($wp_customize) {
    // Hero Section Panel
    $wp_customize->add_section('hero_section', [
        'title' => __('Hero Section', 'sage'),
        'priority' => 30,
    ]);

    // Hero Background Image
    $wp_customize->add_setting('hero_background_image', [
        'default' => '',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'hero_background_image', [
        'label' => __('Hero Background Image', 'sage'),
        'section' => 'hero_section',
        'mime_type' => 'image',
    ]));

    // Hero Title Line 1
    $wp_customize->add_setting('hero_title_1', [
        'default' => 'Building Amazing',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('hero_title_1', [
        'label' => __('Hero Title (Line 1)', 'sage'),
        'section' => 'hero_section',
        'type' => 'text',
    ]);

    // Hero Title Line 2
    $wp_customize->add_setting('hero_title_2', [
        'default' => 'Digital Experiences',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('hero_title_2', [
        'label' => __('Hero Title (Line 2)', 'sage'),
        'section' => 'hero_section',
        'type' => 'text',
    ]);

    // Hero Subtitle
    $wp_customize->add_setting('hero_subtitle', [
        'default' => 'Crafting innovative solutions with cutting-edge technology and creative design',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('hero_subtitle', [
        'label' => __('Hero Subtitle', 'sage'),
        'section' => 'hero_section',
        'type' => 'textarea',
    ]);

    // Hero Button 1 Text
    $wp_customize->add_setting('hero_button_1_text', [
        'default' => 'Get Started',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('hero_button_1_text', [
        'label' => __('Button 1 Text', 'sage'),
        'section' => 'hero_section',
        'type' => 'text',
    ]);

    // Hero Button 1 URL
    $wp_customize->add_setting('hero_button_1_url', [
        'default' => '#content',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('hero_button_1_url', [
        'label' => __('Button 1 URL', 'sage'),
        'section' => 'hero_section',
        'type' => 'url',
    ]);

    // Hero Button 2 Text
    $wp_customize->add_setting('hero_button_2_text', [
        'default' => 'Learn More',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('hero_button_2_text', [
        'label' => __('Button 2 Text', 'sage'),
        'section' => 'hero_section',
        'type' => 'text',
    ]);

    // Hero Button 2 URL
    $wp_customize->add_setting('hero_button_2_url', [
        'default' => '#content',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('hero_button_2_url', [
        'label' => __('Button 2 URL', 'sage'),
        'section' => 'hero_section',
        'type' => 'url',
    ]);
});

/**
 * Register theme customizer strings for translation with Polylang
 */
add_action('init', function () {
    if (function_exists('pll_register_string')) {
        // Register all hero section strings for translation
        pll_register_string('hero_title_1', get_theme_mod('hero_title_1', 'Building Amazing'), 'sage');
        pll_register_string('hero_title_2', get_theme_mod('hero_title_2', 'Digital Experiences'), 'sage');
        pll_register_string('hero_subtitle', get_theme_mod('hero_subtitle', 'Crafting innovative solutions with cutting-edge technology and creative design'), 'sage');
        pll_register_string('hero_button_1_text', get_theme_mod('hero_button_1_text', 'Get Started'), 'sage');
        pll_register_string('hero_button_2_text', get_theme_mod('hero_button_2_text', 'Learn More'), 'sage');
    }
});
