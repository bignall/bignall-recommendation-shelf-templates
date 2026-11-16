<?php
/**
 * Unit test bootstrap: WordPress isn't loaded, so stand in for the few functions layouts call.
 *
 * @package WhereToBuyTemplates
 */

require dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! function_exists( '__' ) ) {
	function __( string $text, string $domain = 'default' ): string { // phpcs:ignore
		return $text;
	}
}

if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( string $text, string $domain = 'default' ): string { // phpcs:ignore
		return htmlspecialchars( $text, ENT_QUOTES );
	}
}

if ( ! function_exists( 'wp_json_encode' ) ) {
	function wp_json_encode( $data, int $flags = 0 ) { // phpcs:ignore
		return json_encode( $data, $flags );
	}
}
