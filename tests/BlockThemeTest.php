<?php
/**
 * The block-theme layouts are well-formed core-block templates, and every class they use is styled.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use BignallRSTemplates\Layouts\Registry;

final class BlockThemeTest extends TestCase {

	/** @return array<string, array{string}> */
	public static function templates(): array {
		$out = array();
		foreach ( Registry::all() as $id => $layout ) {
			$out[ $id . ' single' ]  = array( $layout->blockSingle() );
			$out[ $id . ' archive' ] = array( $layout->blockArchive() );
			$out[ $id . ' store' ]   = array( $layout->blockStore() );
		}
		return $out;
	}

	#[DataProvider( 'templates' )]
	public function testBlocksOpenAndClose( string $html ): void {
		preg_match_all( '/<!-- (\/?)wp:([a-z0-9\/-]+)(?: (\{.*?\}))? (\/?)-->/', $html, $m, PREG_SET_ORDER );
		$this->assertNotEmpty( $m );
		$stack = array();
		foreach ( $m as $tag ) {
			if ( '' !== $tag[3] ) {
				$this->assertIsArray( json_decode( $tag[3], true ), 'Bad attributes on ' . $tag[2] );
			}
			if ( '/' === $tag[4] ) {
				continue;
			}
			if ( '/' === $tag[1] ) {
				$this->assertSame( array_pop( $stack ), $tag[2] );
			} else {
				$stack[] = $tag[2];
			}
		}
		$this->assertSame( array(), $stack );
	}

	#[DataProvider( 'templates' )]
	public function testThemeHeaderFooterAndButtons( string $html ): void {
		$this->assertStringStartsWith( '<!-- wp:template-part {"slug":"header"', $html );
		$this->assertStringEndsWith( '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->', $html );
		$this->assertStringContainsString( '<!-- wp:bignall-recommendation-shelf/buttons', $html );
		$this->assertStringNotContainsStringIgnoringCase( 'etch', $html );
	}

	#[DataProvider( 'templates' )]
	public function testEveryClassIsStyled( string $html ): void {
		$css = (string) file_get_contents( dirname( __DIR__ ) . '/assets/block-layouts.css' );
		preg_match_all( '/"className":"([^"]+)"/', $html, $m );
		foreach ( array_unique( explode( ' ', implode( ' ', $m[1] ) ) ) as $class ) {
			$this->assertMatchesRegularExpression( '/^wtbt(-|$)/', $class );
			$this->assertStringContainsString( '.' . $class, $css, $class . ' has no style' );
		}
	}

	public function testQueryInheritsTheListPage(): void {
		foreach ( Registry::all() as $layout ) {
			$this->assertStringContainsString( '"inherit":true', $layout->blockArchive() );
			$this->assertStringContainsString( '"inherit":true', $layout->blockStore() );
		}
	}
}
