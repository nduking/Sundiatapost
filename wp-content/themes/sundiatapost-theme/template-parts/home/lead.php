<?php
/**
 * Homepage section: lead essay and featured essays, from the site's posts.
 * Labels: Customize → Homepage → Lead & featured essays.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;

// Lead essay: the most recent sticky post, otherwise the most recent post.
$sp_sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ) );
$sp_lead   = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 1,
	'post__in'            => $sp_sticky ? $sp_sticky : null,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
if ( $sp_sticky && ! $sp_lead->have_posts() ) {
	$sp_lead = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 1, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
}
$sp_lead_id = $sp_lead->have_posts() ? (int) $sp_lead->posts[0]->ID : 0;

$sp_featured = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__not_in'        => $sp_lead_id ? array( $sp_lead_id ) : array(),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

$sp_edges = sp_home_edges( 'lead' );
?>
<div class="sp-home-group" data-sp-home="lead">
<?php if ( $sp_lead->have_posts() ) : ?>
	<!-- Lead essay -->
	<section class="sp-container sp-section<?php echo $sp_edges['first'] ? ' sp-section--first' : ''; ?><?php echo ( $sp_edges['last'] && ! $sp_featured->have_posts() ) ? ' sp-section--last' : ''; ?>" aria-labelledby="sp-lead-heading">
		<?php $sp_lead->the_post(); $sp_edition = sp_edition_label(); ?>
		<div class="sp-section-head sp-section-head--center">
			<div class="sp-stack-xs">
				<span class="sp-kicker"><?php sp_home_text( 'lead', 'lead_kicker' ); ?></span>
				<h2 id="sp-lead-heading" class="t-headline-lg"><?php sp_home_text( 'lead', 'lead_heading' ); ?></h2>
			</div>
			<?php if ( $sp_edition ) : ?><span class="sp-badge" role="status"><?php echo esc_html( $sp_edition ); ?></span><?php endif; ?>
		</div>
		<?php get_template_part( 'template-parts/card-lead' ); ?>
		<?php wp_reset_postdata(); ?>
	</section>

	<?php if ( $sp_featured->have_posts() ) : ?>
		<!-- Featured essays & briefings -->
		<section class="sp-container sp-section<?php echo $sp_edges['last'] ? ' sp-section--last' : ''; ?>" aria-labelledby="sp-posts-heading">
			<div class="sp-section-head">
				<div class="sp-stack-xs">
					<span class="sp-kicker"><?php sp_home_text( 'lead', 'featured_kicker' ); ?></span>
					<h2 id="sp-posts-heading" class="t-headline-lg"><?php sp_home_text( 'lead', 'featured_heading' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( sp_editions_url() ); ?>" class="sp-link-arrow">
					<span><?php sp_home_text( 'lead', 'archive_link' ); ?></span><?php echo sp_icon( 'arrow_forward' ); ?>
				</a>
			</div>
			<div class="sp-grid sp-grid--3">
				<?php while ( $sp_featured->have_posts() ) : $sp_featured->the_post(); ?>
					<?php get_template_part( 'template-parts/card-post' ); ?>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
	<?php endif; ?>
<?php else : ?>
	<section class="sp-container sp-section<?php echo esc_attr( sp_home_edge_class( 'lead' ) ); ?>">
		<div class="sp-card sp-empty">
			<span class="sp-kicker"><?php sp_home_text( 'lead', 'empty_kicker' ); ?></span>
			<h2 class="t-headline-md"><?php sp_home_text( 'lead', 'empty_heading' ); ?></h2>
			<p class="t-body-md c-muted"><?php sp_home_text( 'lead', 'empty_text' ); ?></p>
			<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php sp_home_text( 'lead', 'empty_button' ); ?></a>
		</div>
	</section>
<?php endif; ?>
</div>
