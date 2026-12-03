<?php
/**
 * Plugin definition: lifecycle handled by WP Foundation.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates;

use WhereToBuyTemplates\Admin\TemplatesPage;
use WhereToBuyTemplates\Vendor\Bignall\WPFoundation\Plugin;
use WhereToBuyTemplates\Vendor\Bignall\WPFoundation\Support\Handlers\RemoteRegistrationHandler;
use WhereToBuyTemplates\Vendor\Bignall\WPFoundation\Support\Support;

final class Bootstrap {

	public const PREFIX       = 'wtbt';
	public const CORE         = 'where-to-buy/where-to-buy.php';
	public const CORE_VERSION = '0.5.0';

	public const SUPPORT_URL  = 'https://rbcreativesolutions.net/support/';
	public const PRIVACY_URL  = 'https://rbcreativesolutions.net/privacy-policy/';
	public const REGISTER_URL = 'https://rbcreativesolutions.net/wp-json/rb-registrations/v1/register';

	/**
	 * The support box on the Templates page, with optional free registration. Shared with the
	 * other RB Creative Solutions plugins, so registering once covers them all.
	 */
	public static function support(): Support {
		return Support::make( self::SUPPORT_URL )
			->author( 'RB Creative Solutions' )
			->group( 'rb-creative-solutions' )
			->registration(
				new RemoteRegistrationHandler( self::REGISTER_URL ),
				perks: array(
					__( 'Priority email support', 'where-to-buy-templates' ),
					__( 'Early access to new versions', 'where-to-buy-templates' ),
					__( 'Tips for styling your templates', 'where-to-buy-templates' ),
				),
				privacyUrl: self::PRIVACY_URL,
				confirmByEmail: true
			)
			->screens( 'wtb_item_page_' . TemplatesPage::SLUG )
			// Not on WordPress.org yet, so no review link in the footer.
			->reviewUrl( '' );
	}

	public static function plugin( string $file ): Plugin {
		return Plugin::create( $file, self::PREFIX )
			->requires( php: '8.1', wp: '6.7', plugins: array( self::CORE => 'Where to Buy' ) )
			->requirement( array( self::class, 'coreVersion' ) )
			->options( array( Settings::OPTION => Settings::defaults() ) )
			->deleteDataOnUninstall( true )
			->onReady( static fn ( Plugin $plugin ) => App::boot( $plugin ) )
			// On init, so its translated text isn't loaded too early.
			->onReady(
				static function ( Plugin $plugin ): void {
					add_action( 'init', static fn () => $plugin->support( self::support() ) );
				}
			);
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
