<?php
add_filter('content_url', function($url) {
    $mask = get_option('wp_mask_content', 'resources');
    return str_replace('wp-content', sanitize_title($mask), $url);
}, 10, 3);

add_filter('plugins_url', function($url) {
    return str_replace('wp-content/plugins', sanitize_title(get_option('wp_mask_content','resources')) . '/plugins', $url);
}, 10, 3);

add_filter('theme_root_uri', function($url) {
    return str_replace('wp-content/themes', sanitize_title(get_option('wp_mask_content','resources')) . '/themes', $url);
});

add_filter('includes_url', function($url) {
    $mask = get_option('wp_mask_includes', 'system');
    return str_replace('wp-includes', sanitize_title($mask), $url);
});

add_filter('rest_url', function($url) {
    $mask = get_option('wp_mask_rest', 'api');
    return str_replace('wp-json', sanitize_title($mask), $url);
});
