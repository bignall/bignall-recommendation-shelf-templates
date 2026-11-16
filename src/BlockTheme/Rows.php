<?php
/**
 * Rows for block themes: a bold heading band in the theme's contrast colour, then one item per
 * row with its photo, description and store buttons; the item page opens on the same band.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\BlockTheme;

final class Rows {

	public static function archive(): string {
		$row = '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"contain","className":"wtbt-row__photo"} /-->' . "\n\n"
			. Page::group(
				'wtbt-row__body',
				'<!-- wp:post-title {"level":2,"isLink":true,"className":"wtbt-row__title"} /-->' . "\n\n"
				. '<!-- wp:post-excerpt {"excerptLength":40,"className":"wtbt-row__text"} /-->' . "\n\n"
				. Page::buttons( 'wtbt-row__buy', true, false )
			);

		$main = Page::group( 'wtbt-head wtbt-band', Page::listHeading(), 'full', 'wide' ) . "\n\n"
			. Page::query( 'wtbt-rows-list', '{"className":"wtbt-rows"}', $row );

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
			. Page::group( 'wtbt-back', Page::shortcode( '[where_to_buy_back]' ) ) . "\n\n"
			. '<!-- wp:post-title {"level":1,"className":"wtbt-feature__title"} /-->' . "\n\n"
			. '<!-- wp:post-excerpt {"className":"wtbt-feature__excerpt"} /-->' . "\n\n"
			. Page::buttons( 'wtbt-feature__buy' )
			. "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$main = Page::group( 'wtbt-band wtbt-band--item', $hero, 'full', 'wide' ) . "\n\n"
			. Page::group( 'wtbt-notes', '<!-- wp:post-content {"layout":{"type":"constrained"}} /-->', '', 'constrained' );

		return Page::wrap( 'wtbt-rows', $main );
	}
}
