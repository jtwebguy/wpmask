<?php
add_action('template_redirect', function() {
    if (is_admin() || (defined('DOING_AJAX') && DOING_AJAX) || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }
    ob_start(function($buffer) {
        $content_mask = sanitize_title(get_option('wp_mask_content', 'resources'));
        $includes_mask = sanitize_title(get_option('wp_mask_includes', 'system'));
        $rest_mask = sanitize_title(get_option('wp_mask_rest', 'api'));

        $replacements = array(
            '/wp-content/'  => '/' . $content_mask . '/',
            '/wp-includes/' => '/' . $includes_mask . '/',
            '/wp-json/'     => '/' . $rest_mask . '/',
        );

        $site = rtrim(site_url(), '/');
        $home = rtrim(home_url(), '/');
        $replacements[$site . '/wp-content/'] = $site . '/' . $content_mask . '/';
        $replacements[$site . '/wp-includes/'] = $site . '/' . $includes_mask . '/';
        $replacements[$home . '/wp-content/'] = $home . '/' . $content_mask . '/';
        $replacements[$home . '/wp-includes/'] = $home . '/' . $includes_mask . '/';

        $buffer = str_replace(array_keys($replacements), array_values($replacements), $buffer);

        return $buffer;
    });
});

add_action('init', function() {
    remove_action('wp_head', 'wp_generator');
});

add_filter('rest_pre_serve_request', function($served, $result, $request, $server) {
    @header_remove('X-WP-Total');
    @header_remove('X-WP-TotalPages');
    return $served;
}, 10, 4);

add_action('send_headers', function() {
    @header_remove('X-Powered-By');
});



