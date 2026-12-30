<?php
/** Optional, site-specific WordPress.org review invitation for WP-Copyright-Protection. */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_wpcp_dismiss_review', 'wpcp_dismiss_review' );

function wpcp_dismiss_review() {
	if ( ! current_user_can( 'manage_options' ) || 'wpcp_dismiss_review' !== filter_input( INPUT_POST, 'action' ) ) {
		wp_die( esc_html__( 'You cannot dismiss this invitation.', 'wp-copyright-protection' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'wpcp_dismiss_review' );
	if ( ! update_user_option( get_current_user_id(), 'wpcp_review_invite', 'dismissed' ) && 'dismissed' !== get_user_option( 'wpcp_review_invite' ) ) {
		wp_die( esc_html__( 'Could not dismiss. Please try again.', 'wp-copyright-protection' ), '', array( 'response' => 500 ) );
	}
	if ( '1' === filter_input( INPUT_POST, 'async' ) ) {
		wp_send_json_success();
	}
	wp_safe_redirect( admin_url( 'options-general.php?page=wpcp_options' ) );
	exit;
}

function wpcp_review_invite() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$state = get_user_option( 'wpcp_review_invite' );
	if ( 'dismissed' === $state ) {
		return;
	}
	// Remember only the first eligible visit or a permanent dismissal for this user and site.
	if ( ! $state ) {
		update_user_option( get_current_user_id(), 'wpcp_review_invite', time() );
		return;
	}
	if ( (int) $state > time() - WEEK_IN_SECONDS ) {
		return;
	}
	wp_enqueue_script( 'wpcp-review-invite', plugins_url( 'review-invite.js', __FILE__ ), array(), '1.0.0', true );
	?>
	<form class="lh-review-invite" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'wpcp_dismiss_review', '_wpnonce', false ); ?>
		<input type="hidden" name="action" value="wpcp_dismiss_review">
		<span class="lh-review-question"><?php esc_html_e( 'How’s WP-Copyright-Protection working for you?', 'wp-copyright-protection' ); ?></span>
		<a href="https://wordpress.org/support/plugin/wp-copyright-protection/reviews/" target="_blank" rel="noopener noreferrer"><span class="lh-review-full"><?php esc_html_e( 'Leave a review on WordPress.org', 'wp-copyright-protection' ); ?></span><span class="lh-review-short"><?php esc_html_e( 'Leave a review', 'wp-copyright-protection' ); ?></span> <span aria-hidden="true">↗</span></a>
		<button class="button-link" type="submit" title="<?php esc_attr_e( 'Dismiss review invitation', 'wp-copyright-protection' ); ?>" aria-label="<?php esc_attr_e( 'Dismiss review invitation', 'wp-copyright-protection' ); ?>"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
		<span role="status" hidden><?php esc_html_e( 'Could not dismiss. Please try again.', 'wp-copyright-protection' ); ?></span>
	</form>
	<?php
}
