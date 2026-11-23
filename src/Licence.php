<?php
/**
 * Licensing through Freemius.
 *
 * Where to Buy Templates is sold with a one-time licence (1 site or unlimited sites). A licence
 * is needed to install templates; putting templates back always works, and installed templates
 * keep working whatever happens to the licence, because they live in the site.
 *
 * Freemius gets its own "Templates licence" page (where it shows licence activation), so the
 * Templates page, and its Put back buttons, are never hidden behind the activation screen.
 *
 * Buying happens on the product page, not Freemius's built-in pricing screen, so buyers see the
 * same prices, refund terms and support wording as on the website.
 *
 * Until ID and PUBLIC_KEY are filled in, Freemius isn't loaded and the build counts as licensed,
 * so development builds can be tested. The release workflow refuses to build without them.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates;

use WhereToBuyTemplates\Vendor\Bignall\WPFoundation\Plugin;

final class Licence {

	/** Freemius product ID, from the Freemius dashboard (Settings → Keys). */
	public const ID = '45196';

	/** Freemius public key (starts pk_). Public by design: it ships in the plugin. */
	public const PUBLIC_KEY = 'pk_47e4c8eb7e0247639eb3050900105';

	/** The product page, where the prices and buy buttons are. */
	public const PRODUCT_URL = 'https://rbcreativesolutions.net/where-to-buy-templates/';

	public const SLUG = 'where-to-buy-templates';
	public const PAGE = 'wtb-templates-licence';

	private static ?\Freemius $fs = null;

	/** Whether this build has its Freemius product ID and public key. */
	public static function configured(): bool {
		return '' !== self::ID && '' !== self::PUBLIC_KEY;
	}

	/**
	 * Start Freemius. Called from the main plugin file as it loads, which Freemius requires.
	 *
	 * @param string $file Main plugin file.
	 */
	public static function init( string $file ): void {
		if ( null !== self::$fs || ! self::configured() || ! function_exists( 'fs_dynamic_init' ) ) {
			return;
		}

		self::$fs = fs_dynamic_init(
			array(
				'id'               => self::ID,
				'slug'             => self::SLUG,
				'type'             => 'plugin',
				'public_key'       => self::PUBLIC_KEY,
				'is_premium'       => true,
				'is_premium_only'  => true,
				'has_addons'       => false,
				'has_paid_plans'   => true,
				'is_org_compliant' => false,
				'menu'             => array(
					'slug'    => self::PAGE,
					'account' => false,
					'contact' => false,
					'support' => false,
					'pricing' => false,
					'parent'  => array( 'slug' => 'edit.php?post_type=wtb_item' ),
				),
			)
		);

		// Freemius's own buy and renew links go to the product page too.
		self::$fs->add_filter( 'pricing_url', static fn (): string => self::PRODUCT_URL );

		// WordPress keeps one uninstall hook per plugin, and both Freemius and WP Foundation
		// register one. Whichever wins, WP Foundation's cleanup runs.
		self::$fs->add_action(
			'after_uninstall',
			static function () use ( $file ): void {
				Plugin::instance( plugin_basename( $file ) )?->lifecycle()->uninstall();
			}
		);

		do_action( 'wtbt_fs_loaded', self::$fs );
	}

	/** The Freemius instance, once started. */
	public static function fs(): ?\Freemius {
		return self::$fs;
	}

	/** Whether this site may install templates. */
	public static function active(): bool {
		if ( ! self::configured() ) {
			/**
			 * Development builds (no Freemius keys yet) count as licensed.
			 *
			 * @param bool $licensed
			 */
			return (bool) apply_filters( 'wtbt_unconfigured_is_licensed', true );
		}
		return null !== self::$fs && self::$fs->can_use_premium_code();
	}

	/** Where to activate or manage the licence. */
	public static function url(): string {
		if ( null !== self::$fs && self::$fs->is_registered() ) {
			return self::$fs->get_account_url();
		}
		return admin_url( 'edit.php?post_type=wtb_item&page=' . self::PAGE );
	}

	/** Where to buy a licence. */
	public static function buyUrl(): string {
		return self::PRODUCT_URL;
	}
}
