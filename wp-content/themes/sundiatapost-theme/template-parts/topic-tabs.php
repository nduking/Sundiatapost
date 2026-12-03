<?php
/**
 * Topic tabs: "All Dispatches" plus the main categories, each linking to its category page.
 *
 * Args:
 *   current  term_id of the active category (0 = All Dispatches)
 *   limit    max categories (default 6)
 *
 * @package sundiatapost
 */

$sp_current = isset( $args['current'] ) ? (int) $args['current'] : 0;
$sp_limit   = isset( $args['limit'] ) ? (int) $args['limit'] : 6;
$sp_cats    = get_categories( array(
	'hide_empty' => true,
	'exclude'    => array( (int) get_option( 'default_category' ) ),
	'orderby'    => 'count',
	'order'      => 'DESC',
	'number'     => $sp_limit,
) );

// Keep the active category visible even if it isn't among the busiest.
if ( $sp_current && ! in_array( $sp_current, wp_list_pluck( $sp_cats, 'term_id' ), true ) ) {
	$sp_term = get_term( $sp_current, 'category' );
	if ( $sp_term && ! is_wp_error( $sp_term ) ) {
		array_unshift( $sp_cats, $sp_term );
	}
}
if ( ! $sp_cats ) {
	return;
}
?>
<nav class="sp-tabs sp-tabs--pad" aria-label="<?php esc_attr_e( 'Browse by topic', 'sundiatapost' ); ?>">
	<a href="<?php echo esc_url( sp_editions_url() ); ?>" class="sp-tab"<?php echo $sp_current ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All Dispatches', 'sundiatapost' ); ?></a>
	<?php foreach ( $sp_cats as $sp_cat ) : ?>
		<a href="<?php echo esc_url( get_category_link( $sp_cat ) ); ?>" class="sp-tab"<?php echo (int) $sp_cat->term_id === $sp_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $sp_cat->name ); ?></a>
	<?php endforeach; ?>
</nav>
