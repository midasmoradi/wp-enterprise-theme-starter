<?php
/**
 * Single portfolio item template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

use WPEnterpriseTheme\PostTypes\PortfolioPostType;

get_header();

while ( have_posts() ) :
	the_post();

	$client      = get_post_meta( get_the_ID(), PortfolioPostType::META_CLIENT, true );
	$project_url = get_post_meta( get_the_ID(), PortfolioPostType::META_URL, true );
	$categories  = get_the_terms( get_the_ID(), PortfolioPostType::TAXONOMY );
	?>

	<article <?php post_class( 'wpe-content' ); ?>>
		<div class="wpe-container wpe-container--narrow">
			<?php if ( is_array( $categories ) && ! empty( $categories ) ) : ?>
				<div class="wpe-portfolio-card__category">
					<?php echo esc_html( $categories[0]->name ); ?>
				</div>
			<?php endif; ?>

			<h1><?php the_title(); ?></h1>

			<?php if ( $client ) : ?>
				<p class="wpe-post-card__meta">
					<?php
					printf(
						/* translators: %s: client name */
						esc_html__( 'Client: %s', 'wp-enterprise-theme-starter' ),
						esc_html( (string) $client )
					);
					?>
				</p>
			<?php endif; ?>

			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-block: 2rem; border-radius: 1rem; overflow: hidden;">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<?php if ( $project_url ) : ?>
				<p style="margin-top: 2rem;">
					<a href="<?php echo esc_url( (string) $project_url ); ?>" class="wpe-btn wpe-btn--primary" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'View Live Project', 'wp-enterprise-theme-starter' ); ?>
					</a>
				</p>
			<?php endif; ?>
		</div>
	</article>

	<?php
endwhile;

get_footer();
