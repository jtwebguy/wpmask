<?php
add_action('admin_menu', function() {
    add_options_page('WP Mask Settings', 'WP Mask', 'manage_options', 'wp-mask', 'wp_mask_admin_page');
});

function wp_mask_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    if (isset($_POST['wp_mask_save'])) {
        check_admin_referer('wp_mask_save_settings');
        update_option(
            'wp_mask_content',
            isset($_POST['wp_mask_content'])
                ? sanitize_text_field(wp_unslash($_POST['wp_mask_content']))
                : 'resources'
        );

        update_option(
            'wp_mask_includes',
            isset($_POST['wp_mask_includes'])
                ? sanitize_text_field(wp_unslash($_POST['wp_mask_includes']))
                : 'system'
        );

        update_option(
            'wp_mask_rest',
            isset($_POST['wp_mask_rest'])
                ? sanitize_text_field(wp_unslash($_POST['wp_mask_rest']))
                : 'api'
        );

        update_option(
            'wp_mask_plugins',
            isset($_POST['wp_mask_plugins'])
                ? sanitize_text_field(wp_unslash($_POST['wp_mask_plugins']))
                : 'modules'
        );

        update_option(
            'wp_mask_themes',
            isset($_POST['wp_mask_themes'])
                ? sanitize_text_field(wp_unslash($_POST['wp_mask_themes']))
                : 'layouts'
        );

        update_option('wp_mask_options', array('hide_generator' => 1));
        flush_rewrite_rules(false);
        echo '<div class="updated"><p>Settings saved.</p></div>';
    }

    $content = get_option('wp_mask_content', 'resources');
    $includes = get_option('wp_mask_includes', 'system');
    $rest = get_option('wp_mask_rest', 'api');

    $ht = "# WP Mask Rewrite Rules\n";
    $ht .= "RewriteEngine On\n\n";
    $ht .= "# Mask wp-content as /{$content}/\n";
    $ht .= "RewriteRule ^{$content}/(.*)$ wp-content/$1 [L]\n\n";
    $ht .= "# Mask wp-includes as /{$includes}/\n";
    $ht .= "RewriteRule ^{$includes}/(.*)$ wp-includes/$1 [L]\n\n";
    $ht .= "# Mask wp-json as /{$rest}/\n";
    $ht .= "RewriteRule ^{$rest}/(.*)$ index.php?rest_route=/$1 [L]\n";

    $ng = "location /{$content}/ {\n    alias " . ABSPATH . "wp-content/;\n}\n\n";
    $ng .= "location /{$includes}/ {\n    alias " . ABSPATH . "wp-includes/;\n}\n\n";
    $ng .= "location /{$rest}/ {\n    rewrite ^/{$rest}/(.*)$ /index.php?rest_route=/$1 last;\n}\n";
    ?>
    <div class="wrap">
        <h1>WP Mask Settings</h1>
        <form method="post">
            <?php wp_nonce_field('wp_mask_save_settings'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="wp_mask_content">Content folder mask</label></th>
                    <td><input name="wp_mask_content" id="wp_mask_content" value="<?php echo esc_attr($content); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="wp_mask_includes">Includes folder mask</label></th>
                    <td><input name="wp_mask_includes" id="wp_mask_includes" value="<?php echo esc_attr($includes); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="wp_mask_rest">REST API mask</label></th>
                    <td><input name="wp_mask_rest" id="wp_mask_rest" value="<?php echo esc_attr($rest); ?>" class="regular-text" /></td>
                </tr>
            </table>
            <p class="description" style="margin-top: 12px; color: #555;">
                <strong>Guide:</strong> Use only lowercase letters, numbers, and hyphens (e.g. <code>resources</code>, <code>my-system</code>).  
                No spaces, slashes, or special characters allowed. Avoid reserved paths like <code>admin</code>, <code>wp</code>, or <code>login</code>.
            </p>
            <?php submit_button('Save Settings', 'primary', 'wp_mask_save'); ?>
        </form>

        <h2>Optional .htaccess Rules (Apache)</h2>
        <p>To make masked URLs work directly on Apache, add the following before <code># BEGIN WordPress</code> in your <code>.htaccess</code>:</p>
        <textarea readonly rows="8" style="width:100%;font-family:monospace;"><?php echo esc_textarea($ht); ?></textarea>

        <h2>Nginx snippet (informational)</h2>
        <p>For Nginx users: add an appropriate alias/rewrite inside your server block (adjust filesystem paths as needed):</p>
        <textarea readonly rows="8" style="width:100%;font-family:monospace;"><?php echo esc_textarea($ng); ?></textarea>

        <p><em>Note: WP Mask will not modify server config files. These snippets are provided for convenience.</em></p>
    </div>
    <?php
}
