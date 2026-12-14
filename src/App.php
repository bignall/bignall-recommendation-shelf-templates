<?php
/**
 * Starts the add-on once WP Foundation says it's ready.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates;

use BignallRSTemplates\Vendor\Bignall\WPFoundation\Plugin;

final class App {

	private static ?Plugin $plugin = null;

	public static function boot( Plugin $plugin ): void {
		self::$plugin = $plugin;
		if ( is_admin() ) {
			Admin\TemplatesPage::init();
		}
	}

	public static function plugin(): Plugin {
		if ( null === self::$plugin ) {
			throw new \LogicException( 'Recommendation Shelf Templates is not ready yet.' );
		}
		return self::$plugin;
	}
}
