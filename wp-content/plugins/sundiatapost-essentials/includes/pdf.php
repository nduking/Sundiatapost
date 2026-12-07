<?php
/**
 * "Download PDF" for articles: a branded PDF of the full essay, for active subscribers only.
 *
 * Link: {permalink}?sp_pdf={post_id}. Readers without an active subscription are sent to the
 * subscribe page. Built with the bundled dompdf library (vendor/dompdf, LGPL-2.1).
 *
 * The theme shows the button through sp_pdf_url() / sp_user_can_download_pdf() when this plugin is active.
 *
 * @package sundiatapost-essentials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Download link for a post's PDF. */
function sp_pdf_url( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	return add_query_arg( 'sp_pdf', $post_id, get_permalink( $post_id ) );
}

/** Active subscribers (and staff who can edit the post) may download it. */
function sp_user_can_download_pdf( $post_id ) {
	if ( current_user_can( 'edit_post', $post_id ) ) {
		return true;
	}
	if ( ! is_user_logged_in() ) {
		return false;
	}
	// The check lives on PressPaywall_Paywall in current versions, on PressPaywall_B2B in older ones.
	foreach ( array( 'PressPaywall_Paywall', 'PressPaywall_B2B' ) as $class ) {
		if ( class_exists( $class ) && method_exists( $class, 'user_has_active_access' ) ) {
			return (bool) call_user_func( array( $class, 'user_has_active_access' ), get_current_user_id() );
		}
	}
	return false;
}

/**
 * Serve ?sp_pdf={id}. Runs before the paywall's view metering so a download doesn't count as a read.
 */
function sp_handle_pdf_request() {
	if ( empty( $_GET['sp_pdf'] ) ) {
		return;
	}
	$post = get_post( absint( $_GET['sp_pdf'] ) );
	if ( ! $post || 'publish' !== $post->post_status || ! 'post' === $post->post_type || post_password_required( $post ) ) {
		return; // Not a downloadable article: let WordPress show whatever it normally would.
	}

	nocache_headers();
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}

	if ( ! sp_user_can_download_pdf( $post->ID ) ) {
		wp_safe_redirect( add_query_arg( 'sp_notice', 'pdf', spe_pricing_url() ) );
		exit;
	}

	sp_stream_article_pdf( $post );
	exit;
}
add_action( 'template_redirect', 'sp_handle_pdf_request', 0 );

/** Local file path for an uploads URL (so dompdf never fetches over the network). */
function sp_pdf_local_path( $url ) {
	$uploads = wp_get_upload_dir();
	$url     = preg_replace( '#^https?:#i', '', (string) $url );
	$base    = preg_replace( '#^https?:#i', '', $uploads['baseurl'] );
	if ( 0 === strpos( $url, $base ) ) {
		$path = $uploads['basedir'] . substr( $url, strlen( $base ) );
		$path = strtok( $path, '?' );
		return file_exists( $path ) ? $path : '';
	}
	return '';
}

/**
 * Article body for the PDF: full content (the reader is entitled), with anything a PDF can't
 * hold removed, and images pointed at local files.
 */
function sp_pdf_article_html( $post ) {
	$GLOBALS['post'] = $post;
	setup_postdata( $post );

	// Access was checked above, so render the complete essay without the paywall's truncation.
	$paywall_filter = null;
	if ( class_exists( 'PressPaywall' ) ) {
		$plugin = PressPaywall::get_instance();
		if ( ! empty( $plugin->paywall ) ) {
			$paywall_filter = array( $plugin->paywall, 'filter_content' );
			remove_filter( 'the_content', $paywall_filter, 99 );
		}
	}
	$html = apply_filters( 'the_content', $post->post_content );
	if ( $paywall_filter ) {
		add_filter( 'the_content', $paywall_filter, 99 );
	}

	// Remove <style>/<script> blocks with their contents first (galleries add a <style> block);
	// wp_kses_post alone would strip the tags but leave their text in the PDF.
	$html = preg_replace( '#<(style|script|noscript)\b[^>]*>.*?</\1>#is', '', $html );
	$html = wp_kses_post( $html ); // drops iframes, forms, embeds and other tags a PDF can't hold

	// Images: local uploads only; remote images are left out (dompdf runs with remote access off).
	$html = preg_replace_callback( '#<img\b[^>]*>#i', function ( $m ) {
		if ( ! preg_match( '#\ssrc=["\']([^"\']+)["\']#i', $m[0], $src ) ) {
			return '';
		}
		$path = sp_pdf_local_path( $src[1] );
		if ( '' === $path ) {
			return '';
		}
		$alt   = preg_match( '#\salt=["\']([^"\']*)["\']#i', $m[0], $a ) ? $a[1] : '';
		// Keep the alignment classes (alignleft/alignright/aligncenter) so the layout survives.
		$class = preg_match( '#\sclass=["\']([^"\']*)["\']#i', $m[0], $c ) ? implode( ' ', array_intersect( preg_split( '/\s+/', $c[1] ), array( 'alignleft', 'alignright', 'aligncenter', 'alignnone' ) ) ) : '';
		return '<img src="' . esc_attr( $path ) . '" alt="' . esc_attr( $alt ) . '"' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>';
	}, $html );

	wp_reset_postdata();
	return $html;
}

