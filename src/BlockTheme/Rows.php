<?php
/**
 * Rows for block themes: a bold heading band in the theme's contrast colour, then one item per
 * row with its photo, description and store buttons; the item page opens on the same band.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\BlockTheme;

final class Rows {

	/** One item, with its title at a heading level. */
	private static function item( int $level ): string {
		return '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"contain","className":"wtbt-row__photo"} /-->' . "\n\n"
			. Page::group(
				'wtbt-row__body',
				'<!-- wp:post-title {"level":' . $level . ',"isLink":true,"className":"wtbt-row__title"} /-->' . "\n\n"
				. '<!-- wp:post-excerpt {"excerptLength":40,"className":"wtbt-row__text"} /-->' . "\n\n"
				. Page::buttons( 'wtbt-row__buy', true, false )
			);
	}

	public static function archive(): string {
		$main = Page::group( 'wtbt-head wtbt-band', Page::listHeading(), 'full', 'wide' ) . "\n\n"
			. Page::query( 'wtbt-rows-list', '{"className":"wtbt-rows"}', self::item( 2 ) );

		return Page::wrap( 'wtbt-rows', $main );
	}

	public static function store(): string {
		$main = Page::group( 'wtbt-head wtbt-band', Page::storeHeading(), 'full', 'wide' ) . "\n\n"
			. Page::storeReview() . "\n\n"
			. Page::query( 'wtbt-rows-list wtbt-store-list', '{"className":"wtbt-rows"}', self::item( 3 ) );

		return Page::wrap( 'wtbt-rows', $main );
	}

	public static function single(): string {
		$hero = <<<'HTML'
<!-- wp:columns {"align":"wide","className":"wtbt-feature"} -->
<div class="wp-block-columns alignwide wtbt-feature"><!-- wp:column {"width":"40%","className":"wtbt-feature__media"} -->
<div class="wp-block-column wtbt-feature__media" style="flex-basis:40%"><!-- wp:post-featured-image {"className":"wtbt-feature__photo"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%","className":"wtbt-feature__body"} -->
<div class="wp-block-column wtbt-feature__body" style="flex-basis:60%">
HTML
			. Page::group( 'wtbt-back', Page::shortcode( '[bignall_rs_back]' ) ) . "\n\n"
			. '<!-- wp:post-title {"level":1,"className":"wtbt-feature__title"} /-->' . "\n\n"
			. '<!-- wp:post-excerpt {"className":"wtbt-feature__excerpt"} /-->' . "\n\n"
			. Page::buttons( 'wtbt-feature__buy' )
			. "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$main = Page::group( 'wtbt-band wtbt-band--item', $hero, 'full', 'wide' ) . "\n\n"
			. Page::group( 'wtbt-notes', '<!-- wp:post-content {"layout":{"type":"constrained"}} /-->', '', 'constrained' );

		return Page::wrap( 'wtbt-rows', $main );
	}
}
