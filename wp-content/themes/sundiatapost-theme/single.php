<?php
/**
 * Article — Sovereignty Call.
 *
 * @package sundiatapost
 */

get_header();

while ( have_posts() ) :
	the_post();

	$sp_cat     = sp_primary_category();
	$sp_edition = sp_edition_label();
	$sp_badge   = trim( $sp_edition . ( is_sticky() ? ( $sp_edition ? ' • ' : '' ) . __( 'Lead Essay', 'sundiatapost' ) : '' ) );

	// Render the body first (the paywall decides here what this reader sees), then build the
	// "In this essay" list from the headings that are actually shown.
	$sp_html      = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
	$sp_article   = sp_prepare_article( $sp_html );
	$sp_truncated = sp_content_is_truncated( $sp_html );

	$sp_related = new WP_Query( array(
		'post_type'           => get_post_type(),
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'category__in'        => $sp_cat ? array( $sp_cat->term_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( ! $sp_related->have_posts() && $sp_cat ) {
		$sp_related = new WP_Query( array( 'post_type' => get_post_type(), 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	}
	$sp_author_bio = get_the_author_meta( 'description' );
	?>

	<main id="sp-main" class="sp-main">
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

			<header class="sp-article-header">
				<div class="sp-container sp-stack-md">
					<div class="sp-article-header__top">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sp-back-link sp-back-link--primary">
							<?php echo sp_icon( 'arrow_back' ); ?><span><?php esc_html_e( 'Back to Homepage', 'sundiatapost' ); ?></span>
						</a>
						<?php if ( $sp_badge ) : ?><span class="sp-badge"><?php echo esc_html( $sp_badge ); ?></span><?php endif; ?>
					</div>

					<div class="sp-stack-sm" style="padding-top:var(--sp-sm)">
						<?php if ( $sp_cat ) : ?>
							<a href="<?php echo esc_url( get_category_link( $sp_cat ) ); ?>" class="sp-kicker"><?php echo esc_html( $sp_cat->name ); ?></a>
						<?php endif; ?>
						<h1 class="t-display t-balance"><?php the_title(); ?></h1>
						<?php if ( has_excerpt() ) : ?>
							<p class="t-body-lg c-muted t-pretty sp-prose-width"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
					</div>

					<div class="sp-byline-bar">
						<div class="sp-stack-xs">
							<span class="t-label-lg c-ink"><?php the_author(); ?></span>
							<span class="t-mono-sm c-outline"><?php echo esc_html( sp_meta_line( null, false, true ) ); ?></span>
						</div>
						<?php get_template_part( 'template-parts/share-bar' ); ?>
					</div>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="sp-container">
					<figure class="sp-figure">
						<div class="sp-figure__media">
							<?php
							// Original image + responsive srcset: scales to the page width at its own shape (no cropping).
							the_post_thumbnail( 'full', array(
								'fetchpriority' => 'high',
								'loading'       => 'eager',
								'sizes'         => '(max-width: 767px) calc(100vw - 32px), (max-width: 1280px) calc(100vw - 48px), 1232px',
							) );
							?>
						</div>
						<?php $sp_caption = wp_get_attachment_caption( get_post_thumbnail_id() ); ?>
						<?php if ( $sp_caption ) : ?><figcaption class="t-mono-sm"><?php echo esc_html( $sp_caption ); ?></figcaption><?php endif; ?>
					</figure>
				</div>
			<?php endif; ?>

			<div class="sp-container sp-article-layout">
				<div class="sp-article-layout__main">
					<div class="sp-prose"><?php echo $sp_article['html']; // Already filtered through the_content. ?></div>

					<?php
					wp_link_pages( array(
						'before'      => '<nav class="sp-page-links t-label-lg" aria-label="' . esc_attr__( 'Essay pages', 'sundiatapost' ) . '"><span>' . esc_html__( 'Pages:', 'sundiatapost' ) . '</span>',
						'after'       => '</nav>',
						'link_before' => '<span class="sp-page-links__item">',
						'link_after'  => '</span>',
					) );
					?>

					<?php if ( ! $sp_truncated ) : ?>
						<?php if ( has_tag() ) : ?>
							<div class="sp-tags t-label-lg">
								<span class="c-muted"><?php esc_html_e( 'Topics', 'sundiatapost' ); ?></span>
								<?php the_tags( '', '' ); ?>
							</div>
						<?php endif; ?>

						<div class="sp-share-end">
							<?php get_template_part( 'template-parts/share-bar', null, array( 'label' => __( 'Share this essay', 'sundiatapost' ) ) ); ?>
						</div>

						<?php
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					<?php endif; ?>

					<?php if ( $sp_truncated ) : ?>
						<section class="sp-continue sp-on-dark" aria-label="<?php esc_attr_e( 'Continue reading', 'sundiatapost' ); ?>">
							<span class="sp-kicker"><?php esc_html_e( 'Subscriber Edition • Continue Reading', 'sundiatapost' ); ?></span>
							<h3 class="t-headline-md t-balance"><?php esc_html_e( 'Read the complete essay', 'sundiatapost' ); ?></h3>
							<p class="t-body-md t-pretty"><?php esc_html_e( 'Sovereignty Call is a subscriber-only monthly journal. Subscribe to unlock this essay, every edition, and the full archive.', 'sundiatapost' ); ?></p>
							<div class="sp-continue__actions">
								<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
								<a href="<?php echo esc_url( sp_founding_url() ); ?>" class="sp-btn sp-btn--outline-dark"><?php esc_html_e( 'Join the Founding 100', 'sundiatapost' ); ?></a>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="sp-article-layout__aside" aria-label="<?php esc_attr_e( 'Essay context', 'sundiatapost' ); ?>">
					<?php if ( $sp_article['toc'] || $sp_related->have_posts() ) : ?>
						<div class="sp-card sp-aside-card">
							<span class="sp-kicker"><?php esc_html_e( 'In This Essay', 'sundiatapost' ); ?></span>
							<nav class="sp-toc t-body-md" aria-label="<?php esc_attr_e( 'Essay sections', 'sundiatapost' ); ?>">
								<?php foreach ( $sp_article['toc'] as $sp_item ) : ?>
									<a href="#<?php echo esc_attr( $sp_item['id'] ); ?>"><?php echo esc_html( $sp_item['text'] ); ?></a>
								<?php endforeach; ?>
								<?php if ( $sp_related->have_posts() ) : ?>
									<a href="#related-essays" class="is-secondary"><?php esc_html_e( 'Related essays', 'sundiatapost' ); ?></a>
								<?php endif; ?>
							</nav>
						</div>
					<?php endif; ?>

					<div class="sp-card sp-aside-card">
						<span class="sp-kicker"><?php esc_html_e( 'About the Author', 'sundiatapost' ); ?></span>
						<h3 class="t-title-lg"><?php the_author(); ?></h3>
						<?php if ( $sp_author_bio ) : ?>
							<p class="t-body-md c-muted t-pretty"><?php echo esc_html( $sp_author_bio ); ?></p>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</article>

		<?php if ( $sp_related->have_posts() ) : ?>
			<section id="related-essays" class="sp-container sp-related" aria-labelledby="sp-related-heading">
				<div class="sp-section-head">
					<div class="sp-stack-xs">
						<span class="sp-kicker"><?php echo esc_html( $sp_edition ? sprintf( /* translators: %s: edition */ __( 'More from %s', 'sundiatapost' ), $sp_edition ) : ( $sp_cat ? sprintf( __( 'More in %s', 'sundiatapost' ), $sp_cat->name ) : __( 'More from Sovereignty Call', 'sundiatapost' ) ) ); ?></span>
						<h2 id="sp-related-heading" class="t-headline-lg"><?php esc_html_e( 'Continue Reading', 'sundiatapost' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( sp_editions_url() ); ?>" class="sp-link-arrow">
						<span><?php esc_html_e( 'All Dispatches', 'sundiatapost' ); ?></span><?php echo sp_icon( 'arrow_forward' ); ?>
					</a>
				</div>
				<div class="sp-grid sp-grid--3">
					<?php while ( $sp_related->have_posts() ) : $sp_related->the_post(); ?>
						<?php get_template_part( 'template-parts/card-post' ); ?>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</section>
		<?php endif; ?>
	</main>

	<?php
endwhile;

get_footer();
