<?php
/**
 * Where to Buy → Templates licence. Before a licence is activated Freemius shows its activation
 * screen here; afterwards this page shows the licence status and links to manage it.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Admin;

use WhereToBuyTemplates\Licence;

final class LicencePage {

	public static function init(): void {
		if ( Licence::configured() ) {
			add_action( 'admin_menu', array( self::class, 'menu' ), 21 );
		}
	}

	public static function menu(): void {
		add_submenu_page( 'edit.php?post_type=wtb_item', __( 'Where to Buy Templates licence', 'where-to-buy-templates' ), __( 'Templates licence', 'where-to-buy-templates' ), 'manage_options', Licence::PAGE, array( self::class, 'render' ) );
	}

	public static function render(): void {
		$active = Licence::active();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Where to Buy Templates licence', 'where-to-buy-templates' ); ?></h1>
			<?php if ( $active ) : ?>
				<p><?php esc_html_e( 'Your licence is active. You can install and switch templates on the Templates page.', 'where-to-buy-templates' ); ?></p>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( TemplatesPage::url() ); ?>"><?php esc_html_e( 'Go to Templates', 'where-to-buy-templates' ); ?></a>
					<a class="button" href="<?php echo esc_url( Licence::url() ); ?>"><?php esc_html_e( 'Manage licence', 'where-to-buy-templates' ); ?></a>
				</p>
			<?php else : ?>
				<p><?php esc_html_e( 'There’s no active licence on this site, so templates can’t be installed. Templates you’ve already installed keep working, and Put back still works.', 'where-to-buy-templates' ); ?></p>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( Licence::url() ); ?>"><?php esc_html_e( 'Activate a licence', 'where-to-buy-templates' ); ?></a>
					<a class="button" href="<?php echo esc_url( Licence::buyUrl() ); ?>"><?php esc_html_e( 'Buy a licence', 'where-to-buy-templates' ); ?></a>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}
}
