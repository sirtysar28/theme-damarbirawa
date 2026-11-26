<?php
/**
 * Sidebar
 *
 * @package Damarbirawa_V2
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="dbv2-sidebar">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
