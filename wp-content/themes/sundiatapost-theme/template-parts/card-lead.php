<?php
/**
 * Lead essay card: large image left, summary right (homepage lead, category lead).
 * Use inside The Loop.
 *
 * Args:
 *   cta  button label (default "Read Lead Essay")
 *
 * @package sundiatapost
 */

$sp_cta = isset( $args['cta'] ) ? $args['cta'] : __( 'Read Lead Essay', 'sundiatapost' );
$sp_cat = sp_primary_category();
?>
<article class="sp-card sp-card--lead">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="sp-card__media"><?php the_post_thumbnail( 'sp-lead' ); ?></div>
	<?php else : ?>
		<div class="sp-card__media sp-media--empty" aria-hidden="true"><span><?php echo esc_html( $sp_cat ? $sp_cat->name : 'Sovereignty Call' ); ?></span></div>
	<?php endif; ?>

	<div class="sp-card__content">
		<div class="sp-stack-sm">
			<header class="sp-stack-xs">
				<?php if ( $sp_cat ) : ?><span class="sp-kicker"><?php echo esc_html( $sp_cat->name ); ?></span><?php endif; ?>
				<h3 class="t-headline-md t-balance"><a href="<?php the_permalink(); ?>" class="c-primary"><?php the_title(); ?></a></h3>
			</header>
			<p class="t-body-md c-muted t-pretty"><?php echo esc_html( sp_summary( null, 40 ) ); ?></p>
			<div class="sp-card__byline">
				<span class="t-label-lg c-ink"><?php the_author(); ?></span>
				<span class="c-outline" aria-hidden="true">•</span>
				<span class="t-mono-sm c-outline"><?php echo esc_html( sp_meta_line( null, false, true ) ); ?></span>
			</div>
		</div>

		<footer class="sp-card__footer">
			<a href="<?php the_permalink(); ?>" class="sp-btn sp-btn--navy">
				<span><?php echo esc_html( $sp_cta ); ?></span>
				<?php echo sp_icon( 'arrow_forward' ); ?>
			</a>
		</footer>
	</div>
</article>
