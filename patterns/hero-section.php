<?php
/**
 * Title: Hero Section
 * Slug: wp-enterprise-theme-starter/hero-section
 * Categories: featured
 * Keywords: hero, banner
 * Description: Enterprise hero section with gradient background.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|4xl","bottom":"var:preset|spacing|4xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--4xl);padding-bottom:var(--wp--preset--spacing--4xl)">
	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"5xl"} -->
	<h1 class="wp-block-heading has-text-align-center has-5-xl-font-size"><?php esc_html_e( 'Enterprise WordPress Solutions', 'wp-enterprise-theme-starter' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","fontSize":"lg"} -->
	<p class="has-text-align-center has-text-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'Scalable, secure, and built for performance.', 'wp-enterprise-theme-starter' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#portfolio"><?php esc_html_e( 'View Portfolio', 'wp-enterprise-theme-starter' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
