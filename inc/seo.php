<?php
/**
 * Lightweight SEO layer.
 *
 * Outputs meta title, description, canonical, robots, Open Graph and JSON-LD
 * based on per-page ACF fields, falling back to the post title and excerpt.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('document_title_parts', function ($parts) {
    if (is_singular()) {
        $custom = get_post_meta(get_the_ID(), 'seo_title', true);
        if (!empty($custom)) {
            $parts['title'] = $custom;
        }
    }
    return $parts;
});

add_action('wp_head', 'blackwood_render_head_meta', 5);
function blackwood_render_head_meta(): void
{
    if (!is_singular()) {
        return;
    }

    $post_id     = get_the_ID();
    $description = trim((string) get_post_meta($post_id, 'seo_description', true));
    $canonical   = trim((string) get_post_meta($post_id, 'seo_canonical', true));
    $noindex     = (bool) get_post_meta($post_id, 'seo_noindex', true);

    if ($description === '') {
        $description = wp_strip_all_tags(get_the_excerpt($post_id));
    }
    if ($canonical === '') {
        $canonical = get_permalink($post_id);
    }

    if ($noindex) {
        echo '<meta name="robots" content="noindex, nofollow">' . "\n";
    } else {
        echo '<meta name="robots" content="index, follow, max-image-preview:large">' . "\n";
    }

    if ($description !== '') {
        printf(
            '<meta name="description" content="%s">' . "\n",
            esc_attr(mb_substr($description, 0, 160))
        );
    }

    printf('<link rel="canonical" href="%s">' . "\n", esc_url($canonical));

    // Open Graph
    printf('<meta property="og:type" content="%s">' . "\n", is_singular('product') ? 'product' : 'website');
    printf('<meta property="og:title" content="%s">' . "\n", esc_attr(get_the_title($post_id)));
    printf('<meta property="og:url" content="%s">' . "\n", esc_url($canonical));
    if ($description !== '') {
        printf('<meta property="og:description" content="%s">' . "\n", esc_attr($description));
    }
    if (has_post_thumbnail($post_id)) {
        $img = wp_get_attachment_image_url(get_post_thumbnail_id($post_id), 'bw-hero');
        if ($img) {
            printf('<meta property="og:image" content="%s">' . "\n", esc_url($img));
        }
    }

    // JSON-LD
    blackwood_render_jsonld($post_id);
}

function blackwood_render_jsonld(int $post_id): void
{
    $org = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => get_bloginfo('name'),
        'url'      => home_url('/'),
    ];
    $logo_id = (int) get_theme_mod('custom_logo');
    if ($logo_id) {
        $org['logo'] = wp_get_attachment_image_url($logo_id, 'full');
    }

    $graph = [$org];

    if (is_singular('product')) {
        $graph[] = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Product',
            'name'        => get_the_title($post_id),
            'description' => wp_strip_all_tags(get_the_excerpt($post_id)),
            'image'       => has_post_thumbnail($post_id)
                ? wp_get_attachment_image_url(get_post_thumbnail_id($post_id), 'bw-hero')
                : null,
            'brand'       => ['@type' => 'Brand', 'name' => get_bloginfo('name')],
        ];
    }

    printf(
        '<script type="application/ld+json">%s</script>' . "\n",
        wp_json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );
}
