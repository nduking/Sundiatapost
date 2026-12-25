<?php
/**
 * Homepage section: FAQ and contact. Text: Customize → Homepage → FAQ & contact.
 * The email address is the membership desk email (Customize → Sovereignty Call).
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="faq" class="sp-container sp-section<?php echo esc_attr( sp_home_edge_class( 'faq' ) ); ?>" aria-label="<?php esc_attr_e( 'Questions and contact', 'sundiatapost' ); ?>" data-sp-home="faq">
	<div class="sp-grid sp-grid--2">
		<article class="sp-card sp-card--info sp-faq">
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php sp_home_text( 'faq', 'faq_kicker' ); ?></span>
				<h3 class="t-headline-md"><?php sp_home_text( 'faq', 'faq_heading' ); ?></h3>
			</header>
			<div class="t-body-md c-muted">
				<?php sp_home_html( 'faq', 'faq_body' ); ?>
			</div>
		</article>
		<article class="sp-card sp-card--info">
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php sp_home_text( 'faq', 'contact_kicker' ); ?></span>
				<h3 class="t-headline-md"><?php sp_home_text( 'faq', 'contact_heading' ); ?></h3>
			</header>
			<p class="t-body-md c-muted t-pretty"><?php sp_home_text( 'faq', 'contact_text' ); ?> <a href="mailto:<?php echo esc_attr( antispambot( sp_membership_email() ) ); ?>"><?php echo esc_html( antispambot( sp_membership_email() ) ); ?></a>.</p>
			<p class="t-label-lg c-ink" style="margin-top:var(--sp-sm)"><?php sp_home_text( 'faq', 'search_label' ); ?></p>
			<?php get_search_form(); ?>
		</article>
	</div>
</section>
