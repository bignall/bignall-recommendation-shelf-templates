<?php
/**
 * Recommendation Shelf → Templates: pick a layout and install it (into Etch when Etch is active, otherwise
 * as Site Editor templates for the block theme), choose the Etch header and footer, and put back
 * what was there before.
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Admin;

use BignallRSTemplates\App;
use BignallRSTemplates\Etch\Etch;
use BignallRSTemplates\Etch\Installer;
use BignallRSTemplates\Layouts\Registry;
use BignallRSTemplates\Settings;

final class TemplatesPage {

	public const SLUG = 'bignall-recommendation-shelf-templates';
	private const CAP = 'edit_theme_options';

	public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 20 );
		add_action( 'admin_post_wtbt_install', array( self::class, 'handleInstall' ) );
		add_action( 'admin_post_wtbt_restore', array( self::class, 'handleRestore' ) );
		add_action( 'admin_post_wtbt_settings', array( self::class, 'handleSettings' ) );
		add_filter( 'plugin_action_links_' . App::plugin()->basename(), array( self::class, 'pluginLinks' ) );
	}

	public static function url(): string {
		return admin_url( 'edit.php?post_type=bignall_rs_item&page=' . self::SLUG );
	}

	public static function menu(): void {
		add_submenu_page( 'edit.php?post_type=bignall_rs_item', __( 'Recommendation Shelf: Templates', 'bignall-recommendation-shelf-templates' ), __( 'Templates', 'bignall-recommendation-shelf-templates' ), self::CAP, self::SLUG, array( self::class, 'render' ) );
	}

	/**
	 * @param array<string, string> $links Action links.
	 * @return array<string, string>
	 */
	public static function pluginLinks( array $links ): array {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Templates', 'bignall-recommendation-shelf-templates' ) . '</a>' );
		return $links;
	}

	public static function render(): void {
		$names = array(
			'single-bignall_rs_item'  => __( 'Item page', 'bignall-recommendation-shelf-templates' ),
			'archive-bignall_rs_item' => __( 'List page (and category pages)', 'bignall-recommendation-shelf-templates' ),
			Installer::STORE          => __( 'Store pages', 'bignall-recommendation-shelf-templates' ),
		);
		$names    = array_intersect_key( $names, array_flip( Installer::available() ) );
		$existing = array_filter( array_map( array( Installer::class, 'find' ), array_combine( array_keys( $names ), array_keys( $names ) ) ) );
		// With some templates in place, tick only the missing ones, so nobody replaces their own by accident.
		$fresh    = count( $existing ) === count( $names ) || ! $existing;
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Recommendation Shelf: Templates', 'bignall-recommendation-shelf-templates' ); ?></h1>
			<?php App::plugin()->notices()->print(); ?>

			<?php
			$etch = Etch::active();
			if ( ! $etch && ! wp_is_block_theme() ) :
				?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'These layouts need a block theme (such as Twenty Twenty-Five) or Etch. Your theme is a classic theme, so Recommendation Shelf uses its own item cards and buy boxes instead.', 'bignall-recommendation-shelf-templates' ); ?></p></div>
				<?php
				echo '</div>';
				return;
			endif;
			$components = $etch ? Etch::components() : array();
			?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wtbt_install" />
				<?php wp_nonce_field( 'wtbt_install' ); ?>
				<h2><?php esc_html_e( 'Layout', 'bignall-recommendation-shelf-templates' ); ?></h2>
				<fieldset>
					<?php foreach ( Registry::all() as $id => $layout ) : ?>
						<p>
							<label>
								<input type="radio" name="layout" value="<?php echo esc_attr( $id ); ?>" <?php checked( 'grid', $id ); ?> />
								<strong><?php echo esc_html( $layout->label() ); ?></strong>
							</label><br />
							<span class="description"><?php echo esc_html( $layout->description() ); ?></span>
						</p>
					<?php endforeach; ?>
				</fieldset>

				<h2><?php esc_html_e( 'Templates', 'bignall-recommendation-shelf-templates' ); ?></h2>
				<table class="widefat striped" style="max-width:48rem">
					<tbody>
					<?php foreach ( $names as $slug => $name ) : ?>
						<tr>
							<td><label><input type="checkbox" name="templates[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $fresh || ! isset( $existing[ $slug ] ) ); ?> /> <strong><?php echo esc_html( $name ); ?></strong></label></td>
							<td>
								<?php
								echo esc_html(
									isset( $existing[ $slug ] )
										? __( 'Your site has this template. Installing replaces it; you can put it back.', 'bignall-recommendation-shelf-templates' )
										: ( $etch
											? __( 'Not set up yet.', 'bignall-recommendation-shelf-templates' )
											: __( 'Using the basic template from Recommendation Shelf.', 'bignall-recommendation-shelf-templates' ) )
								);
								?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<p class="description">
					<?php
					if ( $etch ) {
						esc_html_e( 'Installing adds the layout’s styles to Etch (classes starting wtb-) and saves the templates, ready to edit in Etch. Colours, fonts and spacing follow your Automatic.css settings.', 'bignall-recommendation-shelf-templates' );
					} else {
						esc_html_e( 'Installing saves the templates to your theme, ready to edit in Appearance → Editor, and adds their styles to your theme’s Additional CSS (classes starting wtbt-). They’re built from core blocks, and their colours and fonts follow your theme’s styles.', 'bignall-recommendation-shelf-templates' );
					}
					?>
				</p>
				<?php submit_button( __( 'Install templates', 'bignall-recommendation-shelf-templates' ), 'primary' ); ?>
			</form>

			<?php
			$restorable = array_filter( array_keys( $names ), array( Installer::class, 'hasBackup' ) );
			if ( $restorable ) :
				?>
				<h2><?php esc_html_e( 'Undo', 'bignall-recommendation-shelf-templates' ); ?></h2>
				<?php foreach ( $restorable as $slug ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-inline-end:1rem">
						<input type="hidden" name="action" value="wtbt_restore" />
						<input type="hidden" name="template" value="<?php echo esc_attr( $slug ); ?>" />
						<?php wp_nonce_field( 'wtbt_restore' ); ?>
						<?php
						/* translators: %s: template name */
						submit_button( sprintf( __( 'Put back the previous %s', 'bignall-recommendation-shelf-templates' ), strtolower( $names[ $slug ] ) ), 'secondary', 'submit', false );
						?>
					</form>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php if ( ! $etch ) : ?>
				<?php self::removalNote( false ); ?>
		</div>
				<?php
				return;
			endif;
			?>

			<h2><?php esc_html_e( 'Header and footer', 'bignall-recommendation-shelf-templates' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wtbt_settings" />
				<?php wp_nonce_field( 'wtbt_settings' ); ?>
				<table class="form-table">
					<?php foreach ( array( 'header' => __( 'Header', 'bignall-recommendation-shelf-templates' ), 'footer' => __( 'Footer', 'bignall-recommendation-shelf-templates' ) ) as $key => $label ) : ?>
						<tr>
							<th><label for="wtbt_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td>
								<select id="wtbt_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>">
									<option value="0"><?php esc_html_e( 'None', 'bignall-recommendation-shelf-templates' ); ?></option>
									<?php foreach ( $components as $c ) : ?>
										<option value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php selected( (int) Settings::get( $key ), $c['id'] ); ?>><?php echo esc_html( $c['name'] ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<p class="description"><?php esc_html_e( 'The Etch components placed above and below the templates. Takes effect the next time you install.', 'bignall-recommendation-shelf-templates' ); ?></p>
				<?php submit_button( __( 'Save', 'bignall-recommendation-shelf-templates' ), 'secondary' ); ?>
			</form>
			<?php self::removalNote( true ); ?>
		</div>
		<?php
	}

	/** Recommendation Shelf Templates isn't needed once the templates are installed. */
	private static function removalNote( bool $etch ): void {
		?>
		<h2><?php esc_html_e( 'After installing', 'bignall-recommendation-shelf-templates' ); ?></h2>
		<p style="max-width:48rem">
			<?php
			if ( $etch ) {
				esc_html_e( 'Once you’re happy with the templates, you can deactivate and delete Recommendation Shelf Templates. The templates and their styles are saved in Etch, so nothing changes on your site and the add-on adds no load to it.', 'bignall-recommendation-shelf-templates' );
			} else {
				esc_html_e( 'Once you’re happy with the templates, you can deactivate and delete Recommendation Shelf Templates. The templates are saved in your theme and their styles in its Additional CSS, so nothing changes on your site and the add-on adds no load to it.', 'bignall-recommendation-shelf-templates' );
			}
			?>
		</p>
		<p class="description" style="max-width:48rem"><?php esc_html_e( 'Recommendation Shelf itself must stay active: it provides the store buttons, the item pages and the list page. To install another layout or use Put back, add Recommendation Shelf Templates again; its undo history is kept.', 'bignall-recommendation-shelf-templates' ); ?></p>
		<?php
	}

	public static function handleInstall(): void {
		self::guard( 'wtbt_install' );
		$layout = Registry::get( sanitize_key( (string) wp_unslash( $_POST['layout'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in guard().
		$slugs  = array_map( 'sanitize_key', (array) wp_unslash( $_POST['templates'] ?? array() ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$notes  = App::plugin()->notices();
		if ( ! $layout || ! $slugs ) {
			$notes->flash( 'error', __( 'Choose a layout and at least one template.', 'bignall-recommendation-shelf-templates' ) );
		} else {
			try {
				Installer::install( $layout, $slugs );
				$notes->flash(
					'success',
					Etch::active()
						/* translators: %s: layout name */
						? sprintf( __( 'Installed the %s layout. Open the templates in Etch to make them your own.', 'bignall-recommendation-shelf-templates' ), $layout->label() )
						/* translators: %s: layout name */
						: sprintf( __( 'Installed the %s layout. Open the templates in Appearance → Editor to make them your own.', 'bignall-recommendation-shelf-templates' ), $layout->label() )
				);
			} catch ( \Throwable $e ) {
				/* translators: %s: error message */
				$notes->flash( 'error', sprintf( __( 'The templates could not be installed: %s', 'bignall-recommendation-shelf-templates' ), $e->getMessage() ) );
			}
		}
		wp_safe_redirect( self::url() );
		exit;
	}

	public static function handleRestore(): void {
		self::guard( 'wtbt_restore' );
		$slug = sanitize_key( (string) wp_unslash( $_POST['template'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$ok   = in_array( $slug, array_keys( Installer::TEMPLATES ), true ) && Installer::restore( $slug );
		App::plugin()->notices()->flash( $ok ? 'success' : 'error', $ok ? __( 'Put back the previous template.', 'bignall-recommendation-shelf-templates' ) : __( 'There was nothing to put back.', 'bignall-recommendation-shelf-templates' ) );
		wp_safe_redirect( self::url() );
		exit;
	}

	public static function handleSettings(): void {
		self::guard( 'wtbt_settings' );
		Settings::save(
			array(
				'header' => absint( $_POST['header'] ?? 0 ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
				'footer' => absint( $_POST['footer'] ?? 0 ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			)
		);
		App::plugin()->notices()->flash( 'success', __( 'Saved.', 'bignall-recommendation-shelf-templates' ) );
		wp_safe_redirect( self::url() );
		exit;
	}

	private static function guard( string $action ): void {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'You are not allowed to change templates.', 'bignall-recommendation-shelf-templates' ), 403 );
		}
		check_admin_referer( $action );
	}
}
