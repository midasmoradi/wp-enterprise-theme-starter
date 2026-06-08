<?php
/**
 * Page template.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

get_header();
?>

<div class="wpe-content">
	<div class="wpe-container wpe-container--narrow">
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</div>

<?php
get_footer();
