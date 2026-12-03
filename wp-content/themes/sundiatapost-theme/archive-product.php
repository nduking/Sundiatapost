<?php
/**
 * Publication Archive Template (product CPT)
 */
get_header(); ?>

<main class="site-main">
	<header class="archive-header" style="margin-bottom:2rem;">
		<span class="sc-kicker">Publication Archive</span>
		<h1>Sovereignty Call Editions</h1>
		<?php get_search_form(); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="sc-grid-3">
			<?php while ( have_posts() ) : the_post();
				$edition_num  = get_post_meta( get_the_ID(), '_presspaywall_edition_number', true );
				$release_date = get_post_meta( get_the_ID(), '_presspaywall_release_date', true );
			?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'sc-card' ); ?>>
					<?php if ( $edition_num || $release_date ) : ?>
						<div class="sc-kicker"><?php echo esc_html( trim( $edition_num . ' ' . $release_date ) ); ?></div>
					<?php endif; ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
					<a href="<?php the_permalink(); ?>" class="btn-primary">Read Edition</a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<div class="sc-card">
			<p>No editions have been published yet. Maiden edition launches <strong>25 January 2027</strong>.</p>
		</div>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
