<?php
/**
 * Our block in Additional CSS is added, replaced and removed without touching the site's own CSS.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Tests;

use PHPUnit\Framework\TestCase;
use BignallRSTemplates\BlockTheme\Css;

final class CssTest extends TestCase {

	public function testAddsToEmpty(): void {
		$this->assertSame( Css::START . "\n.a{}\n" . Css::END, Css::merge( '', '.a{}' ) );
	}

	public function testKeepsSiteCssAndReplacesOurs(): void {
		$once  = Css::merge( 'body{color:red}', '.a{}' );
		$twice = Css::merge( $once, '.b{}' );
		$this->assertSame( "body{color:red}\n\n" . Css::START . "\n.b{}\n" . Css::END, $twice );
		$this->assertSame( 1, substr_count( $twice, Css::START ) );
	}

	public function testStripLeavesSiteCss(): void {
		$css = "h1{x:1}\n\n" . Css::START . "\n.a{}\n" . Css::END . "\n\nh2{y:2}";
		$this->assertSame( "h1{x:1}\n\nh2{y:2}", Css::strip( $css ) );
		$this->assertSame( '', Css::strip( Css::merge( '', '.a{}' ) ) );
	}

	public function testShippedCssHasNoMarkersOrClosingTags(): void {
		$css = Css::source();
		$this->assertStringNotContainsString( Css::START, $css );
		$this->assertStringNotContainsString( '</', $css );
	}

	public function test_merge_replaces_a_block_from_before_the_rename(): void {
		$old    = "body{color:red}\n\n/* Where to Buy Templates: start */\n.wtbt{gap:1rem}\n/* Where to Buy Templates: end */";
		$merged = \BignallRSTemplates\BlockTheme\Css::merge( $old, '.wtbt{gap:2rem}' );
		$this->assertStringNotContainsString( 'Where to Buy Templates', $merged );
		$this->assertStringNotContainsString( 'gap:1rem', $merged );
		$this->assertStringStartsWith( 'body{color:red}', $merged );
		$this->assertSame( 1, substr_count( $merged, \BignallRSTemplates\BlockTheme\Css::START ) );
	}
}
