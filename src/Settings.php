<?php
/**
 * Add-on settings: which Etch components are the site's header and footer.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates;

final class Settings {

	public const OPTION = 'wtbt_settings';

	/** @return array<string, mixed> */
	public static function defaults(): array {
		return array(
			'header' => -1, // -1: not chosen yet, guess from the component names.
			'footer' => -1,
		);
	}

	public static function get( string $key ): mixed {
		$saved = get_option( self::OPTION, array() );
		$all   = array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
		$value = $all[ $key ] ?? null;
		if ( in_array( $key, array( 'header', 'footer' ), true ) && -1 === (int) $value ) {
			return Etch\Etch::guessComponent( $key );
		}
		return $value;
	}

	/** @param array<string, mixed> $values */
	public static function save( array $values ): void {
		$saved = get_option( self::OPTION, array() );
		update_option( self::OPTION, array_merge( self::defaults(), is_array( $saved ) ? $saved : array(), $values ) );
	}
}
