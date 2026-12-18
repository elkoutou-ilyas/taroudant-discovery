<?php
/**
 * Keep WordPress links on a temporary Cloudflare preview URL.
 * The preview link is for visitors only; the dashboard stays local.
 */

$td_preview_host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));

if (!preg_match('/^[a-z0-9-]+\.trycloudflare\.com(?::\d+)?$/', $td_preview_host)) {
    return;
}

$td_preview_host = preg_replace('/:\d+$/', '', $td_preview_host);
$td_preview_origin = 'https://' . $td_preview_host;

// The public Cloudflare edge terminates HTTPS and forwards requests to local HTTP.
$_SERVER['HTTPS'] = 'on';

add_filter('pre_option_home', static function ($value) use ($td_preview_origin) {
    return $td_preview_origin;
});
add_filter('pre_option_siteurl', static function ($value) use ($td_preview_origin) {
    return $td_preview_origin;
});

// The Docker image pins WP_CONTENT_URL to localhost, so rewrite asset URLs
// when a visitor arrives through the temporary public hostname.
$td_rewrite_preview_url = static function ($url) use ($td_preview_origin) {
    return preg_replace(
        '#^https?://localhost(?::\d+)?(?=/|$)#i',
        $td_preview_origin,
        (string) $url
    );
};
add_filter('content_url', $td_rewrite_preview_url);
add_filter('theme_root_uri', $td_rewrite_preview_url);
add_filter('plugins_url', $td_rewrite_preview_url);
add_filter('style_loader_src', $td_rewrite_preview_url);
add_filter('script_loader_src', $td_rewrite_preview_url);
add_filter('home_url', $td_rewrite_preview_url);
add_filter('site_url', $td_rewrite_preview_url);
add_filter('post_type_archive_link', $td_rewrite_preview_url);
add_filter('post_type_link', $td_rewrite_preview_url);
add_filter('page_link', $td_rewrite_preview_url);
add_filter('term_link', $td_rewrite_preview_url);
add_filter('wp_get_attachment_url', $td_rewrite_preview_url);
add_filter('nav_menu_link_attributes', static function ($attributes) use ($td_rewrite_preview_url) {
    if (isset($attributes['href'])) {
        $attributes['href'] = $td_rewrite_preview_url($attributes['href']);
    }
    return $attributes;
});

// Do not expose the WordPress login or dashboard through a public preview link.
$td_request_path = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
if ($td_request_path === '/wp-login.php' || strpos($td_request_path, '/wp-admin') === 0) {
    status_header(403);
    nocache_headers();
    exit('WordPress admin is available on the local computer only.');
}
