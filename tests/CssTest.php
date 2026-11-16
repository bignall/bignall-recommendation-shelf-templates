<?php
/**
 * Our block in Additional CSS is added, replaced and removed without touching the site's own CSS.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Tests;

use PHPUnit\Framework\TestCase;
use WhereToBuyTemplates\BlockTheme\Css;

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
}
