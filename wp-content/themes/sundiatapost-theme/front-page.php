<?php
/**
 * Homepage — Sovereignty Call.
 *
 * @package sundiatapost
 */

get_header();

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
			<span class="sp-hero__eyebrow"><?php esc_html_e( 'Sundiata Post • Inaugural Edition: 25 January 2027', 'sundiatapost' ); ?></span>
			<h1 id="sp-hero-title" class="t-display t-balance">Sovereignty Call</h1>
			<p class="sp-hero__tagline t-balance"><?php esc_html_e( 'A Premium Intellectual Publication on Sovereignty, Statehood and Political Order', 'sundiatapost' ); ?></p>
			<p class="sp-hero__copy t-body-md t-pretty"><?php esc_html_e( 'Twelve editions. Twelve months. A sustained conversation about the future of sovereignty.', 'sundiatapost' ); ?></p>
			<div class="sp-hero__actions">
				<?php if ( ! sp_user_is_subscriber() ) : // Readers with an active subscription don't need the prompt. ?>
					<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
				<?php endif; ?>
				<a href="#founding-100" class="sp-btn sp-btn--outline-dark"><?php esc_html_e( 'Become a Founding Subscriber', 'sundiatapost' ); ?></a>
			</div>
		</div>
	</section>

	<!-- Introduction -->
	<section class="sp-container sp-section sp-section--first" aria-labelledby="sp-intro-heading">
		<div class="sp-stack-xs">
			<span class="sp-kicker"><?php esc_html_e( 'About Sovereignty Call', 'sundiatapost' ); ?></span>
			<h2 id="sp-intro-heading" class="t-headline-lg t-balance"><?php esc_html_e( 'A Premium Intellectual Publication', 'sundiatapost' ); ?></h2>
		</div>
		<div class="sp-prose sp-prose-width" style="margin-top:var(--sp-lg)">
			<p>The questions confronting states and societies today demand more than news reports, fleeting commentary and conventional political analysis. They require sustained intellectual engagement, original thinking and deeper interrogation of the forces shaping political order, statehood and sovereignty.</p>
			<p>Sovereignty Call is Sundiata Post&rsquo;s premium intellectual publishing initiative, created to provide that space.</p>
			<p>Published monthly, Sovereignty Call will bring together original contributions examining the changing character of sovereignty, the challenges of statehood, the exercise of political authority and the forces reshaping Nigeria, Africa and the Global South.</p>
			<p>It is designed for readers who want to go beyond the headlines: policymakers, scholars, researchers, diplomats, development professionals, institutional leaders and intellectually curious individuals interested in understanding the deeper forces shaping our world.</p>
		</div>
	</section>

	<?php if ( $sp_lead->have_posts() ) : ?>
		<!-- Lead essay -->
		<section class="sp-container sp-section" aria-labelledby="sp-lead-heading">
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
		<section class="sp-container sp-section">
			<div class="sp-card sp-empty">
				<span class="sp-kicker"><?php esc_html_e( 'Coming Soon', 'sundiatapost' ); ?></span>
				<h2 class="t-headline-md"><?php esc_html_e( 'The Inaugural Edition arrives 25 January 2027', 'sundiatapost' ); ?></h2>
				<p class="t-body-md c-muted"><?php esc_html_e( 'Subscribe now to receive the lead essay and every edition the day it is released.', 'sundiatapost' ); ?></p>
				<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
			</div>
		</section>
	<?php endif; ?>

	<!-- Why Sovereignty Call & publishing calendar -->
	<section class="sp-container sp-section" aria-label="<?php esc_attr_e( 'Publication Overview', 'sundiatapost' ); ?>">
		<div class="sp-grid sp-grid--2">
			<article class="sp-card sp-card--info">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Our Purpose', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md t-balance"><?php esc_html_e( 'Why Sovereignty Call?', 'sundiatapost' ); ?></h3>
				</header>
				<div class="sp-prose">
					<p>News is freely available. But original knowledge, rigorous analysis and sustained intellectual engagement require investment.</p>
					<p>Sovereignty Call offers a carefully curated monthly publication built around original contributions, distinctive perspectives and enduring questions. Its purpose is not to follow the daily news cycle but to examine the structures, ideas and developments that shape political and sovereign realities.</p>
					<p>Each edition will contribute to a continuing intellectual conversation about the meaning, practice and future of sovereignty.</p>
				</div>
			</article>
			<article class="sp-card sp-card--info">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'The Publishing Calendar', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md t-balance"><?php esc_html_e( 'Twelve Editions Annually', 'sundiatapost' ); ?></h3>
				</header>
				<div class="sp-prose">
					<p>Sovereignty Call will publish twelve editions annually.</p>
					<ul>
						<li>January to November: 25th of each month.</li>
						<li>December: 18th, in consideration of the Christmas season.</li>
					</ul>
					<p>The inaugural edition is scheduled for <strong>25 January 2027</strong>.</p>
				</div>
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
				<h3 class="t-title-lg"><?php esc_html_e( 'Founding Subscriber Privileges', 'sundiatapost' ); ?></h3>
				<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Founding subscribers receive a personalized downloadable PDF certificate, unique membership number, and a 3-year rate lock.', 'sundiatapost' ); ?></p>
			</article>
		</div>
	</section>

	<!-- Founding subscribers -->
	<section id="founding-100" class="sp-container sp-section sp-founding" aria-labelledby="sp-founding-heading">
		<div class="sp-section-head">
			<div class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Pre-publication Campaign • 150 Founding Subscribers', 'sundiatapost' ); ?></span>
				<h2 id="sp-founding-heading" class="t-headline-lg"><?php esc_html_e( 'Become a Founding Subscriber', 'sundiatapost' ); ?></h2>
			</div>
			<?php $sp_seats = sp_founding_seats_left(); ?>
			<?php if ( null !== $sp_seats ) : ?>
				<span class="sp-badge sp-badge--numeric" role="status">
					<?php /* translators: %d: seats left */ echo esc_html( sprintf( _n( '%d seat left', '%d seats left', $sp_seats, 'sundiatapost' ), $sp_seats ) ); ?>
				</span>
			<?php endif; ?>
		</div>
		<div class="sp-prose sp-prose-width">
			<p>We are opening a pre-publication subscription campaign to recruit our first 150 founding subscribers.</p>
			<p>This is an opportunity to secure access to the inaugural year of Sovereignty Call and become part of an emerging community committed to serious intellectual engagement with questions of sovereignty, statehood and political order.</p>
			<h4>Annual Subscription</h4>
			<ul>
				<li>Individual subscribers in Nigeria: &#8358;50,000</li>
				<li>International individual subscribers: US$50</li>
				<li>Nigerian institutional subscribers: &#8358;50,000 per seat</li>
			</ul>
		</div>
		<?php if ( ! sp_user_is_subscriber() ) : ?>
			<p style="margin-top:var(--sp-lg)"><a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a></p>
		<?php endif; ?>
		<div class="sp-founding__plugin"><?php echo sp_paywall_shortcode( 'sovereignty_founding_members' ); // Plugin output. ?></div>
		<div class="sp-founding__plugin"><?php echo sp_paywall_shortcode( 'sovereignty_verify_certificate' ); // Plugin output. ?></div>
	</section>

	<!-- Closing statement -->
	<section class="sp-container sp-section" aria-labelledby="sp-closing-heading">
		<div class="sp-card sp-card--info">
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'From News to Enduring Knowledge', 'sundiatapost' ); ?></span>
				<h2 id="sp-closing-heading" class="t-headline-lg t-balance"><?php esc_html_e( 'Beyond the Headlines. Into the Questions That Matter.', 'sundiatapost' ); ?></h2>
			</header>
			<div class="sp-prose sp-prose-width">
				<p>Sovereignty Call represents a new chapter in Sundiata Post&rsquo;s evolution from a digital news platform into a media, intelligence and knowledge institution.</p>
				<p>We believe that the future belongs not only to those who report events but also to those who investigate, interpret, document and preserve the knowledge needed to understand them.</p>
				<p>Sovereignty Call is an expression of that conviction.</p>
				<p><strong>Subscribe. Engage. Be part of the conversation.</strong></p>
				<p><em>From News to Enduring Knowledge.</em></p>
			</div>
			<?php if ( ! sp_user_is_subscriber() ) : ?>
				<p style="margin-top:var(--sp-lg)"><a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a></p>
			<?php endif; ?>
		</div>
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
					<p><strong>When does the inaugural edition launch?</strong><br>25 January 2027, followed by editions on the 25th of each month from January to November, and on 18 December.</p>
					<p><strong>Can I pay in Naira or US Dollars?</strong><br>Yes. Subscribers in Nigeria pay in Naira; international subscribers pay in US dollars.</p>
					<p><strong>Can active subscribers download PDFs?</strong><br>Yes. Each edition includes a protected PDF download available only to active subscribers.</p>
				</div>
			</article>
			<article class="sp-card sp-card--info">
				<header class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Subscription Assistance', 'sundiatapost' ); ?></span>
					<h3 class="t-headline-md"><?php esc_html_e( 'Contact & Institutional Inquiries', 'sundiatapost' ); ?></h3>
				</header>
				<p class="t-body-md c-muted t-pretty">For subscription support, founding subscriber verification, or institutional subscriptions, write to the membership desk at <a href="mailto:<?php echo esc_attr( antispambot( sp_membership_email() ) ); ?>"><?php echo esc_html( antispambot( sp_membership_email() ) ); ?></a>.</p>
				<p class="t-label-lg c-ink" style="margin-top:var(--sp-sm)"><?php esc_html_e( 'Search the archive', 'sundiatapost' ); ?></p>
				<?php get_search_form(); ?>
			</article>
		</div>
	</section>

</main>

<?php get_footer(); ?>
