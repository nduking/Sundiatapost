<?php
/**
 * Template Name: Editions Archive
 *
 * All dispatches, newest first. Used automatically for a page with the slug "editions",
 * or choose it under Page Attributes → Template for any page.
 *
 * @package sundiatapost
 */

get_header();

$sp_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$sp_posts = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 12,
	'paged'               => $sp_paged,
	'ignore_sticky_posts' => true,
) );

// Forthcoming editions: posts scheduled for future publication.
$sp_upcoming = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'         => 'future',
	'posts_per_page'      => 3,
	'orderby'             => 'date',
	'order'               => 'ASC',
	'ignore_sticky_posts' => true, // Otherwise WordPress prepends the (published) sticky lead essay.
	'no_found_rows'       => true,
) );

$sp_intro = has_excerpt() ? get_the_excerpt() : __( 'Researched essays, lead commentary, and policy briefings across statehood, economic sovereignty, and geopolitics.', 'sundiatapost' );
?>

<main id="sp-main" class="sp-main">

	<section class="sp-page-header">
		<div class="sp-container sp-stack-lg">
			<div class="sp-page-header__row">
				<div class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Editions & Dispatches Archive', 'sundiatapost' ); ?></span>
					<h1 class="t-display t-balance"><?php the_title(); ?></h1>
					<p class="t-body-lg c-muted t-pretty sp-prose-width"><?php echo esc_html( $sp_intro ); ?></p>
				</div>
				<span class="sp-badge sp-badge--numeric" role="status">
					<?php /* translators: %d: number of posts */ echo esc_html( sprintf( _n( '%d Published', '%d Published', (int) $sp_posts->found_posts, 'sundiatapost' ), (int) $sp_posts->found_posts ) ); ?>
				</span>
			</div>
			<?php get_template_part( 'template-parts/topic-tabs', null, array( 'current' => 0 ) ); ?>
		</div>
	</section>

	<div class="sp-container">
		<?php get_template_part( 'template-parts/dispatch-grid', null, array( 'query' => $sp_posts ) ); ?>
		<?php get_template_part( 'template-parts/pagination', null, array( 'query' => $sp_posts ) ); ?>
	</div>

	<?php if ( $sp_upcoming->have_posts() ) : ?>
		<section class="sp-container sp-section sp-section--last" aria-labelledby="sp-schedule-heading">
			<div class="sp-section-head">
				<div class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Publishing Calendar', 'sundiatapost' ); ?></span>
					<h2 id="sp-schedule-heading" class="t-headline-lg"><?php esc_html_e( 'Forthcoming Editions', 'sundiatapost' ); ?></h2>
				</div>
			</div>
			<div class="sp-schedule">
				<?php while ( $sp_upcoming->have_posts() ) : $sp_upcoming->the_post(); $sp_up_edition = sp_edition_label(); ?>
					<div class="sp-schedule__row">
						<div class="sp-stack-xs">
							<span class="t-mono-sm sp-schedule__date t-upper"><?php echo esc_html( trim( ( $sp_up_edition ? $sp_up_edition . ' • ' : '' ) . get_the_date( 'j F Y' ) ) ); ?></span>
							<h3 class="t-title-lg"><?php the_title(); ?></h3>
						</div>
						<span class="t-label-lg sp-schedule__status"><?php esc_html_e( 'Scheduled', 'sundiatapost' ); ?></span>
					</div>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
	<?php else : ?>
		<div style="padding-bottom:var(--sp-section-lg)"></div>
	<?php endif; ?>

</main>

<?php get_footer(); ?>
