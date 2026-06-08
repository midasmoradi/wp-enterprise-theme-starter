<?php
/**
 * Theme header template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="wpe-header" role="banner">
	<div class="wpe-container wpe-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wpe-logo" rel="home">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				echo esc_html( wpe_get_option( 'company_name', get_bloginfo( 'name' ) ) );
			}
			?>
		</a>

		<button
			class="wpe-nav-toggle"
			type="button"
			aria-expanded="false"
			aria-controls="wpe-primary-nav"
			aria-label="<?php esc_attr_e( 'Toggle navigation', 'wp-enterprise-theme-starter' ); ?>"
		>
			<span class="wpe-nav-toggle__bar"></span>
			<span class="wpe-nav-toggle__bar"></span>
			<span class="wpe-nav-toggle__bar"></span>
		</button>

		<nav id="wpe-primary-nav" class="wpe-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'wp-enterprise-theme-starter' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'wpe-nav__list',
				'fallback_cb'    => 'wpe_fallback_menu',
				'depth'          => 2,
				'link_before'    => '',
				'link_after'     => '',
			] );
			?>
		</nav>
	</div>
</header>

<main id="main-content" class="wpe-main" role="main">
