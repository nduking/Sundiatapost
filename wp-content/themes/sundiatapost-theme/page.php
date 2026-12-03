<?php
/**
 * Page Template — renders full page content and shortcodes.
 */
get_header(); ?>

<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sc-card' ); ?>>
			<header class="entry-header" style="margin-bottom:1.25rem;">
				<h1 class="entry-title" style="margin-top:0;color:var(--sp-blue);"><?php the_title(); ?></h1>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
