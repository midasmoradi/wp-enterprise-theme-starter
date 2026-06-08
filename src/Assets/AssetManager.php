<?php
/**
 * Asset registration and enqueue manager.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Assets;

use WPEnterpriseTheme\Ajax\NewsletterHandler;
use WPEnterpriseTheme\Contracts\HookableInterface;
use WPEnterpriseTheme\Security\SecurityManager;

/**
 * Manages front-end and block editor assets.
 */
final class AssetManager implements HookableInterface {

	/**
	 * Register asset hooks.
	 */
	public function register(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_front_assets' ] );
		add_action( 'wp_head', [ $this, 'output_css_variables' ], 5 );
	}

	/**
	 * Enqueue theme styles and scripts.
	 */
	public function enqueue_front_assets(): void {
		wp_enqueue_style(
			'wpe-main',
			WP_ENTERPRISE_THEME_URI . '/assets/css/main.css',
			[],
			WP_ENTERPRISE_THEME_VERSION
		);

		wp_enqueue_script(
			'wpe-main',
			WP_ENTERPRISE_THEME_URI . '/assets/js/main.js',
			[],
			WP_ENTERPRISE_THEME_VERSION,
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);

		wp_localize_script(
			'wpe-main',
			'wpeTheme',
			[
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( SecurityManager::NONCE_ACTION ),
				'actions' => [
					'newsletter' => NewsletterHandler::get_action(),
				],
				'restUrl' => esc_url_raw( rest_url( 'wpe/v1/' ) ),
				'i18n'    => [
					'loading'    => esc_html__( 'Loading...', 'wp-enterprise-theme-starter' ),
					'error'      => esc_html__( 'Something went wrong. Please try again.', 'wp-enterprise-theme-starter' ),
					'subscribed' => esc_html__( 'Thank you for subscribing!', 'wp-enterprise-theme-starter' ),
				],
			]
		);
	}

	/**
	 * Output CSS custom properties from theme options / customizer.
	 */
	public function output_css_variables(): void {
		$accent = get_theme_mod( 'wpe_accent_color', '#6366f1' );

		if ( ! is_string( $accent ) || ! preg_match( '/^#[0-9a-fA-F]{6}$/', $accent ) ) {
			$accent = '#6366f1';
		}

		printf(
			'<style id="wpe-css-variables">:root{--wpe-accent:%s;--wpe-accent-rgb:%s;}</style>',
			esc_attr( $accent ),
			esc_attr( $this->hex_to_rgb( $accent ) )
		);
	}

	/**
	 * Convert hex color to comma-separated RGB values.
	 */
	private function hex_to_rgb( string $hex ): string {
		$hex = ltrim( $hex, '#' );

		if ( strlen( $hex ) !== 6 ) {
			return '99, 102, 241';
		}

		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );

		return sprintf( '%d, %d, %d', $r, $g, $b );
	}
}
