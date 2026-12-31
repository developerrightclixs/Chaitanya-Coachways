<?php
/**
 * Search form.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

// One id per render — the label and the input must agree, and a page can hold
// more than one search form.
$cc_search_id = wp_unique_id( 'cc-search-' );
?>
<form role="search" method="get" class="cc-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $cc_search_id ); ?>">
		<?php esc_html_e( 'Search', 'chaitanya-coachways' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $cc_search_id ); ?>"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search the site…', 'chaitanya-coachways' ); ?>"
	>
	<button type="submit"><?php esc_html_e( 'Search', 'chaitanya-coachways' ); ?></button>
</form>
