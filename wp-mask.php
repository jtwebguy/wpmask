<?php
/**
 * Plugin Name: WPMask
 * Plugin URI: https://wordpress.org/plugins/wpmask/
 * Description: Hide and disguise WordPress core paths for improved privacy. Masks wp-content, wp-includes, and API endpoints. Repo-compliant and fully reversible.
 * Version: 1.1.2
 * Author: John Boncalos
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */


if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define('WPMASK_VERSION','1.1.1');

require_once __DIR__ . '/includes/rewrite.php';
require_once __DIR__ . '/includes/obfuscate.php';
require_once __DIR__ . '/includes/admin-page.php';
