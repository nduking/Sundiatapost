<?php
/**
 * Not found.
 *
 * @package sundiatapost
 */

get_header();
?>

<main id="sp-main" class="sp-main">
	<div class="sp-container sp-section sp-section--first sp-section--last">
		<div class="sp-card sp-empty">
			<span class="sp-kicker"><?php esc_html_e( 'Page not found', 'sundiatapost' ); ?></span>
			<h1 class="t-headline-lg"><?php esc_html_e( 'We couldn’t find that page', 'sundiatapost' ); ?></h1>
			<p class="t-body-md c-muted"><?php esc_html_e( 'It may have moved. Search the archive or return to the homepage.', 'sundiatapost' ); ?></p>
			<div style="width:100%;max-width:420px"><?php get_search_form(); ?></div>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-link-arrow"><span><?php esc_html_e( 'Back to Homepage', 'sundiatapost' ); ?></span><?php echo sp_icon( 'arrow_forward' ); ?></a>
		</div>
	</div>
</main>

<?php get_footer(); ?>
