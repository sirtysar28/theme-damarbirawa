<?php
/**
 * Form pencarian
 *
 * @package Damarbirawa_V2
 */
?>
<form role="search" method="get" class="dbv2-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="dbv2-search-field"><?php esc_html_e( 'Cari:', 'damarbirawa-v2' ); ?></label>
	<input type="search" id="dbv2-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari artikel…', 'damarbirawa-v2' ); ?>">
	<button type="submit" class="dbv2-btn dbv2-btn-primary">
		<svg class="dbv2-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
		<span class="screen-reader-text"><?php esc_html_e( 'Cari', 'damarbirawa-v2' ); ?></span>
	</button>
</form>
