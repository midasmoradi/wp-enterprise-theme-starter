<?php
/**
 * Search results template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

get_header();
?>

<div class="wpe-content">
	<div class="wpe-container wpe-container--narrow">
		<h1>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Search Results for: %s', 'wp-enterprise-theme-starter' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>

		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class( 'wpe-post-card' ); ?>>
					<h2 class="wpe-post-card__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<div class="wpe-post-card__excerpt">
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>

			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No results found. Please try a different search.', 'wp-enterprise-theme-starter' ); ?></p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
