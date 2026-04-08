<?php
/**
 * Legacy URL 301 redirects.
 *
 * Keep the map in this file so deploys can change it atomically. The keys are
 * source request paths (no host, leading slash); values are target paths or
 * absolute URLs. Trailing slashes are significant.
 */

if (!defined('ABSPATH')) {
    exit;
}

function blackwood_redirect_map(): array
{
    return [
        '/products.html'              => '/timber/',
        '/products/blackbutt.html'    => '/timber/blackbutt/',
        '/products/spotted-gum.html'  => '/timber/spotted-gum/',
        '/products/jarrah.html'       => '/timber/jarrah/',
        '/services.html'              => '/applications/',
        '/contact.html'               => '/contact/',
        '/about-us.html'              => '/about/',
        '/gallery-old/'               => '/gallery/',
    ];
}

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax()) {
        return;
    }

    $request_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!$request_path) {
        return;
    }

    $map = blackwood_redirect_map();
    if (isset($map[$request_path])) {
        $target = $map[$request_path];
        if (!preg_match('~^https?://~', $target)) {
            $target = home_url($target);
        }
        wp_redirect($target, 301);
        exit;
    }
});
