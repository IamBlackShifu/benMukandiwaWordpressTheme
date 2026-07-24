<?php
/**
 * Search form.
 *
 * @package BensonMukandiwa
 */
?>
<?php $bm_search_id = wp_unique_id( 'search-field-' ); ?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $bm_search_id ); ?>">
		<span class="screen-reader-text"><?php echo esc_html_x( 'Search for:', 'label', 'benson-mukandiwa' ); ?></span>
		<input id="<?php echo esc_attr( $bm_search_id ); ?>" type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search insights…', 'placeholder', 'benson-mukandiwa' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</label>
	<button type="submit" class="search-submit"><span><?php echo esc_html_x( 'Search', 'submit button', 'benson-mukandiwa' ); ?></span><span aria-hidden="true">→</span></button>
</form>
