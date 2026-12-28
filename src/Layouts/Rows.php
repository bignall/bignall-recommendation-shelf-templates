<?php
/**
 * Rows: a bold list page with a dark heading band and one item per row, photo on the left;
 * the item page opens with the photo and title on the brand colour, description below.
 * (First built for rosinabignall.com.)
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Layouts;

use BignallRSTemplates\Etch\Build as B;

final class Rows extends Layout {

	public function id(): string {
		return 'rows';
	}

	public function label(): string {
		return __( 'Rows', 'bignall-recommendation-shelf-templates' );
	}

	public function description(): string {
		return __( 'Bold and editorial. A heading band in a strong colour (your brand colour with Etch, your theme’s text colour in block themes), then one item per row with its photo, description and store buttons. The item page opens with a large photo and title on the same band.', 'bignall-recommendation-shelf-templates' );
	}

	/** The page's items, one to a row. */
	private static function rows( string $heading ): \BignallRSTemplates\Etch\Node {
		$row = B::el(
			'li',
			'wtb-row',
			array(
				B::when(
					'item.image.id',
					'If photo',
					array(
						B::el(
							'a',
							'wtb-row__photo',
							array( B::image( 'wtb-row__img', '{item.image.id}', 'Photo' ) ),
							array(
								'href'        => '{item.permalink.relative}',
								'tabindex'    => '-1',
								'aria-hidden' => 'true',
							),
							'Photo link'
						),
					)
				),
				B::el(
					'div',
					'wtb-row__body',
					array(
						B::el( $heading, 'wtb-row__title', array( B::textEl( 'a', null, '{item.title}', 'Title link', array( 'href' => '{item.permalink.relative}' ) ) ), array(), 'Title' ),
						B::when( 'item.excerpt', 'If excerpt', array( B::textEl( 'p', 'wtb-row__excerpt', '{item.excerpt}', 'Excerpt' ) ) ),
						B::el( 'div', 'wtb-row__buy', array( B::raw( '[bignall_rs_buttons id="{item.id}" notes="0"]', 'Store buttons' ) ), array(), 'Buy' ),
					),
					array(),
					'Body'
				),
			),
			array(),
			'Row'
		);
		return B::el( 'ul', 'wtb-rows', array( B::loop( 'etch_main_query', 'item', array( '$count' => 24 ), array( $row ), 'Items' ) ), array(), 'Rows' );
	}

	public function archive(): array {
		return array(
			B::section(
				'wtb-layout wtb-band',
				array(
					B::el(
						'div',
						'wtb-band__inner',
						array(
							B::textEl( 'h1', 'wtb-band__title', '{archive.title}', 'Title' ),
							B::el( 'div', 'wtb-band__intro', array( B::raw( '[bignall_rs_intro]', 'Introduction' ) ), array(), 'Introduction' ),
							B::el( 'div', 'wtb-band__disclosure', array( B::raw( '[bignall_rs_disclosure]', 'Disclosure' ) ), array(), 'Disclosure' ),
							B::el( 'div', 'wtb-band__filters', array( B::raw( '[bignall_rs_categories]', 'Categories' ) ), array(), 'Categories' ),
						),
						array(),
						'Heading'
					),
				),
				'Recommendation Shelf heading'
			),
			B::section(
				'wtb-layout wtb-rows-list',
				array( self::rows( 'h2' ) ),
				'Items'
			),
		);
	}

	public function store(): array {
		return array(
			B::section(
				'wtb-layout wtb-band',
				array(
					B::el(
						'div',
						'wtb-band__inner',
						array(
							B::el( 'div', 'wtb-feature__back', array( B::raw( '[bignall_rs_back]', 'Back link' ) ), array(), 'Back' ),
							B::textEl( 'h1', 'wtb-band__title', '{archive.title}', 'Title' ),
							B::el( 'div', 'wtb-band__disclosure', array( B::raw( '[bignall_rs_disclosure]', 'Disclosure' ) ), array(), 'Disclosure' ),
							B::el( 'div', 'wtb-band__store', array( B::raw( '[bignall_rs_store show="about"]', 'Store' ) ), array(), 'Store' ),
						),
						array(),
						'Heading'
					),
				),
				'Store heading'
			),
			B::section(
				'wtb-layout wtb-verdict',
				array( B::el( 'div', 'wtb-verdict__aside', array( B::raw( '[bignall_rs_store show="review"]', 'Review' ) ), array(), 'Review' ) ),
				'Review'
			),
			B::section(
				'wtb-layout wtb-rows-list',
				array(
					B::textEl( 'h2', 'wtb-rows-list__title', __( 'Recommendations from this store', 'bignall-recommendation-shelf-templates' ), 'Heading' ),
					self::rows( 'h3' ),
				),
				'Items'
			),
		);
	}

	public function single(): array {
		return array(
			B::section(
				'wtb-layout wtb-feature',
				array(
					B::el(
						'div',
						'wtb-feature__inner',
						array(
							B::when( 'this.image.id', 'If photo', array( B::el( 'div', 'wtb-feature__photo', array( B::image( 'wtb-feature__img', '{this.image.id}', 'Photo', array( 'loading' => 'eager' ) ) ), array(), 'Photo' ) ) ),
							B::el(
								'div',
								'wtb-feature__body',
								array(
									B::el( 'div', 'wtb-feature__back', array( B::raw( '[bignall_rs_back]', 'Back link' ) ), array(), 'Back' ),
									B::textEl( 'h1', 'wtb-feature__title', '{this.title}', 'Title' ),
									B::when( 'this.excerpt', 'If excerpt', array( B::textEl( 'p', 'wtb-feature__excerpt', '{this.excerpt}', 'Excerpt' ) ) ),
									B::el( 'div', 'wtb-feature__buy', array( B::raw( '[bignall_rs_buttons]', 'Store buttons' ) ), array(), 'Buy' ),
								),
								array(),
								'Body'
							),
						),
						array(),
						'Item'
					),
				),
				'Item'
			),
			B::section(
				'wtb-layout wtb-notes',
				array(
					B::el(
						'div',
						'wtb-notes__inner',
						array(
							B::textEl( 'p', 'wtb-notes__label', __( 'Description', 'bignall-recommendation-shelf-templates' ), 'Label' ),
							B::el( 'div', 'wtb-notes__content', array( B::content() ), array(), 'Content' ),
						),
						array(),
						'Description'
					),
				),
				'Description'
			),
		);
	}

	public function blockSingle(): string {
		return \BignallRSTemplates\BlockTheme\Rows::single();
	}

	public function blockArchive(): string {
		return \BignallRSTemplates\BlockTheme\Rows::archive();
	}

	public function blockStore(): string {
		return \BignallRSTemplates\BlockTheme\Rows::store();
	}

	protected function ownStyles(): array {
		$display = "font-family: var(--wtbt-heading-font);\nfont-weight: 300;\nletter-spacing: -0.03em;\ntext-wrap: balance;\nmargin: 0;";
		$label   = "font-family: var(--wtbt-label-font);\nfont-size: 0.875rem;";
		$aside   = "display: grid;\ngrid-template-columns: minmax(0, 14.5rem) minmax(0, 1fr);\ngap: var(--wtbt-space-s) var(--wtbt-space-xxl);\n@media (width < 48rem) { grid-template-columns: minmax(0, 1fr); }";

		return array(
			/* List page */
			'.wtb-band'             => "background-color: var(--wtbt-primary);\ncolor: var(--wtbt-on-primary);",
			'.wtb-band__inner'      => "display: flex;\nflex-direction: column;\ngap: var(--wtbt-space-m);\nmax-inline-size: 56rem;",
			'.wtb-band__title'      => $display . "\nfont-size: clamp(2.5rem, 5.6vw, 5rem);\nline-height: 1.05;\ncolor: inherit;",
			'.wtb-band__intro'      => "&:empty { display: none; }\nfont-size: clamp(1.1rem, 1rem + 0.4vw, 1.3rem);\nline-height: 1.6;\n& p { margin: 0; }\n& p + p { margin-block-start: 0.75em; }",
			'.wtb-band__disclosure' => "&:empty { display: none; }\n& .wtb-disclosure { margin: 0; " . str_replace( "\n", ' ', $label ) . " line-height: 1.6; color: inherit; opacity: 0.8; }\n& a { color: inherit; text-decoration: underline; text-underline-offset: 0.2em; }",
			'.wtb-band__filters'    => <<<'CSS'
& .wtb-category { padding: 0.45rem 1rem; border: 1px solid color-mix(in oklab, var(--wtbt-on-primary) 35%, transparent); border-radius: 999px; font-size: 0.9375rem; color: inherit; text-decoration: none; }
& .wtb-category:hover, & .wtb-category:focus-visible { border-color: var(--wtbt-accent); }
& .wtb-category[aria-current] { background-color: var(--wtbt-accent); border-color: var(--wtbt-accent); color: var(--wtbt-ink); }
CSS,
			'.wtb-rows-list'        => 'background-color: var(--wtbt-surface);',
			'.wtb-rows'             => "display: flex;\nflex-direction: column;\nlist-style: none;\nmargin: 0;\npadding: 0;",
			'.wtb-row'              => <<<'CSS'
display: grid;
grid-template-columns: minmax(0, 14.5rem) minmax(0, 1fr);
gap: var(--wtbt-space-l) var(--wtbt-space-xxl);
align-items: center;
margin: 0;
padding-block: var(--wtbt-space-xl);
border-block-end: 1px solid var(--wtbt-line);
&:first-child { padding-block-start: 0; }
&:last-child { border-block-end: none; padding-block-end: 0; }
@media (width < 48rem) { grid-template-columns: minmax(0, 8rem) minmax(0, 1fr); gap: var(--wtbt-space-m); align-items: start; }
CSS,
			'.wtb-row__photo'       => "display: flex;\nalign-items: center;\njustify-content: center;\naspect-ratio: 1;\npadding: var(--wtbt-space-s);\nborder-radius: var(--wtbt-radius);\nbackground-color: var(--wtbt-surface);\nbox-shadow: 0 1rem 2rem -0.75rem color-mix(in oklab, var(--wtbt-primary) 40%, transparent);\ntransition: transform 0.3s ease;\n&:hover { transform: translateY(-4px); }\n@media (prefers-reduced-motion: reduce) { transition: none; &:hover { transform: none; } }",
			'.wtb-row__img'         => "display: block;\nmax-inline-size: 100%;\nmax-block-size: 100%;\ninline-size: auto;\nblock-size: auto;\nobject-fit: contain;",
			'.wtb-row__body'        => "display: flex;\nflex-direction: column;\nalign-items: flex-start;\ngap: var(--wtbt-space-s);\nmin-inline-size: 0;\nmax-inline-size: 40rem;",
			'.wtb-row__title'       => $display . "\nfont-size: clamp(1.75rem, 3.5vw, 3rem);\nline-height: 1.05;\nletter-spacing: -0.025em;\ncolor: var(--wtbt-primary);\n@media (width < 48rem) { font-size: 1.375rem; line-height: 1.15; letter-spacing: -0.01em; }\n& a { color: inherit; text-decoration: none; }\n& a:hover, & a:focus-visible { text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.15em; }",
			'.wtb-row__excerpt'     => "margin: 0;\nfont-size: 1.0625rem;\nline-height: 1.6;\n@media (width < 48rem) { display: none; }",
			'.wtb-row__buy'         => "align-self: stretch;\n& .wtb-box { margin: 0; --wtb-line: var(--wtbt-line); }\n& .wtb-box__heading { " . str_replace( "\n", ' ', $label ) . " font-weight: 400; letter-spacing: 0; text-transform: none; color: var(--wtbt-secondary); }\n@media (width < 48rem) { grid-column: 1 / -1; }",

			/* Store page */
			'.wtb-band__store'      => <<<'CSS'
&:empty { display: none; }
max-inline-size: 42rem;
& .wtb-about { margin: 0; }
& .wtb-about__logo { box-sizing: border-box; max-block-size: 5rem; padding: 0.75rem 1.1rem; margin: 0 0 var(--wtbt-space-m); border-radius: var(--wtbt-radius); background-color: var(--wtbt-surface); }
& .wtb-about__description { font-size: clamp(1.1rem, 1rem + 0.4vw, 1.3rem); line-height: 1.6; }
& .wtb-about__description > * { margin-block: 0; }
& .wtb-about__description > * + * { margin-block-start: 0.75em; }
& .wtb-about__description a { color: inherit; text-decoration: underline; text-underline-offset: 0.2em; }
& .wtb-about__visit { margin: var(--wtbt-space-m) 0 0; }
&& .wtb-about__link { background-color: var(--wtbt-accent); color: var(--wtbt-ink); }
&& .wtb-about__link:hover, && .wtb-about__link:focus-visible { background-color: var(--wtbt-accent-hover); color: var(--wtbt-ink); }
&& .wtb-about__link:focus-visible { outline: 3px solid var(--wtbt-on-primary); outline-offset: 2px; }
CSS,
			'.wtb-verdict'          => "&:not(:has(.wtb-about)) { display: none; }\nbackground-color: var(--wtbt-surface);\npadding-block-end: 0;",
			'.wtb-verdict__aside'   => <<<'CSS'
font-size: clamp(1.0625rem, 0.9rem + 0.5vw, 1.25rem);
line-height: 1.7;
& .wtb-about { margin: 0; }
& .wtb-about__review { margin: 0; display: grid; grid-template-columns: minmax(0, 14.5rem) minmax(0, 1fr); gap: var(--wtbt-space-s) var(--wtbt-space-xxl); }
& .wtb-about__heading { font-family: var(--wtbt-label-font); font-size: 0.875rem; font-weight: 400; line-height: 1.6; letter-spacing: 0; color: var(--wtbt-secondary); margin: 0; padding-block-start: 0.5em; }
& .wtb-about__text { max-inline-size: 42rem; }
& .wtb-about__text > * { margin-block: 0; }
& .wtb-about__text > * + * { margin-block-start: var(--wtbt-space-m); }
& .wtb-about__text a { color: var(--wtbt-primary); text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.2em; }
@media (width < 48rem) { & .wtb-about__review { grid-template-columns: minmax(0, 1fr); } & .wtb-about__heading { padding-block-start: 0; } }
CSS,
			'.wtb-rows-list__title' => $display . "\nfont-size: clamp(1.75rem, 1.2rem + 1.4vw, 2.25rem);\nfont-weight: 400;\nletter-spacing: -0.02em;\nline-height: 1.15;\ncolor: var(--wtbt-primary);\nmargin-block-end: var(--wtbt-space-xl);\n& + .wtb-rows .wtb-row__title { font-size: clamp(1.375rem, 1.1rem + 0.9vw, 1.75rem); line-height: 1.15; }",

			/* Item page */
			'.wtb-feature'          => "background-color: var(--wtbt-primary);\ncolor: var(--wtbt-on-primary);",
			'.wtb-feature__inner'   => "display: grid;\ngrid-template-columns: minmax(0, 5fr) minmax(0, 7fr);\ngap: var(--wtbt-space-xl) var(--wtbt-space-xxl);\nalign-items: center;\n@media (width < 48rem) { grid-template-columns: minmax(0, 1fr); }",
			'.wtb-feature__photo'   => "justify-self: center;\ninline-size: 100%;\nmax-inline-size: 26rem;\ndisplay: flex;\njustify-content: center;\n@media (width < 48rem) { max-inline-size: 17rem; }",
			'.wtb-feature__img'     => "display: block;\ninline-size: auto;\nmax-inline-size: 100%;\nblock-size: auto;\nmax-block-size: 36rem;\nobject-fit: contain;\nborder-radius: var(--wtbt-radius);\nbox-shadow: 0 1.5rem 3rem -0.75rem rgb(0 0 0 / 0.55);\n@media (width < 48rem) { max-block-size: 24rem; }",
			'.wtb-feature__body'    => "display: flex;\nflex-direction: column;\nalign-items: flex-start;\ngap: var(--wtbt-space-m);\nmin-inline-size: 0;",
			'.wtb-feature__back'    => "& .wtb-back { " . str_replace( "\n", ' ', $label ) . " font-weight: 400; color: inherit; text-decoration: none; }\n& .wtb-back:hover, & .wtb-back:focus-visible { color: var(--wtbt-accent); text-decoration: underline; text-underline-offset: 0.25em; }",
			'.wtb-feature__title'   => $display . "\nfont-size: clamp(2.5rem, 5.5vw, 5rem);\nline-height: 1.02;\ncolor: inherit;",
			'.wtb-feature__excerpt' => "margin: 0;\nmax-inline-size: 34rem;\nfont-family: var(--wtbt-heading-font);\nfont-weight: 300;\nfont-size: clamp(1.15rem, 1rem + 0.6vw, 1.4rem);\nline-height: 1.55;\nopacity: 0.85;",
			'.wtb-feature__buy'     => <<<'CSS'
align-self: stretch;
max-inline-size: 36rem;
padding-block-start: var(--wtbt-space-s);
border-block-start: 1px solid color-mix(in oklab, var(--wtbt-on-primary) 25%, transparent);
& .wtb-box { margin: 0; --wtb-ink: var(--wtbt-on-primary); --wtb-muted: color-mix(in oklab, var(--wtbt-on-primary) 75%, transparent); --wtb-accent: var(--wtbt-accent); --wtb-line: transparent; }
& .wtb-box__heading { font-family: var(--wtbt-label-font); font-weight: 400; letter-spacing: 0; text-transform: none; font-size: 0.875rem; color: inherit; }
&& .wtb-store { color: var(--wtbt-ink); }
&& .wtb-store:hover { border-color: var(--wtbt-accent); }
& .wtb-box__note { font-family: var(--wtbt-label-font); font-size: 0.75rem; }
CSS,
			'.wtb-notes'            => 'background-color: var(--wtbt-surface);',
			'.wtb-notes__inner'     => $aside,
			'.wtb-notes__label'     => $label . "\ncolor: var(--wtbt-secondary);\npadding-block-start: 0.5em;\nmargin: 0;\n@media (width < 48rem) { padding-block-start: 0; }",
			'.wtb-notes__content'   => "max-inline-size: 42rem;\nfont-size: clamp(1.0625rem, 0.9rem + 0.5vw, 1.25rem);\nline-height: 1.7;\n& > * > * { margin-block: 0; }\n& > * > * + * { margin-block-start: var(--wtbt-space-m); }\n& h2 { font-family: var(--wtbt-heading-font); font-weight: 400; font-size: clamp(1.75rem, 1.2rem + 1.4vw, 2.25rem); line-height: 1.15; color: var(--wtbt-primary); }\n& h3 { font-family: var(--wtbt-heading-font); font-weight: 500; line-height: 1.3; color: var(--wtbt-primary); }\n& a { color: var(--wtbt-primary); text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.2em; }\n& blockquote { margin: 0; padding: 0 0 0 var(--wtbt-space-m); border: none; border-inline-start: 2px solid var(--wtbt-secondary); background: none; font-style: italic; color: var(--wtbt-primary); }\n& img { display: block; max-inline-size: 100%; block-size: auto; }",
		);
	}
}
