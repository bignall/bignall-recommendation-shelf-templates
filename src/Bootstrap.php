<?php
/**
 * Plugin definition: lifecycle handled by WP Foundation.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates;

use BignallRSTemplates\Admin\TemplatesPage;
use BignallRSTemplates\Vendor\Bignall\WPFoundation\Plugin;
use BignallRSTemplates\Vendor\Bignall\WPFoundation\Support\Handlers\RemoteRegistrationHandler;
use BignallRSTemplates\Vendor\Bignall\WPFoundation\Support\Support;

final class Bootstrap {

	public const PREFIX       = 'wtbt';
	public const CORE         = 'bignall-recommendation-shelf/bignall-recommendation-shelf.php';
	public const CORE_VERSION = '0.15.0';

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
					__( 'Priority email support', 'bignall-recommendation-shelf-templates' ),
					__( 'Early access to new versions', 'bignall-recommendation-shelf-templates' ),
					__( 'Tips for styling your templates', 'bignall-recommendation-shelf-templates' ),
				),
				privacyUrl: self::PRIVACY_URL,
				confirmByEmail: true
			)
			->screens( 'bignall_rs_item_page_' . TemplatesPage::SLUG )
			// Not on WordPress.org yet, so no review link in the footer.
			->reviewUrl( '' );
	}

	public static function plugin( string $file ): Plugin {
		return Plugin::create( $file, self::PREFIX )
			->requires( php: '8.1', wp: '6.7', plugins: array( self::CORE => 'Bignall Recommendation Shelf' ) )
			->migration( '1.2.0', array( Etch\Installer::class, 'renameForRecommendationShelf' ) )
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

	/**
	 * Recommendation Shelf must be new enough to have the shortcodes and post type the templates use.
	 *
	 * Not translated: this is checked before init, and loading translations that early makes
	 * WordPress print a notice on sites that show debug messages, which stops redirects.
	 */
	public static function coreVersion(): ?string {
		if ( ! defined( 'BIGNALL_RS_FILE' ) ) {
			return null; // Not active: the plugin requirement reports that.
		}
		$version = (string) get_file_data( BIGNALL_RS_FILE, array( 'Version' => 'Version' ) )['Version'];
		if ( version_compare( $version, self::CORE_VERSION, '>=' ) ) {
			return null;
		}
		return sprintf( 'Recommendation Shelf Templates needs Recommendation Shelf %1$s or newer (you have %2$s).', self::CORE_VERSION, $version );
	}
}
