<?php
/**
 * Starts the add-on once WP Foundation says it's ready.
 *
 * @package PickShelfTemplates
 */

declare(strict_types=1);

namespace PickShelfTemplates;

use PickShelfTemplates\Vendor\Bignall\WPFoundation\Plugin;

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
			throw new \LogicException( 'PickShelf Templates is not ready yet.' );
		}
		return self::$plugin;
	}
}
