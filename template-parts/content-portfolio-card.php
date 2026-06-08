<?php
/**
 * Portfolio card template part.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

use WPEnterpriseTheme\PostTypes\PortfolioPostType;

$categories = get_the_terms( get_the_ID(), PortfolioPostType::TAXONOMY );
$category   = is_array( $categories ) && ! empty( $categories ) ? $categories[0]->name : '';
?>

<article <?php post_class( 'wpe-portfolio-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="wpe-portfolio-card__image">
			<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php the_post_thumbnail( 'wpe-portfolio-card', [ 'loading' => 'lazy' ] ); ?>
			</a>
		</div>
	<?php endif; ?>

	<div class="wpe-portfolio-card__body">
		<?php if ( $category ) : ?>
			<div class="wpe-portfolio-card__category"><?php echo esc_html( $category ); ?></div>
		<?php endif; ?>

		<h3 class="wpe-portfolio-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<?php if ( has_excerpt() ) : ?>
			<p class="wpe-portfolio-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</article>
