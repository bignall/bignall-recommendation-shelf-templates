<?php
/**
 * Where to Buy → Templates: pick a layout and install it (into Etch when Etch is active, otherwise
 * as Site Editor templates for the block theme), choose the Etch header and footer, and put back
 * what was there before.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Admin;

use WhereToBuyTemplates\App;
use WhereToBuyTemplates\Etch\Etch;
use WhereToBuyTemplates\Etch\Installer;
use WhereToBuyTemplates\Layouts\Registry;
use WhereToBuyTemplates\Licence;
use WhereToBuyTemplates\Settings;

final class TemplatesPage {

	public const SLUG = 'wtb-templates';
	private const CAP = 'edit_theme_options';

	public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 20 );
		add_action( 'admin_post_wtbt_install', array( self::class, 'handleInstall' ) );
		add_action( 'admin_post_wtbt_restore', array( self::class, 'handleRestore' ) );
		add_action( 'admin_post_wtbt_settings', array( self::class, 'handleSettings' ) );
		add_filter( 'plugin_action_links_' . App::plugin()->basename(), array( self::class, 'pluginLinks' ) );
	}

	public static function url(): string {
		return admin_url( 'edit.php?post_type=wtb_item&page=' . self::SLUG );
	}

	public static function menu(): void {
		add_submenu_page( 'edit.php?post_type=wtb_item', __( 'Where to Buy: Templates', 'where-to-buy-templates' ), __( 'Templates', 'where-to-buy-templates' ), self::CAP, self::SLUG, array( self::class, 'render' ) );
	}

	/**
	 * @param array<string, string> $links Action links.
	 * @return array<string, string>
	 */
	public static function pluginLinks( array $links ): array {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Templates', 'where-to-buy-templates' ) . '</a>' );
		return $links;
	}

	public static function render(): void {
		$names = array(
			'single-wtb_item'  => __( 'Item page', 'where-to-buy-templates' ),
			'archive-wtb_item' => __( 'List page (and category pages)', 'where-to-buy-templates' ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Where to Buy: Templates', 'where-to-buy-templates' ); ?></h1>
			<?php App::plugin()->notices()->print(); ?>

			<?php
			$etch = Etch::active();
			if ( ! $etch && ! wp_is_block_theme() ) :
				?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'These layouts need a block theme (such as Twenty Twenty-Five) or Etch. Your theme is a classic theme, so Where to Buy uses its own item cards and buy boxes instead.', 'where-to-buy-templates' ); ?></p></div>
				<?php
				echo '</div>';
				return;
			endif;
			$components = $etch ? Etch::components() : array();
			$licensed   = Licence::active();
			?>

			<?php if ( ! $licensed ) : ?>
				<div class="notice notice-info inline">
					<p>
						<?php esc_html_e( 'Activate your licence to install templates. Templates you’ve already installed keep working, and Put back works without a licence.', 'where-to-buy-templates' ); ?>
						<a href="<?php echo esc_url( Licence::url() ); ?>"><?php esc_html_e( 'Activate a licence', 'where-to-buy-templates' ); ?></a>
						·
						<a href="<?php echo esc_url( Licence::buyUrl() ); ?>"><?php esc_html_e( 'Buy a licence', 'where-to-buy-templates' ); ?></a>
					</p>
				</div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wtbt_install" />
				<?php wp_nonce_field( 'wtbt_install' ); ?>
				<h2><?php esc_html_e( 'Layout', 'where-to-buy-templates' ); ?></h2>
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

				<h2><?php esc_html_e( 'Templates', 'where-to-buy-templates' ); ?></h2>
				<table class="widefat striped" style="max-width:48rem">
					<tbody>
					<?php foreach ( $names as $slug => $name ) : ?>
						<?php $existing = Installer::find( $slug ); ?>
						<tr>
							<td><label><input type="checkbox" name="templates[]" value="<?php echo esc_attr( $slug ); ?>" checked /> <strong><?php echo esc_html( $name ); ?></strong></label></td>
							<td>
								<?php
								echo esc_html(
									$existing
										? __( 'Your site has this template. Installing replaces it; you can put it back.', 'where-to-buy-templates' )
										: ( $etch
											? __( 'Not set up yet.', 'where-to-buy-templates' )
											: __( 'Using the basic template from Where to Buy.', 'where-to-buy-templates' ) )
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
						esc_html_e( 'Installing adds the layout’s styles to Etch (classes starting wtb-) and saves the templates, ready to edit in Etch. Colours, fonts and spacing follow your Automatic.css settings.', 'where-to-buy-templates' );
					} else {
						esc_html_e( 'Installing saves the templates to your theme, ready to edit in Appearance → Editor, and adds their styles to your theme’s Additional CSS (classes starting wtbt-). They’re built from core blocks, and their colours and fonts follow your theme’s styles.', 'where-to-buy-templates' );
					}
					?>
				</p>
				<?php submit_button( __( 'Install templates', 'where-to-buy-templates' ), 'primary', 'submit', true, $licensed ? null : array( 'disabled' => 'disabled' ) ); ?>
			</form>

			<?php
			$restorable = array_filter( array_keys( $names ), array( Installer::class, 'hasBackup' ) );
			if ( $restorable ) :
				?>
				<h2><?php esc_html_e( 'Undo', 'where-to-buy-templates' ); ?></h2>
				<?php foreach ( $restorable as $slug ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-inline-end:1rem">
						<input type="hidden" name="action" value="wtbt_restore" />
						<input type="hidden" name="template" value="<?php echo esc_attr( $slug ); ?>" />
						<?php wp_nonce_field( 'wtbt_restore' ); ?>
						<?php
						/* translators: %s: template name */
						submit_button( sprintf( __( 'Put back the previous %s', 'where-to-buy-templates' ), strtolower( $names[ $slug ] ) ), 'secondary', 'submit', false );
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

			<h2><?php esc_html_e( 'Header and footer', 'where-to-buy-templates' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wtbt_settings" />
				<?php wp_nonce_field( 'wtbt_settings' ); ?>
				<table class="form-table">
					<?php foreach ( array( 'header' => __( 'Header', 'where-to-buy-templates' ), 'footer' => __( 'Footer', 'where-to-buy-templates' ) ) as $key => $label ) : ?>
						<tr>
							<th><label for="wtbt_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td>
								<select id="wtbt_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>">
									<option value="0"><?php esc_html_e( 'None', 'where-to-buy-templates' ); ?></option>
									<?php foreach ( $components as $c ) : ?>
										<option value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php selected( (int) Settings::get( $key ), $c['id'] ); ?>><?php echo esc_html( $c['name'] ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<p class="description"><?php esc_html_e( 'The Etch components placed above and below the templates. Takes effect the next time you install.', 'where-to-buy-templates' ); ?></p>
				<?php submit_button( __( 'Save', 'where-to-buy-templates' ), 'secondary' ); ?>
			</form>
			<?php self::removalNote( true ); ?>
		</div>
		<?php
	}

	/** Where to Buy Templates isn't needed once the templates are installed. */
	private static function removalNote( bool $etch ): void {
		?>
		<h2><?php esc_html_e( 'After installing', 'where-to-buy-templates' ); ?></h2>
		<p style="max-width:48rem">
			<?php
			if ( $etch ) {
				esc_html_e( 'Once you’re happy with the templates, you can deactivate and delete Where to Buy Templates. The templates and their styles are saved in Etch, so nothing changes on your site and the add-on adds no load to it.', 'where-to-buy-templates' );
			} else {
				esc_html_e( 'Once you’re happy with the templates, you can deactivate and delete Where to Buy Templates. The templates are saved in your theme and their styles in its Additional CSS, so nothing changes on your site and the add-on adds no load to it.', 'where-to-buy-templates' );
			}
			?>
		</p>
		<p class="description" style="max-width:48rem"><?php esc_html_e( 'Where to Buy itself must stay active: it provides the store buttons, the item pages and the list page. To install another layout or use Put back, add Where to Buy Templates again; its undo history is kept.', 'where-to-buy-templates' ); ?></p>
		<?php
	}

	public static function handleInstall(): void {
		self::guard( 'wtbt_install' );
		if ( ! Licence::active() ) {
			App::plugin()->notices()->flash( 'error', __( 'Activate your licence to install templates.', 'where-to-buy-templates' ) );
			wp_safe_redirect( self::url() );
			exit;
		}
		$layout = Registry::get( sanitize_key( (string) wp_unslash( $_POST['layout'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in guard().
		$slugs  = array_map( 'sanitize_key', (array) wp_unslash( $_POST['templates'] ?? array() ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$notes  = App::plugin()->notices();
		if ( ! $layout || ! $slugs ) {
			$notes->flash( 'error', __( 'Choose a layout and at least one template.', 'where-to-buy-templates' ) );
		} else {
			try {
				Installer::install( $layout, $slugs );
				$notes->flash(
					'success',
					Etch::active()
						/* translators: %s: layout name */
						? sprintf( __( 'Installed the %s layout. Open the templates in Etch to make them your own.', 'where-to-buy-templates' ), $layout->label() )
						/* translators: %s: layout name */
						: sprintf( __( 'Installed the %s layout. Open the templates in Appearance → Editor to make them your own.', 'where-to-buy-templates' ), $layout->label() )
				);
			} catch ( \Throwable $e ) {
				/* translators: %s: error message */
				$notes->flash( 'error', sprintf( __( 'The templates could not be installed: %s', 'where-to-buy-templates' ), $e->getMessage() ) );
			}
		}
		wp_safe_redirect( self::url() );
		exit;
	}

	public static function handleRestore(): void {
		self::guard( 'wtbt_restore' );
		$slug = sanitize_key( (string) wp_unslash( $_POST['template'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$ok   = in_array( $slug, array_keys( Installer::TEMPLATES ), true ) && Installer::restore( $slug );
		App::plugin()->notices()->flash( $ok ? 'success' : 'error', $ok ? __( 'Put back the previous template.', 'where-to-buy-templates' ) : __( 'There was nothing to put back.', 'where-to-buy-templates' ) );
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
		App::plugin()->notices()->flash( 'success', __( 'Saved.', 'where-to-buy-templates' ) );
		wp_safe_redirect( self::url() );
		exit;
	}

	private static function guard( string $action ): void {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'You are not allowed to change templates.', 'where-to-buy-templates' ), 403 );
		}
		check_admin_referer( $action );
	}
}
