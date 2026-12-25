<?php
/**
 * Theme editor: Appearance → Customize.
 *
 * - "Sundiata Post Design": colours, fonts, page width, spacing and corners, site-wide.
 * - "Homepage": show, hide and reorder the homepage sections, and edit every heading,
 *   paragraph and button label on them, with a live preview.
 *
 * Every text default below is the theme's original wording. The design defaults are the
 * original colours and fonts with a wide page (1440px) and spacious sections; style.css
 * holds the standard 1280px / standard-spacing values, and sp_design_css() adds the rest.
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;

/* --------------------------------------------------------------------------
 * Homepage sections and their editable text
 * ------------------------------------------------------------------------ */

/**
 * The homepage sections, in their default order. Each field is
 * key => array( label, type, default ), where type is 'text' (one line, plain)
 * or 'html' (paragraphs; links, bold, italics and lists are allowed).
 */
function sp_home_sections() {
	static $sections = null;
	if ( null !== $sections ) {
		return $sections;
	}

	$subscribe = __( 'Subscribe Now', 'sundiatapost' );

	$sections = array(
		'hero'     => array(
			'label'  => __( 'Hero banner', 'sundiatapost' ),
			'fields' => array(
				'eyebrow'          => array( __( 'Line above the title', 'sundiatapost' ), 'text', __( 'Sundiata Post • Inaugural Edition: 25 January 2027', 'sundiatapost' ) ),
				'title'            => array( __( 'Title', 'sundiatapost' ), 'text', 'Sovereignty Call' ),
				'tagline'          => array( __( 'Tagline', 'sundiatapost' ), 'text', __( 'A Premium Intellectual Publication on Sovereignty, Statehood and Political Order', 'sundiatapost' ) ),
				'copy'             => array( __( 'Short description', 'sundiatapost' ), 'text', __( 'Twelve editions. Twelve months. A sustained conversation about the future of sovereignty.', 'sundiatapost' ) ),
				'button_primary'   => array( __( 'Subscribe button (hidden for subscribers)', 'sundiatapost' ), 'text', $subscribe ),
				'button_secondary' => array( __( 'Founding subscriber button', 'sundiatapost' ), 'text', __( 'Become a Founding Subscriber', 'sundiatapost' ) ),
			),
		),
		'intro'    => array(
			'label'  => __( 'Introduction', 'sundiatapost' ),
			'fields' => array(
				'kicker'  => array( __( 'Small label', 'sundiatapost' ), 'text', __( 'About Sovereignty Call', 'sundiatapost' ) ),
				'heading' => array( __( 'Heading', 'sundiatapost' ), 'text', __( 'A Premium Intellectual Publication', 'sundiatapost' ) ),
				'body'    => array( __( 'Text', 'sundiatapost' ), 'html', "<p>The questions confronting states and societies today demand more than news reports, fleeting commentary and conventional political analysis. They require sustained intellectual engagement, original thinking and deeper interrogation of the forces shaping political order, statehood and sovereignty.</p>\n<p>Sovereignty Call is Sundiata Post&rsquo;s premium intellectual publishing initiative, created to provide that space.</p>\n<p>Published monthly, Sovereignty Call will bring together original contributions examining the changing character of sovereignty, the challenges of statehood, the exercise of political authority and the forces reshaping Nigeria, Africa and the Global South.</p>\n<p>It is designed for readers who want to go beyond the headlines: policymakers, scholars, researchers, diplomats, development professionals, institutional leaders and intellectually curious individuals interested in understanding the deeper forces shaping our world.</p>" ),
			),
		),
		'lead'     => array(
			'label'       => __( 'Lead & featured essays', 'sundiatapost' ),
			'description' => __( 'The essays themselves come from your posts: the newest sticky post leads, followed by the three newest posts.', 'sundiatapost' ),
			'fields'      => array(
				'lead_kicker'      => array( __( 'Lead essay: small label', 'sundiatapost' ), 'text', __( 'The Lead', 'sundiatapost' ) ),
				'lead_heading'     => array( __( 'Lead essay: heading', 'sundiatapost' ), 'text', __( 'Lead Essay', 'sundiatapost' ) ),
				'featured_kicker'  => array( __( 'Featured essays: small label', 'sundiatapost' ), 'text', __( 'Homepage Dispatches', 'sundiatapost' ) ),
				'featured_heading' => array( __( 'Featured essays: heading', 'sundiatapost' ), 'text', __( 'Featured Essays & Briefings', 'sundiatapost' ) ),
				'archive_link'     => array( __( 'Archive link', 'sundiatapost' ), 'text', __( 'View Editions Archive', 'sundiatapost' ) ),
				'empty_kicker'     => array( __( 'No posts yet: small label', 'sundiatapost' ), 'text', __( 'Coming Soon', 'sundiatapost' ) ),
				'empty_heading'    => array( __( 'No posts yet: heading', 'sundiatapost' ), 'text', __( 'The Inaugural Edition arrives 25 January 2027', 'sundiatapost' ) ),
				'empty_text'       => array( __( 'No posts yet: text', 'sundiatapost' ), 'text', __( 'Subscribe now to receive the lead essay and every edition the day it is released.', 'sundiatapost' ) ),
				'empty_button'     => array( __( 'No posts yet: button', 'sundiatapost' ), 'text', $subscribe ),
			),
		),
		'overview' => array(
			'label'  => __( 'Why Sovereignty Call & calendar', 'sundiatapost' ),
			'fields' => array(
				'why_kicker'  => array( __( 'Left card: small label', 'sundiatapost' ), 'text', __( 'Our Purpose', 'sundiatapost' ) ),
				'why_heading' => array( __( 'Left card: heading', 'sundiatapost' ), 'text', __( 'Why Sovereignty Call?', 'sundiatapost' ) ),
				'why_body'    => array( __( 'Left card: text', 'sundiatapost' ), 'html', "<p>News is freely available. But original knowledge, rigorous analysis and sustained intellectual engagement require investment.</p>\n<p>Sovereignty Call offers a carefully curated monthly publication built around original contributions, distinctive perspectives and enduring questions. Its purpose is not to follow the daily news cycle but to examine the structures, ideas and developments that shape political and sovereign realities.</p>\n<p>Each edition will contribute to a continuing intellectual conversation about the meaning, practice and future of sovereignty.</p>" ),
				'cal_kicker'  => array( __( 'Right card: small label', 'sundiatapost' ), 'text', __( 'The Publishing Calendar', 'sundiatapost' ) ),
				'cal_heading' => array( __( 'Right card: heading', 'sundiatapost' ), 'text', __( 'Twelve Editions Annually', 'sundiatapost' ) ),
				'cal_body'    => array( __( 'Right card: text', 'sundiatapost' ), 'html', "<p>Sovereignty Call will publish twelve editions annually.</p>\n<ul>\n<li>January to November: 25th of each month.</li>\n<li>December: 18th, in consideration of the Christmas season.</li>\n</ul>\n<p>The inaugural edition is scheduled for <strong>25 January 2027</strong>.</p>" ),
			),
		),
		'benefits' => array(
			'label'  => __( 'What subscribers receive', 'sundiatapost' ),
			'fields' => array(
				'kicker'      => array( __( 'Small label', 'sundiatapost' ), 'text', __( 'Subscriber Entitlements', 'sundiatapost' ) ),
				'heading'     => array( __( 'Heading', 'sundiatapost' ), 'text', __( 'What Subscribers Receive', 'sundiatapost' ) ),
				'card1_title' => array( __( 'Card 1: title', 'sundiatapost' ), 'text', __( 'Online & PDF Editions', 'sundiatapost' ) ),
				'card1_text'  => array( __( 'Card 1: text', 'sundiatapost' ), 'text', __( 'Read every edition directly on the platform or download the subscriber-only formatted PDF for offline study.', 'sundiatapost' ) ),
				'card2_title' => array( __( 'Card 2: title', 'sundiatapost' ), 'text', __( 'Full Publication Archive', 'sundiatapost' ) ),
				'card2_text'  => array( __( 'Card 2: text', 'sundiatapost' ), 'text', __( 'Search and revisit every past edition, research dossier, and reference brief while your subscription is active.', 'sundiatapost' ) ),
				'card3_title' => array( __( 'Card 3: title', 'sundiatapost' ), 'text', __( 'Founding Subscriber Privileges', 'sundiatapost' ) ),
				'card3_text'  => array( __( 'Card 3: text', 'sundiatapost' ), 'text', __( 'Founding subscribers receive a personalized downloadable PDF certificate, unique membership number, and a 3-year rate lock.', 'sundiatapost' ) ),
			),
		),
		'founding' => array(
			'label'       => __( 'Founding subscribers', 'sundiatapost' ),
			'description' => __( 'The seats-left badge, founding members list and certificate check come from the PressPaywall plugin.', 'sundiatapost' ),
			'fields'      => array(
				'kicker'  => array( __( 'Small label', 'sundiatapost' ), 'text', __( 'Pre-publication Campaign • 150 Founding Subscribers', 'sundiatapost' ) ),
				'heading' => array( __( 'Heading', 'sundiatapost' ), 'text', __( 'Become a Founding Subscriber', 'sundiatapost' ) ),
				'body'    => array( __( 'Text and prices', 'sundiatapost' ), 'html', "<p>We are opening a pre-publication subscription campaign to recruit our first 150 founding subscribers.</p>\n<p>This is an opportunity to secure access to the inaugural year of Sovereignty Call and become part of an emerging community committed to serious intellectual engagement with questions of sovereignty, statehood and political order.</p>\n<h4>Annual Subscription</h4>\n<ul>\n<li>Individual subscribers in Nigeria: &#8358;50,000</li>\n<li>International individual subscribers: US$50</li>\n<li>Nigerian institutional subscribers: &#8358;50,000 per seat</li>\n</ul>" ),
				'button'  => array( __( 'Subscribe button (hidden for subscribers)', 'sundiatapost' ), 'text', $subscribe ),
			),
		),
		'closing'  => array(
			'label'  => __( 'Closing statement', 'sundiatapost' ),
			'fields' => array(
				'kicker'  => array( __( 'Small label', 'sundiatapost' ), 'text', __( 'From News to Enduring Knowledge', 'sundiatapost' ) ),
				'heading' => array( __( 'Heading', 'sundiatapost' ), 'text', __( 'Beyond the Headlines. Into the Questions That Matter.', 'sundiatapost' ) ),
				'body'    => array( __( 'Text', 'sundiatapost' ), 'html', "<p>Sovereignty Call represents a new chapter in Sundiata Post&rsquo;s evolution from a digital news platform into a media, intelligence and knowledge institution.</p>\n<p>We believe that the future belongs not only to those who report events but also to those who investigate, interpret, document and preserve the knowledge needed to understand them.</p>\n<p>Sovereignty Call is an expression of that conviction.</p>\n<p><strong>Subscribe. Engage. Be part of the conversation.</strong></p>\n<p><em>From News to Enduring Knowledge.</em></p>" ),
				'button'  => array( __( 'Subscribe button (hidden for subscribers)', 'sundiatapost' ), 'text', $subscribe ),
			),
		),
		'faq'      => array(
			'label'  => __( 'FAQ & contact', 'sundiatapost' ),
			'fields' => array(
				'faq_kicker'      => array( __( 'FAQ: small label', 'sundiatapost' ), 'text', __( 'Frequently Asked Questions', 'sundiatapost' ) ),
				'faq_heading'     => array( __( 'FAQ: heading', 'sundiatapost' ), 'text', __( 'Subscription & Access', 'sundiatapost' ) ),
				'faq_body'        => array( __( 'FAQ: questions and answers', 'sundiatapost' ), 'html', "<p><strong>When does the inaugural edition launch?</strong><br>25 January 2027, followed by editions on the 25th of each month from January to November, and on 18 December.</p>\n<p><strong>Can I pay in Naira or US Dollars?</strong><br>Yes. Subscribers in Nigeria pay in Naira; international subscribers pay in US dollars.</p>\n<p><strong>Can active subscribers download PDFs?</strong><br>Yes. Each edition includes a protected PDF download available only to active subscribers.</p>" ),
				'contact_kicker'  => array( __( 'Contact: small label', 'sundiatapost' ), 'text', __( 'Subscription Assistance', 'sundiatapost' ) ),
				'contact_heading' => array( __( 'Contact: heading', 'sundiatapost' ), 'text', __( 'Contact & Institutional Inquiries', 'sundiatapost' ) ),
				'contact_text'    => array( __( 'Contact: text before the email address', 'sundiatapost' ), 'text', __( 'For subscription support, founding subscriber verification, or institutional subscriptions, write to the membership desk at', 'sundiatapost' ) ),
				'search_label'    => array( __( 'Search box label', 'sundiatapost' ), 'text', __( 'Search the archive', 'sundiatapost' ) ),
			),
		),
	);

	return $sections;
}

