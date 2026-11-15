<?php
/**
 * Plugin Name:       Where to Buy Templates
 * Plugin URI:        https://bignall.github.io/where-to-buy/
 * Description:       Ready-made Etch templates for Where to Buy: an item page and a list page in two layouts, styled from your Automatic.css settings.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      8.1
 * Requires Plugins:  where-to-buy
 * Author:            Arbe
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       where-to-buy-templates
 *
 * @package WhereToBuyTemplates
 */

defined( 'ABSPATH' ) || exit;

// Keep this file PHP 5.6-compatible so old hosts get a notice instead of a parse error.
if ( version_compare( PHP_VERSION, '8.1', '<' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Where to Buy Templates requires PHP 8.1 or newer.', 'where-to-buy-templates' ) . '</p></div>';
		}
	);
	return;
}

if ( ! file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Where to Buy Templates is missing its dependencies. Run "composer install" in the plugin folder, or install a release zip.', 'where-to-buy-templates' ) . '</p></div>';
		}
	);
	return;
}

if ( file_exists( __DIR__ . '/vendor-prefixed/autoload.php' ) ) {
	require_once __DIR__ . '/vendor-prefixed/autoload.php';
}
require_once __DIR__ . '/vendor/autoload.php';

WhereToBuyTemplates\Bootstrap::plugin( __FILE__ )->boot();
