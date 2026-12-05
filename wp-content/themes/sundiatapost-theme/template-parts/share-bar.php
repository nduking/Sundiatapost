<?php
/**
 * Share links (Facebook, Instagram, X, WhatsApp, LinkedIn) and the PDF download button.
 * Use inside The Loop on an article.
 *
 * Args:
 *   label  optional visible label before the icons (e.g. "Share this essay")
 *   pdf    show the Download PDF button (default true; needs the Sundiata Post Essentials plugin)
 *
 * Instagram has no web "share a link" address: its button opens the device share sheet where
 * available (phones), otherwise copies the link for pasting into Instagram (see theme.js).
 *
 * @package sundiatapost
 */

$sp_label = isset( $args['label'] ) ? $args['label'] : '';
// The PDF button needs the Sundiata Post Essentials plugin.
$sp_pdf   = ( ! isset( $args['pdf'] ) || $args['pdf'] ) && function_exists( 'sp_pdf_url' ) && function_exists( 'sp_user_can_download_pdf' );
$sp_url   = get_permalink();
$sp_title = wp_strip_all_tags( get_the_title() );

$sp_links = array(
	'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $sp_url ) ),
	'x'        => array( 'X', 'https://x.com/intent/post?url=' . rawurlencode( $sp_url ) . '&text=' . rawurlencode( $sp_title ) ),
	'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . rawurlencode( $sp_title . ' ' . $sp_url ) ),
	'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $sp_url ) ),
);
$sp_can_pdf = $sp_pdf && sp_user_can_download_pdf( get_the_ID() );
?>
<div class="sp-share">
	<?php if ( $sp_label ) : ?><span class="sp-share__label t-label-lg c-ink"><?php echo esc_html( $sp_label ); ?></span><?php endif; ?>

	<ul class="sp-share__list" aria-label="<?php esc_attr_e( 'Share this essay', 'sundiatapost' ); ?>">
		<li>
			<a class="sp-icon-btn sp-share__btn sp-share__btn--facebook" href="<?php echo esc_url( $sp_links['facebook'][1] ); ?>" target="_blank" rel="noopener noreferrer" data-sp-share-popup>
				<?php echo sp_icon( 'facebook' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Share on Facebook (opens in a new window)', 'sundiatapost' ); ?></span>
			</a>
		</li>
		<li>
			<button type="button" class="sp-icon-btn sp-share__btn sp-share__btn--instagram" data-sp-share-instagram data-url="<?php echo esc_url( $sp_url ); ?>" data-title="<?php echo esc_attr( $sp_title ); ?>" data-copied="<?php esc_attr_e( 'Link copied — paste it into your Instagram story, post or bio.', 'sundiatapost' ); ?>">
				<?php echo sp_icon( 'instagram' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Share to Instagram', 'sundiatapost' ); ?></span>
			</button>
		</li>
		<li>
			<a class="sp-icon-btn sp-share__btn sp-share__btn--x" href="<?php echo esc_url( $sp_links['x'][1] ); ?>" target="_blank" rel="noopener noreferrer" data-sp-share-popup>
				<?php echo sp_icon( 'x' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Share on X (opens in a new window)', 'sundiatapost' ); ?></span>
			</a>
		</li>
		<li>
			<a class="sp-icon-btn sp-share__btn sp-share__btn--whatsapp" href="<?php echo esc_url( $sp_links['whatsapp'][1] ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo sp_icon( 'whatsapp' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Share on WhatsApp (opens in a new window)', 'sundiatapost' ); ?></span>
			</a>
		</li>
		<li>
			<a class="sp-icon-btn sp-share__btn sp-share__btn--linkedin" href="<?php echo esc_url( $sp_links['linkedin'][1] ); ?>" target="_blank" rel="noopener noreferrer" data-sp-share-popup>
				<?php echo sp_icon( 'linkedin' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Share on LinkedIn (opens in a new window)', 'sundiatapost' ); ?></span>
			</a>
		</li>
	</ul>

	<?php if ( $sp_pdf ) : ?>
		<?php if ( $sp_can_pdf ) : ?>
			<a class="sp-btn sp-btn--navy sp-share__pdf" href="<?php echo esc_url( sp_pdf_url() ); ?>" download>
				<?php echo sp_icon( 'download' ); ?><span><?php esc_html_e( 'Download PDF', 'sundiatapost' ); ?></span>
			</a>
		<?php else : ?>
			<a class="sp-btn sp-btn--outline sp-share__pdf" href="<?php echo esc_url( add_query_arg( 'sp_notice', 'pdf', sp_pricing_url() ) ); ?>" title="<?php esc_attr_e( 'PDF downloads are for active subscribers', 'sundiatapost' ); ?>">
				<?php echo sp_icon( 'lock' ); ?><span><?php esc_html_e( 'Download PDF', 'sundiatapost' ); ?></span>
				<span class="screen-reader-text"><?php esc_html_e( '(subscribers only)', 'sundiatapost' ); ?></span>
			</a>
		<?php endif; ?>
	<?php endif; ?>
</div>
