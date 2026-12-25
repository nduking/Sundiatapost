<?php
/**
 * Homepage section: introduction. Text: Customize → Homepage → Introduction.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sp-container sp-section<?php echo esc_attr( sp_home_edge_class( 'intro' ) ); ?>" aria-labelledby="sp-intro-heading" data-sp-home="intro">
	<div class="sp-stack-xs">
		<span class="sp-kicker"><?php sp_home_text( 'intro', 'kicker' ); ?></span>
		<h2 id="sp-intro-heading" class="t-headline-lg t-balance"><?php sp_home_text( 'intro', 'heading' ); ?></h2>
	</div>
	<div class="sp-prose sp-prose-width" style="margin-top:var(--sp-lg)">
		<?php sp_home_html( 'intro', 'body' ); ?>
	</div>
</section>
