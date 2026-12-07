<?php
/**
 * Plugin Name: Acme Demo
 * Description: Deliberately vulnerable. Scan fixture only; never deploy.
 */

function acme_demo_show_order() {
	global $wpdb;

	// SQL injection: request input interpolated into a query.
	$order = $wpdb->get_row( "SELECT * FROM {$wpdb->prefix}orders WHERE id = " . $_GET['order_id'] );

	// Cross-site scripting: request input echoed without escaping.
	echo '<h2>' . $_GET['title'] . '</h2>';

	// Missing nonce check and unsanitised input on a state change.
	if ( isset( $_POST['note'] ) ) {
		update_option( 'acme_demo_note', $_POST['note'] );
	}

	// Open redirect.
	wp_redirect( $_GET['next'] );
	exit;
}
add_action( 'admin_post_acme_demo', 'acme_demo_show_order' );
