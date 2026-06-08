<?php
/**
 * Portfolio archive template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

get_header();
?>

<div class="wpe-content">
	<div class="wpe-container">
		<div class="wpe-section-header">
			<h1 class="wpe-section-header__title"><?php post_type_archive_title(); ?></h1>
			<?php if ( get_the_archive_description() ) : ?>
				<div class="wpe-section-header__desc"><?php the_archive_description(); ?></div>
			<?php endif; ?>
		</div>

		<div class="wpe-portfolio-grid">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : ?>
					<?php
					the_post();
					get_template_part( 'template-parts/content', 'portfolio-card' );
					?>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No portfolio items found.', 'wp-enterprise-theme-starter' ); ?></p>
			<?php endif; ?>
		</div>

		<?php the_posts_pagination(); ?>
	</div>
</div>

<?php
get_footer();
