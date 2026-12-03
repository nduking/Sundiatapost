<?php
/**
 * Site footer, shared by every page and post.
 *
 * @package sundiatapost
 */
?>

<footer class="sp-footer">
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
</footer>

</div><!-- .sp-page -->

<?php wp_footer(); ?>
</body>
</html>
