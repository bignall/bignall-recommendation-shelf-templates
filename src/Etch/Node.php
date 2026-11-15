<?php
/**
 * One Etch block, and the markup Etch saves for it.
 *
 * Etch keeps templates as ordinary block markup (etch/element, etch/text, ...). Styles are
 * referenced by id; a Node holds selectors instead (".wtb-card"), which the installer swaps for
 * the ids the site's Etch gives them.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Etch;

final class Node {

	/** Blocks Etch saves as self-closing comments. */
	private const VOID = array( 'etch/text', 'etch/raw-html', 'core/post-content' );

	/**
	 * @param string             $type     Block name, e.g. etch/element.
	 * @param array<string,mixed> $attrs   Block attributes. 'styles' holds selectors until resolved.
	 * @param list<Node>         $children Inner blocks.
	 */
	public function __construct(
		public readonly string $type,
		public array $attrs = array(),
		public array $children = array()
	) {}

	/**
	 * Swap style selectors for Etch style ids, recursively. Selectors the map doesn't know (and
	 * Etch's built-in ids such as etch-section-style) pass through unchanged.
	 *
	 * @param array<string, string> $ids Selector => style id.
	 */
	public function resolveStyles( array $ids ): self {
		if ( isset( $this->attrs['styles'] ) && is_array( $this->attrs['styles'] ) ) {
			$this->attrs['styles'] = array_values( array_map( static fn ( string $s ): string => $ids[ $s ] ?? $s, $this->attrs['styles'] ) );
		}
		foreach ( $this->children as $child ) {
			$child->resolveStyles( $ids );
		}
		return $this;
	}

	/**
	 * Every style selector used in this tree.
	 *
	 * @return list<string>
	 */
	public function selectors(): array {
		$out = isset( $this->attrs['styles'] ) && is_array( $this->attrs['styles'] ) ? $this->attrs['styles'] : array();
		foreach ( $this->children as $child ) {
			$out = array_merge( $out, $child->selectors() );
		}
		return array_values( array_unique( $out ) );
	}

	/** Block markup, in the shape Etch itself saves. */
	public function serialize(): string {
		$name  = str_starts_with( $this->type, 'core/' ) ? substr( $this->type, 5 ) : $this->type;
		$json  = $this->attrs ? ' ' . self::json( $this->attrs ) : '';
		$open  = '<!-- wp:' . $name . $json;
		$close = '<!-- /wp:' . $name . ' -->';

		if ( in_array( $this->type, self::VOID, true ) && ! $this->children ) {
			return $open . ' /-->';
		}
		if ( ! $this->children ) {
			return $open . " -->\n\n" . $close;
		}
		$inner = implode( "\n\n", array_map( static fn ( Node $c ): string => $c->serialize(), $this->children ) );
		return $open . " -->\n" . $inner . "\n" . $close;
	}

	/**
	 * Serialize top-level blocks the way Etch joins them.
	 *
	 * @param list<Node> $nodes Blocks.
	 */
	public static function serializeAll( array $nodes ): string {
		return implode( '', array_map( static fn ( Node $n ): string => $n->serialize(), $nodes ) );
	}

	/**
	 * Attribute JSON as WordPress's serialize_block_attributes() writes it, so the markup parses
	 * back exactly and nothing in it can close the comment early.
	 *
	 * @param array<string, mixed> $attrs Attributes.
	 */
	public static function json( array $attrs ): string {
		$json = (string) json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		return strtr(
			$json,
			array(
				'--'   => '\\u002d\\u002d',
				'<'    => '\\u003c',
				'>'    => '\\u003e',
				'&'    => '\\u0026',
				'\\"'  => '\\u0022',
			)
		);
	}
}
