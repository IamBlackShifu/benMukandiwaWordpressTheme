<?php
/**
 * Blog sidebar.
 *
 * @package BensonMukandiwa
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Blog sidebar', 'benson-mukandiwa' ); ?>"><?php dynamic_sidebar( 'sidebar-1' ); ?></aside>
