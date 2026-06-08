<?php
/**
 * Theme setup and feature support.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Core;

use WPEnterpriseTheme\Contracts\HookableInterface;

/**
 * Registers theme supports, menus, and image sizes.
 */
final class Setup implements HookableInterface {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'after_setup_theme', [ $this, 'setup_theme' ] );
		add_action( 'widgets_init', [ $this, 'register_sidebars' ] );
		add_filter( 'nav_menu_link_attributes', [ $this, 'nav_link_attributes' ], 10, 3 );
	}

	/**
	 * Add theme CSS class to nav menu links.
	 *
	 * @param array<string, string> $atts   Link attributes.
	 * @param \WP_Post              $item   Menu item.
	 * @param \stdClass             $args   Menu arguments.
	 * @return array<string, string>
	 */
	public function nav_link_attributes( array $atts, \WP_Post $item, \stdClass $args ): array {
		if ( isset( $args->theme_location ) && in_array( $args->theme_location, [ 'primary', 'mobile' ], true ) ) {
			$atts['class'] = isset( $atts['class'] )
				? $atts['class'] . ' wpe-nav__link'
				: 'wpe-nav__link';
		}

		return $atts;
	}

	/**
	 * Configure theme features.
	 */
	public function setup_theme(): void {
		load_theme_textdomain(
			'wp-enterprise-theme-starter',
			WP_ENTERPRISE_THEME_DIR . '/languages'
		);

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', [
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		] );
		add_theme_support( 'custom-logo', [
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		] );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'wp-block-styles' );

		add_editor_style( 'assets/css/editor.css' );

		register_nav_menus( [
			'primary'   => esc_html__( 'Primary Menu', 'wp-enterprise-theme-starter' ),
			'footer'    => esc_html__( 'Footer Menu', 'wp-enterprise-theme-starter' ),
			'mobile'    => esc_html__( 'Mobile Menu', 'wp-enterprise-theme-starter' ),
		] );

		add_image_size( 'wpe-portfolio-card', 640, 480, true );
		add_image_size( 'wpe-hero', 1920, 1080, true );
	}

	/**
	 * Register widget areas.
	 */
	public function register_sidebars(): void {
		register_sidebar( [
			'name'          => esc_html__( 'Footer Column 1', 'wp-enterprise-theme-starter' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'First footer widget area.', 'wp-enterprise-theme-starter' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		] );

		register_sidebar( [
			'name'          => esc_html__( 'Footer Column 2', 'wp-enterprise-theme-starter' ),
			'id'            => 'footer-2',
			'description'   => esc_html__( 'Second footer widget area.', 'wp-enterprise-theme-starter' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		] );
	}
}
