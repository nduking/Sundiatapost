<?php
/**
 * Search results.
 *
 * @package sundiatapost
 */

get_header();
?>

<main id="sp-main" class="sp-main">
	<section class="sp-page-header">
		<div class="sp-container sp-stack-md">
			<div class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Archive Search', 'sundiatapost' ); ?></span>
				<h1 class="t-headline-lg t-balance">
					<?php /* translators: %s: search terms */ echo esc_html( sprintf( __( 'Results for “%s”', 'sundiatapost' ), get_search_query() ) ); ?>
				</h1>
				<span class="t-mono-sm c-outline">
					<?php /* translators: %d: number of results */ echo esc_html( sprintf( _n( '%d result', '%d results', (int) $wp_query->found_posts, 'sundiatapost' ), (int) $wp_query->found_posts ) ); ?>
				</span>
			</div>
			<div class="sp-prose-width"><?php get_search_form(); ?></div>
		</div>
	</section>

	<div class="sp-container sp-section sp-section--first sp-section--last">
		<?php if ( have_posts() ) : ?>
			<div class="sp-grid sp-grid--3">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php
					if ( in_array( get_post_type(), array( 'post', 'product' ), true ) ) {
						get_template_part( 'template-parts/card-post', null, array( 'show_date' => true ) );
					} else {
						get_template_part( 'template-parts/card-brief' );
					}
					?>
				<?php endwhile; ?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<div class="sp-card sp-empty">
				<h2 class="t-title-lg"><?php esc_html_e( 'No matching essays or pages', 'sundiatapost' ); ?></h2>
				<p class="t-body-md c-muted"><?php esc_html_e( 'Try different words, or browse the full archive.', 'sundiatapost' ); ?></p>
				<a href="<?php echo esc_url( sp_editions_url() ); ?>" class="sp-link-arrow"><span><?php esc_html_e( 'Editions Archive', 'sundiatapost' ); ?></span><?php echo sp_icon( 'arrow_forward' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
