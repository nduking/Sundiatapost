<?php
/**
 * Homepage section: why Sovereignty Call, and the publishing calendar.
 * Text: Customize → Homepage → Why Sovereignty Call & calendar.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sp-container sp-section<?php echo esc_attr( sp_home_edge_class( 'overview' ) ); ?>" aria-label="<?php esc_attr_e( 'Publication Overview', 'sundiatapost' ); ?>" data-sp-home="overview">
	<div class="sp-grid sp-grid--2">
		<article class="sp-card sp-card--info">
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php sp_home_text( 'overview', 'why_kicker' ); ?></span>
				<h3 class="t-headline-md t-balance"><?php sp_home_text( 'overview', 'why_heading' ); ?></h3>
			</header>
			<div class="sp-prose">
				<?php sp_home_html( 'overview', 'why_body' ); ?>
			</div>
		</article>
		<article class="sp-card sp-card--info">
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php sp_home_text( 'overview', 'cal_kicker' ); ?></span>
				<h3 class="t-headline-md t-balance"><?php sp_home_text( 'overview', 'cal_heading' ); ?></h3>
			</header>
			<div class="sp-prose">
				<?php sp_home_html( 'overview', 'cal_body' ); ?>
			</div>
		</article>
	</div>
</section>
