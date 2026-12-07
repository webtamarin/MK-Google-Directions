<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get all map values.
function mkgd_get_map_values( $post_id ) {
	$values = array( 'id' => $post_id );

	foreach ( array( 'origin', 'destination', 'unit_system', 'width', 'height', 'hide_origin', 'hide_destination' ) as $key ) {
		$values[ $key ] = get_post_meta( $post_id, 'mkgd_' . $key, true );
	}

	return (object) $values;
}
