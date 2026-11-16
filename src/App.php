<?php
/**
 * Starts the add-on once WP Foundation says it's ready.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates;

use WhereToBuyTemplates\Vendor\Bignall\WPFoundation\Plugin;

final class App {

	private static ?Plugin $plugin = null;

	public static function boot( Plugin $plugin ): void {
		self::$plugin = $plugin;
		load_plugin_textdomain( 'where-to-buy-templates', false, dirname( $plugin->basename() ) . '/languages' );
		if ( is_admin() ) {
			Admin\TemplatesPage::init();
			Admin\LicencePage::init();
		}
	}

	public static function plugin(): Plugin {
		if ( null === self::$plugin ) {
			throw new \LogicException( 'Where to Buy Templates is not ready yet.' );
		}
		return self::$plugin;
	}
}
