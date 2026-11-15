<?php
/**
 * Talks to Etch through its own REST routes (called in-process), so the add-on doesn't depend on
 * how Etch stores things internally.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Etch;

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
	 * Every Etch style, as Etch returns them.
	 *
	 * @return list<array<string, mixed>>
	 */
	public static function styles(): array {
		$data = self::request( 'GET', '/etch-api/styles' );
		if ( ! is_array( $data ) ) {
			return array();
		}
		$out = array();
		foreach ( $data as $key => $style ) {
			if ( is_array( $style ) ) {
				$style['id'] = (string) ( $style['id'] ?? $key );
				$out[]       = $style;
			}
		}
		return $out;
	}

	/**
	 * Add or update styles by selector and save them all.
	 *
	 * @param array<string, string> $css Selector => CSS.
	 * @return array{ids: array<string, string>, previous: array<string, string>} Selector => style
	 *         id for every selector, and the CSS that was replaced (for undo).
	 */
	public static function upsertStyles( array $css ): array {
		$styles   = self::styles();
		$taken    = array_column( $styles, 'id' );
		$ids      = array();
		$previous = array();

		foreach ( $css as $selector => $rules ) {
			$found = null;
			foreach ( $styles as $i => $style ) {
				if ( ( $style['selector'] ?? '' ) === $selector && empty( $style['readonly'] ) ) {
					$found = $i;
					break;
				}
			}
			if ( null !== $found ) {
				$previous[ $selector ]    = (string) ( $styles[ $found ]['css'] ?? '' );
				$styles[ $found ]['css']  = $rules;
				$ids[ $selector ]         = (string) $styles[ $found ]['id'];
				continue;
			}
			$id       = self::newId( $taken );
			$taken[]  = $id;
			$styles[] = array(
				'id'         => $id,
				'type'       => 'class',
				'selector'   => $selector,
				'collection' => 'default',
				'css'        => $rules,
				'readonly'   => false,
			);
			$ids[ $selector ] = $id;
		}

		$saved = self::request( 'PUT', '/etch-api/styles', $styles );
		if ( $saved instanceof \WP_Error ) {
			throw new \RuntimeException( $saved->get_error_message() );
		}
		return array(
			'ids'      => $ids,
			'previous' => $previous,
		);
	}

	/** A style id in Etch's format: 7 lowercase letters and digits. */
	public static function newId( array $taken = array() ): string {
		do {
			$id = '';
			for ( $i = 0; $i < 7; $i++ ) {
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
