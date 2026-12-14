<?php
/**
 * The layouts this add-on ships.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Layouts;

final class Registry {

	/** @return array<string, Layout> Keyed by id. */
	public static function all(): array {
		$layouts = array();
		foreach ( array( new Grid(), new Rows() ) as $layout ) {
			$layouts[ $layout->id() ] = $layout;
		}
		return $layouts;
	}

	public static function get( string $id ): ?Layout {
		return self::all()[ $id ] ?? null;
	}
}
