<?php
/**
 * Homepage section: what subscribers receive. Text: Customize → Homepage → What subscribers receive.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sp-container sp-section<?php echo esc_attr( sp_home_edge_class( 'benefits' ) ); ?>" aria-labelledby="sp-benefits-heading" data-sp-home="benefits">
	<div class="sp-section-head">
		<div class="sp-stack-xs">
			<span class="sp-kicker"><?php sp_home_text( 'benefits', 'kicker' ); ?></span>
			<h2 id="sp-benefits-heading" class="t-headline-lg"><?php sp_home_text( 'benefits', 'heading' ); ?></h2>
		</div>
	</div>
	<div class="sp-grid sp-grid--3">
		<?php foreach ( array( 1, 2, 3 ) as $sp_card ) : ?>
			<article class="sp-card sp-card--info">
				<h3 class="t-title-lg"><?php sp_home_text( 'benefits', 'card' . $sp_card . '_title' ); ?></h3>
				<p class="t-body-md c-muted t-pretty"><?php sp_home_text( 'benefits', 'card' . $sp_card . '_text' ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>
