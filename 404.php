<?php
/**
 * 404 template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

get_header();
?>

<div class="wpe-404">
	<div class="wpe-container">
		<p class="wpe-404__code" aria-hidden="true">404</p>
		<h1 class="wpe-404__title"><?php esc_html_e( 'Page Not Found', 'wp-enterprise-theme-starter' ); ?></h1>
		<p class="wpe-404__desc">
			<?php esc_html_e( 'The page you are looking for might have been removed or is temporarily unavailable.', 'wp-enterprise-theme-starter' ); ?>
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wpe-btn wpe-btn--primary">
			<?php esc_html_e( 'Back to Home', 'wp-enterprise-theme-starter' ); ?>
		</a>
	</div>
</div>

<?php
get_footer();
