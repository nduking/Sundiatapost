<?php
/**
 * Homepage — Sovereignty Call.
 *
 * @package sundiatapost
 */

get_header();

$sp_tagline = get_option( 'sundiatapost_hero_tagline', 'Ideas That Govern — A Monthly Intellectual Publication of Sundiata Post' );
$sp_copy    = get_option( 'sundiatapost_hero_copy', 'Twelve rigorously researched editions annually on statehood, governance, sovereignty, and the forces shaping Nigeria, Africa, and the Global South. Maiden edition: 25 January 2027.' );

// Lead essay: the most recent sticky post, otherwise the most recent post.
$sp_sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ) );
$sp_lead   = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 1,
	'post__in'            => $sp_sticky ? $sp_sticky : null,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
if ( $sp_sticky && ! $sp_lead->have_posts() ) {
	$sp_lead = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 1, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
}
$sp_lead_id = $sp_lead->have_posts() ? (int) $sp_lead->posts[0]->ID : 0;

$sp_featured = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__not_in'        => $sp_lead_id ? array( $sp_lead_id ) : array(),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
?>

<main id="sp-main" class="sp-main">

	<!-- Brand hero -->
	<section class="sp-hero sp-on-dark" aria-labelledby="sp-hero-title">
		<div class="sp-hero__inner">
			<span class="sp-hero__eyebrow"><?php esc_html_e( 'Sundiata Post • Maiden Edition: 25 January 2027', 'sundiatapost' ); ?></span>
			<h1 id="sp-hero-title" class="t-display t-balance">Sovereignty Call</h1>
			<p class="sp-hero__tagline t-balance"><?php echo esc_html( $sp_tagline ); ?></p>
			<p class="sp-hero__copy t-body-md t-pretty"><?php echo esc_html( $sp_copy ); ?></p>
			<div class="sp-hero__actions">
				<?php if ( ! sp_user_is_subscriber() ) : // Readers with an active subscription don't need the prompt. ?>
					<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
				<?php endif; ?>
				<a href="#founding-100" class="sp-btn sp-btn--outline-dark"><?php esc_html_e( 'Join the Founding 100', 'sundiatapost' ); ?></a>
			</div>
		</div>
	</section>

	<?php if ( $sp_lead->have_posts() ) : ?>
		<!-- Lead essay -->
		<section class="sp-container sp-section sp-section--first" aria-labelledby="sp-lead-heading">
			<?php $sp_lead->the_post(); $sp_edition = sp_edition_label(); ?>
			<div class="sp-section-head sp-section-head--center">
				<div class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'The Lead', 'sundiatapost' ); ?></span>
					<h2 id="sp-lead-heading" class="t-headline-lg"><?php esc_html_e( 'Lead Essay', 'sundiatapost' ); ?></h2>
				</div>
				<?php if ( $sp_edition ) : ?><span class="sp-badge" role="status"><?php echo esc_html( $sp_edition ); ?></span><?php endif; ?>
			</div>
			<?php get_template_part( 'template-parts/card-lead' ); ?>
			<?php wp_reset_postdata(); ?>
		</section>

		<?php if ( $sp_featured->have_posts() ) : ?>
			<!-- Featured essays & briefings -->
			<section class="sp-container sp-section" aria-labelledby="sp-posts-heading">
				<div class="sp-section-head">
					<div class="sp-stack-xs">
						<span class="sp-kicker"><?php esc_html_e( 'Homepage Dispatches', 'sundiatapost' ); ?></span>
						<h2 id="sp-posts-heading" class="t-headline-lg"><?php esc_html_e( 'Featured Essays & Briefings', 'sundiatapost' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( sp_editions_url() ); ?>" class="sp-link-arrow">
						<span><?php esc_html_e( 'View Editions Archive', 'sundiatapost' ); ?></span><?php echo sp_icon( 'arrow_forward' ); ?>
					</a>
				</div>
				<div class="sp-grid sp-grid--3">
					<?php while ( $sp_featured->have_posts() ) : $sp_featured->the_post(); ?>
						<?php get_template_part( 'template-parts/card-post' ); ?>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</section>
		<?php endif; ?>
	<?php else : ?>
		<section class="sp-container sp-section sp-section--first">
			<div class="sp-card sp-empty">
				<span class="sp-kicker"><?php esc_html_e( 'Coming Soon', 'sundiatapost' ); ?></span>
				<h2 class="t-headline-md"><?php esc_html_e( 'The Maiden Edition arrives 25 January 2027', 'sundiatapost' ); ?></h2>
				<p class="t-body-md c-muted"><?php esc_html_e( 'Subscribe now to receive the lead essay and every edition the day it is released.', 'sundiatapost' ); ?></p>
				<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
			</div>
		</section>
	<?php endif; ?>

	<!-- Publication overview -->
	<section class="sp-container sp-section" aria-label="<?php esc_attr_e( 'Publication Overview', 'sundiatapost' ); ?>">
		<div class="sp-grid sp-grid--2">
			<article class="sp-card sp-card--info">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'About Sovereignty Call', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md t-balance"><?php esc_html_e( 'A Proprietary Intellectual Publication', 'sundiatapost' ); ?></h3>
				</header>
				<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Sovereignty Call is not a conventional news feed. It is a dedicated, subscriber-only monthly journal examining institutional design, economic sovereignty, geopolitics, and public leadership across Nigeria, Africa, and the Global South.', 'sundiatapost' ); ?></p>
			</article>
			<article class="sp-card sp-card--info">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Publishing Calendar', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md t-balance"><?php esc_html_e( '12 Researched Editions Annually', 'sundiatapost' ); ?></h3>
				</header>
				<p class="t-body-md c-muted t-pretty">Editions are released on the <strong>25th of every month (January–November)</strong> and on <strong>18 December</strong>, beginning with the maiden edition on <strong>25 January 2027</strong>.</p>
			</article>
		</div>
	</section>

	<!-- What subscribers receive -->
	<section class="sp-container sp-section" aria-labelledby="sp-benefits-heading">
		<div class="sp-section-head">
			<div class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Subscriber Entitlements', 'sundiatapost' ); ?></span>
				<h2 id="sp-benefits-heading" class="t-headline-lg"><?php esc_html_e( 'What Subscribers Receive', 'sundiatapost' ); ?></h2>
			</div>
		</div>
		<div class="sp-grid sp-grid--3">
			<article class="sp-card sp-card--info">
				<h3 class="t-title-lg"><?php esc_html_e( 'Online & PDF Editions', 'sundiatapost' ); ?></h3>
				<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Read every edition directly on the platform or download the subscriber-only formatted PDF for offline study.', 'sundiatapost' ); ?></p>
			</article>
			<article class="sp-card sp-card--info">
				<h3 class="t-title-lg"><?php esc_html_e( 'Full Publication Archive', 'sundiatapost' ); ?></h3>
				<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Search and revisit every past edition, research dossier, and reference brief while your subscription is active.', 'sundiatapost' ); ?></p>
			</article>
			<article class="sp-card sp-card--info">
				<h3 class="t-title-lg"><?php esc_html_e( 'Founding Member Privileges', 'sundiatapost' ); ?></h3>
				<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Founding 100 members receive a personalized downloadable PDF certificate, unique membership number, and a 3-year rate lock.', 'sundiatapost' ); ?></p>
			</article>
		</div>
	</section>

	<!-- Founding 100 -->
	<section id="founding-100" class="sp-container sp-section sp-founding" aria-labelledby="sp-founding-heading">
		<div class="sp-section-head">
			<div class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Limited Cohort • 100 Seats Total', 'sundiatapost' ); ?></span>
				<h2 id="sp-founding-heading" class="t-headline-lg"><?php esc_html_e( 'The Founding 100', 'sundiatapost' ); ?></h2>
			</div>
			<?php $sp_seats = sp_founding_seats_left(); ?>
			<?php if ( null !== $sp_seats ) : ?>
				<span class="sp-badge sp-badge--numeric" role="status">
					<?php /* translators: %d: seats left */ echo esc_html( sprintf( _n( '%d seat left', '%d seats left', $sp_seats, 'sundiatapost' ), $sp_seats ) ); ?>
				</span>
			<?php endif; ?>
		</div>
		<p class="t-body-lg c-muted t-pretty sp-prose-width">Founding 100 membership is strictly capped at <strong class="c-ink">100 members</strong> across Nigeria (&#8358;40,000/yr) and International ($50/yr) tiers, with rates protected for your first three years.</p>
		<div class="sp-founding__plugin"><?php echo sp_paywall_shortcode( 'sovereignty_founding_members' ); // Plugin output. ?></div>
		<div class="sp-founding__plugin"><?php echo sp_paywall_shortcode( 'sovereignty_verify_certificate' ); // Plugin output. ?></div>
	</section>

	<!-- FAQ & contact -->
	<section id="faq" class="sp-container sp-section sp-section--last" aria-label="<?php esc_attr_e( 'Questions and contact', 'sundiatapost' ); ?>">
		<div class="sp-grid sp-grid--2">
			<article class="sp-card sp-card--info sp-faq">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Frequently Asked Questions', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md"><?php esc_html_e( 'Subscription & Access', 'sundiatapost' ); ?></h3>
				</header>
				<div class="t-body-md c-muted">
					<p><strong>When does the maiden edition launch?</strong><br>25 January 2027, followed by monthly releases on the 25th (and 18 December).</p>
					<p><strong>Can I pay in Naira or US Dollars?</strong><br>Yes. Both NGN (Paystack / Flutterwave) and USD (Stripe / PayPal) are supported.</p>
					<p><strong>Can active subscribers download PDFs?</strong><br>Yes. Each edition includes a protected PDF download available only to active subscribers.</p>
				</div>
			</article>
			<article class="sp-card sp-card--info">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Subscription Assistance', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md"><?php esc_html_e( 'Contact & Institutional Inquiries', 'sundiatapost' ); ?></h3>
				</header>
				<p class="t-body-md c-muted t-pretty">For subscription support, Founding 100 verification, or institutional licensing, write to the membership desk at <a href="mailto:<?php echo esc_attr( antispambot( sp_membership_email() ) ); ?>"><?php echo esc_html( antispambot( sp_membership_email() ) ); ?></a>.</p>
				<p class="t-label-lg c-ink" style="margin-top:var(--sp-sm)"><?php esc_html_e( 'Search the archive', 'sundiatapost' ); ?></p>
				<?php get_search_form(); ?>
			</article>
		</div>
	</section>

</main>

<?php get_footer(); ?>
