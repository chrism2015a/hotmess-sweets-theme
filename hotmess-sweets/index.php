<?php
/**
 * The main fallback template.
 *
 * @package Hotmess_Sweets
 */

get_header();
?>

	<div class="hs-archive-header">
		<div class="hs-container">
			<h1>
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_search() ) {
					printf( esc_html__( 'Search results for "%s"', 'hotmess-sweets' ), '<span>' . get_search_query() . '</span>' ); // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					esc_html_e( 'Latest Sweets', 'hotmess-sweets' );
				}
				?>
			</h1>
		</div>
	</div>

	<div class="hs-section">
		<div class="hs-container">
			<?php if ( have_posts() ) : ?>
				<div class="hs-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

				<div class="hs-pagination">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( '← Previous', 'hotmess-sweets' ),
							'next_text' => esc_html__( 'Next →', 'hotmess-sweets' ),
						)
					);
					?>
				</div>
			<?php else : ?>
				<div class="hs-error-404">
					<span class="hs-emoji" aria-hidden="true">🍬</span>
					<h2><?php esc_html_e( 'No sweets found', 'hotmess-sweets' ); ?></h2>
					<p><?php esc_html_e( 'Sorry, nothing matched your search. Try another flavour!', 'hotmess-sweets' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

<?php
get_footer();