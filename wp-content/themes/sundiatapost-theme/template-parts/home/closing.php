<?php
/**
 * Homepage section: closing statement. Text: Customize → Homepage → Closing statement.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sp-container sp-section<?php echo esc_attr( sp_home_edge_class( 'closing' ) ); ?>" aria-labelledby="sp-closing-heading" data-sp-home="closing">
	<div class="sp-card sp-card--info">
		<header class="sp-stack-xs">
			<span class="sp-kicker"><?php sp_home_text( 'closing', 'kicker' ); ?></span>
			<h2 id="sp-closing-heading" class="t-headline-lg t-balance"><?php sp_home_text( 'closing', 'heading' ); ?></h2>
		</header>
		<div class="sp-prose sp-prose-width">
			<?php sp_home_html( 'closing', 'body' ); ?>
		</div>
		<?php if ( ! sp_user_is_subscriber() ) : ?>
			<p style="margin-top:var(--sp-lg)"><a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php sp_home_text( 'closing', 'button' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
