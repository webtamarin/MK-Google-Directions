<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/mkgd-post-type.php';
require_once __DIR__ . '/map-values.php';

/**
 * Load address autocomplete on the map edit screen only.
 *
 * @param string $hook Hook suffix for the current admin page.
 */
function mkgd_enqueue_admin_script( $hook ) {
	if ( ( 'post.php' !== $hook && 'post-new.php' !== $hook ) || 'mkgd' !== get_current_screen()->post_type ) {
		return;
	}

	wp_enqueue_script( 'mkgd-admin', plugin_dir_url( __FILE__ ) . 'js/mkgd-admin.js', array(), MKGD_VERSION, true );
	wp_enqueue_script( 'mkgd-admin-maps', mkgd_maps_api_url( 'mkgdAdminInit' ), array( 'mkgd-admin' ), null, true );
}
add_action( 'admin_enqueue_scripts', 'mkgd_enqueue_admin_script' );
