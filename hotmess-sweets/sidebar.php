<?php
/**
 * Sidebar template.
 *
 * @package Hotmess_Sweets
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="hs-sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'hotmess-sweets' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>