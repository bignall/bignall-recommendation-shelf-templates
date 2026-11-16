<?php
/**
 * Loads the block-theme layout styles on Where to Buy pages and in the Site Editor.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\BlockTheme;

use WhereToBuyTemplates\App;

final class Assets {

	public const HANDLE = 'wtbt-block-layouts';

	public static function init(): void {
		add_action( 'enqueue_block_assets', array( self::class, 'enqueue' ) );
	}

	/** Every class is prefixed wtbt-, so the stylesheet only affects these templates. */
	public static function enqueue(): void {
		if ( ! wp_is_block_theme() ) {
			return;
		}
		if ( ! is_admin() && ! is_singular( 'wtb_item' ) && ! is_post_type_archive( 'wtb_item' ) && ! is_tax( 'wtb_item_category' ) ) {
			return;
		}
		$file = App::plugin()->path() . 'assets/block-layouts.css';
		wp_enqueue_style(
			self::HANDLE,
			plugins_url( 'assets/block-layouts.css', App::plugin()->file() ),
			array(),
			(string) ( file_exists( $file ) ? filemtime( $file ) : App::plugin()->currentVersion() )
		);
	}
}
