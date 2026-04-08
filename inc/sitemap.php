<?php
/**
 * Minimal XML sitemap.
 *
 * Served at /sitemap-theme.xml. Intentionally doesn't replace the WP core
 * sitemap so both can coexist; this one lets us curate what search engines
 * actually see for the main marketing content types.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    add_rewrite_rule('^sitemap-theme\.xml$', 'index.php?blackwood_sitemap=1', 'top');
});

add_filter('query_vars', function ($vars) {
    $vars[] = 'blackwood_sitemap';
    return $vars;
});

add_action('template_redirect', function () {
    if ((int) get_query_var('blackwood_sitemap') !== 1) {
        return;
    }

    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";

    $post_types = ['page', 'product_family', 'product', 'application', 'location'];
    $query = new WP_Query([
        'post_type'      => $post_types,
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'no_found_rows'  => true,
        'meta_query'     => [
            'relation' => 'OR',
            ['key' => 'seo_noindex', 'value' => '1', 'compare' => '!='],
            ['key' => 'seo_noindex', 'compare' => 'NOT EXISTS'],
        ],
    ]);

    foreach ($query->posts as $p) {
        echo '  <url>', "\n";
        printf("    <loc>%s</loc>\n", esc_url(get_permalink($p)));
        printf("    <lastmod>%s</lastmod>\n", esc_html(get_post_modified_time('c', true, $p)));
        echo '  </url>', "\n";
    }

    echo '</urlset>', "\n";
    exit;
});
