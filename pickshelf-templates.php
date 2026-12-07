<?php
/**
 * Plugin Name:       PickShelf Templates
 * Plugin URI:        https://rbcreativesolutions.net/pickshelf-templates/
 * Description:       Ready-made templates for PickShelf: an item page and a list page in two layouts, for Etch or any block theme.
 * Version:           1.2.0
 * Requires at least: 6.7
 * Requires PHP:      8.1
 * Requires Plugins:  pickshelf
 * Author:            RB Creative Solutions
 * Author URI:        https://rbcreativesolutions.net/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pickshelf-templates
 *
 * @package PickShelfTemplates
 */

defined( 'ABSPATH' ) || exit;

// Keep this file PHP 5.6-compatible so old hosts get a notice instead of a parse error.
if ( version_compare( PHP_VERSION, '8.1', '<' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'PickShelf Templates requires PHP 8.1 or newer.', 'pickshelf-templates' ) . '</p></div>';
		}
	);
	return;
}

// The same add-on from before it was renamed (Where to Buy Templates) uses the same settings, so
// PickShelf Templates turns it off and takes over.
$pickshelf_templates_off = function () {
	$old = 'where-to-buy-templates/where-to-buy-templates.php';
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( is_plugin_active( $old ) ) {
		deactivate_plugins( $old, true );
	}
};
register_activation_hook( __FILE__, $pickshelf_templates_off );
add_action( 'admin_init', $pickshelf_templates_off );

// The old copy may already have loaded its classes in this request: let it finish, it is turned
// off above.
if ( class_exists( 'WhereToBuyTemplates\\Bootstrap', false ) || defined( 'PICKSHELF_TEMPLATES_FILE' ) ) {
	return;
}
define( 'PICKSHELF_TEMPLATES_FILE', __FILE__ );

if ( ! file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'PickShelf Templates is missing its dependencies. Run "composer install" in the plugin folder, or install a release zip.', 'pickshelf-templates' ) . '</p></div>';
		}
	);
	return;
}

if ( file_exists( __DIR__ . '/vendor-prefixed/autoload.php' ) ) {
	require_once __DIR__ . '/vendor-prefixed/autoload.php';
}
require_once __DIR__ . '/vendor/autoload.php';

PickShelfTemplates\Bootstrap::plugin( __FILE__ )->boot();
