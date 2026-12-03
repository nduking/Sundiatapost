<?php
/**
 * Sign in (the paywall plugin's login page, slug "login").
 * The form posts to the plugin's own handler (ap_action=login); forgot/reset password
 * screens are rendered by the plugin's [presspaywall_login] shortcode inside the design card.
 *
 * @package sundiatapost
 */

get_header( null, array( 'variant' => 'auth' ) );

$sp_action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '';
$sp_error  = isset( $_GET['ap_error'] ) ? sanitize_text_field( wp_unslash( $_GET['ap_error'] ) ) : '';
$sp_msg    = isset( $_GET['ap_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['ap_msg'] ) ) : '';
?>

<main id="sp-main" class="sp-main sp-auth">
	<div class="sp-card sp-auth__card">

		<?php if ( is_user_logged_in() ) : ?>
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Subscriber Access', 'sundiatapost' ); ?></span>
				<h1 class="t-headline-lg t-balance"><?php esc_html_e( 'You’re signed in', 'sundiatapost' ); ?></h1>
				<p class="t-body-md c-muted">
					<?php /* translators: %s: user's name */ echo esc_html( sprintf( __( 'Signed in as %s.', 'sundiatapost' ), wp_get_current_user()->display_name ) ); ?>
				</p>
			</header>
			<a href="<?php echo esc_url( sp_account_url() ); ?>" class="sp-btn sp-btn--navy sp-btn--block"><?php esc_html_e( 'Go to My Account', 'sundiatapost' ); ?></a>
			<div class="sp-auth__footer">
				<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="t-label-lg"><?php esc_html_e( 'Sign out', 'sundiatapost' ); ?></a>
			</div>

		<?php elseif ( in_array( $sp_action, array( 'forgot', 'reset', 'rp' ), true ) ) : ?>
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Subscriber Access', 'sundiatapost' ); ?></span>
				<h1 class="t-headline-lg t-balance"><?php echo esc_html( 'forgot' === $sp_action ? __( 'Reset your password', 'sundiatapost' ) : __( 'Choose a new password', 'sundiatapost' ) ); ?></h1>
			</header>
			<div class="sp-auth__plugin">
				<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
			</div>
			<div class="sp-auth__footer">
				<a href="<?php echo esc_url( sp_login_url() ); ?>" class="sp-back-link sp-back-link--primary" style="justify-content:center">
					<?php echo sp_icon( 'arrow_back' ); ?><span><?php esc_html_e( 'Back to sign in', 'sundiatapost' ); ?></span>
				</a>
			</div>

		<?php else : ?>
			<header class="sp-stack-xs">
				<span class="sp-kicker"><?php esc_html_e( 'Subscriber Access', 'sundiatapost' ); ?></span>
				<h1 class="t-headline-lg t-balance"><?php esc_html_e( 'Sign in to your account', 'sundiatapost' ); ?></h1>
				<p class="t-body-md c-muted t-pretty"><?php esc_html_e( 'Access all twelve annual editions, archived essays, and Founding 100 briefings.', 'sundiatapost' ); ?></p>
			</header>

			<?php if ( $sp_error ) : ?>
				<div class="sp-alert sp-alert--error" role="alert"><?php echo esc_html( wp_strip_all_tags( $sp_error ) ); ?></div>
			<?php elseif ( $sp_msg ) : ?>
				<div class="sp-alert sp-alert--success" role="status"><?php echo esc_html( $sp_msg ); ?></div>
			<?php endif; ?>

			<form class="sp-auth__form" method="post" action="<?php echo esc_url( remove_query_arg( array( 'ap_error', 'ap_msg' ) ) ); ?>">
				<input type="hidden" name="ap_action" value="login">
				<?php wp_nonce_field( 'ap_login_nonce', 'ap_nonce' ); ?>

				<div class="sp-field">
					<label for="sp-login-email" class="sp-label"><?php esc_html_e( 'Email address', 'sundiatapost' ); ?></label>
					<input id="sp-login-email" name="ap_log" type="text" inputmode="email" autocomplete="username" required placeholder="name@institution.org" class="sp-input">
				</div>

				<div class="sp-field">
					<div class="sp-field__row">
						<label for="sp-login-password" class="sp-label"><?php esc_html_e( 'Password', 'sundiatapost' ); ?></label>
						<a href="<?php echo esc_url( add_query_arg( 'action', 'forgot', sp_login_url() ) ); ?>" class="sp-forgot"><?php esc_html_e( 'Forgot password?', 'sundiatapost' ); ?></a>
					</div>
					<div class="sp-password">
						<input id="sp-login-password" name="ap_pwd" type="password" autocomplete="current-password" required placeholder="<?php esc_attr_e( 'Enter your password', 'sundiatapost' ); ?>" class="sp-input">
						<button type="button" class="sp-password__toggle" data-sp-password-toggle="sp-login-password" aria-pressed="false" aria-label="<?php esc_attr_e( 'Show password', 'sundiatapost' ); ?>" data-label-show="<?php esc_attr_e( 'Show password', 'sundiatapost' ); ?>" data-label-hide="<?php esc_attr_e( 'Hide password', 'sundiatapost' ); ?>">
							<?php echo sp_icon( 'visibility', 'sp-icon--show' ) . sp_icon( 'visibility_off', 'sp-icon--hide' ); ?>
						</button>
					</div>
				</div>

				<button type="submit" class="sp-btn sp-btn--navy sp-btn--block"><?php esc_html_e( 'Sign In', 'sundiatapost' ); ?></button>
			</form>

			<div class="sp-auth__footer">
				<p class="t-body-md c-muted"><?php esc_html_e( 'Not a Sovereignty Call subscriber yet?', 'sundiatapost' ); ?></p>
				<a href="<?php echo esc_url( sp_pricing_url() ); ?>" class="sp-btn sp-btn--primary sp-btn--block"><?php esc_html_e( 'Subscribe Now', 'sundiatapost' ); ?></a>
			</div>
		<?php endif; ?>

	</div>
</main>

<?php get_footer( null, array( 'variant' => 'auth' ) ); ?>
