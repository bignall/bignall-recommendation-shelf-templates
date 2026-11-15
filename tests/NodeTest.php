<?php
/**
 * Markup matches what Etch itself saves (samples copied from a live Etch site).
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Tests;

use PHPUnit\Framework\TestCase;
use WhereToBuyTemplates\Etch\Build as B;
use WhereToBuyTemplates\Etch\Node;

final class NodeTest extends TestCase {

	public function testConditionWithElementAndText(): void {
		$node = B::when( 'item.excerpt', 'If excerpt', array( B::textEl( 'p', 'wtb-card__text', '{item.excerpt}', 'Excerpt' ) ) );
		$node->resolveStyles( array( '.wtb-card__text' => '5qp80zn' ) );
		$this->assertSame(
			"<!-- wp:etch/condition {\"metadata\":{\"name\":\"If excerpt\"},\"condition\":{\"leftHand\":\"item.excerpt\",\"operator\":\"isTruthy\",\"rightHand\":null},\"conditionString\":\"item.excerpt\"} -->\n"
			. "<!-- wp:etch/element {\"metadata\":{\"name\":\"Excerpt\"},\"tag\":\"p\",\"attributes\":{\"class\":\"wtb-card__text\"},\"styles\":[\"5qp80zn\"]} -->\n"
			. "<!-- wp:etch/text {\"metadata\":{\"name\":\"Text\"},\"content\":\"{item.excerpt}\"} /-->\n"
			. "<!-- /wp:etch/element -->\n"
			. '<!-- /wp:etch/condition -->',
			$node->serialize()
		);
	}

	public function testNegatedCondition(): void {
		$attrs = B::when( '!term.slug', 'If on the full list', array() )->attrs;
		$this->assertSame( array( 'leftHand' => 'term.slug', 'operator' => 'isFalsy', 'rightHand' => null ), $attrs['condition'] );
		$this->assertSame( '!term.slug', $attrs['conditionString'] );
	}

	public function testRawHtmlEscapesQuotes(): void {
		$this->assertSame(
			'<!-- wp:etch/raw-html {"metadata":{"name":"Buttons"},"content":"[where_to_buy_buttons id=\u0022{item.id}\u0022]","unsafe":"true"} /-->',
			B::raw( '[where_to_buy_buttons id="{item.id}"]', 'Buttons' )->serialize()
		);
	}

	public function testDynamicImage(): void {
		$node = B::image( 'wtb-card__img', '{item.image.id}', 'Photo' )->resolveStyles( array( '.wtb-card__img' => 'h9y7vzg' ) );
		$this->assertSame(
			"<!-- wp:etch/dynamic-image {\"metadata\":{\"name\":\"Photo\"},\"tag\":\"img\",\"attributes\":{\"mediaId\":\"{item.image.id}\",\"useSrcSet\":\"true\",\"class\":\"wtb-card__img\",\"alt\":\"\"},\"styles\":[\"h9y7vzg\"]} -->\n\n<!-- /wp:etch/dynamic-image -->",
			$node->serialize()
		);
	}

	public function testSectionDoubleDashAndBuiltInStyles(): void {
		$node = B::section( 'page-hero page-hero--short', array( B::text( 'x' ) ), 'Hero' );
		$node->resolveStyles( array( '.page-hero' => '6kkyq7r', '.page-hero--short' => 'daeekxg' ) );
		$this->assertStringStartsWith(
			"<!-- wp:etch/element {\"metadata\":{\"name\":\"Hero\"},\"tag\":\"section\",\"attributes\":{\"data-etch-element\":\"section\",\"class\":\"page-hero page-hero\\u002d\\u002dshort\"},\"styles\":[\"etch-section-style\",\"6kkyq7r\",\"daeekxg\"]} -->\n"
			. "<!-- wp:etch/element {\"metadata\":{\"name\":\"Hero container\"},\"tag\":\"div\",\"attributes\":{\"data-etch-element\":\"container\"},\"styles\":[\"etch-container-style\"]} -->",
			$node->serialize()
		);
	}

	public function testLoopAndComponentAndContent(): void {
		$this->assertSame(
			"<!-- wp:etch/loop {\"metadata\":{\"name\":\"Items\"},\"loopId\":\"etch_main_query\",\"loopParams\":{\"\$count\":24},\"itemId\":\"item\"} -->\n<!-- wp:etch/text {\"metadata\":{\"name\":\"Text\"},\"content\":\"x\"} /-->\n<!-- /wp:etch/loop -->",
			B::loop( 'etch_main_query', 'item', array( '$count' => 24 ), array( B::text( 'x' ) ), 'Items' )->serialize()
		);
		$this->assertSame( "<!-- wp:etch/component {\"ref\":33,\"attributes\":[]} -->\n\n<!-- /wp:etch/component -->", B::component( 33 )->serialize() );
		$this->assertSame( '<!-- wp:post-content {"align":"full","layout":{"type":"default"}} /-->', B::content()->serialize() );
	}

	public function testTopLevelBlocksJoinWithoutGap(): void {
		$this->assertSame(
			"<!-- wp:etch/component {\"ref\":33,\"attributes\":[]} -->\n\n<!-- /wp:etch/component --><!-- wp:etch/component {\"ref\":35,\"attributes\":[]} -->\n\n<!-- /wp:etch/component -->",
			Node::serializeAll( array( B::component( 33 ), B::component( 35 ) ) )
		);
	}

	public function testHtmlCannotBreakOutOfComment(): void {
		$json = Node::json( array( 'content' => '--><script>&' ) );
		$this->assertStringNotContainsString( '-->', $json );
		$this->assertStringNotContainsString( '<', $json );
	}
}
