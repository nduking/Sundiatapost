<?php
/**
 * Numbered pagination for a WP_Query.
 *
 * Args:
 *   query  WP_Query (default: the main query)
 *
 * @package sundiatapost
 */

global $wp_query;
$sp_query = isset( $args['query'] ) && $args['query'] instanceof WP_Query ? $args['query'] : $wp_query;
if ( $sp_query->max_num_pages < 2 ) {
	return;
}
$sp_links = paginate_links( array(
	'total'     => $sp_query->max_num_pages,
	'current'   => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ),
	'prev_text' => __( 'Previous', 'sundiatapost' ),
	'next_text' => __( 'Next', 'sundiatapost' ),
) );
if ( $sp_links ) : ?>
	<nav class="sp-pagination" aria-label="<?php esc_attr_e( 'Pages', 'sundiatapost' ); ?>">
		<div class="nav-links"><?php echo $sp_links; ?></div>
	</nav>
<?php endif;
