<?php
/**
 * Subscribe (the paywall plugin's signup/pricing page, slug "signup").
 *
 * Plan prices are read from the paywall plugin's settings, so this page always shows what
 * checkout charges. Payment itself is the plugin's own checkout ([presspaywall_pricing]),
 * shown below the plans; visitors who aren't signed in create an account first
 * ([presspaywall_signup]).
 *
 * @package sundiatapost
 */

get_header();

$sp_prices      = sp_plan_prices();
$sp_has_annual  = null !== $sp_prices['annually'];
$sp_has_monthly = null !== $sp_prices['monthly'];
$sp_default     = $sp_has_annual ? 'annually' : 'monthly';
$sp_saving      = 0;
if ( $sp_has_annual && $sp_has_monthly && $sp_prices['monthly'] > 0 ) {
	$sp_saving = (int) floor( ( 1 - $sp_prices['annually'] / ( $sp_prices['monthly'] * 12 ) ) * 100 );
}
$sp_period = array(
	'annually' => __( '/ year', 'sundiatapost' ),
	'monthly'  => __( '/ month', 'sundiatapost' ),
);

$sp_user_id    = get_current_user_id();
$sp_subscribed = $sp_user_id && class_exists( 'PressPaywall_B2B' ) && PressPaywall_B2B::user_has_active_access( $sp_user_id );

$sp_seats      = sp_founding_seats_left();
$sp_seat_mail  = 'mailto:' . antispambot( sp_membership_email() ) . '?' . http_build_query( array(
	'subject' => 'Founding 100 seat request',
	'body'    => "Hello Sundiata Post membership desk,\n\nI would like to request a seat in the Sovereignty Call Founding 100.\n\nName:\nCountry:\nPreferred tier (Nigeria ₦40,000/yr or International \$50/yr):\n",
), '', '&', PHP_QUERY_RFC3986 );
?>

