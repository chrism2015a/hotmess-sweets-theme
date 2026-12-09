<?php
/**
 * Archive template (categories, tags, dates, authors).
 *
 * @package Hotmess_Sweets
 */

get_header();
?>

	<div class="hs-archive-header">
		<div class="hs-container">
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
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
					<span class="hs-emoji" aria-hidden="true">🍭</span>
					<h2><?php esc_html_e( 'Nothing here yet', 'hotmess-sweets' ); ?></h2>
					<p><?php esc_html_e( 'This archive is empty — check back soon for something sweet!', 'hotmess-sweets' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>

<?php
get_footer();