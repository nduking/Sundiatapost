<?php
/**
 * Interactive post card with image (homepage, archive, related essays).
 * Use inside The Loop.
 *
 * Args:
 *   title_size  'title-lg' (default) or 'headline-md' (archive)
 *   show_date   include the date in the meta line (default false)
 *   heading     heading level, default 'h3'
 *
 * @package sundiatapost
 */

$sp_title_size = isset( $args['title_size'] ) ? $args['title_size'] : 'title-lg';
$sp_show_date  = ! empty( $args['show_date'] );
$sp_heading    = isset( $args['heading'] ) ? tag_escape( $args['heading'] ) : 'h3';
$sp_cat        = sp_primary_category();
$sp_is_lead    = is_sticky();
?>
<a href="<?php the_permalink(); ?>" class="sp-card sp-card--post">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="sp-media"><?php the_post_thumbnail( 'sp-card', array( 'loading' => 'lazy' ) ); ?></div>
	<?php else : ?>
		<div class="sp-media sp-media--empty" aria-hidden="true"><span><?php echo esc_html( $sp_cat ? $sp_cat->name : 'Sovereignty Call' ); ?></span></div>
	<?php endif; ?>

	<div class="sp-card__body">
		<div class="sp-stack-sm">
			<header class="sp-stack-xs">
				<?php if ( $sp_cat || $sp_is_lead ) : ?>
					<div class="sp-card__kicker-row">
						<?php if ( $sp_cat ) : ?><span class="sp-kicker"><?php echo esc_html( $sp_cat->name ); ?></span><?php endif; ?>
						<?php if ( $sp_is_lead ) : ?><span class="sp-chip"><?php esc_html_e( 'Lead Essay', 'sundiatapost' ); ?></span><?php endif; ?>
					</div>
				<?php endif; ?>
				<<?php echo $sp_heading; ?> class="sp-card__title t-<?php echo esc_attr( $sp_title_size ); ?> t-balance"><?php the_title(); ?></<?php echo $sp_heading; ?>>
			</header>
			<p class="t-body-md c-muted t-pretty"><?php echo esc_html( sp_summary( null, 24 ) ); ?></p>
		</div>
		<div class="sp-card__meta">
			<span class="t-mono-sm c-outline"><?php echo esc_html( sp_meta_line( null, true, $sp_show_date ) ); ?></span>
			<?php echo sp_icon( 'arrow_forward' ); ?>
		</div>
	</div>
</a>
