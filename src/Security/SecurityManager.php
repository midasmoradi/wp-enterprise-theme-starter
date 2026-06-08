<?php
/**
 * Security layer — headers, hardening, and verification helpers.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Security;

use WPEnterpriseTheme\Contracts\HookableInterface;

/**
 * Centralized security policies for the theme.
 */
final class SecurityManager implements HookableInterface {

	public const NONCE_ACTION = 'wpe_theme_action';
	public const NONCE_FIELD  = 'wpe_nonce';

	/**
	 * Register security hooks.
	 */
	public function register(): void {
		add_action( 'send_headers', [ $this, 'send_security_headers' ] );
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter( 'rest_authentication_errors', [ $this, 'restrict_rest_api' ] );
	}

	/**
	 * Send HTTP security headers on front-end.
	 */
	public function send_security_headers(): void {
		if ( is_admin() ) {
			return;
		}

		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	}

	/**
	 * Restrict unauthenticated REST API access to public endpoints only.
	 *
	 * @param mixed $result Authentication error or null.
	 * @return mixed
	 */
	public function restrict_rest_api( $result ) {
		if ( ! empty( $result ) ) {
			return $result;
		}

		if ( ! is_user_logged_in() ) {
			$request_uri = isset( $_SERVER['REQUEST_URI'] )
				? sanitize_text_field( wp_unslash( (string) $_SERVER['REQUEST_URI'] ) )
				: '';

			if ( str_contains( $request_uri, '/wp-json/wpe/v1/' ) ) {
				return null;
			}

			if ( str_contains( $request_uri, '/wp-json/wp/v2/' ) ) {
				return new \WP_Error(
					'rest_forbidden',
					esc_html__( 'REST API access requires authentication.', 'wp-enterprise-theme-starter' ),
					[ 'status' => 401 ]
				);
			}
		}

		return $result;
	}

	/**
	 * Create a nonce field for forms.
	 */
	public static function nonce_field(): void {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
	}

	/**
	 * Verify a submitted nonce.
	 */
	public static function verify_nonce(): bool {
		$nonce = isset( $_POST[ self::NONCE_FIELD ] )
			? sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) )
			: '';

		return (bool) wp_verify_nonce( $nonce, self::NONCE_ACTION );
	}

	/**
	 * Verify AJAX nonce from request.
	 */
	public static function verify_ajax_nonce(): bool {
		$nonce = isset( $_REQUEST['nonce'] )
			? sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) )
			: '';

		return (bool) wp_verify_nonce( $nonce, self::NONCE_ACTION );
	}

	/**
	 * Sanitize text input.
	 */
	public static function sanitize_text( string $value ): string {
		return sanitize_text_field( $value );
	}

	/**
	 * Sanitize email input.
	 */
	public static function sanitize_email( string $value ): string {
		return sanitize_email( $value );
	}

	/**
	 * Escape HTML output.
	 */
	public static function escape_html( string $value ): string {
		return esc_html( $value );
	}

	/**
	 * Escape URL output.
	 */
	public static function escape_url( string $value ): string {
		return esc_url( $value );
	}

	/**
	 * Escape attribute output.
	 */
	public static function escape_attr( string $value ): string {
		return esc_attr( $value );
	}
}
