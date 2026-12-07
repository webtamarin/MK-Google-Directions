<?php
/*
  Plugin Name: MK Google Directions
  Plugin URI: http://www.webtamarin.com/wordpress-plugins/mk-google-directions/
  Description: MK Google Direction uses the Google Routes API. It enables use of Google directions in your WordPress blog. It also give details of distance between two locations and also shows driving direction between two places. Use shortcode [MKGD] in page/post to use this plugin
  Version: 4.0.0
  Requires at least: 6.0
  Requires PHP: 7.4
  Author: Web Tamarin
  Author URI: http://www.webtamarin.com/
  License: GPLv2 or later
  License URI: https://www.gnu.org/licenses/gpl-2.0.html
  Text Domain: mkgd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MKGD_VERSION', '4.0.0' );

require_once __DIR__ . '/mkgd-bootstrap.php';

/**
 * Google Maps JavaScript API URL. $callback must be a global JS function.
 */
function mkgd_maps_api_url( $callback ) {
	$settings = (array) get_option( 'mkgd_settings', array() );
	$args = array(
		'key'       => $settings['mkgd_gmaps_api_key'] ?? '',
		'language'  => $settings['mkgd_language'] ?? 'en',
		'loading'   => 'async',
		'callback'  => $callback,
	);

	return add_query_arg( array_map( 'rawurlencode', array_map( 'strval', $args ) ), 'https://maps.googleapis.com/maps/api/js' );
}

/**
 * Map ID for advanced markers. DEMO_MAP_ID is Google's testing ID.
 */
function mkgd_map_id() {
	$settings = (array) get_option( 'mkgd_settings', array() );
	$map_id   = trim( (string) ( $settings['mkgd_map_id'] ?? '' ) );

	return '' !== $map_id ? $map_id : 'DEMO_MAP_ID';
}

// Register only; assets are enqueued when the shortcode is used.
function mkgd_register_assets() {
	wp_register_style( 'mkgd-css', plugins_url( 'css/mkgd-styles.css', __FILE__ ), array(), MKGD_VERSION );
	wp_register_script( 'mkgd-js', plugins_url( 'js/mkgd.js', __FILE__ ), array(), MKGD_VERSION, true );
	// Depends on mkgd-js so the callback exists before the API loads.
	wp_register_script( 'mkgd-google-maps', mkgd_maps_api_url( 'mkgdInit' ), array( 'mkgd-js' ), null, true );
}
add_action( 'init', 'mkgd_register_assets' );

/**
 * Turn a saved size into a CSS value. Accepts "600", "600px" or "100%".
 */
function mkgd_css_size( $value, $fallback ) {
	$value  = trim( (string) $value );
	$number = absint( $value );

	if ( ! $number ) {
		return $fallback;
	}

	return $number . ( '%' === substr( $value, -1 ) ? '%' : 'px' );
}

// Shortcode: [MKGD id="12"]
function mkgd_shortcode( $atts ) {
	static $instance = 0;

	$atts    = shortcode_atts( array( 'id' => 0 ), $atts, 'MKGD' );
	$post_id = absint( $atts['id'] );
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( ! $post || 'mkgd' !== $post->post_type
		|| ( 'publish' !== $post->post_status && ! current_user_can( 'read_post', $post_id ) )
		|| post_password_required( $post ) ) {
		return '';
	}

	wp_enqueue_style( 'mkgd-css' );
	wp_enqueue_script( 'mkgd-google-maps' );

	$map              = mkgd_get_map_values( $post_id );
	$uid              = $post_id . '-' . ( ++$instance );
	$unit             = 'imperial' === $map->unit_system ? 'imperial' : 'metric';
	$hide_origin      = 'on' === $map->hide_origin;
	$hide_destination = 'on' === $map->hide_destination;
	$size             = 'width: ' . mkgd_css_size( $map->width, '100%' ) . '; height: ' . mkgd_css_size( $map->height, '400px' ) . ';';

	ob_start();
	?>
	<div class="mkgd-wrap" data-unit="<?php echo esc_attr( $unit ); ?>" data-map-id="<?php echo esc_attr( mkgd_map_id() ); ?>">
		<div class="mkg-header">
			<?php if ( ! $hide_origin ) : ?>
				<label for="txtSource-<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Origin:', 'mkgd' ); ?></label>
			<?php endif; ?>
			<input type="<?php echo $hide_origin ? 'hidden' : 'text'; ?>" id="txtSource-<?php echo esc_attr( $uid ); ?>" class="mkgd-origin" value="<?php echo esc_attr( $map->origin ); ?>" />
			<?php if ( ! $hide_destination ) : ?>
				<label for="txtDestination-<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Destination:', 'mkgd' ); ?></label>
			<?php endif; ?>
			<input type="<?php echo $hide_destination ? 'hidden' : 'text'; ?>" id="txtDestination-<?php echo esc_attr( $uid ); ?>" class="mkgd-destination" value="<?php echo esc_attr( $map->destination ); ?>" />
			<?php if ( $hide_origin && $hide_destination ) : ?>
				<strong><?php esc_html_e( 'Origin:', 'mkgd' ); ?></strong> <?php echo esc_html( $map->origin ); ?><br />
				<strong><?php esc_html_e( 'Destination:', 'mkgd' ); ?></strong> <?php echo esc_html( $map->destination ); ?>
			<?php else : ?>
				<input type="button" class="mkgd-route" value="<?php esc_attr_e( 'Get Route', 'mkgd' ); ?>" />
			<?php endif; ?>
		</div>
		<hr />
		<div class="mkgd-summary" aria-live="polite" data-distance="<?php esc_attr_e( 'Distance:', 'mkgd' ); ?>" data-duration="<?php esc_attr_e( 'Duration:', 'mkgd' ); ?>" data-error="<?php esc_attr_e( 'Unable to find the distance via road.', 'mkgd' ); ?>"></div>
		<div class="mkgd-body">
			<div class="mkgdMap" style="<?php echo esc_attr( $size ); ?>"></div>
			<div class="mkgdDirections" style="<?php echo esc_attr( $size ); ?> overflow-y: auto;"></div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'MKGD', 'mkgd_shortcode' );

// Block wrapper around the shortcode.
function mkgd_register_block() {
	wp_register_script( 'mkgd-block', plugins_url( 'js/mkgd-block.js', __FILE__ ), array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-core-data', 'wp-i18n' ), MKGD_VERSION, true );
	register_block_type(
		'mkgd/map',
		array(
			'api_version'     => 3,
			'title'           => __( 'MK Google Directions', 'mkgd' ),
			'category'        => 'widgets',
			'icon'            => 'location-alt',
			'editor_script'   => 'mkgd-block',
			'attributes'      => array(
				'mapId' => array(
					'type'    => 'number',
					'default' => 0,
				),
			),
			'render_callback' => 'mkgd_render_block',
		)
	);
}
add_action( 'init', 'mkgd_register_block' );

function mkgd_render_block( $attributes ) {
	return mkgd_shortcode( array( 'id' => $attributes['mapId'] ?? 0 ) );
}

// Make map permalinks work straight after activation.
function mkgd_activate() {
	mkgd_register_post_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mkgd_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
