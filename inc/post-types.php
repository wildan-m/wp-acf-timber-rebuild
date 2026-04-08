<?php
/**
 * Custom post types and taxonomies for Blackwood Timber.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    register_post_type('product_family', [
        'label'        => 'Product families',
        'labels'       => [
            'singular_name' => 'Product family',
            'add_new_item'  => 'Add new family',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-archive',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'has_archive'  => 'timber',
        'rewrite'      => ['slug' => 'timber', 'with_front' => false],
    ]);

    register_post_type('product', [
        'label'        => 'Products',
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-screenoptions',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
        'has_archive'  => false,
        'rewrite'      => ['slug' => 'product', 'with_front' => false],
    ]);

    register_post_type('application', [
        'label'        => 'Applications',
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-hammer',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive'  => 'applications',
        'rewrite'      => ['slug' => 'applications', 'with_front' => false],
    ]);

    register_post_type('location', [
        'label'        => 'Locations',
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-location',
        'supports'     => ['title', 'editor', 'thumbnail'],
        'has_archive'  => 'locations',
        'rewrite'      => ['slug' => 'delivery', 'with_front' => false],
    ]);

    register_taxonomy('product_tag', ['product', 'product_family'], [
        'label'        => 'Tags',
        'hierarchical' => false,
        'show_in_rest' => true,
    ]);
});