/** Theme mod name of a homepage field. */
function sp_home_mod( $section, $field ) {
	return 'sp_home_' . $section . '_' . $field;
}

/** A homepage field's raw value: the saved text, or the default. */
function sp_home_value( $section, $field ) {
	$sections = sp_home_sections();
	$default  = isset( $sections[ $section ]['fields'][ $field ] ) ? $sections[ $section ]['fields'][ $field ][2] : '';
	return (string) get_theme_mod( sp_home_mod( $section, $field ), $default );
}

/** Print a one-line homepage field, escaped. */
function sp_home_text( $section, $field ) {
	echo esc_html( sp_home_value( $section, $field ) );
}

/** Print a paragraphs field: safe HTML, with paragraphs added to plain lines. */
function sp_home_html( $section, $field ) {
	echo wpautop( wp_kses_post( sp_home_value( $section, $field ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses-filtered.
}

/* --------------------------------------------------------------------------
 * Homepage layout: which sections show, and in what order
 * ------------------------------------------------------------------------ */

/**
 * Parse a layout string such as "hero,intro,!lead,..." ("!" = hidden) into
 * array( key => visible ). Unknown keys are dropped; sections the string leaves
 * out are added, visible, in their default position at the end.
 */
function sp_home_parse_layout( $value ) {
	$known  = array_keys( sp_home_sections() );
	$layout = array();
	foreach ( explode( ',', (string) $value ) as $item ) {
		$item    = trim( $item );
		$visible = ( 0 !== strpos( $item, '!' ) );
		$key     = ltrim( $item, '!' );
		if ( in_array( $key, $known, true ) && ! isset( $layout[ $key ] ) ) {
			$layout[ $key ] = $visible;
		}
	}
	foreach ( $known as $key ) {
		if ( ! isset( $layout[ $key ] ) ) {
			$layout[ $key ] = true;
		}
	}
	return $layout;
}

/** Turn a parsed layout back into its string form. */
function sp_home_layout_string( $layout ) {
	$items = array();
	foreach ( $layout as $key => $visible ) {
		$items[] = ( $visible ? '' : '!' ) . $key;
	}
	return implode( ',', $items );
}

/** Sanitize callback for the layout setting. */
function sp_home_sanitize_layout( $value ) {
	return sp_home_layout_string( sp_home_parse_layout( $value ) );
}

/** The homepage sections to show, in order. */
function sp_home_visible_sections() {
	$default = sp_home_layout_string( array_fill_keys( array_keys( sp_home_sections() ), true ) );
	$layout  = sp_home_parse_layout( get_theme_mod( 'sp_home_layout', $default ) );
	return array_keys( array_filter( $layout ) );
}

/**
 * Extra padding classes for a homepage section: the first section under the hero gets
 * sp-section--first and the last section gets sp-section--last, whatever the order.
 * Returns array( 'first' => bool, 'last' => bool ).
 */
function sp_home_edges( $section ) {
	$content = array_values( array_diff( sp_home_visible_sections(), array( 'hero' ) ) );
	return array(
		'first' => $content && $content[0] === $section,
		'last'  => $content && end( $content ) === $section,
	);
}

/** sp_home_edges() as a class string, for sections that are a single <section>. */
function sp_home_edge_class( $section ) {
	$edges = sp_home_edges( $section );
	return ( $edges['first'] ? ' sp-section--first' : '' ) . ( $edges['last'] ? ' sp-section--last' : '' );
}

/** Print one homepage section from template-parts/home/. */
function sp_home_render_section( $section ) {
	get_template_part( 'template-parts/home/' . $section );
}

/* --------------------------------------------------------------------------
 * Design: colours, fonts, width, spacing, corners
 * ------------------------------------------------------------------------ */

/** Design settings: key => array( label, default ). Colours are hex. */
function sp_design_colors() {
	return array(
		'sp_color_primary'    => array( __( 'Brand colour (navy)', 'sundiatapost' ), '#0d3464' ),
		'sp_color_accent'     => array( __( 'Accent colour (red)', 'sundiatapost' ), '#b12c1e' ),
		'sp_color_background' => array( __( 'Page background', 'sundiatapost' ), '#f7f8fa' ),
		'sp_color_text'       => array( __( 'Text colour', 'sundiatapost' ), '#131c28' ),
	);
}

function sp_design_fonts() {
	return array(
		'bitter'  => array( 'Bitter (serif)', '"Bitter", Georgia, serif' ),
		'poppins' => array( 'Poppins (sans-serif)', '"Poppins", system-ui, -apple-system, "Segoe UI", sans-serif' ),
		'georgia' => array( 'Georgia (classic serif)', 'Georgia, "Times New Roman", serif' ),
		'system'  => array( __( 'System font (device default)', 'sundiatapost' ), 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif' ),
	);
}

function sp_design_choices() {
	return array(
		'sp_page_width'      => array(
			'label'   => __( 'Page width', 'sundiatapost' ),
			'default' => '1440',
			'choices' => array(
				'1080' => __( 'Narrow (1080px)', 'sundiatapost' ),
				'1280' => __( 'Standard (1280px)', 'sundiatapost' ),
				'1440' => __( 'Wide (1440px)', 'sundiatapost' ),
			),
		),
		'sp_section_spacing' => array(
			'label'   => __( 'Space between sections', 'sundiatapost' ),
			'default' => 'spacious',
			'choices' => array(
				'compact'  => __( 'Compact', 'sundiatapost' ),
				'standard' => __( 'Standard', 'sundiatapost' ),
				'spacious' => __( 'Spacious', 'sundiatapost' ),
			),
		),
		'sp_corner_style'    => array(
			'label'   => __( 'Corners on cards and buttons', 'sundiatapost' ),
			'default' => 'standard',
			'choices' => array(
				'square'   => __( 'Square', 'sundiatapost' ),
				'standard' => __( 'Slightly rounded', 'sundiatapost' ),
				'rounded'  => __( 'Rounded', 'sundiatapost' ),
			),
		),
	);
}

/**
 * Spacing and corner presets, in px. The 'standard' values match style.css.
 * Spacing: array( section padding, extra padding above the first section, below the last ).
 */
function sp_design_presets() {
	return array(
		'spacing' => array(
			'compact'  => array( 20, 32, 48 ),
			'standard' => array( 32, 48, 64 ),
			'spacious' => array( 48, 64, 96 ),
		),
		'corners' => array(
			'square'   => array( 0, 0 ),
			'standard' => array( 6, 8 ),
			'rounded'  => array( 12, 16 ),
		),
	);
}

/** Mix a hex colour with white (amount > 0) or black (amount < 0). Amount is -1..1. */
function sp_mix_color( $hex, $amount ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$target = $amount > 0 ? 255 : 0;
	$amount = abs( $amount );
	$out    = '#';
	foreach ( str_split( $hex, 2 ) as $part ) {
		$c    = hexdec( $part );
		$out .= sprintf( '%02x', (int) round( $c + ( $target - $c ) * $amount ) );
	}
	return $out;
}

/**
 * CSS custom properties for the saved design. Only values that differ from style.css
 * are written: by default that is the wide page and spacious section spacing.
 */
function sp_design_css() {
	$colors = sp_design_colors();
	$vars   = array();

	$primary = sanitize_hex_color( get_theme_mod( 'sp_color_primary', $colors['sp_color_primary'][1] ) );
	if ( $primary && strtolower( $primary ) !== $colors['sp_color_primary'][1] ) {
		$vars['--sp-navy']                 = $primary;
		$vars['--sp-primary']              = $primary;
		$vars['--sp-primary-20']           = sp_mix_color( $primary, -0.25 );
		$vars['--sp-navy-deep']            = sp_mix_color( $primary, -0.55 );
		$vars['--sp-primary-30']           = sp_mix_color( $primary, 0.12 );
		$vars['--sp-primary-90']           = sp_mix_color( $primary, 0.85 );
		$vars['--sp-primary-container']    = sp_mix_color( $primary, 0.85 );
		$vars['--sp-on-primary-container'] = sp_mix_color( $primary, -0.7 );
	}

	$accent = sanitize_hex_color( get_theme_mod( 'sp_color_accent', $colors['sp_color_accent'][1] ) );
	if ( $accent && strtolower( $accent ) !== $colors['sp_color_accent'][1] ) {
		$vars['--sp-secondary']              = $accent;
		$vars['--sp-vermilion']              = sp_mix_color( $accent, 0.15 );
		$vars['--sp-secondary-50']           = sp_mix_color( $accent, 0.15 );
		$vars['--sp-secondary-container']    = sp_mix_color( $accent, 0.92 );
		$vars['--sp-on-secondary-container'] = sp_mix_color( $accent, -0.75 );
	}

	$background = sanitize_hex_color( get_theme_mod( 'sp_color_background', $colors['sp_color_background'][1] ) );
	if ( $background && strtolower( $background ) !== $colors['sp_color_background'][1] ) {
		$vars['--sp-surface'] = $background;
	}

	$text = sanitize_hex_color( get_theme_mod( 'sp_color_text', $colors['sp_color_text'][1] ) );
	if ( $text && strtolower( $text ) !== $colors['sp_color_text'][1] ) {
		$vars['--sp-on-surface'] = $text;
	}

	$fonts   = sp_design_fonts();
	$heading = get_theme_mod( 'sp_font_heading', 'bitter' );
	if ( 'bitter' !== $heading && isset( $fonts[ $heading ] ) ) {
		$vars['--sp-font-display'] = $fonts[ $heading ][1];
	}
	$body = get_theme_mod( 'sp_font_body', 'poppins' );
	if ( 'poppins' !== $body && isset( $fonts[ $body ] ) ) {
		$vars['--sp-font-body'] = $fonts[ $body ][1];
	}

	$presets = sp_design_presets();
	$spacing = get_theme_mod( 'sp_section_spacing', 'spacious' );
	if ( 'standard' !== $spacing && isset( $presets['spacing'][ $spacing ] ) ) {
		$vars['--sp-section-gap'] = $presets['spacing'][ $spacing ][0] . 'px';
		$vars['--sp-section']     = $presets['spacing'][ $spacing ][1] . 'px';
		$vars['--sp-section-lg']  = $presets['spacing'][ $spacing ][2] . 'px';
	}
	$corners = get_theme_mod( 'sp_corner_style', 'standard' );
	if ( 'standard' !== $corners && isset( $presets['corners'][ $corners ] ) ) {
		$vars['--sp-radius-sm'] = $presets['corners'][ $corners ][0] . 'px';
		$vars['--sp-radius']    = $presets['corners'][ $corners ][1] . 'px';
	}

	$css = '';
	if ( $vars ) {
		$css .= ':root{';
		foreach ( $vars as $name => $value ) {
			$css .= $name . ':' . $value . ';';
		}
		$css .= '}';
	}

	$width = (string) get_theme_mod( 'sp_page_width', '1440' );
	if ( '1280' !== $width && in_array( $width, array( '1080', '1440' ), true ) ) {
		$css .= '.sp-container{max-width:' . (int) $width . 'px;}';
	}

	return $css;
}

/** Add the design CSS after the theme stylesheet. */
function sp_design_enqueue() {
	$css = sp_design_css();
	if ( '' !== $css ) {
		wp_add_inline_style( 'sundiatapost-style', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'sp_design_enqueue', 20 );

/* --------------------------------------------------------------------------
 * Customizer registration
 * ------------------------------------------------------------------------ */

/** Sanitize a choice against a list of allowed keys. */
function sp_sanitize_choice( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();
	return array_key_exists( $value, $choices ) ? $value : $setting->default;
}

function sp_customize_editor( $wp_customize ) {
	require_once get_template_directory() . '/inc/class-sp-layout-control.php';

	/* ---- Design panel ---- */
	$wp_customize->add_panel( 'sp_design', array(
		'title'       => __( 'Sundiata Post Design', 'sundiatapost' ),
		'description' => __( 'Colours, fonts and layout for the whole site. Changes show in the preview straight away and go live when you press Publish.', 'sundiatapost' ),
		'priority'    => 25,
	) );

	$wp_customize->add_section( 'sp_design_colors', array(
		'title' => __( 'Colours', 'sundiatapost' ),
		'panel' => 'sp_design',
	) );
	foreach ( sp_design_colors() as $id => $color ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $color[1],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
			'label'   => $color[0],
			'section' => 'sp_design_colors',
		) ) );
	}

	$wp_customize->add_section( 'sp_design_fonts', array(
		'title'       => __( 'Fonts', 'sundiatapost' ),
		'description' => __( 'All fonts are bundled with the theme or built into the device, so no outside font service is used.', 'sundiatapost' ),
		'panel'       => 'sp_design',
	) );
	$font_choices = wp_list_pluck( sp_design_fonts(), 0 );
	foreach ( array(
		'sp_font_heading' => array( __( 'Headings', 'sundiatapost' ), 'bitter' ),
		'sp_font_body'    => array( __( 'Body text', 'sundiatapost' ), 'poppins' ),
	) as $id => $font ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $font[1],
			'sanitize_callback' => 'sp_sanitize_choice',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $font[0],
			'section' => 'sp_design_fonts',
			'type'    => 'select',
			'choices' => $font_choices,
		) );
	}

	$wp_customize->add_section( 'sp_design_layout', array(
		'title' => __( 'Layout', 'sundiatapost' ),
		'panel' => 'sp_design',
	) );
	foreach ( sp_design_choices() as $id => $choice ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $choice['default'],
			'sanitize_callback' => 'sp_sanitize_choice',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $choice['label'],
			'section' => 'sp_design_layout',
			'type'    => 'radio',
			'choices' => $choice['choices'],
		) );
	}

	/* ---- Homepage panel ---- */
	$wp_customize->add_panel( 'sp_homepage', array(
		'title'           => __( 'Homepage', 'sundiatapost' ),
		'description'     => __( 'Show, hide and reorder the homepage sections, and edit their text. The preview shows the homepage.', 'sundiatapost' ),
		'priority'        => 26,
		'active_callback' => '__return_true',
	) );

	$wp_customize->add_section( 'sp_home_layout', array(
		'title'       => __( 'Sections & order', 'sundiatapost' ),
		'description' => __( 'Untick a section to hide it. Drag sections, or use the arrows, to change their order.', 'sundiatapost' ),
		'panel'       => 'sp_homepage',
		'priority'    => 1,
	) );
	$wp_customize->add_setting( 'sp_home_layout', array(
		'default'           => sp_home_layout_string( array_fill_keys( array_keys( sp_home_sections() ), true ) ),
		'sanitize_callback' => 'sp_home_sanitize_layout',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new SP_Layout_Control( $wp_customize, 'sp_home_layout', array(
		'label'    => __( 'Homepage sections', 'sundiatapost' ),
		'section'  => 'sp_home_layout',
		'sections' => wp_list_pluck( sp_home_sections(), 'label' ),
	) ) );

	$priority = 10;
	foreach ( sp_home_sections() as $section => $info ) {
		$section_id = 'sp_home_section_' . $section;
		$wp_customize->add_section( $section_id, array(
			'title'       => $info['label'],
			'description' => isset( $info['description'] ) ? $info['description'] : '',
			'panel'       => 'sp_homepage',
			'priority'    => $priority++,
		) );

		$setting_ids = array();
		foreach ( $info['fields'] as $field => $def ) {
			$id            = sp_home_mod( $section, $field );
			$setting_ids[] = $id;
			$wp_customize->add_setting( $id, array(
				'default'           => $def[2],
				'sanitize_callback' => 'html' === $def[1] ? 'wp_kses_post' : 'sanitize_text_field',
				'transport'         => 'postMessage',
			) );
			$wp_customize->add_control( $id, array(
				'label'       => $def[0],
				'section'     => $section_id,
				'type'        => 'html' === $def[1] ? 'textarea' : 'text',
				'description' => 'html' === $def[1] ? __( 'Paragraphs are kept. You can use <strong>bold</strong>, <em>italics</em>, links and lists.', 'sundiatapost' ) : '',
				'input_attrs' => 'html' === $def[1] ? array( 'rows' => 10 ) : array(),
			) );
		}

		// Redraw just this section when its text changes, instead of reloading the page.
		if ( isset( $wp_customize->selective_refresh ) ) {
			$wp_customize->selective_refresh->add_partial( 'sp_home_partial_' . $section, array(
				'selector'            => '[data-sp-home="' . $section . '"]',
				'settings'            => $setting_ids,
				'container_inclusive' => true,
				'render_callback'     => function () use ( $section ) {
					sp_home_render_section( $section );
				},
				'fallback_refresh'    => true,
			) );
		}
	}
}
add_action( 'customize_register', 'sp_customize_editor' );

