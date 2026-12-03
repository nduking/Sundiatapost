<?php
/**
 * Two-column grid of post cards, grouped by month ("Edition 01 • January 2027 · Released 25 Jan 2027").
 *
 * Args:
 *   query  WP_Query to render (default: the main query)
 *
 * @package sundiatapost
 */

global $wp_query;
$sp_query = isset( $args['query'] ) && $args['query'] instanceof WP_Query ? $args['query'] : $wp_query;

if ( ! $sp_query->have_posts() ) : ?>
	<div class="sp-card sp-empty">
		<h2 class="t-title-lg"><?php esc_html_e( 'Nothing published here yet', 'sundiatapost' ); ?></h2>
		<p class="t-body-md c-muted"><?php esc_html_e( 'The maiden edition is released on 25 January 2027.', 'sundiatapost' ); ?></p>
	</div>
	<?php
	return;
endif;

$sp_month = '';
$sp_open  = false;
while ( $sp_query->have_posts() ) :
	$sp_query->the_post();
	$sp_this_month = get_the_date( 'Y-m' );

	if ( $sp_this_month !== $sp_month ) :
		if ( $sp_open ) {
			echo '</div></section>';
		}
		$sp_month   = $sp_this_month;
		$sp_open    = true;
		$sp_edition = sp_edition_label();
		$sp_heading = $sp_edition ? $sp_edition . ' • ' . get_the_date( 'F Y' ) : get_the_date( 'F Y' );
		?>
		<section class="sp-section sp-section--padded" aria-label="<?php echo esc_attr( $sp_heading ); ?>">
			<div class="sp-section-head sp-section-head--center">
				<h2 class="t-headline-lg"><?php echo esc_html( $sp_heading ); ?></h2>
				<span class="t-mono-sm c-outline"><?php /* translators: %s: date */ echo esc_html( sprintf( __( 'Released %s', 'sundiatapost' ), get_the_date( 'j M Y' ) ) ); ?></span>
			</div>
			<div class="sp-grid sp-grid--2">
		<?php
	endif;

	get_template_part( 'template-parts/card-post', null, array( 'title_size' => 'headline-md', 'show_date' => true ) );
endwhile;

if ( $sp_open ) {
	echo '</div></section>';
}
wp_reset_postdata();
