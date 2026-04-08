<?php
/**
 * Blackwood Timber theme bootstrap.
 *
 * Registers theme supports, enqueues assets, and loads ACF field groups,
 * custom post types, SEO helpers, and redirect map.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BLACKWOOD_THEME_VERSION', '1.0.0');
define('BLACKWOOD_THEME_DIR', trailingslashit(get_template_directory()));
define('BLACKWOOD_THEME_URI', trailingslashit(get_template_directory_uri()));

require_once BLACKWOOD_THEME_DIR . 'inc/acf-blocks.php';
require_once BLACKWOOD_THEME_DIR . 'inc/post-types.php';
require_once BLACKWOOD_THEME_DIR . 'inc/seo.php';
require_once BLACKWOOD_THEME_DIR . 'inc/redirects.php';
require_once BLACKWOOD_THEME_DIR . 'inc/sitemap.php';

/**
 * Declare theme supports.
 */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', [
        'height' => 64,
        'width'  => 220,
        'flex-width'  => true,
        'flex-height' => true,
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'blackwood-timber'),
        'footer'  => __('Footer Menu', 'blackwood-timber'),
    ]);
});

/**
 * Enqueue theme assets.
 */
add_action('wp_enqueue_scripts', function () {
    $style_path = BLACKWOOD_THEME_DIR . 'style.css';
    $style_version = file_exists($style_path) ? filemtime($style_path) : BLACKWOOD_THEME_VERSION;

    wp_enqueue_style(
        'blackwood-theme',
        get_stylesheet_uri(),
        [],
        $style_version
    );

    wp_enqueue_script(
        'blackwood-theme',
        BLACKWOOD_THEME_URI . 'assets/js/theme.js',
        [],
        $style_version,
        true
    );
});

/**
 * Image sizes tuned for product photography.
 */
add_action('after_setup_theme', function () {
    add_image_size('bw-card', 800, 600, true);
    add_image_size('bw-hero', 1920, 960, true);
    add_image_size('bw-gallery-thumb', 400, 400, true);
});

/**
 * Clean up the head - remove noise that hurts SEO audits.
 */
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
