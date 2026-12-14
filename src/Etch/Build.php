<?php
/**
 * Shorthand for building Etch block trees. Every class name on an element is also listed as a
 * style selector (".name"), which the installer maps to the layout's Etch styles.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Etch;

final class Build {

	/**
	 * An HTML element.
	 *
	 * @param string               $tag      Tag name.
	 * @param string|null          $class    Space-separated classes.
	 * @param list<Node>           $children Children.
	 * @param array<string,string> $attrs    Other HTML attributes.
	 * @param string|null          $name     Name shown in Etch's structure panel.
	 * @param list<string>         $extra    Extra style ids to put first (Etch built-ins).
	 */
	public static function el( string $tag, ?string $class, array $children = array(), array $attrs = array(), ?string $name = null, array $extra = array() ): Node {
		$a = array();
		if ( null !== $name ) {
			$a['metadata'] = array( 'name' => $name );
		}
		$a['tag']        = $tag;
		$a['attributes'] = null !== $class && '' !== $class ? array_merge( $attrs, array( 'class' => $class ) ) : $attrs;
		$styles          = array_merge( $extra, self::selectors( $class ) );
		if ( $styles ) {
			$a['styles'] = $styles;
		}
		return new Node( 'etch/element', $a, $children );
	}

	/** Text, which may hold Etch dynamic data such as {this.title}. */
	public static function text( string $content ): Node {
		return new Node(
			'etch/text',
			array(
				'metadata' => array( 'name' => 'Text' ),
				'content'  => $content,
			)
		);
	}

	/** An element holding just text. */
	public static function textEl( string $tag, ?string $class, string $content, string $name, array $attrs = array() ): Node {
		return self::el( $tag, $class, array( self::text( $content ) ), $attrs, $name );
	}

	/**
	 * Show children only when an expression is truthy ("this.excerpt") or falsy ("!term.slug").
	 *
	 * @param list<Node> $children Children.
	 */
	public static function when( string $expression, string $name, array $children ): Node {
		$negate = str_starts_with( $expression, '!' );
		$left   = ltrim( $expression, '!' );
		return new Node(
			'etch/condition',
			array(
				'metadata'        => array( 'name' => $name ),
				'condition'       => array(
					'leftHand'  => $left,
					'operator'  => $negate ? 'isFalsy' : 'isTruthy',
					'rightHand' => null,
				),
				'conditionString' => $expression,
			),
			$children
		);
	}

	/** Raw HTML, used for Recommendation Shelf's shortcodes (Etch runs shortcodes in it). */
	public static function raw( string $content, string $name ): Node {
		return new Node(
			'etch/raw-html',
			array(
				'metadata' => array( 'name' => $name ),
				'content'  => $content,
				'unsafe'   => 'true',
			)
		);
	}

	/** A media library image, e.g. the item's photo {this.image.id}. */
	public static function image( string $class, string $media_id, string $name, array $attrs = array() ): Node {
		return new Node(
			'etch/dynamic-image',
			array(
				'metadata'   => array( 'name' => $name ),
				'tag'        => 'img',
				'attributes' => array_merge(
					array(
						'mediaId'   => $media_id,
						'useSrcSet' => 'true',
						'class'     => $class,
						'alt'       => '',
					),
					$attrs
				),
				'styles'     => self::selectors( $class ),
			)
		);
	}

	/**
	 * An Etch section with its container, as Etch's own Section element builds it.
	 *
	 * @param list<Node> $children Container children.
	 */
	public static function section( string $class, array $children, string $name, string $tag = 'section' ): Node {
		return self::el(
			$tag,
			$class,
			array(
				self::el( 'div', null, $children, array( 'data-etch-element' => 'container' ), $name . ' container', array( 'etch-container-style' ) ),
			),
			array( 'data-etch-element' => 'section' ),
			$name,
			array( 'etch-section-style' )
		);
	}

	/**
	 * Repeat children for each result of a loop: etch_main_query is the page's own query.
	 *
	 * @param array<string, mixed> $params Loop parameters, keys with Etch's $ prefix.
	 * @param list<Node>           $children Children.
	 */
	public static function loop( string $loop_id, string $item_id, array $params, array $children, string $name ): Node {
		$a = array(
			'metadata' => array( 'name' => $name ),
			'loopId'   => $loop_id,
		);
		if ( $params ) {
			$a['loopParams'] = $params;
		}
		$a['itemId'] = $item_id;
		return new Node( 'etch/loop', $a, $children );
	}

	/** The item's own content (its notes). */
	public static function content(): Node {
		return new Node(
			'core/post-content',
			array(
				'align'  => 'full',
				'layout' => array( 'type' => 'default' ),
			)
		);
	}

	/** An Etch component, such as the site's header or footer. */
	public static function component( int $ref ): Node {
		return new Node(
			'etch/component',
			array(
				'ref'        => $ref,
				'attributes' => array(),
			)
		);
	}

	/** @return list<string> ".a", ".b" for class="a b". */
	private static function selectors( ?string $class ): array {
		if ( null === $class ) {
			return array();
		}
		return array_values( array_map( static fn ( string $c ): string => '.' . $c, array_filter( explode( ' ', $class ) ) ) );
	}
}