/** Live preview for the design settings (colours, fonts, layout) without reloading. */
function sp_customize_preview_js() {
	$dir = get_template_directory();
	wp_enqueue_script( 'sundiatapost-customize-preview', get_template_directory_uri() . '/assets/js/customize-preview.js', array( 'customize-preview' ), (string) filemtime( $dir . '/assets/js/customize-preview.js' ), true );
	wp_localize_script( 'sundiatapost-customize-preview', 'spDesign', array(
		'colors'  => array_map( function ( $c ) { return $c[1]; }, sp_design_colors() ),
		'fonts'   => array_map( function ( $f ) { return $f[1]; }, sp_design_fonts() ),
		'presets' => sp_design_presets(),
	) );
}
add_action( 'customize_preview_init', 'sp_customize_preview_js' );

/** Scripts for the layout control in the Customizer sidebar. */
function sp_customize_controls_js() {
	$dir = get_template_directory();
	wp_enqueue_script( 'sundiatapost-customize-controls', get_template_directory_uri() . '/assets/js/customize-controls.js', array( 'customize-controls', 'jquery-ui-sortable' ), (string) filemtime( $dir . '/assets/js/customize-controls.js' ), true );
	wp_enqueue_style( 'sundiatapost-customize-controls', get_template_directory_uri() . '/assets/css/customize-controls.css', array(), (string) filemtime( $dir . '/assets/css/customize-controls.css' ) );
}
add_action( 'customize_controls_enqueue_scripts', 'sp_customize_controls_js' );

/**
 * Opening the Homepage panel should show the homepage in the preview.
 */
function sp_customize_homepage_preview_url() {
	?>
	<script>
	( function ( api ) {
		api.bind( 'ready', function () {
			api.panel( 'sp_homepage', function ( panel ) {
				panel.expanded.bind( function ( open ) {
					if ( open && api.previewer.previewUrl() !== <?php echo wp_json_encode( home_url( '/' ) ); ?> ) {
						api.previewer.previewUrl.set( <?php echo wp_json_encode( home_url( '/' ) ); ?> );
					}
				} );
			} );
		} );
	} )( wp.customize );
	</script>
	<?php
}
add_action( 'customize_controls_print_footer_scripts', 'sp_customize_homepage_preview_url' );