<main id="sp-main" class="sp-main">

	<!-- Navy brand header -->
	<section class="sp-hero sp-hero--compact sp-on-dark" aria-labelledby="sp-subscribe-title">
		<div class="sp-hero__inner">
			<span class="sp-hero__eyebrow"><?php esc_html_e( 'Subscribe to Sovereignty Call', 'sundiatapost' ); ?></span>
			<h1 id="sp-subscribe-title" class="t-display t-balance"><?php esc_html_e( 'Choose Your Membership', 'sundiatapost' ); ?></h1>
			<p class="sp-hero__copy t-body-lg t-pretty"><?php esc_html_e( 'Receive twelve rigorously researched editions annually on the 25th of each month and 18 December, beginning with the Maiden Edition on 25 January 2027.', 'sundiatapost' ); ?></p>

			<?php if ( $sp_has_annual && $sp_has_monthly ) : ?>
				<div class="sp-billing" role="tablist" aria-label="<?php esc_attr_e( 'Billing cycle', 'sundiatapost' ); ?>">
					<button type="button" role="tab" aria-selected="true" data-sp-billing="annually">
						<?php
						echo esc_html( $sp_saving > 0
							/* translators: %d: percent saved */
							? sprintf( __( 'Annual (Save %d%%)', 'sundiatapost' ), $sp_saving )
							: __( 'Annual', 'sundiatapost' ) );
						?>
					</button>
					<button type="button" role="tab" aria-selected="false" data-sp-billing="monthly" tabindex="-1"><?php esc_html_e( 'Monthly', 'sundiatapost' ); ?></button>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Membership plans -->
	<section class="sp-container sp-section sp-section--padded" aria-label="<?php esc_attr_e( 'Membership plans', 'sundiatapost' ); ?>">
		<?php if ( isset( $_GET['sp_notice'] ) && 'pdf' === $_GET['sp_notice'] && ! $sp_subscribed ) : ?>
			<div class="sp-alert sp-alert--error" role="status" style="margin-bottom:var(--sp-lg)">
				<?php
				echo esc_html( is_user_logged_in()
					? __( 'Article PDF downloads are included with an active subscription. Choose a plan below to unlock them.', 'sundiatapost' )
					: __( 'Article PDF downloads are for subscribers. Sign in, or choose a plan below.', 'sundiatapost' ) );
				?>
			</div>
		<?php endif; ?>
		<div class="sp-grid sp-grid--2">

			<!-- Subscriber Edition -->
			<article class="sp-card sp-plan">
				<div class="sp-stack-md">
					<header class="sp-stack-xs">
						<span class="sp-kicker"><?php esc_html_e( 'Digital Membership', 'sundiatapost' ); ?></span>
						<h2 class="t-headline-md"><?php esc_html_e( 'Subscriber Edition', 'sundiatapost' ); ?></h2>
						<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Full digital access to every monthly edition, policy briefing, and the complete archive.', 'sundiatapost' ); ?></p>
					</header>

					<?php if ( $sp_has_annual || $sp_has_monthly ) : ?>
						<div class="sp-plan__price">
							<span class="sp-plan__amount" data-sp-price
								<?php if ( $sp_has_annual ) : ?>data-annually="<?php echo esc_attr( sp_format_price( $sp_prices['annually'], $sp_prices['symbol'] ) ); ?>"<?php endif; ?>
								<?php if ( $sp_has_monthly ) : ?>data-monthly="<?php echo esc_attr( sp_format_price( $sp_prices['monthly'], $sp_prices['symbol'] ) ); ?>"<?php endif; ?>
							><?php echo esc_html( sp_format_price( $sp_prices[ $sp_default ], $sp_prices['symbol'] ) ); ?></span>
							<span class="t-mono-sm c-outline" data-sp-period data-annually="<?php echo esc_attr( $sp_period['annually'] ); ?>" data-monthly="<?php echo esc_attr( $sp_period['monthly'] ); ?>"><?php echo esc_html( $sp_period[ $sp_default ] ); ?></span>
						</div>
					<?php endif; ?>

					<ul class="sp-plan__features t-body-md">
						<li><?php echo sp_icon( 'check_circle' ); ?><span><?php esc_html_e( '12 researched editions delivered on the 25th of each month', 'sundiatapost' ); ?></span></li>
						<li><?php echo sp_icon( 'check_circle' ); ?><span><?php esc_html_e( 'Unlimited access to the Editions Archive and Lead Essays', 'sundiatapost' ); ?></span></li>
						<li><?php echo sp_icon( 'check_circle' ); ?><span><?php esc_html_e( 'Downloadable edition PDFs for offline reading', 'sundiatapost' ); ?></span></li>
					</ul>
				</div>

				<footer>
					<?php if ( $sp_subscribed ) : ?>
						<a href="<?php echo esc_url( sp_account_url() ); ?>" class="sp-btn sp-btn--navy sp-btn--block"><?php esc_html_e( 'Your membership is active — My Account', 'sundiatapost' ); ?></a>
					<?php else : ?>
						<a href="#checkout" class="sp-btn sp-btn--primary sp-btn--block" data-sp-plan="<?php echo esc_attr( $sp_default ); ?>"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
					<?php endif; ?>
				</footer>
			</article>

			<!-- Founding 100 -->
			<article class="sp-card sp-plan sp-plan--featured">
				<div class="sp-stack-md">
					<header class="sp-stack-xs">
						<div class="sp-card__kicker-row">
							<span class="sp-kicker"><?php esc_html_e( 'Patron Cohort', 'sundiatapost' ); ?></span>
							<span class="sp-badge" role="status">
								<?php
								echo esc_html( null === $sp_seats
									? __( '100 Seats', 'sundiatapost' )
									/* translators: %d: seats left */
									: ( $sp_seats > 0 ? sprintf( _n( '%d seat left', '%d seats left', $sp_seats, 'sundiatapost' ), $sp_seats ) : __( 'Cohort full', 'sundiatapost' ) ) );
								?>
							</span>
						</div>
						<h2 class="t-headline-md"><?php esc_html_e( 'The Founding 100', 'sundiatapost' ); ?></h2>
						<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'For institutional leaders and patrons supporting independent African intellectual journalism from the first edition.', 'sundiatapost' ); ?></p>
					</header>

					<?php $sp_founding_usd = 'USD' === $sp_prices['currency']; ?>
					<div class="sp-stack-xs">
						<div class="sp-plan__price">
							<span class="sp-plan__amount"><?php echo $sp_founding_usd ? '$50' : '&#8358;40,000'; ?></span>
							<span class="t-mono-sm c-outline"><?php echo esc_html( $sp_period['annually'] ); ?></span>
						</div>
						<span class="t-mono-sm sp-plan__note">
							<?php
							echo esc_html( $sp_founding_usd
								? __( 'International tier • rate locked for 3 years', 'sundiatapost' )
								: __( 'Nigeria tier • rate locked for 3 years', 'sundiatapost' ) );
							?>
						</span>
					</div>

					<ul class="sp-plan__features t-body-md">
						<li><?php echo sp_icon( 'check_circle' ); ?><span><?php esc_html_e( 'Everything in the Subscriber Edition', 'sundiatapost' ); ?></span></li>
						<li><?php echo sp_icon( 'check_circle' ); ?><span><?php esc_html_e( 'Personalised Founding 100 certificate and unique membership number', 'sundiatapost' ); ?></span></li>
						<li><?php echo sp_icon( 'check_circle' ); ?><span><?php esc_html_e( 'Your rate protected for your first three years', 'sundiatapost' ); ?></span></li>
					</ul>
				</div>

				<footer class="sp-stack-xs">
					<?php if ( null !== $sp_seats && $sp_seats <= 0 ) : ?>
						<span class="sp-btn sp-btn--navy sp-btn--block" aria-disabled="true" style="opacity:.6;cursor:default"><?php esc_html_e( 'All 100 seats are taken', 'sundiatapost' ); ?></span>
					<?php else : ?>
						<a href="<?php echo esc_url( $sp_seat_mail, array( 'mailto' ) ); ?>" class="sp-btn sp-btn--navy sp-btn--block"><?php esc_html_e( 'Join the Founding 100', 'sundiatapost' ); ?></a>
						<span class="t-mono-sm sp-plan__note" style="text-align:center"><?php esc_html_e( 'Seats are allocated by our membership desk — this opens an email request.', 'sundiatapost' ); ?></span>
					<?php endif; ?>
				</footer>
			</article>

		</div>

		<?php if ( ! is_user_logged_in() ) : ?>
			<p class="sp-signin-prompt t-body-md">
				<?php esc_html_e( 'Already have a membership?', 'sundiatapost' ); ?>
				<a href="<?php echo esc_url( sp_login_url() ); ?>" class="t-label-lg"><?php esc_html_e( 'Sign in to your account', 'sundiatapost' ); ?></a>
			</p>
		<?php endif; ?>
	</section>

	<?php if ( ! $sp_subscribed ) : ?>
		<!-- Checkout: the paywall plugin's own payment / account forms -->
		<section id="checkout" class="sp-container sp-checkout sp-section--last" aria-labelledby="sp-checkout-heading">
			<div class="sp-card sp-checkout__frame sp-stack-lg">
				<header class="sp-stack-xs">
					<?php if ( is_user_logged_in() ) : ?>
						<span class="sp-kicker"><?php esc_html_e( 'Checkout', 'sundiatapost' ); ?></span>
						<h2 id="sp-checkout-heading" class="t-headline-md"><?php esc_html_e( 'Complete your subscription', 'sundiatapost' ); ?></h2>
						<p class="t-body-md c-muted"><?php esc_html_e( 'Confirm your plan and pay securely with your preferred method.', 'sundiatapost' ); ?></p>
					<?php else : ?>
						<span class="sp-kicker"><?php esc_html_e( 'Step 1 of 2', 'sundiatapost' ); ?></span>
						<h2 id="sp-checkout-heading" class="t-headline-md"><?php esc_html_e( 'Create your account', 'sundiatapost' ); ?></h2>
						<p class="t-body-md c-muted"><?php esc_html_e( 'Then choose how to pay. Your plan selection is kept.', 'sundiatapost' ); ?></p>
					<?php endif; ?>
				</header>
				<div class="sp-checkout__plugin">
					<?php echo do_shortcode( is_user_logged_in() ? '[presspaywall_pricing type="b2c"]' : '[presspaywall_signup]' ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>
