<?php
/**
 * Shared pieces for the block-theme layouts: core blocks only, so they work in any block theme
 * and stay editable in the Site Editor. Styling lives in assets/block-layouts.css and takes the
 * theme's colours, fonts and spacing from its theme.json presets.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\BlockTheme;

final class Page {

	/** The theme's header and footer parts around <main>. */
	public static function wrap( string $class, string $main ): string {
		return '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->' . "\n\n"
			. '<!-- wp:group {"tagName":"main","className":"wtbt ' . $class . '","layout":{"type":"constrained"}} -->' . "\n"
			. '<main class="wp-block-group wtbt ' . $class . '">' . $main . '</main>' . "\n"
			. '<!-- /wp:group -->' . "\n\n"
			. '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->';
	}

	/** A shortcode block. */
	public static function shortcode( string $code ): string {
		return "<!-- wp:shortcode -->\n" . $code . "\n<!-- /wp:shortcode -->";
	}

	/**
	 * A plain <div> group with a class around some blocks. Layout is a core layout type, or
	 * 'wide' for constrained to the theme's wide size.
	 */
	public static function group( string $class, string $inner, string $align = '', string $layout = 'default' ): string {
		$attrs = array( 'className' => $class );
		if ( $align ) {
			$attrs['align'] = $align;
		}
		$attrs['layout'] = array( 'type' => $layout );
		if ( 'wide' === $layout ) {
			// Constrained to the theme's wide size, so it lines up with wide content below it.
			$attrs['layout'] = array(
				'type'        => 'constrained',
				'contentSize' => 'var(--wp--style--global--wide-size)',
			);
		}
		$classes         = 'wp-block-group' . ( $align ? ' align' . $align : '' ) . ' ' . $class;
		return '<!-- wp:group ' . wp_json_encode( $attrs ) . " -->\n"
			. '<div class="' . $classes . '">' . $inner . "</div>\n"
			. '<!-- /wp:group -->';
	}

	/** Pagination and an empty-list message for a Query Loop. */
	public static function queryFooter(): string {
		return <<<'HTML'
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>
HTML
			. esc_html__( 'Nothing here yet.', 'bignall-recommendation-shelf-templates' ) . "</p>\n<!-- /wp:paragraph -->\n<!-- /wp:query-no-results -->";
	}

	/** The list page heading: title, category description, introduction, disclosure, categories. */
	public static function listHeading(): string {
		return '<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"wtbt-head__title"} /-->' . "\n\n"
			. '<!-- wp:term-description {"className":"wtbt-head__intro"} /-->' . "\n\n"
			. self::group( 'wtbt-head__intro', self::shortcode( '[bignall_rs_intro]' ) ) . "\n\n"
			. self::group( 'wtbt-head__disclosure', self::shortcode( '[bignall_rs_disclosure]' ) ) . "\n\n"
			. self::group( 'wtbt-head__categories', self::shortcode( '[bignall_rs_categories]' ) );
	}

	/** A store page's heading: back link, title, disclosure, then its logo, description and link. */
	public static function storeHeading(): string {
		return self::group( 'wtbt-back', self::shortcode( '[bignall_rs_back]' ) ) . "\n\n"
			. '<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"wtbt-head__title wtbt-head__title--store"} /-->' . "\n\n"
			. self::group( 'wtbt-head__disclosure', self::shortcode( '[bignall_rs_disclosure]' ) ) . "\n\n"
			. self::group( 'wtbt-head__store', self::shortcode( '[bignall_rs_store show="about"]' ) );
	}

	/** A store page's review and the heading above its items. */
	public static function storeReview(): string {
		return self::group( 'wtbt-review', self::shortcode( '[bignall_rs_store show="review"]' ), 'wide' ) . "\n\n"
			. '<!-- wp:heading {"align":"wide","className":"wtbt-picks-title"} -->' . "\n"
			. '<h2 class="wp-block-heading alignwide wtbt-picks-title">' . esc_html__( 'Recommendations from this store', 'bignall-recommendation-shelf-templates' ) . "</h2>\n"
			. '<!-- /wp:heading -->';
	}

	/** The Query Loop for the list page, inheriting the page's query. */
	public static function query( string $class, string $template_layout, string $item ): string {
		return '<!-- wp:query {"queryId":1,"query":{"perPage":24,"pages":0,"offset":0,"postType":"bignall_rs_item","order":"desc","orderBy":"date","inherit":true},"align":"wide","className":"' . $class . '"} -->' . "\n"
			. '<div class="wp-block-query alignwide ' . $class . '"><!-- wp:post-template ' . $template_layout . " -->\n"
			. $item . "\n"
			. "<!-- /wp:post-template -->\n\n"
			. self::queryFooter() . "</div>\n"
			. '<!-- /wp:query -->';
	}

	/** The store buttons block, in a group carrying a class. */
	public static function buttons( string $class, bool $heading = true, bool $notes = true ): string {
		$attrs = array();
		if ( ! $heading ) {
			$attrs['showHeading'] = false;
		}
		if ( ! $notes ) {
			$attrs['showNotes'] = false;
		}
		$block = '<!-- wp:bignall-recommendation-shelf/buttons ' . ( $attrs ? wp_json_encode( $attrs ) . ' ' : '' ) . '/-->';
		return self::group( $class, $block );
	}
}
