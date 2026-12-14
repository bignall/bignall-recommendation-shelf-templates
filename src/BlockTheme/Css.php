<?php
/**
 * Saves the block-theme layout styles into the active theme's Additional CSS (the custom CSS in
 * its global styles), so the installed templates keep their look after this add-on is
 * deactivated or deleted, and site owners can edit the styles in Appearance → Editor → Styles.
 *
 * Our CSS sits between two marker comments, so installing again replaces it and putting the
 * templates back removes it, without touching anything else in Additional CSS.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\BlockTheme;

final class Css {

	public const START = '/* Recommendation Shelf Templates: start */';
	public const END   = '/* Recommendation Shelf Templates: end */';

	/** The markers from before the rename to Recommendation Shelf Templates, so an old block is replaced too. */
	private const OLD = array( '/* Where to Buy Templates: start */', '/* Where to Buy Templates: end */' );

	/** The layouts' stylesheet, as shipped. */
	public static function source(): string {
		return trim( (string) file_get_contents( dirname( __DIR__, 2 ) . '/assets/block-layouts.css' ) );
	}

	/** Add or replace our block in the theme's Additional CSS. */
	public static function install(): void {
		self::write( self::merge( self::read(), self::source() ) );
	}

	/** Take our block out of the theme's Additional CSS. */
	public static function remove(): void {
		$css = self::read();
		if ( str_contains( $css, self::START ) || str_contains( $css, self::OLD[0] ) ) {
			self::write( self::strip( $css ) );
		}
	}

	/** $existing with our block replaced by (or followed by) $ours. */
	public static function merge( string $existing, string $ours ): string {
		$block = self::START . "\n" . $ours . "\n" . self::END;
		$rest  = self::strip( $existing );
		return '' === $rest ? $block : $rest . "\n\n" . $block;
	}

	/** $existing without our block. */
	public static function strip( string $existing ): string {
		foreach ( array( array( self::START, self::END ), self::OLD ) as $markers ) {
			$pattern  = '/\s*' . preg_quote( $markers[0], '/' ) . '.*?' . preg_quote( $markers[1], '/' ) . '\s*/s';
			$existing = (string) preg_replace( $pattern, "\n\n", $existing );
		}
		return trim( $existing );
	}

	/** @return array{ID: int, post_content: string} The theme's user global styles post. */
	private static function post(): array {
		$post = \WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );
		if ( empty( $post['ID'] ) ) {
			throw new \RuntimeException( __( 'The theme’s styles could not be found.', 'bignall-recommendation-shelf-templates' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- not output; shown escaped where caught.
		}
		return array(
			'ID'           => (int) $post['ID'],
			'post_content' => (string) ( $post['post_content'] ?? '' ),
		);
	}

	private static function read(): string {
		$data = json_decode( self::post()['post_content'], true );
		return is_array( $data ) ? (string) ( $data['styles']['css'] ?? '' ) : '';
	}

	private static function write( string $css ): void {
		$post = self::post();
		$data = json_decode( $post['post_content'], true );
		if ( ! is_array( $data ) ) {
			$data = array();
		}
		$data += array(
			'version'                     => \WP_Theme_JSON::LATEST_SCHEMA,
			'isGlobalStylesUserThemeJSON' => true,
		);
		if ( '' === $css ) {
			unset( $data['styles']['css'] );
			if ( empty( $data['styles'] ) ) {
				unset( $data['styles'] );
			}
		} else {
			$data['styles']['css'] = $css;
		}
		$result = wp_update_post(
			array(
				'ID'           => $post['ID'],
				'post_content' => wp_slash( (string) wp_json_encode( $data ) ),
			),
			true
		);
		if ( is_wp_error( $result ) ) {
			throw new \RuntimeException( $result->get_error_message() ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- not output; shown escaped where caught.
		}
		if ( function_exists( 'wp_clean_theme_json_cache' ) ) {
			wp_clean_theme_json_cache();
		}
	}
}
