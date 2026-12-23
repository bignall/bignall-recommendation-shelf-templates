<?php
/**
 * Grid for block themes: a soft heading panel, cards in a three-column grid with the photo on a
 * tinted panel; the item page puts the photo beside the title and store buttons.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\BlockTheme;

final class Grid {

	/** One item, with its title at a heading level. */
	private static function item( int $level ): string {
		return '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","scale":"contain","className":"wtbt-card__photo"} /-->' . "\n\n"
			. '<!-- wp:post-title {"level":' . $level . ',"isLink":true,"className":"wtbt-card__title"} /-->' . "\n\n"
			. '<!-- wp:post-excerpt {"excerptLength":24,"className":"wtbt-card__text"} /-->' . "\n\n"
			. Page::buttons( 'wtbt-card__buy', false, false );
	}

	public static function archive(): string {
		$main = Page::group( 'wtbt-head wtbt-grid-head', Page::listHeading(), 'full', 'wide' ) . "\n\n"
			. Page::query( 'wtbt-grid-list', '{"className":"wtbt-cards","layout":{"type":"grid","columnCount":3}}', self::item( 2 ) );

		return Page::wrap( 'wtbt-grid', $main );
	}

	public static function store(): string {
		$main = Page::group( 'wtbt-head wtbt-grid-head', Page::storeHeading(), 'full', 'wide' ) . "\n\n"
			. Page::storeReview() . "\n\n"
			. Page::query( 'wtbt-grid-list wtbt-store-list', '{"className":"wtbt-cards","layout":{"type":"grid","columnCount":3}}', self::item( 3 ) );

		return Page::wrap( 'wtbt-grid', $main );
	}

	public static function single(): string {
		$main = <<<'HTML'
<!-- wp:columns {"align":"wide","className":"wtbt-single"} -->
<div class="wp-block-columns alignwide wtbt-single"><!-- wp:column {"width":"42%","className":"wtbt-single__media"} -->
<div class="wp-block-column wtbt-single__media" style="flex-basis:42%"><!-- wp:post-featured-image {"className":"wtbt-single__photo"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%","className":"wtbt-single__body"} -->
<div class="wp-block-column wtbt-single__body" style="flex-basis:58%">
HTML
			. Page::group( 'wtbt-back', Page::shortcode( '[bignall_rs_back]' ) ) . "\n\n"
			. '<!-- wp:post-title {"level":1,"className":"wtbt-single__title"} /-->' . "\n\n"
			. '<!-- wp:post-excerpt {"className":"wtbt-single__excerpt"} /-->' . "\n\n"
			. Page::buttons( 'wtbt-single__buy' )
			. "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->\n\n"
			. Page::group( 'wtbt-notes', '<!-- wp:post-content {"layout":{"type":"constrained"}} /-->', '', 'constrained' );

		return Page::wrap( 'wtbt-grid', $main );
	}
}