/** Build and send the PDF. */
function sp_stream_article_pdf( $post ) {
	require_once SPE_DIR . 'vendor/dompdf/autoload.inc.php';

	$uploads   = wp_get_upload_dir();
	$cache_dir = trailingslashit( $uploads['basedir'] ) . 'sundiatapost-pdf-fonts';
	if ( ! is_dir( $cache_dir ) ) {
		wp_mkdir_p( $cache_dir );
	}
	$font_dir = untrailingslashit( SPE_DIR . 'fonts' );

	$cat     = spe_primary_category( $post->ID );
	$edition = spe_edition_label( $post->ID );
	$thumb   = '';
	if ( has_post_thumbnail( $post ) ) {
		$src   = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'large' ); // uncropped
		$thumb = $src ? sp_pdf_local_path( $src[0] ) : '';
	}
	$caption = has_post_thumbnail( $post ) ? wp_get_attachment_caption( get_post_thumbnail_id( $post ) ) : '';
	$reader  = wp_get_current_user();
	$body    = sp_pdf_article_html( $post );

	ob_start();
	?>
<!doctype html>
<html><head><meta charset="utf-8">
<style>
@font-face { font-family: 'Bitter'; font-weight: 700; src: url('<?php echo esc_attr( $font_dir ); ?>/Bitter-Bold.ttf'); }
@font-face { font-family: 'Bitter'; font-weight: 600; src: url('<?php echo esc_attr( $font_dir ); ?>/Bitter-SemiBold.ttf'); }
@font-face { font-family: 'Poppins'; font-weight: 400; src: url('<?php echo esc_attr( $font_dir ); ?>/Poppins-Regular.ttf'); }
@font-face { font-family: 'Poppins'; font-weight: 400; font-style: italic; src: url('<?php echo esc_attr( $font_dir ); ?>/Poppins-Italic.ttf'); }
@font-face { font-family: 'Poppins'; font-weight: 600; src: url('<?php echo esc_attr( $font_dir ); ?>/Poppins-SemiBold.ttf'); }
@font-face { font-family: 'Poppins'; font-weight: 700; src: url('<?php echo esc_attr( $font_dir ); ?>/Poppins-Bold.ttf'); }
@page { margin: 22mm 20mm 24mm 20mm; }
body { font-family: 'Poppins', 'DejaVu Sans', sans-serif; font-size: 10.5pt; line-height: 1.4; color: #3E4754; }
.masthead { border-bottom: 1px solid #DAE3F3; padding-bottom: 8pt; margin-bottom: 18pt; }
.masthead td { vertical-align: middle; }
.dot { display: inline-block; width: 7pt; height: 7pt; background: #DC4B39; border-radius: 4pt; }
.brand { font-weight: 600; color: #131C28; font-size: 10pt; }
.logo-cell { width: 1%; padding-right: 6pt; white-space: nowrap; }
.logo { display: block; height: 26pt; width: auto; }
.pub { font-family: 'Bitter', serif; font-weight: 600; color: #0D3464; font-size: 11pt; padding-left: 6pt; border-left: 1px solid #DAE3F3; }
.edition { text-align: right; font-size: 7.5pt; font-weight: 700; letter-spacing: 0.8pt; color: #410002; text-transform: uppercase; }
.edition span { background: #FFEDEA; padding: 2pt 5pt; }
.kicker { font-size: 7.5pt; font-weight: 700; letter-spacing: 0.8pt; text-transform: uppercase; color: #B12C1E; margin: 0 0 4pt; }
h1 { font-family: 'Bitter', serif; font-weight: 700; font-size: 24pt; line-height: 1.18; color: #0D3464; margin: 0 0 8pt; }
.dek { font-size: 11.5pt; line-height: 1.35; color: #3E4754; margin: 0 0 12pt; }
.byline { border-top: 1px solid #DAE3F3; border-bottom: 1px solid #DAE3F3; padding: 6pt 0; margin-bottom: 16pt; font-size: 9pt; color: #565F6D; }
.byline strong { color: #131C28; font-weight: 600; }
.figure { margin: 0 0 4pt; }
.figure img { width: 100%; }
.caption { font-size: 8pt; color: #565F6D; margin: 0 0 16pt; }
.content p { margin: 0 0 10pt; }
.content h2 { font-family: 'Bitter', serif; font-weight: 700; font-size: 15pt; line-height: 1.3; color: #0D3464; margin: 16pt 0 8pt; page-break-after: avoid; page-break-inside: avoid; }
.content h3 { font-family: 'Bitter', serif; font-weight: 600; font-size: 12.5pt; color: #0D3464; margin: 14pt 0 6pt; page-break-after: avoid; page-break-inside: avoid; }
.content blockquote { background: #F1F4F9; margin: 12pt 0; padding: 12pt 16pt; page-break-inside: avoid; }
.content blockquote p { font-family: 'Bitter', serif; font-weight: 600; font-size: 12.5pt; line-height: 1.4; color: #0D3464; margin: 0 0 4pt; }
.content blockquote cite { font-style: normal; font-size: 8pt; color: #565F6D; }
.content a { color: #0D3464; }
.content img { max-width: 100%; margin: 6pt 0; }
.content figcaption { font-size: 8pt; color: #565F6D; }
.content ul, .content ol { margin: 0 0 10pt 14pt; padding: 0; }
.content li { margin-bottom: 4pt; }
.content table { width: 100%; border-collapse: collapse; margin: 8pt 0 12pt; font-size: 9pt; }
.content blockquote p + p { margin-top: 4pt; }
.content .wp-block-pullquote { background: none; border-top: 2pt solid #DC4B39; border-bottom: 1px solid #DAE3F3; padding: 10pt 0; margin: 12pt 0; text-align: center; page-break-inside: avoid; }
.content .wp-block-pullquote blockquote { background: none; margin: 0; padding: 0; }
.content .wp-block-pullquote p { font-size: 14pt; }
.content figure, .content .wp-caption { margin: 8pt 0 12pt; width: auto !important; max-width: 100%; page-break-inside: avoid; }
.content .wp-caption img, .content figure img { width: 100%; }
.content .wp-caption-text, .content .wp-element-caption, .content figcaption, .content .gallery-caption { font-size: 8pt; color: #565F6D; margin-top: 3pt; }
.content .aligncenter { display: block; margin-left: auto; margin-right: auto; }
.content img.alignleft, .content .alignleft { float: left; width: 38%; margin: 3pt 12pt 6pt 0; }
.content img.alignright, .content .alignright { float: right; width: 38%; margin: 3pt 0 6pt 12pt; }
.content img.aligncenter { width: auto; max-width: 100%; }
.content h2, .content hr, .content table, .content .gallery { clear: both; }
.content .gallery { margin: 8pt 0 12pt; }
.content .gallery-item { display: inline-block; width: 31%; margin: 0 1% 6pt 0; vertical-align: top; }
.content .gallery-item img { width: 100%; }
.content .gallery br { display: none; }
.content pre { background: #081C36; color: #D6E3FF; padding: 8pt 10pt; font-family: 'DejaVu Sans Mono', monospace; font-size: 8.5pt; white-space: pre-wrap; }
.content code { font-family: 'DejaVu Sans Mono', monospace; font-size: 9pt; }
.content mark { background: #FFEDEA; }
.content hr { border: 0; border-top: 1px solid #DAE3F3; margin: 12pt 0; }
.content h4 { font-weight: 600; font-size: 11pt; color: #131C28; margin: 12pt 0 4pt; page-break-after: avoid; }
.content th, .content td { border-bottom: 1px solid #DAE3F3; padding: 4pt; text-align: left; }
.endnote { margin-top: 18pt; padding-top: 8pt; border-top: 1px solid #DAE3F3; font-size: 8pt; color: #565F6D; }
</style></head>
<body>
	<table class="masthead" width="100%" cellspacing="0" cellpadding="0"><tr>
		<?php $logo_path = sp_pdf_local_path( spe_logo_src( 'medium' ) ); ?>
		<?php if ( $logo_path ) : ?>
			<td class="logo-cell"><img class="logo" src="<?php echo esc_attr( $logo_path ); ?>" alt="Sundiata Post"></td>
			<td><span class="pub">Sovereignty Call</span></td>
		<?php else : ?>
			<td><span class="dot"></span>&nbsp; <span class="brand">SundiataPost</span> &nbsp;<span class="pub">Sovereignty Call</span></td>
		<?php endif; ?>
		<?php if ( $edition ) : ?><td class="edition"><span><?php echo esc_html( $edition ); ?></span></td><?php endif; ?>
	</tr></table>

	<?php if ( $cat ) : ?><p class="kicker"><?php echo esc_html( $cat->name ); ?></p><?php endif; ?>
	<h1><?php echo esc_html( get_the_title( $post ) ); ?></h1>
	<?php if ( has_excerpt( $post ) ) : ?><p class="dek"><?php echo esc_html( get_the_excerpt( $post ) ); ?></p><?php endif; ?>
	<?php $sp_author = get_the_author_meta( 'display_name', $post->post_author ); ?>
	<div class="byline"><?php if ( $sp_author ) : ?><strong><?php echo esc_html( $sp_author ); ?></strong> &nbsp;•&nbsp; <?php endif; ?><?php echo esc_html( spe_meta_line( $post->ID ) ); ?></div>

	<?php if ( $thumb ) : ?>
		<div class="figure"><img src="<?php echo esc_attr( $thumb ); ?>" alt=""></div>
		<?php if ( $caption ) : ?><p class="caption"><?php echo esc_html( $caption ); ?></p><?php endif; ?>
	<?php endif; ?>

	<div class="content"><?php echo $body; // Filtered with wp_kses_post above. ?></div>

	<p class="endnote">
		<?php
		/* translators: 1: reader name, 2: date */
		echo esc_html( sprintf( __( 'Downloaded by %1$s on %2$s for personal use. © Sundiata Post — please share the link, not this file.', 'sundiatapost-essentials' ), $reader->display_name, wp_date( 'j F Y' ) ) );
		?>
		<br><?php echo esc_html( get_permalink( $post ) ); ?>
	</p>
</body></html>
	<?php
	$html = ob_get_clean();

	$options = new \Dompdf\Options();
	$options->set( 'isRemoteEnabled', false );       // never fetch URLs from post content
	$options->set( 'isPhpEnabled', false );
	$options->set( 'isJavascriptEnabled', false );
	$options->set( 'defaultFont', 'Poppins' );
	$options->set( 'fontDir', $cache_dir );
	$options->set( 'fontCache', $cache_dir );
	$options->set( 'tempDir', get_temp_dir() );
	$options->set( 'chroot', array( $font_dir, $uploads['basedir'], untrailingslashit( SPE_DIR . 'vendor/dompdf' ) ) );
	$options->set( 'dpi', 96 );

	$dompdf = new \Dompdf\Dompdf( $options );
	$dompdf->loadHtml( $html, 'UTF-8' );
	$dompdf->setPaper( 'A4', 'portrait' );
	$dompdf->addInfo( 'Title', get_the_title( $post ) );
	$dompdf->addInfo( 'Author', get_the_author_meta( 'display_name', $post->post_author ) );
	$dompdf->addInfo( 'Creator', 'Sovereignty Call — Sundiata Post' );
	$dompdf->render();

	// Footer on every page: publication name and page numbers.
	$canvas  = $dompdf->getCanvas();
	$metrics = $dompdf->getFontMetrics();
	$font    = $metrics->getFont( 'Poppins' );
	$w       = $canvas->get_width();
	$h       = $canvas->get_height();
	$canvas->page_text( 57, $h - 40, 'Sovereignty Call — A Monthly Intellectual Publication of Sundiata Post', $font, 7, array( 0.34, 0.37, 0.43 ) );
	$canvas->page_text( $w - 110, $h - 40, 'Page {PAGE_NUM} of {PAGE_COUNT}', $font, 7, array( 0.34, 0.37, 0.43 ) );

	$filename = sanitize_title( get_the_title( $post ) );
	$filename = ( $filename ? $filename : 'sovereignty-call-' . $post->ID ) . '.pdf';

	header( 'Content-Type: application/pdf' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	echo $dompdf->output();
}
