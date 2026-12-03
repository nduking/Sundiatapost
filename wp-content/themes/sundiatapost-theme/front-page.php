<?php get_header(); ?>

<?php
$hero_title   = 'Sovereignty Call';
$hero_tagline = get_option( 'sundiatapost_hero_tagline', 'Ideas That Govern — A Monthly Intellectual Publication of Sundiata Post' );
$hero_copy    = get_option( 'sundiatapost_hero_copy', 'Twelve rigorously researched editions annually on statehood, governance, sovereignty, and the forces shaping Nigeria, Africa, and the Global South. Maiden edition: 25 January 2027.' );
?>

<section class="hero">
	<span class="hero-eyebrow">Sundiata Post &bull; Maiden Edition: 25 January 2027</span>
	<h1><?php echo esc_html( $hero_title ); ?></h1>
	<p class="hero-tagline"><?php echo esc_html( $hero_tagline ); ?></p>
	<p><?php echo esc_html( $hero_copy ); ?></p>
	<div class="hero-actions">
		<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="btn-primary">Subscribe Now</a>
		<a href="#founding-100" class="btn-secondary">Join the Founding 100</a>
	</div>
</section>

<main class="sc-landing">

	<!-- 1. About & Editorial Philosophy -->
	<section id="about" class="sc-section">
		<div class="sc-grid-2">
			<div class="sc-card">
				<span class="sc-kicker">About Sovereignty Call</span>
				<h2>A Proprietary Intellectual Publication</h2>
				<p>Sovereignty Call is not a conventional news feed. It is a dedicated, subscriber-only monthly journal examining institutional design, economic sovereignty, geopolitics, and public leadership across Nigeria, Africa, and the Global South.</p>
			</div>
			<div class="sc-card">
				<span class="sc-kicker">Publishing Calendar</span>
				<h2>12 Researched Editions Annually</h2>
				<p>Editions are released on the <strong>25th of every month (January–November)</strong> and on <strong>18 December</strong>, beginning with the maiden edition on <strong>25 January 2027</strong>.</p>
			</div>
		</div>
	</section>

	<!-- 2. What Subscribers Receive -->
	<section id="benefits" class="sc-section">
		<span class="sc-kicker">Subscriber Entitlements</span>
		<h2>What Subscribers Receive</h2>
		<div class="sc-grid-3">
			<div class="sc-card">
				<h3>Online &amp; PDF Editions</h3>
				<p>Read every edition directly on the platform or download the subscriber-only formatted PDF for offline study.</p>
			</div>
			<div class="sc-card">
				<h3>Full Publication Archive</h3>
				<p>Search and revisit every past edition, research dossier, and reference brief while your subscription is active.</p>
			</div>
			<div class="sc-card">
				<h3>Founding Member Privileges</h3>
				<p>Founding 100 members receive a personalized downloadable PDF certificate, unique membership number, and a 3-year rate lock.</p>
			</div>
		</div>
	</section>

	<!-- 3. Founding 100 Campaign -->
	<section id="founding-100" class="sc-section">
		<span class="sc-kicker">Limited Cohort &bull; 100 Seats Total</span>
		<h2>The Founding 100 Campaign</h2>
		<p>Founding 100 membership is strictly capped at <strong>100 members</strong> across Nigeria (&#8358;40,000/yr) and International ($50/yr) tiers, with rates protected for your first three years.</p>
		<?php echo do_shortcode( '[sovereignty_founding_members]' ); ?>
	</section>

	<!-- 4. Latest Editions -->
	<?php
	$editions = new WP_Query( array(
		'post_type'      => array( 'product', 'post' ),
		'post_status'    => 'publish',
		'posts_per_page' => 3,
	) );
	if ( $editions->have_posts() ) :
	?>
	<section id="editions" class="sc-section">
		<span class="sc-kicker">Latest Releases</span>
		<h2>Editions &amp; Briefings</h2>
		<div class="sc-grid-3">
			<?php while ( $editions->have_posts() ) : $editions->the_post(); ?>
				<article class="sc-card">
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					<a href="<?php the_permalink(); ?>" class="btn-primary">Read Edition</a>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- 6. Certificate Verification -->
	<section id="verify" class="sc-section">
		<span class="sc-kicker">Membership Verification</span>
		<?php echo do_shortcode( '[sovereignty_verify_certificate]' ); ?>
	</section>

	<!-- 7. FAQ & Contact -->
	<section id="faq" class="sc-section">
		<div class="sc-grid-2">
			<div class="sc-card">
				<span class="sc-kicker">Frequently Asked Questions</span>
				<h2>Subscription &amp; Access</h2>
				<p><strong>When does the maiden edition launch?</strong><br>25 January 2027, followed by monthly releases on the 25th (and 18 December).</p>
				<p><strong>Can I pay in Naira or US Dollars?</strong><br>Yes. Both NGN (Paystack / Flutterwave) and USD (Stripe / PayPal) are supported.</p>
				<p><strong>Can active subscribers download PDFs?</strong><br>Yes. Each edition includes a protected PDF download available only to active subscribers.</p>
			</div>
			<div class="sc-card">
				<span class="sc-kicker">Subscription Assistance</span>
				<h2>Contact &amp; Institutional Inquiries</h2>
				<p>For subscription support, Founding 100 verification, or future institutional licensing, reach the Sundiata Post editorial &amp; membership desk.</p>
				<p><strong>Search Archive:</strong></p>
				<?php get_search_form(); ?>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
