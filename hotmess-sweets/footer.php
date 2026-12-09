<?php
/**
 * The footer for the theme.
 *
 * @package Hotmess_Sweets
 */
?>
	</div><!-- #content -->

	<footer id="colophon" class="hs-footer">
		<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) ) : ?>
			<div class="hs-footer-inner">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<div class="hs-footer-col">
						<?php dynamic_sidebar( 'footer-1' ); ?>
					</div>
				<?php endif; ?>

				<div class="hs-footer-col">
					<h2 class="hs-footer-title"><?php esc_html_e( 'Sweet Links', 'hotmess-sweets' ); ?></h2>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hotmess-sweets' ); ?></a></li>
						<?php
						if ( has_nav_menu( 'footer' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer',
									'container'      => false,
									'menu_class'     => '',
									'depth'          => 1,
								)
							);
						}
						?>
					</ul>
				</div>

				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<div class="hs-footer-col">
						<?php dynamic_sidebar( 'footer-2' ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="hs-footer-bottom">
			<p>
				<?php
				printf(
					/* translators: 1: Theme name, 2: Theme version */
					esc_html__( '%1$s — all rights reserved. Sweetened with %2$s', 'hotmess-sweets' ),
					esc_html( get_bloginfo( 'name' ) ),
					esc_html( date_i18n( 'Y' ) )
				);
				?>
			</p>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>