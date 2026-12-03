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
				<span class="sp-kicker">Sovereignty Call</span>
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
			</article>
		</div>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
