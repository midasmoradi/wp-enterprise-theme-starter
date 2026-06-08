<?php
/**
 * Front page template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

get_header();

$portfolio_query = wpe_get_portfolio_items( [ 'posts_per_page' => 6 ] );
?>

<!-- Hero Section -->
<section class="wpe-section wpe-section--hero">
	<div class="wpe-hero__bg" aria-hidden="true"></div>
	<div class="wpe-hero__grid" aria-hidden="true"></div>
	<div class="wpe-container wpe-hero__content">
		<div class="wpe-badge">
			<span class="wpe-badge__dot" aria-hidden="true"></span>
			<?php esc_html_e( 'Enterprise WordPress Architecture', 'wp-enterprise-theme-starter' ); ?>
		</div>
		<h1 class="wpe-hero__title">
			<?php echo esc_html( wpe_get_option( 'hero_title' ) ); ?>
		</h1>
		<p class="wpe-hero__subtitle">
			<?php echo esc_html( wpe_get_option( 'hero_subtitle' ) ); ?>
		</p>
		<div class="wpe-hero__actions">
			<a href="#portfolio" class="wpe-btn wpe-btn--primary">
				<?php esc_html_e( 'View Portfolio', 'wp-enterprise-theme-starter' ); ?>
			</a>
			<a href="#features" class="wpe-btn wpe-btn--ghost">
				<?php esc_html_e( 'Explore Features', 'wp-enterprise-theme-starter' ); ?>
			</a>
		</div>
	</div>
</section>

<!-- Features Section -->
<section id="features" class="wpe-section">
	<div class="wpe-container">
		<div class="wpe-section-header">
			<span class="wpe-section-header__label"><?php esc_html_e( 'Architecture', 'wp-enterprise-theme-starter' ); ?></span>
			<h2 class="wpe-section-header__title">
				<?php esc_html_e( 'Built for Scale & Security', 'wp-enterprise-theme-starter' ); ?>
			</h2>
			<p class="wpe-section-header__desc">
				<?php esc_html_e( 'A production-ready theme skeleton demonstrating enterprise WordPress development patterns.', 'wp-enterprise-theme-starter' ); ?>
			</p>
		</div>

		<div class="wpe-features">
			<?php
			$features = [
				[
					'icon'  => '⚡',
					'title' => __( 'OOP + PSR-4', 'wp-enterprise-theme-starter' ),
					'desc'  => __( 'Clean object-oriented architecture with Composer autoloading and strict typing.', 'wp-enterprise-theme-starter' ),
				],
				[
					'icon'  => '🔧',
					'title' => __( 'Service Container', 'wp-enterprise-theme-starter' ),
					'desc'  => __( 'Dependency injection container for modular, testable service registration.', 'wp-enterprise-theme-starter' ),
				],
				[
					'icon'  => '🔒',
					'title' => __( 'Security Layer', 'wp-enterprise-theme-starter' ),
					'desc'  => __( 'Nonces, capability checks, sanitization, escaping, and security headers.', 'wp-enterprise-theme-starter' ),
				],
				[
					'icon'  => '🌐',
					'title' => __( 'REST API', 'wp-enterprise-theme-starter' ),
					'desc'  => __( 'Custom REST endpoints with validation, permissions, and structured responses.', 'wp-enterprise-theme-starter' ),
				],
				[
					'icon'  => '📡',
					'title' => __( 'AJAX Layer', 'wp-enterprise-theme-starter' ),
					'desc'  => __( 'Secure AJAX handlers with nonce verification and JSON responses.', 'wp-enterprise-theme-starter' ),
				],
				[
					'icon'  => '📦',
					'title' => __( 'CPT Registration', 'wp-enterprise-theme-starter' ),
					'desc'  => __( 'Custom post types and taxonomies with meta boxes and REST support.', 'wp-enterprise-theme-starter' ),
				],
			];

			foreach ( $features as $feature ) :
				?>
				<div class="wpe-feature-card">
					<div class="wpe-feature-card__icon" aria-hidden="true"><?php echo esc_html( $feature['icon'] ); ?></div>
					<h3 class="wpe-feature-card__title"><?php echo esc_html( $feature['title'] ); ?></h3>
					<p class="wpe-feature-card__text"><?php echo esc_html( $feature['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Portfolio Section -->
<section id="portfolio" class="wpe-section">
	<div class="wpe-container">
		<div class="wpe-section-header">
			<span class="wpe-section-header__label"><?php esc_html_e( 'Portfolio', 'wp-enterprise-theme-starter' ); ?></span>
			<h2 class="wpe-section-header__title">
				<?php esc_html_e( 'Featured Projects', 'wp-enterprise-theme-starter' ); ?>
			</h2>
			<p class="wpe-section-header__desc">
				<?php esc_html_e( 'Showcase your work with the built-in Portfolio custom post type.', 'wp-enterprise-theme-starter' ); ?>
			</p>
		</div>

		<div class="wpe-portfolio-grid" data-wpe-portfolio data-per-page="6">
			<?php if ( $portfolio_query->have_posts() ) : ?>
				<?php while ( $portfolio_query->have_posts() ) : ?>
					<?php
					$portfolio_query->the_post();
					get_template_part( 'template-parts/content', 'portfolio-card' );
					?>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<article class="wpe-portfolio-card">
						<div class="wpe-portfolio-card__body">
							<div class="wpe-portfolio-card__category">
								<?php esc_html_e( 'Sample', 'wp-enterprise-theme-starter' ); ?>
							</div>
							<h3 class="wpe-portfolio-card__title">
								<?php
								printf(
									/* translators: %d: sample number */
									esc_html__( 'Portfolio Item %d', 'wp-enterprise-theme-starter' ),
									(int) $i
								);
								?>
							</h3>
							<p class="wpe-portfolio-card__excerpt">
								<?php esc_html_e( 'Add portfolio items from the WordPress admin to populate this section.', 'wp-enterprise-theme-starter' ); ?>
							</p>
						</div>
					</article>
				<?php endfor; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- Newsletter Section -->
<?php if ( wpe_get_option( 'show_newsletter' ) ) : ?>
<section class="wpe-section">
	<div class="wpe-container wpe-container--narrow">
		<div class="wpe-newsletter">
			<h2 class="wpe-newsletter__title">
				<?php esc_html_e( 'Stay in the Loop', 'wp-enterprise-theme-starter' ); ?>
			</h2>
			<p class="wpe-newsletter__desc">
				<?php esc_html_e( 'Subscribe to our newsletter for the latest updates and insights.', 'wp-enterprise-theme-starter' ); ?>
			</p>
			<form class="wpe-newsletter__form" novalidate>
				<label for="wpe-newsletter-email" class="wpe-sr-only">
					<?php esc_html_e( 'Email address', 'wp-enterprise-theme-starter' ); ?>
				</label>
				<input
					type="email"
					id="wpe-newsletter-email"
					name="email"
					class="wpe-newsletter__input"
					placeholder="<?php esc_attr_e( 'Enter your email', 'wp-enterprise-theme-starter' ); ?>"
					required
					autocomplete="email"
				/>
				<button type="submit" class="wpe-btn wpe-btn--primary" data-label="<?php esc_attr_e( 'Subscribe', 'wp-enterprise-theme-starter' ); ?>">
					<?php esc_html_e( 'Subscribe', 'wp-enterprise-theme-starter' ); ?>
				</button>
			</form>
			<div class="wpe-newsletter__message" role="status" aria-live="polite"></div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
get_footer();
