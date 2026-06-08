<?php
/**
 * Theme footer template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

</main><!-- #main-content -->

<footer class="wpe-footer" role="contentinfo">
	<div class="wpe-container">
		<div class="wpe-footer__grid">
			<div class="wpe-footer__col">
				<div class="wpe-footer__brand">
					<?php echo esc_html( wpe_get_option( 'company_name', get_bloginfo( 'name' ) ) ); ?>
				</div>
				<p class="wpe-footer__tagline">
					<?php echo esc_html( wpe_get_option( 'company_tagline', get_bloginfo( 'description' ) ) ); ?>
				</p>
			</div>

			<div class="wpe-footer__col">
				<h3 class="wpe-footer__heading"><?php esc_html_e( 'Navigation', 'wp-enterprise-theme-starter' ); ?></h3>
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'wpe-footer__list',
					'fallback_cb'    => false,
					'depth'          => 1,
				] );
				?>
			</div>

			<div class="wpe-footer__col">
				<h3 class="wpe-footer__heading"><?php esc_html_e( 'Contact', 'wp-enterprise-theme-starter' ); ?></h3>
				<ul class="wpe-footer__list">
					<li>
						<a href="mailto:<?php echo esc_attr( wpe_get_option( 'contact_email' ) ); ?>">
							<?php echo esc_html( wpe_get_option( 'contact_email' ) ); ?>
						</a>
					</li>
					<li>
						<span><?php echo esc_html( wpe_get_option( 'phone_number' ) ); ?></span>
					</li>
				</ul>
			</div>
		</div>

		<div class="wpe-footer__bottom">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php echo esc_html( wpe_get_option( 'company_name', get_bloginfo( 'name' ) ) ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'wp-enterprise-theme-starter' ); ?>
			</p>
			<p>
				<?php
				printf(
					/* translators: %s: theme name */
					esc_html__( 'Powered by %s', 'wp-enterprise-theme-starter' ),
					'<strong>WP Enterprise Theme Starter</strong>'
				);
				?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
