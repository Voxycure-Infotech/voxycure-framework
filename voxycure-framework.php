<?php

/**
 * Plugin Name: Voxycure Framework
 * Plugin URI: https://github.com/Voxycure-Infotech/voxycure-framework
 * Description: A code-first framework for WordPress blocks, fields, post types, taxonomies, and option pages.
 * Version: 3.1.0
 * Author: Voxycure Infotech
 * Author URI: https://voxycureinfotech.com/
 * Update URI: https://github.com/Voxycure-Infotech/voxycure-framework
 * License: GPL-2.0-or-later
 * Text Domain: voxycure-framework
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

declare(strict_types=1);

use function Voxyframe\voxycure_require_once;

defined('ABSPATH') || exit;

// The developer copy and the public copy can both be installed. Only the first one runs.
if (defined('VOXYFRAME_VER')) {
    return;
}

define('VOXYFRAME_VER', '3.1.0');
define('VOXYFRAME_DIR', __DIR__);
define('VOXYFRAME_FILE', __FILE__);
define('VOXYFRAME_URL', plugin_dir_url(__FILE__));

// Include essential functions required by the plugin.
require_once VOXYFRAME_DIR . '/voxycure-functions.php';

voxycure_require_once('includes/Classes/class-registry.php');
voxycure_require_once('includes/Classes/class-discovery.php');
voxycure_require_once('includes/Classes/class-field.php');
voxycure_require_once('includes/Classes/class-display.php');
voxycure_require_once('includes/Classes/class-migration.php');
voxycure_require_once('includes/Classes/class-field-value.php');
voxycure_require_once('includes/Classes/class-conditions.php');
voxycure_require_once('includes/Classes/class-cache.php');
voxycure_require_once('includes/functions.php');
voxycure_require_once('includes/Classes/class-components.php');
voxycure_require_once('includes/Classes/class-block-tools.php');
voxycure_require_once('includes/Classes/class-cpt-tax-registrar.php');
voxycure_require_once('includes/Classes/class-woocommerce-product-fields.php');
voxycure_require_once('includes/Classes/class-gutenberg-editor.php');
voxycure_require_once('includes/Classes/class-options-pages.php');
voxycure_require_once('includes/Classes/class-relationship-search.php');
voxycure_require_once('includes/Classes/class-rest-controller.php');
voxycure_require_once('includes/Classes/class-updater.php');

/**
 * Schedule a one-time local rewrite refresh after activation.
 *
 * This callback does not make a network request or transmit site data.
 */
register_activation_hook(__FILE__, static function (): void {
    set_transient('voxycure_flush_rewrite', 1, MINUTE_IN_SECONDS);
});
