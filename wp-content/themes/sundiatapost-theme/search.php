<?php
/**
 * Search Results Template
 */
get_header(); ?>

<main class="site-main">
	<header class="archive-header" style="margin-bottom:2rem;">
		<span class="sc-kicker">Archive Search</span>
		<h1>Search Results for: &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</h1>
		<?php get_search_form(); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="sc-grid-3">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'sc-card' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
					<a href="<?php the_permalink(); ?>" class="btn-primary">View</a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<div class="sc-card">
			<p>No matching editions or pages were found.</p>
		</div>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
