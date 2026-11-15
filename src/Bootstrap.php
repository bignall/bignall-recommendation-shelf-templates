<?php
/**
 * Plugin definition: lifecycle handled by WP Foundation.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates;

use WhereToBuyTemplates\Vendor\Bignall\WPFoundation\Plugin;

final class Bootstrap {

	public const PREFIX       = 'wtbt';
	public const CORE         = 'where-to-buy/where-to-buy.php';
	public const CORE_VERSION = '0.5.0';

	public static function plugin( string $file ): Plugin {
		return Plugin::create( $file, self::PREFIX )
			->requires( php: '8.1', wp: '6.7', plugins: array( self::CORE => 'Where to Buy' ) )
			->requirement( array( self::class, 'coreVersion' ) )
			->options( array( Settings::OPTION => Settings::defaults() ) )
			->deleteDataOnUninstall( true )
			->onReady( static fn ( Plugin $plugin ) => App::boot( $plugin ) );
	}

	/** Where to Buy must be new enough to have the shortcodes the templates use. */
	public static function coreVersion(): ?string {
		if ( ! defined( 'WTB_FILE' ) ) {
			return null; // Not active: the plugin requirement reports that.
		}
		$version = (string) get_file_data( WTB_FILE, array( 'Version' => 'Version' ) )['Version'];
		if ( version_compare( $version, self::CORE_VERSION, '>=' ) ) {
			return null;
		}
		/* translators: 1: required version, 2: installed version */
		return sprintf( __( 'Where to Buy Templates needs Where to Buy %1$s or newer (you have %2$s).', 'where-to-buy-templates' ), self::CORE_VERSION, $version );
	}
}
