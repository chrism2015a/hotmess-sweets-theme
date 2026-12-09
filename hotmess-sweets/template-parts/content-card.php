<?php
/**
 * Post card used in grids (front page, blog index, archives).
 *
 * @package Hotmess_Sweets
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'hs-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="hs-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'hotmess-sweets-card' ); ?>
		</a>
	<?php endif; ?>

	<div class="hs-card-body">
		<div class="hs-card-meta">
			<?php
			$hotmess_sweets_category = get_the_category();
			if ( $hotmess_sweets_category ) {
				echo esc_html( $hotmess_sweets_category[0]->name );
			} else {
				echo esc_html( get_the_date() );
			}
			?>
		</div>

		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>

		<a class="hs-card-more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Taste more →', 'hotmess-sweets' ); ?>
		</a>
	</div>
</article>