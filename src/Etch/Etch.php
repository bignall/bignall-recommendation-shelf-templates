<?php
/**
 * Talks to Etch through its own REST routes (called in-process), so the add-on doesn't depend on
 * how Etch stores things internally.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Etch;

final class Etch {

	/** Etch is active: its REST routes are registered. */
	public static function active(): bool {
		return function_exists( 'rest_get_server' ) && isset( rest_get_server()->get_routes( 'etch-api' )['/etch-api/styles'] );
	}

	/**
	 * Components on the site, for choosing the header and footer.
	 *
	 * @return list<array{id: int, name: string, key: string}>
	 */
	public static function components(): array {
		$data = self::request( 'GET', '/etch-api/components/list' );
		$out  = array();
		foreach ( is_array( $data ) ? $data : array() as $c ) {
			if ( is_array( $c ) && isset( $c['id'] ) ) {
				$out[] = array(
					'id'   => (int) $c['id'],
					'name' => (string) ( $c['name'] ?? $c['key'] ?? $c['id'] ),
					'key'  => (string) ( $c['key'] ?? '' ),
				);
			}
		}
		return $out;
	}

	/** The component that looks like the site's header or footer, or 0. */
	public static function guessComponent( string $role ): int {
		foreach ( self::components() as $c ) {
			if ( false !== stripos( $c['key'] . ' ' . $c['name'], $role ) ) {
				return $c['id'];
			}
		}
		return 0;
	}

	/**
	 * Every Etch style, keyed by style id, exactly as Etch stores them. (PUT /etch-api/styles
	 * saves its body as the whole etch_styles option, so it must go back in this same shape.)
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function styles(): array {
		$data = self::request( 'GET', '/etch-api/styles' );
		if ( is_object( $data ) ) {
			$data = get_object_vars( $data );
		}
		if ( ! is_array( $data ) ) {
			return array();
		}
		$out = array();
		foreach ( $data as $id => $style ) {
			if ( is_array( $style ) ) {
				$out[ (string) $id ] = $style;
			}
		}
		return $out;
	}

	/**
	 * Add or update styles by selector and save them all.
	 *
	 * @param array<string, string> $css  Selector => CSS.
	 * @param list<string>          $keep Selectors to leave as they are when Etch already has them.
	 * @return array{ids: array<string, string>, previous: array<string, string>} Selector => style
	 *         id for every selector, and the CSS that was replaced (for undo).
	 */
	public static function upsertStyles( array $css, array $keep = array() ): array {
		$styles   = self::styles();
		$ids      = array();
		$previous = array();

		foreach ( $css as $selector => $rules ) {
			$found = null;
			foreach ( $styles as $id => $style ) {
				if ( ( $style['selector'] ?? '' ) === $selector && empty( $style['readonly'] ) ) {
					$found = (string) $id;
					break;
				}
			}
			if ( null !== $found && in_array( $selector, $keep, true ) ) {
				$ids[ $selector ] = $found;
				continue;
			}
			if ( null !== $found ) {
				$previous[ $selector ]   = (string) ( $styles[ $found ]['css'] ?? '' );
				$styles[ $found ]['css'] = $rules;
				$ids[ $selector ]        = $found;
				continue;
			}
			$id            = self::newId( array_map( 'strval', array_keys( $styles ) ) );
			$styles[ $id ] = array(
				'collection' => 'default',
				'selector'   => $selector,
				'css'        => $rules,
				'readonly'   => false,
				'type'       => 'class',
			);
			$ids[ $selector ] = $id;
		}

		$saved = self::request( 'PUT', '/etch-api/styles', $styles );
		if ( $saved instanceof \WP_Error ) {
			throw new \RuntimeException( $saved->get_error_message() ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- not output; shown escaped where caught.
		}
		return array(
			'ids'      => $ids,
			'previous' => $previous,
		);
	}

	/**
	 * A style id in Etch's format: 7 lowercase letters and digits. It starts with a letter so PHP
	 * never turns it into an integer array key.
	 */
	public static function newId( array $taken = array() ): string {
		do {
			$id = 'abcdefghijklmnopqrstuvwxyz'[ random_int( 0, 25 ) ];
			for ( $i = 1; $i < 7; $i++ ) {
				$id .= 'abcdefghijklmnopqrstuvwxyz0123456789'[ random_int( 0, 35 ) ];
			}
		} while ( in_array( $id, $taken, true ) );
		return $id;
	}

	/**
	 * @param mixed $body Request body, sent as JSON.
	 * @return mixed Response data, or WP_Error.
	 */
	private static function request( string $method, string $route, $body = null ) {
		$request = new \WP_REST_Request( $method, $route );
		if ( null !== $body ) {
			$request->set_header( 'Content-Type', 'application/json' );
			$request->set_body( (string) wp_json_encode( $body ) );
		}
		$response = rest_do_request( $request );
		if ( $response->is_error() ) {
			return $response->as_error();
		}
		return $response->get_data();
	}
}
