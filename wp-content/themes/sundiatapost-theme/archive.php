<?php
/**
 * Generic archive (tags, authors, dates, editions post type) — same layout as the Editions Archive.
 *
 * @package sundiatapost
 */

get_header();

$sp_title = wp_strip_all_tags( get_the_archive_title() );
if ( is_post_type_archive() ) {
	$sp_kicker = __( 'Publication Archive', 'sundiatapost' );
} elseif ( is_tag() ) {
	$sp_kicker = __( 'Topic', 'sundiatapost' );
	$sp_title  = single_tag_title( '', false );
} elseif ( is_author() ) {
	$sp_kicker = __( 'Author', 'sundiatapost' );
	$sp_title  = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
} elseif ( is_date() ) {
	$sp_kicker = __( 'Dispatches by Date', 'sundiatapost' );
	$sp_title  = is_year() ? get_the_date( 'Y' ) : ( is_month() ? get_the_date( 'F Y' ) : get_the_date() );
} else {
	$sp_kicker = __( 'Editions & Dispatches Archive', 'sundiatapost' );
}
$sp_desc = get_the_archive_description();
?>

<main id="sp-main" class="sp-main">
	<section class="sp-page-header">
		<div class="sp-container sp-stack-lg">
			<div class="sp-page-header__row">
				<div class="sp-stack-xs">
					<span class="sp-kicker"><?php echo esc_html( $sp_kicker ); ?></span>
					<h1 class="t-display t-balance"><?php echo esc_html( $sp_title ); ?></h1>
					<?php if ( $sp_desc ) : ?><div class="t-body-lg c-muted t-pretty sp-prose-width"><?php echo wp_kses_post( $sp_desc ); ?></div><?php endif; ?>
				</div>
				<span class="sp-badge sp-badge--numeric" role="status">
					<?php /* translators: %d: number of posts */ echo esc_html( sprintf( _n( '%d Published', '%d Published', (int) $wp_query->found_posts, 'sundiatapost' ), (int) $wp_query->found_posts ) ); ?>
				</span>
			</div>
			<?php get_template_part( 'template-parts/topic-tabs', null, array( 'current' => 0 ) ); ?>
		</div>
	</section>

	<div class="sp-container" style="padding-bottom:var(--sp-section-lg)">
		<?php get_template_part( 'template-parts/dispatch-grid' ); ?>
		<?php get_template_part( 'template-parts/pagination' ); ?>
	</div>
</main>

<?php get_footer(); ?>
