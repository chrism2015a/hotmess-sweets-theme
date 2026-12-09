<?php
/**
 * The front page template — hero + latest posts.
 *
 * @package Hotmess_Sweets
 */

get_header();
?>

	<?php if ( is_front_page() ) : ?>
		<section class="hs-hero">
			<div class="hs-container">
				<h1><?php bloginfo( 'name' ); ?></h1>
				<p class="hs-hero-sub">
					<?php
					$hero_text = get_theme_mod( 'hotmess_sweets_hero_text', __( 'Hand-crafted sweets baked with love, sunshine and a whole lot of sugar.', 'hotmess-sweets' ) );
					echo esc_html( $hero_text );
					?>
				</p>
				<div class="hs-hero-actions">
					<?php
					$hero_btn     = get_theme_mod( 'hotmess_sweets_hero_btn', __( 'Explore Our Sweets', 'hotmess-sweets' ) );
					$hero_btn_url = get_theme_mod( 'hotmess_sweets_hero_btn_url', '' );
					if ( $hero_btn && $hero_btn_url ) :
						?>
						<a class="hs-btn hs-btn-primary" href="<?php echo esc_url( $hero_btn_url ); ?>"><?php echo esc_html( $hero_btn ); ?></a>
					<?php elseif ( $hero_btn ) : ?>
						<a class="hs-btn hs-btn-primary" href="#latest"><?php echo esc_html( $hero_btn ); ?></a>
					<?php endif; ?>
					<?php
					$hotmess_sweets_blog_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : '#latest';
					?>
					<a class="hs-btn hs-btn-outline" href="<?php echo esc_url( $hotmess_sweets_blog_url ); ?>"><?php esc_html_e( 'Read the Blog', 'hotmess-sweets' ); ?></a>
				</div>
			</div>
		</section>

		<section class="hs-section">
			<div class="hs-container">
				<div class="hs-features">
					<div class="hs-feature">
						<span class="hs-feature-icon" aria-hidden="true">🍭</span>
						<h3><?php esc_html_e( 'Hand-Crafted Daily', 'hotmess-sweets' ); ?></h3>
						<p><?php esc_html_e( 'Every lollipop, fudge and bonbon is made fresh in our kitchen, never from a factory line.', 'hotmess-sweets' ); ?></p>
					</div>
					<div class="hs-feature">
						<span class="hs-feature-icon" aria-hidden="true">🍫</span>
						<h3><?php esc_html_e( 'Only the Good Stuff', 'hotmess-sweets' ); ?></h3>
						<p><?php esc_html_e( 'Real butter, real fruit, real chocolate. No funny business — just honest ingredients.', 'hotmess-sweets' ); ?></p>
					</div>
					<div class="hs-feature">
						<span class="hs-feature-icon" aria-hidden="true">🎁</span>
						<h3><?php esc_html_e( 'Sweet Gifts & Hampers', 'hotmess-sweets' ); ?></h3>
						<p><?php esc_html_e( 'Build your own mix or pick a ready-made hamper — the perfect present for any occasion.', 'hotmess-sweets' ); ?></p>
					</div>
					<div class="hs-feature">
						<span class="hs-feature-icon" aria-hidden="true">🚚</span>
						<h3><?php esc_html_e( 'Delivered with Love', 'hotmess-sweets' ); ?></h3>
						<p><?php esc_html_e( 'Fast, careful packaging so your treats arrive as lovely as the day they were made.', 'hotmess-sweets' ); ?></p>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<main class="hs-section hs-section-alt" <?php echo is_front_page() ? 'id="latest"' : ''; ?>>
		<div class="hs-container">
			<?php if ( is_front_page() ) : ?>
				<div class="hs-section-title">
					<span class="hs-kicker"><?php esc_html_e( 'Fresh out the oven', 'hotmess-sweets' ); ?></span>
					<h2><?php esc_html_e( 'Latest from the Sweet Shop', 'hotmess-sweets' ); ?></h2>
				</div>
			<?php endif; ?>

			<?php
			$hotmess_sweets_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => 6,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);

			if ( $hotmess_sweets_query->have_posts() ) :
				?>
				<div class="hs-grid">
					<?php
					while ( $hotmess_sweets_query->have_posts() ) :
						$hotmess_sweets_query->the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>
				<?php
			else :
				?>
				<p style="text-align:center;"><?php esc_html_e( 'Nothing sweet here yet — check back soon!', 'hotmess-sweets' ); ?></p>
				<?php
			endif;
			wp_reset_postdata();
			?>
		</div>
	</main>

	<?php if ( is_front_page() ) : ?>
		<section class="hs-section">
			<div class="hs-container">
				<div class="hs-cta">
					<h2><?php esc_html_e( 'Life is short. Eat the sweet thing first.', 'hotmess-sweets' ); ?></h2>
					<p><?php esc_html_e( 'Sign up and be the first to hear about new flavours, limited batches and sweet deals.', 'hotmess-sweets' ); ?></p>
					<a class="hs-btn" href="#"><?php esc_html_e( 'Get in Touch', 'hotmess-sweets' ); ?></a>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php
get_footer();