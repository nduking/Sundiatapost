<?php
/**
 * Text-only briefing card (category page "More in …"). Use inside The Loop.
 *
 * @package sundiatapost
 */

$sp_cat = sp_primary_category();
?>
<a href="<?php the_permalink(); ?>" class="sp-card sp-card--post sp-card--brief">
	<div class="sp-card__body">
		<div class="sp-stack-sm">
			<header class="sp-stack-xs">
				<?php if ( $sp_cat ) : ?><span class="sp-kicker"><?php echo esc_html( $sp_cat->name ); ?></span><?php endif; ?>
				<h3 class="sp-card__title t-title-lg t-balance"><?php the_title(); ?></h3>
			</header>
			<p class="t-body-md c-muted t-pretty"><?php echo esc_html( sp_summary( null, 24 ) ); ?></p>
		</div>
		<div class="sp-card__meta">
			<span class="t-mono-sm c-outline"><?php echo esc_html( sp_meta_line( null, true, false ) ); ?></span>
			<?php echo sp_icon( 'arrow_forward' ); ?>
		</div>
	</div>
</a>
