<?php
/**
 * Site footer. Pass array( 'variant' => 'auth' ) to get_footer() for the minimal sign-in footer.
 *
 * @package sundiatapost
 */

$sp_variant = isset( $args['variant'] ) ? $args['variant'] : 'default';
$sp_year    = wp_date( 'Y' );
?>

<footer class="sp-footer">
	<?php if ( $sp_variant === 'auth' ) : ?>
		<div class="sp-container sp-footer__inner sp-footer__inner--compact">
			<span class="t-body-md sp-footer__sub"><?php esc_html_e( 'Sovereignty Call — A Monthly Intellectual Publication of Sundiata Post', 'sundiatapost' ); ?></span>
			<span class="sp-footer__copy">&copy; <?php echo esc_html( $sp_year ); ?> Sundiata Post</span>
			<span class="sp-footer__credit"><?php esc_html_e( 'Theme by Auxano Support Ltd', 'sundiatapost' ); ?></span>
		</div>
	<?php else : ?>
		<div class="sp-container sp-footer__inner">
			<div class="sp-footer__brand">
				<span class="sp-footer__rights"><?php esc_html_e( 'All Rights Reserved. Sundiata Post', 'sundiatapost' ); ?></span>
				<span class="sp-footer__credit"><?php esc_html_e( 'Theme by Auxano Support Ltd', 'sundiatapost' ); ?></span>
			</div>
			<nav class="sp-footer__links" aria-label="<?php esc_attr_e( 'Footer', 'sundiatapost' ); ?>">
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'sp-footer__menu', 'depth' => 1, 'fallback_cb' => false ) );
				} else {
					foreach ( sp_footer_links() as $sp_link ) {
						printf( '<a href="%s">%s</a>', esc_url( $sp_link['url'] ), esc_html( $sp_link['label'] ) );
					}
				}
				?>
			</nav>
		</div>
	<?php endif; ?>
</footer>

</div><!-- .sp-page -->

<?php wp_footer(); ?>
</body>
</html>
