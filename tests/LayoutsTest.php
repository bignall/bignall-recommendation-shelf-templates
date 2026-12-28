<?php
/**
 * Every layout is complete and carries nothing from the sites it was first built for.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use BignallRSTemplates\Etch\Node;
use BignallRSTemplates\Layouts\Layout;
use BignallRSTemplates\Layouts\Registry;

final class LayoutsTest extends TestCase {

	/** @return array<string, array{Layout}> */
	public static function layouts(): array {
		$out = array();
		foreach ( Registry::all() as $id => $layout ) {
			$out[ $id ] = array( $layout );
		}
		return $out;
	}

	public function testBothLayoutsShip(): void {
		$this->assertSame( array( 'grid', 'rows' ), array_keys( Registry::all() ) );
	}

	#[DataProvider( 'layouts' )]
	public function testEveryClassHasAStyle( Layout $layout ): void {
		$styles = $layout->styles();
		foreach ( array_merge( $layout->single(), $layout->archive(), $layout->store() ) as $node ) {
			foreach ( $node->selectors() as $selector ) {
				if ( str_starts_with( $selector, 'etch-' ) ) {
					continue;
				}
				$this->assertArrayHasKey( $selector, $styles, $layout->id() . ' uses ' . $selector . ' without a style' );
			}
		}
	}

	#[DataProvider( 'layouts' )]
	public function testOnlyWtbClasses( Layout $layout ): void {
		foreach ( array_keys( $layout->styles() ) as $selector ) {
			$this->assertMatchesRegularExpression( '/^\.wtb-[a-z0-9_-]+$/', $selector );
		}
	}

	#[DataProvider( 'layouts' )]
	public function testNothingSiteSpecific( Layout $layout ): void {
		$all = Node::serializeAll( array_merge( $layout->single(), $layout->archive(), $layout->store() ) ) . implode( "\n", $layout->styles() );
		foreach ( array( '/where-to-buy/', '/affiliate-disclosure/', 'Rosina', 'Amazon', 'opsz', 'Fraunces', 'var(--base', '#6A2C5E', '/recommendations/', 'etch/component' ) as $needle ) {
			$this->assertStringNotContainsStringIgnoringCase( $needle, $all, $layout->id() . ' contains ' . $needle );
		}
	}

	#[DataProvider( 'layouts' )]
	public function testUsesCoreShortcodes( Layout $layout ): void {
		$single  = Node::serializeAll( $layout->single() );
		$archive = Node::serializeAll( $layout->archive() );
		$this->assertStringContainsString( '[bignall_rs_buttons]', $single );
		$this->assertStringContainsString( 'wp:post-content', $single );
		$this->assertStringContainsString( '[bignall_rs_disclosure]', $archive );
		$this->assertStringContainsString( 'id=\u0022{item.id}\u0022', $archive );
		$this->assertStringContainsString( '"loopId":"etch_main_query"', $archive );
	}

	#[DataProvider( 'layouts' )]
	public function testStorePageShowsBothPartsAndItsItems( Layout $layout ): void {
		$store = Node::serializeAll( $layout->store() );
		$this->assertStringContainsString( '{archive.title}', $store );
		$this->assertStringContainsString( '[bignall_rs_disclosure]', $store );
		$this->assertStringContainsString( 'show=\u0022about\u0022', $store );
		$this->assertStringContainsString( 'show=\u0022review\u0022', $store );
		$this->assertStringContainsString( '"loopId":"etch_main_query"', $store );
	}

	#[DataProvider( 'layouts' )]
	public function testBracesBalanced( Layout $layout ): void {
		foreach ( $layout->styles() as $selector => $css ) {
			$this->assertSame( substr_count( $css, '{' ), substr_count( $css, '}' ), $selector );
			$this->assertSame( substr_count( $css, '(' ), substr_count( $css, ')' ), $selector );
		}
	}
}
