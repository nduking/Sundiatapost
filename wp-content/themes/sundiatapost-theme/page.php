<?php
/**
 * Standard page (account/profile, logout, privacy and other content pages).
 *
 * @package sundiatapost
 */

get_header();
?>

<main id="sp-main" class="sp-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		// Editorial pages get the article typography; pages built from paywall/account shortcodes keep the plugin's own form styles.
		$sp_is_app_page = (bool) preg_match( '/\[(presspaywall|aeropaywall)[_\]\s]/i', get_post_field( 'post_content', get_the_ID() ) );
		?>
		<section class="sp-page-header">
			<div class="sp-container sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Sovereignty Call', 'sundiatapost' ); ?></span>
				<h1 class="t-headline-lg t-balance c-primary"><?php the_title(); ?></h1>
			</div>
		</section>
		<div class="sp-container sp-section sp-section--first sp-section--last">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'sp-card sp-page-content' . ( $sp_is_app_page ? ' t-body-lg' : '' ) ); ?>>
				<?php if ( $sp_is_app_page ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<div class="sp-prose sp-page-prose"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				wp_link_pages( array(
					'before'      => '<nav class="sp-page-links t-label-lg" aria-label="' . esc_attr__( 'Page sections', 'sundiatapost' ) . '"><span>' . esc_html__( 'Pages:', 'sundiatapost' ) . '</span>',
					'after'       => '</nav>',
					'link_before' => '<span class="sp-page-links__item">',
					'link_after'  => '</span>',
				) );
				?>
			</article>
			<?php
			if ( ! $sp_is_app_page && ( comments_open() || get_comments_number() ) ) {
				comments_template();
			}
			?>
		</div>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
