<?php
/**
 * Creates the Sundiata Post footer pages on a WordPress site:
 * About, Advertisement, Contact Us, The Team and Privacy Policy.
 *
 * Run ONE of these on the server, from the WordPress directory:
 *
 *   wp eval-file /path/to/create-pages.php            (WP-CLI)
 *   php /path/to/create-pages.php /path/to/wordpress  (plain PHP)
 *
 * Safe to run more than once:
 * - A page whose address (slug) already exists is left untouched, unless it is
 *   WordPress's untouched default Privacy Policy draft, which is replaced.
 * - Pages are published, with comments closed, and the Privacy Policy is set
 *   as the site's privacy page (Settings → Privacy).
 *
 * Delete this file from the server after running it.
 *
 * @package sundiatapost
 */

if ( ! defined( 'ABSPATH' ) ) {
	if ( PHP_SAPI !== 'cli' ) {
		exit( 1 ); // Never run over the web.
	}
	$sp_root = isset( $argv[1] ) ? rtrim( $argv[1], '/' ) : getcwd();
	if ( ! file_exists( $sp_root . '/wp-load.php' ) ) {
		fwrite( STDERR, "wp-load.php not found in {$sp_root}. Pass the WordPress directory as the first argument.\n" );
		exit( 1 );
	}
	require $sp_root . '/wp-load.php';
}

