<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_reader_sides() {
	return array(
		'auto'  => __( 'Automatic', 'architrave' ),
		'light' => __( 'Light', 'architrave' ),
		'dark'  => __( 'Dark', 'architrave' ),
	);
}

function architrave_fixed_side() {
	$side = architrave_nav_saved()['reader_side'];
	if ( isset( $_GET['readers'] ) && is_string( $_GET['readers'] ) && architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$asked = sanitize_key( wp_unslash( $_GET['readers'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$side  = array_key_exists( $asked, architrave_reader_sides() ) ? $asked : $side;
	}
	return 'auto' === $side ? '' : $side;
}

function architrave_fixed_side_script() {
	$fixed = architrave_fixed_side();
	$owner = architrave_panel_active() && current_user_can( 'edit_theme_options' ) && ! ( function_exists( 'architrave_as_reader' ) && architrave_as_reader() );
	return ( $fixed ? 'window.architraveFixedSide = ' . wp_json_encode( $fixed ) . ';' : '' ) . ( $owner ? 'window.architraveSideLook = true;' : '' );
}
