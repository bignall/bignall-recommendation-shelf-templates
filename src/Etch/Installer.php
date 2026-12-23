<?php
/**
 * Puts a layout's templates into the site: Etch blocks and Etch styles when Etch is active,
 * otherwise core blocks for the active block theme.
 *
 * Templates are saved as the theme's own single-bignall_rs_item, archive-bignall_rs_item and
 * taxonomy-bignall_rs_store templates, which is
 * where both Etch and the Site Editor keep the templates they edit. A template the site already has is backed up first
 * (and WordPress keeps a revision), so it can be put back.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Etch;

use BignallRSTemplates\BlockTheme\Css;
use BignallRSTemplates\Layouts\Layout;
use BignallRSTemplates\Settings;

final class Installer {

	public const BACKUPS = 'wtbt_backups';

	/** Template slug => Layout method that builds it. */
	public const TEMPLATES = array(
		'single-bignall_rs_item'  => 'single',
		'archive-bignall_rs_item' => 'archive',
		self::STORE               => 'store',
	);

	/** A store's page. Only in versions of Recommendation Shelf that have store pages. */
	public const STORE = 'taxonomy-bignall_rs_store';

	/** @return list<string> Template slugs this site can use. */
	public static function available(): array {
		return array_values( array_filter( array_keys( self::TEMPLATES ), static fn ( string $slug ): bool => self::STORE !== $slug || taxonomy_exists( 'bignall_rs_store' ) ) );
	}

	/**
	 * Install templates from a layout.
	 *
	 * @param list<string> $slugs Template slugs (keys of TEMPLATES).
	 * @return list<string> Slugs installed.
	 */
	public static function install( Layout $layout, array $slugs ): array {
		$slugs = array_values( array_intersect( $slugs, self::available() ) );
		if ( ! $slugs ) {
			return array();
		}

		$contents = array();
		$backups  = self::backups();
		if ( Etch::active() ) {
			$trees = array();
			foreach ( $slugs as $slug ) {
				$trees[ $slug ] = self::page( $layout->{self::TEMPLATES[ $slug ]}() );
			}
			// Only the styles these templates use, and leaving alone any that the site's other templates
			// share, so adding one template doesn't undo changes made to the rest.
			$used   = self::selectors( $trees );
			$others = array();
			foreach ( array_diff( self::available(), $slugs ) as $slug ) {
				if ( self::find( $slug ) ) {
					$others[] = $layout->{self::TEMPLATES[ $slug ]}();
				}
			}
			$styles = Etch::upsertStyles( array_intersect_key( $layout->styles(), array_flip( $used ) ), self::selectors( $others ) );
			// Keep the first CSS seen for each selector: undo goes back to before the add-on.
			$backups['styles'] += $styles['previous'];
			foreach ( $trees as $slug => $tree ) {
				$contents[ $slug ] = Node::serializeAll( array_map( static fn ( Node $n ): Node => $n->resolveStyles( $styles['ids'] ), $tree ) );
			}
		} else {
			// Block theme: core blocks, styled by CSS saved in the theme's Additional CSS (so the
			// templates keep their look if this add-on is removed).
			foreach ( $slugs as $slug ) {
				$contents[ $slug ] = $layout->{'block' . ucfirst( self::TEMPLATES[ $slug ] )}();
			}
			Css::install();
		}

		foreach ( $contents as $slug => $content ) {
			$existing = self::find( $slug );
			$key      = self::key( $slug );
			if ( ! isset( $backups['templates'][ $key ] ) ) {
				$backups['templates'][ $key ] = array(
					'time'    => time(),
					'content' => $existing ? $existing->post_content : null,
				);
			}
			self::save( $slug, $content, $existing );
		}
		update_option( self::BACKUPS, $backups, false );

		return $slugs;
	}

	/**
	 * @param array<array<Node>> $trees
	 * @return list<string> Style selectors used in any of them.
	 */
	private static function selectors( array $trees ): array {
		$out = array();
		foreach ( $trees as $tree ) {
			foreach ( $tree as $node ) {
				$out = array_merge( $out, $node->selectors() );
			}
		}
		return array_values( array_unique( $out ) );
	}

	/**
	 * Put back what a template held before the add-on first replaced it. Once no template is
	 * left to put back, the styles the add-on changed are put back too (not before: the other
	 * templates may still use them). Returns false when there's nothing to restore.
	 */
	public static function restore( string $slug ): bool {
		$backups = self::backups();
		$key     = self::key( $slug );
		$backup  = $backups['templates'][ $key ] ?? null;
		if ( ! is_array( $backup ) ) {
			return false;
		}
		$existing = self::find( $slug );
		if ( null === $backup['content'] ) {
			if ( $existing ) {
				wp_delete_post( $existing->ID, true );
			}
		} else {
			self::save( $slug, (string) $backup['content'], $existing );
		}
		unset( $backups['templates'][ $key ] );
		$theme_left = array_filter( array_keys( $backups['templates'] ), static fn ( $k ): bool => str_starts_with( (string) $k, get_stylesheet() . '//' ) );
		if ( ! $theme_left && ! Etch::active() && wp_is_block_theme() ) {
			// No template is ours any more in this theme: take our CSS out of Additional CSS.
			Css::remove();
		}
		if ( ! $backups['templates'] ) {
			if ( $backups['styles'] ) {
				Etch::upsertStyles( $backups['styles'] );
			}
			delete_option( self::BACKUPS );
			return true;
		}
		update_option( self::BACKUPS, $backups, false );
		return true;
	}

	/**
	 * Migration for 1.2.0: Where to Buy became Recommendation Shelf, so the template slugs, the post type and
	 * the shortcodes in the saved backups take the new names (Recommendation Shelf renames the templates).
	 */
	public static function renameForRecommendationShelf(): void {
		$saved = get_option( self::BACKUPS );
		if ( ! is_array( $saved ) || empty( $saved['templates'] ) || ! is_array( $saved['templates'] ) ) {
			return;
		}
		$names     = array(
			'<!-- wp:where-to-buy/' => '<!-- wp:bignall-recommendation-shelf/',
			'[where_to_buy_'        => '[bignall_rs_',
			'wtb_item_category'     => 'bignall_rs_category',
			'wtb_item'              => 'bignall_rs_item',
		);
		$templates = array();
		foreach ( $saved['templates'] as $key => $backup ) {
			$key = str_replace( array( '//single-wtb_item', '//archive-wtb_item' ), array( '//single-bignall_rs_item', '//archive-bignall_rs_item' ), (string) $key );
			if ( is_array( $backup ) && is_string( $backup['content'] ?? null ) ) {
				$backup['content'] = strtr( $backup['content'], $names );
			}
			$templates[ $key ] = $backup;
		}
		$saved['templates'] = $templates;
		update_option( self::BACKUPS, $saved, false );
	}

	public static function hasBackup( string $slug ): bool {
		return isset( self::backups()['templates'][ self::key( $slug ) ] );
	}

	/** Backups are kept per theme, as templates are: "theme//slug". */
	private static function key( string $slug ): string {
		return get_stylesheet() . '//' . $slug;
	}

	/** @return array{templates: array<string, array{time: int, content: string|null}>, styles: array<string, string>} */
	private static function backups(): array {
		$saved = get_option( self::BACKUPS, array() );
		$saved = is_array( $saved ) ? $saved : array();
		return array(
			'templates' => is_array( $saved['templates'] ?? null ) ? $saved['templates'] : array(),
			'styles'    => is_array( $saved['styles'] ?? null ) ? $saved['styles'] : array(),
		);
	}

	/**
	 * The full template: header component, <main> holding the layout, footer component.
	 *
	 * @param list<Node> $main Layout sections.
	 * @return list<Node>
	 */
	public static function page( array $main ): array {
		$out    = array();
		$header = (int) Settings::get( 'header' );
		$footer = (int) Settings::get( 'footer' );
		if ( $header > 0 ) {
			$out[] = Build::component( $header );
		}
		$out[] = Build::el( 'main', null, $main, array( 'id' => 'main' ), 'Main' );
		if ( $footer > 0 ) {
			$out[] = Build::component( $footer );
		}
		return $out;
	}

	/**
	 * The active theme's saved template with this slug, if any. The theme is checked on each post
	 * rather than with a tax_query: when the theme has no wp_theme term yet, a tax_query on it
	 * matches nothing and WordPress drops the condition, which would return another theme's template.
	 */
	public static function find( string $slug ): ?\WP_Post {
		$posts = get_posts(
			array(
				'post_type'      => 'wp_template',
				'name'           => $slug,
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => -1,
				'no_found_rows'  => true,
			)
		);
		foreach ( $posts as $post ) {
			if ( has_term( get_stylesheet(), 'wp_theme', $post ) ) {
				return $post;
			}
		}
		return null;
	}

	private static function save( string $slug, string $content, ?\WP_Post $existing ): void {
		$titles = array(
			'single-bignall_rs_item'  => __( 'Recommendation Shelf item', 'bignall-recommendation-shelf-templates' ),
			'archive-bignall_rs_item' => __( 'Recommendation Shelf list', 'bignall-recommendation-shelf-templates' ),
			self::STORE               => __( 'Recommendation Shelf store', 'bignall-recommendation-shelf-templates' ),
		);
		if ( $existing ) {
			$result = wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_content' => wp_slash( $content ),
				),
				true
			);
		} else {
			$result = wp_insert_post(
				array(
					'post_type'    => 'wp_template',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $titles[ $slug ] ?? $slug,
					'post_content' => wp_slash( $content ),
				),
				true
			);
			if ( ! is_wp_error( $result ) ) {
				wp_set_post_terms( (int) $result, array( get_stylesheet() ), 'wp_theme' );
			}
		}
		if ( is_wp_error( $result ) ) {
			throw new \RuntimeException( $result->get_error_message() ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- not output; shown escaped where caught.
		}
	}
}