$sp_pages = array (
  'about' => 
  array (
    'title' => 'About',
    'content' => '<p>Sundiata Post publishes <strong>Sovereignty Call</strong>, a monthly intellectual journal on the ideas, institutions and economics that shape African self-determination. Each edition brings together long-form essays on statecraft, fiscal policy, history and culture, written for readers who want depth rather than headlines.</p>

<h2>What we publish</h2>
<ul>
<li><strong>Monthly editions</strong>: a curated set of essays released together, each built around a single question facing the continent.</li>
<li><strong>Dispatches</strong>: shorter analysis between editions, connecting current events to the long view.</li>
<li><strong>The archive</strong>: every past edition stays available to subscribers, searchable by topic.</li>
</ul>

<h2>How we work</h2>
<p>Sovereignty Call is reader-funded. Subscriptions keep the journal independent of advertisers\' and sponsors\' editorial preferences, and let us pay writers for the time careful work takes. Every essay is edited for clarity and checked for accuracy before publication; when we get something wrong, we correct it openly.</p>

<blockquote><p>Our aim is simple: to give serious ideas about Africa\'s future the space and rigour they deserve.</p></blockquote>

<h2>Read with us</h2>
<p>Subscribers get every edition, the full archive and PDF downloads of each essay. Readers who want to support the journal from the start can join the <strong>Founding 100</strong>.</p>
<p><a href="/pricing/">See subscription options</a> · <a href="/editions/">Browse the editions</a></p>',
  ),
  'advertisement' => 
  array (
    'title' => 'Advertisement',
    'content' => '<p>Sundiata Post reaches readers who come for long-form analysis of African policy, economics and culture. We offer a small number of partnership and advertising placements each month, chosen so they sit comfortably alongside our journalism.</p>

<h2>Placements</h2>
<ul>
<li><strong>Edition partnership</strong>: a single partner acknowledged across one monthly edition of Sovereignty Call.</li>
<li><strong>Display placements</strong>: on the homepage and archive pages of Sundiata Post.</li>
<li><strong>Institutional notices</strong>: announcements of fellowships, calls for papers, conferences and appointments.</li>
</ul>

<h2>Our standards</h2>
<p>Advertising never influences what we write. Sponsored material is always clearly labelled, is never presented as editorial content, and advertisers do not see essays before publication. We decline placements that conflict with our editorial independence or our readers\' interests.</p>

<h2>Get in touch</h2>
<p>For our current rate card, audience information and available dates, email [sp_email subject="Advertising enquiry"] with your organisation\'s name, the placement you\'re interested in and your preferred dates.</p>',
  ),
  'contact-us' => 
  array (
    'title' => 'Contact Us',
    'content' => '<p>We read every message. The quickest way to reach us is by email at [sp_email subject="Sundiata Post enquiry"]. Please include a subject line from the list below so we can route your message to the right desk.</p>

<h2>Subscriptions and accounts</h2>
<p>Questions about billing, renewals, PDF downloads or signing in to your account. Include the email address you subscribed with. Subject: <em>Subscription</em>.</p>

<h2>Founding 100 and institutional access</h2>
<p>Seat requests, membership verification, and licences for universities, libraries and organisations. Subject: <em>Founding 100</em> or <em>Institutional access</em>.</p>

<h2>Editorial</h2>
<p>Essay pitches, letters responding to published pieces, and correction requests. For pitches, send a short summary of your argument and a note about yourself; please don\'t send full manuscripts unless we ask. Subject: <em>Pitch</em>, <em>Letter</em> or <em>Correction</em>.</p>

<h2>Advertising and partnerships</h2>
<p>See our <a href="/advertisement/">advertisement page</a> for placements, or write with the subject <em>Advertising</em>.</p>

<p>We aim to reply within two working days.</p>',
  ),
  'the-team' => 
  array (
    'title' => 'The Team',
    'content' => '<p>Sovereignty Call is produced by a small editorial team at Sundiata Post, working with contributing writers across the continent and the diaspora.</p>

<h2>Editorial</h2>
<h3>[Name], Editor-in-Chief</h3>
<p>[Short biography: background, areas of focus and what they oversee at Sundiata Post.]</p>
<h3>[Name], Managing Editor</h3>
<p>[Short biography: responsible for the monthly edition schedule, commissioning and the editing process.]</p>

<h2>Research and production</h2>
<h3>[Name], Research Editor</h3>
<p>[Short biography: leads fact-checking and research support for contributors.]</p>
<h3>[Name], Digital Producer</h3>
<p>[Short biography: looks after the website, editions archive and subscriber experience.]</p>

<h2>Contributors</h2>
<p>Our essays are written by scholars, practitioners and writers from many fields. Each contributor\'s biography appears with their work. If you would like to write for Sovereignty Call, see the editorial section of our <a href="/contact-us/">contact page</a>.</p>',
  ),
  'privacy-policy' => 
  array (
    'title' => 'Privacy Policy',
    'content' => '<p><em>Last updated: 3 December 2026</em></p>

<p>This policy explains what personal information Sundiata Post collects when you read, subscribe to or contact Sovereignty Call, why we collect it, and the choices you have. We collect only what we need to run the publication, and we do not sell your personal information.</p>

<h2>Who we are</h2>
<p>This website is operated by Sundiata Post, publisher of Sovereignty Call. You can reach us about anything in this policy at [sp_email subject="Privacy request"].</p>

<h2>Information we collect</h2>
<h3>When you create an account or subscribe</h3>
<ul>
<li>Your name, email address and password. Passwords are stored in encrypted (hashed) form and we cannot see them.</li>
<li>Your subscription details: plan, billing period, start and renewal dates, payment status, and any discount code you use.</li>
<li>For institutional or Founding 100 memberships, the organisation or membership details you give us.</li>
</ul>

<h3>When you pay</h3>
<p>Payments are handled by our payment providers: <strong>Stripe</strong>, <strong>PayPal</strong>, <strong>Paystack</strong> and <strong>Flutterwave</strong>. You enter your card or account details on their secure systems, not ours, and we never see or store your full card number. The providers send us a payment confirmation and reference so we can activate your subscription. Each provider handles your data under its own privacy policy.</p>

<h3>When you read</h3>
<ul>
<li><strong>Article reads.</strong> To apply the monthly free-article limit and prevent abuse, we record which articles are read, when, the reader\'s account (if signed in) and the IP address used.</li>
<li><strong>Approximate location.</strong> We use your IP address to work out which country you are in, so we can show prices in naira (₦) in Nigeria and in US dollars ($) elsewhere. We do not store your precise location.</li>
<li><strong>Security.</strong> We use IP addresses to limit repeated sign-ups and to confirm that visitors claiming to be search-engine crawlers really are.</li>
</ul>

<h3>When you contact us</h3>
<p>If you email us, we keep your message and email address so we can reply and follow up.</p>

<h2>Cookies</h2>
<p>We use a small number of cookies that are necessary for the site to work. We do not use advertising or cross-site tracking cookies.</p>
<ul>
<li><strong>Sign-in cookies</strong> keep you logged in. They last for the session, or up to two weeks if you choose "Remember me", and are removed when you log out.</li>
<li><strong>Free-article cookie</strong> remembers which articles you have read this month, so the free-article limit works without an account. It lasts up to 30 days.</li>
<li><strong>Subscriber cookie</strong> tells our servers that a signed-in reader has an active subscription, so pages load correctly for you. It lasts up to 30 days and is removed when your subscription ends.</li>
<li><strong>Discount-code cookie</strong> remembers a discount code you have applied, for up to 30 days.</li>
<li>Payment providers may set their own cookies on their checkout pages.</li>
</ul>

<h2>Services we use</h2>
<ul>
<li><strong>Payment providers</strong> (Stripe, PayPal, Paystack, Flutterwave), as described above.</li>
<li><strong>Email delivery.</strong> Account confirmations, receipts, renewal notices and password resets are sent through an email delivery service, which processes your email address for that purpose.</li>
<li><strong>Fonts.</strong> Some of our typefaces are loaded from Google Fonts, which means your browser connects to Google\'s servers and shares your IP address with Google when you load a page.</li>
<li><strong>Hosting and security.</strong> Our hosting and network-security providers process visitor IP addresses and request data in order to deliver the site and protect it from attacks.</li>
</ul>

<h2>Sharing buttons and PDFs</h2>
<p>The share buttons on articles are plain links. Nothing is sent to Facebook, X, WhatsApp, LinkedIn or Instagram unless you click one, at which point that service\'s own privacy policy applies. PDF downloads are generated on our own servers and include no tracking.</p>

<h2>How we use your information</h2>
<ul>
<li>To provide your account, deliver subscriber content and process payments and renewals.</li>
<li>To show prices in the right currency and apply the free-article limit.</li>
<li>To send service emails about your account and subscription.</li>
<li>To keep the site secure and prevent fraud and abuse.</li>
<li>To meet our legal, tax and accounting obligations.</li>
</ul>
<p>We do not sell or rent your personal information, and we do not share it with advertisers.</p>

<h2>How long we keep it</h2>
<ul>
<li>Account and subscription information is kept while your account is open. If you ask us to delete your account, we remove it, except for records we must keep by law.</li>
<li>Payment and transaction records are kept for as long as tax and accounting law requires.</li>
<li>Article-read records are used for the free-article limit and for overall readership figures.</li>
<li>Emails you send us are kept for as long as needed to deal with your enquiry.</li>
</ul>

<h2>Your rights</h2>
<p>Depending on where you live, including under the Nigeria Data Protection Act 2023 and, for readers in the UK and EU, the GDPR, you can ask us to:</p>
<ul>
<li>give you a copy of the personal information we hold about you;</li>
<li>correct information that is wrong or incomplete;</li>
<li>delete your information, subject to records we must keep by law;</li>
<li>stop or limit how we use your information, or object to a particular use.</li>
</ul>
<p>To make a request, email [sp_email subject="Privacy request"] from the address linked to your account. We will respond within 30 days. You also have the right to complain to your local data protection authority; in Nigeria, that is the Nigeria Data Protection Commission.</p>

<h2>Security</h2>
<p>We protect your information with encrypted connections (HTTPS), hashed passwords, and restricted access to our systems. No method of transmission or storage is completely secure, but we work to protect your information and will tell you promptly if a breach affects you.</p>

<h2>Children</h2>
<p>Sovereignty Call is written for adult readers. We do not knowingly collect personal information from children under 13 (or the minimum age in your country). If you believe a child has given us information, contact us and we will delete it.</p>

<h2>Changes to this policy</h2>
<p>We may update this policy as the site changes. We will post the new version here with a new "Last updated" date and, for significant changes, notify subscribers by email.</p>',
  ),
);

