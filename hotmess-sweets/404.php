<?php
/**
 * 404 template.
 *
 * @package Hotmess_Sweets
 */

get_header();
?>

	<div class="hs-error-404">
		<span class="hs-emoji" aria-hidden="true">🍩</span>
		<h1><?php esc_html_e( 'Oops! That treat is gone.', 'hotmess-sweets' ); ?></h1>
		<p><?php esc_html_e( 'The page you were looking for has been eaten, moved or never existed. Let’s get you back to something sweet.', 'hotmess-sweets' ); ?></p>
		<p>
			<a class="hs-btn hs-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the Sweet Shop', 'hotmess-sweets' ); ?></a>
		</p>
		<div style="max-width:420px;margin:32px auto 0;">
			<?php get_search_form(); ?>
		</div>
	</div>

<?php
get_footer();