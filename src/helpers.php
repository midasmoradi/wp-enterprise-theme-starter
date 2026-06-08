<?php
/**
 * Global theme helper functions.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

if ( ! function_exists( 'wpe_get_option' ) ) {
	/**
	 * Get a theme option value.
	 *
	 * @param string $key     Option key.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	function wpe_get_option( string $key, mixed $default = null ): mixed {
		$options = new WPEnterpriseTheme\Options\ThemeOptions();

		return $options->get( $key, $default );
	}
}

if ( ! function_exists( 'wpe_fallback_menu' ) ) {
	/**
	 * Fallback menu when no primary menu is assigned.
	 *
	 * @return void
	 */
	function wpe_fallback_menu(): void {
		$pages = [
			[ 'url' => '#features', 'label' => __( 'Features', 'wp-enterprise-theme-starter' ) ],
			[ 'url' => '#portfolio', 'label' => __( 'Portfolio', 'wp-enterprise-theme-starter' ) ],
			[ 'url' => get_post_type_archive_link( WPEnterpriseTheme\PostTypes\PortfolioPostType::POST_TYPE ), 'label' => __( 'All Projects', 'wp-enterprise-theme-starter' ) ],
		];

		echo '<ul class="wpe-nav__list">';
		foreach ( $pages as $page ) {
			if ( empty( $page['url'] ) ) {
				continue;
			}
			printf(
				'<li><a href="%s" class="wpe-nav__link">%s</a></li>',
				esc_url( (string) $page['url'] ),
				esc_html( (string) $page['label'] )
			);
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'wpe_get_portfolio_items' ) ) {
	/**
	 * Query portfolio items.
	 *
	 * @param array<string, mixed> $args WP_Query arguments.
	 * @return \WP_Query
	 */
	function wpe_get_portfolio_items( array $args = [] ): \WP_Query {
		$defaults = [
			'post_type'      => WPEnterpriseTheme\PostTypes\PortfolioPostType::POST_TYPE,
			'posts_per_page' => 6,
			'post_status'    => 'publish',
		];

		return new \WP_Query( array_merge( $defaults, $args ) );
	}
}
