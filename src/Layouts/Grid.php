<?php
/**
 * Grid: a light list page of cards in a three-column grid, with category links; the item page
 * has the photo on a tinted panel beside the title and filled store buttons.
 * (First built for rbcreativesolutions.net.)
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Layouts;

use BignallRSTemplates\Etch\Build as B;

final class Grid extends Layout {

	public function id(): string {
		return 'grid';
	}

	public function label(): string {
		return __( 'Grid', 'bignall-recommendation-shelf-templates' );
	}

	public function description(): string {
		return __( 'Light and airy. Items as cards in a grid, with category links. The item page puts the photo on a soft panel beside the title, with filled store buttons.', 'bignall-recommendation-shelf-templates' );
	}

	/** One item as a card. */
	private static function card( string $heading ): \BignallRSTemplates\Etch\Node {
		return B::el(
			'li',
			'wtb-card',
			array(
				B::when(
					'item.image.id',
					'If photo',
					array(
						B::el(
							'a',
							'wtb-card__photo',
							array( B::image( 'wtb-card__img', '{item.image.id}', 'Photo' ) ),
							array(
								'href'        => '{item.permalink.relative}',
								'tabindex'    => '-1',
								'aria-hidden' => 'true',
							),
							'Photo link'
						),
					)
				),
				B::el( $heading, 'wtb-card__title', array( B::textEl( 'a', 'wtb-card__title-link', '{item.title}', 'Title link', array( 'href' => '{item.permalink.relative}' ) ) ), array(), 'Title' ),
				B::when( 'item.excerpt', 'If excerpt', array( B::textEl( 'p', 'wtb-card__text', '{item.excerpt}', 'Excerpt' ) ) ),
				B::el( 'div', 'wtb-buy-filled wtb-card__buy', array( B::raw( '[bignall_rs_buttons id="{item.id}" heading="" notes="0"]', 'Store buttons' ) ), array(), 'Buy' ),
			),
			array(),
			'Card'
		);
	}

	/** The page's items as a grid of cards. */
	private static function cards( string $heading ): \BignallRSTemplates\Etch\Node {
		return B::el( 'ul', 'wtb-grid', array( B::loop( 'etch_main_query', 'item', array( '$count' => 24 ), array( self::card( $heading ) ), 'Items' ) ), array(), 'Grid' );
	}

	public function archive(): array {
		return array(
			B::section(
				'wtb-layout wtb-hero',
				array(
					B::textEl( 'h1', 'wtb-hero__title', '{archive.title}', 'Title' ),
					B::el( 'div', 'wtb-hero__intro', array( B::raw( '[bignall_rs_intro]', 'Introduction' ) ), array(), 'Introduction' ),
					B::el( 'div', 'wtb-hero__disclosure', array( B::raw( '[bignall_rs_disclosure]', 'Disclosure' ) ), array(), 'Disclosure' ),
				),
				'Recommendation Shelf heading'
			),
			B::section(
				'wtb-layout wtb-cards',
				array(
					B::el( 'div', 'wtb-cards__filters', array( B::raw( '[bignall_rs_categories]', 'Categories' ) ), array(), 'Categories' ),
					self::cards( 'h2' ),
				),
				'Items'
			),
		);
	}

	public function store(): array {
		return array(
			B::section(
				'wtb-layout wtb-hero',
				array(
					B::el( 'div', 'wtb-single__back wtb-hero__back', array( B::raw( '[bignall_rs_back]', 'Back link' ) ), array(), 'Back' ),
					B::textEl( 'h1', 'wtb-hero__title', '{archive.title}', 'Title' ),
					B::el( 'div', 'wtb-hero__disclosure', array( B::raw( '[bignall_rs_disclosure]', 'Disclosure' ) ), array(), 'Disclosure' ),
					B::el( 'div', 'wtb-hero__store', array( B::raw( '[bignall_rs_store show="about"]', 'Store' ) ), array(), 'Store' ),
				),
				'Store heading'
			),
			B::section(
				'wtb-layout wtb-verdict',
				array( B::el( 'div', 'wtb-verdict__review', array( B::raw( '[bignall_rs_store show="review"]', 'Review' ) ), array(), 'Review' ) ),
				'Review'
			),
			B::section(
				'wtb-layout wtb-cards',
				array(
					B::textEl( 'h2', 'wtb-cards__title', __( 'Recommendations from this store', 'bignall-recommendation-shelf-templates' ), 'Heading' ),
					self::cards( 'h3' ),
				),
				'Items'
			),
		);
	}

	public function single(): array {
		return array(
			B::section(
				'wtb-layout wtb-single',
				array(
					B::el(
						'article',
						'wtb-single__grid',
						array(
							B::when( 'this.image.id', 'If photo', array( B::el( 'div', 'wtb-single__photo', array( B::image( 'wtb-single__img', '{this.image.id}', 'Photo', array( 'loading' => 'eager' ) ) ), array(), 'Photo' ) ) ),
							B::el(
								'div',
								'wtb-single__body',
								array(
									B::el( 'div', 'wtb-single__back', array( B::raw( '[bignall_rs_back]', 'Back link' ) ), array(), 'Back' ),
									B::textEl( 'h1', 'wtb-single__title', '{this.title}', 'Title' ),
									B::when( 'this.excerpt', 'If excerpt', array( B::textEl( 'p', 'wtb-single__excerpt', '{this.excerpt}', 'Excerpt' ) ) ),
									B::el( 'div', 'wtb-buy-filled wtb-single__buy', array( B::raw( '[bignall_rs_buttons]', 'Store buttons' ) ), array(), 'Buy' ),
									B::el( 'div', 'wtb-single__notes', array( B::content() ), array(), 'Notes' ),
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
		);
	}

	public function blockSingle(): string {
		return \BignallRSTemplates\BlockTheme\Grid::single();
	}

	public function blockArchive(): string {
		return \BignallRSTemplates\BlockTheme\Grid::archive();
	}

	public function blockStore(): string {
		return \BignallRSTemplates\BlockTheme\Grid::store();
	}

	protected function ownStyles(): array {
		$display = "font-family: var(--wtbt-heading-font);\nfont-weight: 600;\ntext-wrap: balance;\ncolor: var(--wtbt-primary);\nmargin: 0;";

		return array(
			/* Store buttons, filled with the accent colour. */
			'.wtb-buy-filled'      => <<<'CSS'
& .wtb-box { margin: 0; display: flex; flex-direction: column; gap: 0.75rem; }
& .wtb-box__heading { margin: 0; font-size: 0.8125rem; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; color: var(--wtbt-secondary); }
& .wtb-box__stores { gap: 0.6rem; }
&& .wtb-store { min-height: 0; min-width: 0; padding: 0.75rem 1.25rem; border: 1px solid var(--wtbt-accent); border-radius: var(--wtbt-radius); background-color: var(--wtbt-accent); color: var(--wtbt-ink); font-weight: 600; font-size: 1rem; line-height: 1.2; text-decoration: none; transition: transform 0.2s ease, background-color 0.2s ease; }
&& .wtb-store:hover, && .wtb-store:focus-visible { background-color: var(--wtbt-accent-hover); border-color: var(--wtbt-accent-hover); color: var(--wtbt-ink); box-shadow: none; transform: translateY(-2px); }
& .wtb-store__img { inline-size: 1.25rem; block-size: 1.25rem; max-width: none; object-fit: contain; }
& .wtb-box__note { margin: 0; font-size: 0.875rem; line-height: 1.5; color: var(--wtbt-muted); }
@media (prefers-reduced-motion: reduce) { && .wtb-store:hover { transform: none; } }
CSS,

			/* List page */
			'.wtb-hero'            => "background-color: var(--wtbt-tint);\npadding-block-end: var(--wtbt-space-xl);",
			'.wtb-hero__title'     => $display . "\nfont-size: clamp(2.25rem, 1.5rem + 3vw, 4rem);\nline-height: 1.05;\nletter-spacing: -0.02em;",
			'.wtb-hero__intro'     => "&:empty { display: none; }\nmax-inline-size: 42rem;\nmargin-block-start: var(--wtbt-space-m);\nfont-size: clamp(1.1rem, 1rem + 0.4vw, 1.25rem);\nline-height: 1.6;\n& p { margin: 0; }\n& p + p { margin-block-start: 0.75em; }",
			'.wtb-hero__disclosure' => "&:empty { display: none; }\nmax-inline-size: 42rem;\nmargin-block-start: var(--wtbt-space-s);\n& .wtb-disclosure { margin: 0; font-size: 0.9375rem; line-height: 1.55; color: var(--wtbt-muted); }\n& a { color: inherit; text-decoration: underline; text-underline-offset: 0.2em; }",
			'.wtb-cards'           => 'background-color: var(--wtbt-surface);',
			'.wtb-cards__filters'  => <<<'CSS'
margin-block-end: var(--wtbt-space-xl);
& .wtb-category { padding: 0.5rem 1.1rem; border: 1px solid var(--wtbt-line); border-radius: 999px; font-size: 0.9375rem; font-weight: 600; color: var(--wtbt-ink); text-decoration: none; transition: background-color 0.2s ease, border-color 0.2s ease; }
& .wtb-category:hover, & .wtb-category:focus-visible { background-color: var(--wtbt-tint); border-color: var(--wtbt-primary); }
& .wtb-category[aria-current] { background-color: var(--wtbt-primary); border-color: var(--wtbt-primary); color: var(--wtbt-on-primary); }
CSS,
			'.wtb-grid'            => "display: grid;\ngrid-template-columns: repeat(3, minmax(0, 1fr));\ngap: var(--wtbt-space-xl) var(--wtbt-space-l);\nlist-style: none;\nmargin: 0;\npadding: 0;\n@media (width < 60rem) { grid-template-columns: repeat(2, minmax(0, 1fr)); }\n@media (width < 40rem) { grid-template-columns: minmax(0, 1fr); }",
			'.wtb-card'            => "display: flex;\nflex-direction: column;\ngap: 1rem;\nmargin: 0;",
			'.wtb-card__photo'     => <<<'CSS'
display: flex;
align-items: center;
justify-content: center;
overflow: hidden;
aspect-ratio: 4 / 5;
padding: clamp(1.25rem, 1rem + 1vw, 2rem);
border-radius: calc(var(--wtbt-radius) * 1.6);
background-color: var(--wtbt-tint);
transition: transform 0.3s ease, box-shadow 0.3s ease;
&:hover, &:focus-visible { transform: translateY(-4px); box-shadow: 0 1.5rem 2.5rem -1.75rem color-mix(in oklab, var(--wtbt-primary) 55%, transparent); }
@media (prefers-reduced-motion: reduce) { transition: none; &:hover, &:focus-visible { transform: none; } }
CSS,
			'.wtb-card__img'       => "display: block;\ninline-size: 100%;\nblock-size: 100%;\nobject-fit: contain;\nborder-radius: 0.3rem;",
			'.wtb-card__title'     => $display . "\nfont-size: 1.375rem;\nline-height: 1.2;",
			'.wtb-card__title-link' => "color: inherit;\ntext-decoration: none;\n&:hover, &:focus-visible { text-decoration: underline; text-underline-offset: 0.15em; }",
			'.wtb-card__text'      => "margin: 0;\nfont-size: 1rem;\nline-height: 1.55;",
			'.wtb-card__buy'       => "margin-block-start: auto;\npadding-block-start: 0.25rem;",

			/* Store page */
			'.wtb-hero__back'      => 'margin-block-end: var(--wtbt-space-s);',
			'.wtb-hero__store'     => <<<'CSS'
&:empty { display: none; }
max-inline-size: 46rem;
margin-block-start: var(--wtbt-space-l);
& .wtb-about { margin: 0; }
& .wtb-about__logo { box-sizing: border-box; max-block-size: 5rem; padding: 0.75rem 1.1rem; margin: 0 0 var(--wtbt-space-m); border-radius: var(--wtbt-radius); background-color: var(--wtbt-surface); }
& .wtb-about__description { font-size: clamp(1.1rem, 1rem + 0.4vw, 1.25rem); line-height: 1.6; }
& .wtb-about__description > * { margin-block: 0; }
& .wtb-about__description > * + * { margin-block-start: 0.75em; }
& .wtb-about__description a { color: var(--wtbt-primary); text-decoration: underline; text-underline-offset: 0.2em; }
& .wtb-about__visit { margin: var(--wtbt-space-m) 0 0; }
&& .wtb-about__link { padding: 0.75rem 1.25rem; border-radius: var(--wtbt-radius); background-color: var(--wtbt-accent); color: var(--wtbt-ink); font-weight: 600; font-size: 1rem; line-height: 1.2; text-decoration: none; transition: transform 0.2s ease, background-color 0.2s ease; }
&& .wtb-about__link:hover, && .wtb-about__link:focus-visible { background-color: var(--wtbt-accent-hover); color: var(--wtbt-ink); text-decoration: none; transform: translateY(-2px); }
&& .wtb-about__link:focus-visible { outline: 3px solid var(--wtbt-primary); outline-offset: 2px; }
@media (prefers-reduced-motion: reduce) { && .wtb-about__link:hover { transform: none; } }
CSS,
			'.wtb-verdict'         => "&:not(:has(.wtb-about)) { display: none; }\nbackground-color: var(--wtbt-surface);\npadding-block-end: 0;",
			'.wtb-verdict__review' => <<<'CSS'
max-inline-size: 46rem;
font-size: 1.0625rem;
line-height: 1.7;
& .wtb-about, & .wtb-about__review { margin: 0; }
& .wtb-about__heading { font-family: var(--wtbt-heading-font); font-weight: 600; font-size: clamp(1.5rem, 1.3rem + 0.8vw, 2rem); line-height: 1.2; color: var(--wtbt-primary); margin: 0 0 1rem; }
& .wtb-about__text > * { margin-block: 0; }
& .wtb-about__text > * + * { margin-block-start: 1.1rem; }
& a { color: var(--wtbt-primary); text-decoration: underline; text-underline-offset: 0.2em; }
CSS,
			'.wtb-cards__title'    => $display . "\nfont-size: clamp(1.5rem, 1.3rem + 0.8vw, 2rem);\nline-height: 1.2;\nmargin-block-end: var(--wtbt-space-l);",

			/* Item page */
			'.wtb-single'          => 'background-color: var(--wtbt-surface);',
			'.wtb-single__grid'    => "display: grid;\ngrid-template-columns: minmax(0, 5fr) minmax(0, 7fr);\ngap: var(--wtbt-space-xl) var(--wtbt-space-xxl);\nalign-items: start;\n@media (width < 48rem) { grid-template-columns: minmax(0, 1fr); }",
			'.wtb-single__photo'   => "display: grid;\nplace-items: center;\npadding: clamp(1.5rem, 1rem + 2vw, 3rem);\nborder-radius: calc(var(--wtbt-radius) * 2);\nbackground-color: var(--wtbt-tint);\n@media (width < 48rem) { max-inline-size: 22rem; }",
			'.wtb-single__img'     => "display: block;\ninline-size: auto;\nmax-inline-size: 100%;\nblock-size: auto;\nmax-block-size: 34rem;\nborder-radius: 0.3rem;",
			'.wtb-single__body'    => "display: flex;\nflex-direction: column;\nalign-items: flex-start;\ngap: 1.25rem;",
			'.wtb-single__back'    => "& .wtb-back { font-size: 0.9375rem; font-weight: 600; color: var(--wtbt-primary); text-decoration: none; }\n& .wtb-back:hover, & .wtb-back:focus-visible { text-decoration: underline; text-underline-offset: 0.2em; }",
			'.wtb-single__title'   => $display . "\nfont-size: clamp(2.1rem, 1.4rem + 2.4vw, 3.5rem);\nline-height: 1.04;\nletter-spacing: -0.02em;",
			'.wtb-single__excerpt' => "margin: 0;\nfont-size: clamp(1.1rem, 1rem + 0.4vw, 1.25rem);\nline-height: 1.6;",
			'.wtb-single__buy'     => 'inline-size: 100%;',
			'.wtb-single__notes'   => "inline-size: 100%;\nmax-inline-size: 46rem;\npadding-block-start: 1.5rem;\nmargin-block-start: 0.5rem;\nborder-block-start: 1px solid var(--wtbt-line);\nfont-size: 1.0625rem;\nline-height: 1.7;\n& > * > * { margin-block: 0; }\n& > * > * + * { margin-block-start: 1.1rem; }\n& h2 { font-family: var(--wtbt-heading-font); font-size: clamp(1.5rem, 1.3rem + 0.6vw, 1.85rem); line-height: 1.2; color: var(--wtbt-primary); }\n& a { color: var(--wtbt-primary); text-decoration: underline; text-underline-offset: 0.2em; }",
		);
	}
}
