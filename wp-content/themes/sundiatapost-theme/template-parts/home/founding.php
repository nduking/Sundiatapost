<?php
/**
 * Homepage section: founding subscribers. Text: Customize → Homepage → Founding subscribers.
 * The seats badge, member roll and certificate check come from the PressPaywall plugin.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="founding-100" class="sp-container sp-section sp-founding<?php echo esc_attr( sp_home_edge_class( 'founding' ) ); ?>" aria-labelledby="sp-founding-heading" data-sp-home="founding">
	<div class="sp-section-head">
		<div class="sp-stack-xs">
			<span class="sp-kicker"><?php sp_home_text( 'founding', 'kicker' ); ?></span>
			<h2 id="sp-founding-heading" class="t-headline-lg"><?php sp_home_text( 'founding', 'heading' ); ?></h2>
		</div>
		<?php $sp_seats = sp_founding_seats_left(); ?>
		<?php if ( null !== $sp_seats ) : ?>
			<span class="sp-badge sp-badge--numeric" role="status">
				<?php /* translators: %d: seats left */ echo esc_html( sprintf( _n( '%d seat left', '%d seats left', $sp_seats, 'sundiatapost' ), $sp_seats ) ); ?>
			</span>
		<?php endif; ?>
	</div>
	<div class="sp-prose sp-prose-width">
		<?php sp_home_html( 'founding', 'body' ); ?>
	</div>
	<?php if ( ! sp_user_is_subscriber() ) : ?>
		<p style="margin-top:var(--sp-lg)"><a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php sp_home_text( 'founding', 'button' ); ?></a></p>
	<?php endif; ?>
	<div class="sp-founding__plugin"><?php echo sp_paywall_shortcode( 'sovereignty_founding_members' ); // Plugin output. ?></div>
	<div class="sp-founding__plugin"><?php echo sp_paywall_shortcode( 'sovereignty_verify_certificate' ); // Plugin output. ?></div>
</section>
