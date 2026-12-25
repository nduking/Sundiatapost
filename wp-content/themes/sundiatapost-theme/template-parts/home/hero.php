<?php
/**
 * Homepage section: hero banner. Text: Customize → Homepage → Hero banner.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sp-hero sp-on-dark" aria-labelledby="sp-hero-title" data-sp-home="hero">
	<div class="sp-hero__inner">
		<span class="sp-hero__eyebrow"><?php sp_home_text( 'hero', 'eyebrow' ); ?></span>
		<h1 id="sp-hero-title" class="t-display t-balance"><?php sp_home_text( 'hero', 'title' ); ?></h1>
		<p class="sp-hero__tagline t-balance"><?php sp_home_text( 'hero', 'tagline' ); ?></p>
		<p class="sp-hero__copy t-body-md t-pretty"><?php sp_home_text( 'hero', 'copy' ); ?></p>
		<div class="sp-hero__actions">
			<?php if ( ! sp_user_is_subscriber() ) : // Readers with an active subscription don't need the prompt. ?>
				<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php sp_home_text( 'hero', 'button_primary' ); ?></a>
			<?php endif; ?>
			<?php if ( in_array( 'founding', sp_home_visible_sections(), true ) ) : // The button jumps to that section. ?>
				<a href="#founding-100" class="sp-btn sp-btn--outline-dark"><?php sp_home_text( 'hero', 'button_secondary' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
