<?php
/** Clear only this site's review preferences. */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
global $wpdb;
delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'wpcp_review_invite', '', true );