$sp_admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) );
$sp_author = $sp_admins ? (int) $sp_admins[0] : 0;

foreach ( $sp_pages as $sp_slug => $sp_page ) {
	$sp_existing = get_page_by_path( $sp_slug, OBJECT, 'page' );
	$sp_args     = array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'post_name'      => $sp_slug,
		'post_title'     => $sp_page['title'],
		'post_content'   => $sp_page['content'],
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	);

	if ( $sp_existing ) {
		$sp_is_default_privacy = 'privacy-policy' === $sp_slug
			&& 'publish' !== $sp_existing->post_status
			&& false !== strpos( $sp_existing->post_content, 'privacy-policy-tutorial' );
		if ( ! $sp_is_default_privacy ) {
			echo "{$sp_slug}: already exists (#{$sp_existing->ID}), left unchanged
";
			if ( 'privacy-policy' === $sp_slug && 'publish' === $sp_existing->post_status ) {
				update_option( 'wp_page_for_privacy_policy', $sp_existing->ID );
			}
			continue;
		}
		$sp_args['ID']            = $sp_existing->ID;
		$sp_args['post_date']     = current_time( 'mysql' );
		$sp_args['post_date_gmt'] = current_time( 'mysql', true );
		$sp_id                    = wp_update_post( wp_slash( $sp_args ), true );
		$sp_action                = 'replaced default draft';
	} else {
		$sp_args['post_author'] = $sp_author;
		$sp_id                  = wp_insert_post( wp_slash( $sp_args ), true );
		$sp_action              = 'created';
	}

	if ( is_wp_error( $sp_id ) ) {
		echo "{$sp_slug}: FAILED - " . $sp_id->get_error_message() . "
";
		continue;
	}
	if ( 'privacy-policy' === $sp_slug ) {
		update_option( 'wp_page_for_privacy_policy', $sp_id );
	}
	echo "{$sp_slug}: {$sp_action} (#{$sp_id}) " . get_permalink( $sp_id ) . "
";
}

echo "
Done. Check Appearance > Customize for the contact email, fill in The Team page, then delete this script.
";
