<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use Illuminate\Support\Facades\Vite;

class App extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Retrieve the site name.
     */
    public function siteName(): string
    {
        return get_bloginfo('name', 'display');
    }

    /**
     * Retrieve the site icon as an HTML image tag.
     */
    public function siteIcon(): string
    {
        $site_icon_id = get_option('site_icon');
        
        if (!$site_icon_id) {
            return '';
        }

        $image = wp_get_attachment_image(
            $site_icon_id,
            'thumbnail',
            false,
            [
                'class' => 'h-8 w-8 rounded-lg',
                'alt' => get_bloginfo('name', 'display'),
            ]
        );

        return $image ?: '';
    }

    /**
     * Retrieve hero title line 1
     */
    public function heroTitle1(): string
    {
        $text = get_theme_mod('hero_title_1', 'Building Amazing');
        return function_exists('pll__') ? pll__($text) : __($text, 'sage');
    }

    /**
     * Retrieve hero title line 2
     */
    public function heroTitle2(): string
    {
        $text = get_theme_mod('hero_title_2', 'Digital Experiences');
        return function_exists('pll__') ? pll__($text) : __($text, 'sage');
    }

    /**
     * Retrieve hero subtitle
     */
    public function heroSubtitle(): string
    {
        $text = get_theme_mod('hero_subtitle', 'Crafting innovative solutions with cutting-edge technology and creative design');
        return function_exists('pll__') ? pll__($text) : __($text, 'sage');
    }

    /**
     * Retrieve hero button 1 text
     */
    public function heroButton1Text(): string
    {
        $text = get_theme_mod('hero_button_1_text', 'Get Started');
        return function_exists('pll__') ? pll__($text) : __($text, 'sage');
    }

    /**
     * Retrieve hero button 1 URL
     */
    public function heroButton1Url(): string
    {
        return get_theme_mod('hero_button_1_url', '#content');
    }

    /**
     * Retrieve hero button 2 text
     */
    public function heroButton2Text(): string
    {
        $text = get_theme_mod('hero_button_2_text', 'Learn More');
        return function_exists('pll__') ? pll__($text) : __($text, 'sage');
    }

    /**
     * Retrieve hero button 2 URL
     */
    public function heroButton2Url(): string
    {
        return get_theme_mod('hero_button_2_url', '#content');
    }

    /**
     * Retrieve hero background image URL
     */
    public function heroBackgroundImage(): string
    {
        $image_id = get_theme_mod('hero_background_image');
        if ($image_id) {
            $image_url = wp_get_attachment_image_url($image_id, 'full');
            return $image_url ?: Vite::asset('resources/images/NASA-Sun-Wallpaper-1.jpg');
        }
        return Vite::asset('resources/images/NASA-Sun-Wallpaper-1.jpg');
    }
}
