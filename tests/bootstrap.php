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
