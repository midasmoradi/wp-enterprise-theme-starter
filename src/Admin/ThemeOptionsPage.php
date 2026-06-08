<?php
/**
 * Admin theme options page.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Admin;

use WPEnterpriseTheme\Contracts\HookableInterface;
use WPEnterpriseTheme\Options\ThemeOptions;

/**
 * Renders the theme settings admin page.
 */
final class ThemeOptionsPage implements HookableInterface {

	/**
	 * Register admin menu.
	 */
	public function register(): void {
		add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
	}

	/**
	 * Add options page under Appearance menu.
	 */
	public function add_menu_page(): void {
		add_theme_page(
			esc_html__( 'Enterprise Theme Settings', 'wp-enterprise-theme-starter' ),
			esc_html__( 'Theme Settings', 'wp-enterprise-theme-starter' ),
			'edit_theme_options',
			'wpe-theme-settings',
			[ $this, 'render_page' ]
		);
	}

	/**
	 * Enqueue admin styles on theme settings page.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_admin_assets( string $hook_suffix ): void {
		if ( 'appearance_page_wpe-theme-settings' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'wpe-admin',
			WP_ENTERPRISE_THEME_URI . '/assets/css/admin.css',
			[],
			WP_ENTERPRISE_THEME_VERSION
		);
	}

	/**
	 * Render the settings page.
	 */
	public function render_page(): void {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'wp-enterprise-theme-starter' ) );
		}
		?>
		<div class="wrap wpe-admin-wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<p class="description">
				<?php esc_html_e( 'Configure your enterprise theme settings below.', 'wp-enterprise-theme-starter' ); ?>
			</p>
			<form method="post" action="options.php">
				<?php
				settings_fields( ThemeOptions::OPTION_GROUP );
				do_settings_sections( ThemeOptions::OPTION_GROUP );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
