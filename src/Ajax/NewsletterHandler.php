<?php
/**
 * AJAX handler for newsletter subscription.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Ajax;

use WPEnterpriseTheme\Contracts\HookableInterface;
use WPEnterpriseTheme\Security\SecurityManager;

/**
 * Handles newsletter form submissions via AJAX.
 */
final class NewsletterHandler implements HookableInterface {

	private const ACTION = 'wpe_newsletter_subscribe';

	/**
	 * Register AJAX hooks.
	 */
	public function register(): void {
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Handle newsletter subscription AJAX request.
	 */
	public function handle(): void {
		if ( ! SecurityManager::verify_ajax_nonce() ) {
			wp_send_json_error(
				[
					'message' => esc_html__( 'Security check failed. Please refresh and try again.', 'wp-enterprise-theme-starter' ),
				],
				403
			);
		}

		$email = isset( $_POST['email'] )
			? SecurityManager::sanitize_email( wp_unslash( (string) $_POST['email'] ) )
			: '';

		if ( empty( $email ) || ! is_email( $email ) ) {
			wp_send_json_error(
				[
					'message' => esc_html__( 'Please enter a valid email address.', 'wp-enterprise-theme-starter' ),
				],
				400
			);
		}

		/**
		 * Fires after a successful newsletter subscription.
		 *
		 * @param string $email Subscriber email address.
		 */
		do_action( 'wpe_newsletter_subscribed', $email );

		wp_send_json_success(
			[
				'message' => esc_html__( 'Thank you for subscribing!', 'wp-enterprise-theme-starter' ),
			]
		);
	}

	/**
	 * Get the AJAX action name.
	 */
	public static function get_action(): string {
		return self::ACTION;
	}
}
