<?php
/**
 * Single post template.
 *
 * @package Hotmess_Sweets
 */

get_header();
?>

	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="hs-single-header">
				<div class="hs-container">
					<h1><?php the_title(); ?></h1>
					<p class="hs-post-meta">
						<?php
						hotmess_sweets_posted_on();
						hotmess_sweets_posted_by();
						?>
					</p>
				</div>
			</header>

			<div class="hs-content-wrap">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="hs-featured-image">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="hs-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc__( 'Pages:', 'hotmess-sweets' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<footer class="hs-entry-footer">
					<?php hotmess_sweets_entry_footer(); ?>
				</footer>

				<?php
				hotmess_sweets_post_navigation();

				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
				?>
			</div>
		</article>
	<?php endwhile; ?>

<?php
get_footer();