<?php
/**
 * Site footer, shared by every page and post.
 *
 * @package sundiatapost
 */
?>

<?php get_template_part( 'template-parts/site-footer' ); ?>

<?php if ( isset( $_GET['ap_payment'] ) && 'success' === $_GET['ap_payment'] && is_user_logged_in() ) : // Back from checkout: theme.js shows this as a toast. ?>
	<div hidden data-sp-payment-success="<?php esc_attr_e( 'Payment successful. Your subscription is active.', 'sundiatapost' ); ?>"></div>
<?php endif; ?>

</div><!-- .sp-page -->

<?php wp_footer(); ?>
</body>
</html>
