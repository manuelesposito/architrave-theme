<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_name_choices() {
	return array(
		'name_face' => array(
			'menu'   => __( 'Sans serif, like the menu', 'architrave' ),
			'titles' => __( 'Serif, like the post titles', 'architrave' ),
		),
		'name_size' => array(
			'small'  => __( 'Small', 'architrave' ),
			'medium' => __( 'Medium', 'architrave' ),
			'large'  => __( 'Large', 'architrave' ),
		),
	);
}

function architrave_name_rest( $framed, $face = '' ) {
	return $framed
		? array( 'name_face' => 'menu', 'name_size' => 'titles' === $face ? 'large' : 'small' )
		: array( 'name_face' => 'titles', 'name_size' => 'large' );
}

function architrave_name_chosen( $key ) {
	$known = architrave_name_choices()[ $key ];
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
	foreach ( array( 'ldp-' . $key => 'architrave_nav_owner_preview', $key => 'architrave_nav_preview_allowed' ) as $asked => $may ) {
		if ( isset( $_GET[ $asked ] ) && is_string( $_GET[ $asked ] ) && $may() ) {
			$value = sanitize_key( wp_unslash( $_GET[ $asked ] ) );
			if ( isset( $known[ $value ] ) ) {
				return $value;
			}
		}
	}
	// phpcs:enable
	$saved = get_option( 'architrave_settings', array() );
	$value = is_array( $saved ) ? ( $saved[ $key ] ?? '' ) : '';
	if ( is_string( $value ) && isset( $known[ $value ] ) ) {
		return $value;
	}

	return 'name_size' === $key && 'titles' === architrave_name_chosen( 'name_face' ) ? 'large' : '';
}

function architrave_name_body_class( $classes ) {
	foreach ( array_keys( architrave_name_choices() ) as $key ) {
		$value = architrave_name_chosen( $key );
		if ( '' !== $value ) {
			$classes[] = str_replace( '_', '-', $key ) . '-' . $value;
		}
	}
	return $classes;
}
add_filter( 'body_class', 'architrave_name_body_class' );

function architrave_name_page_script() {
	wp_print_inline_script_tag(
		"( function () {
	var at = function ( k, v ) { return document.querySelector( '[name=\"architrave_settings[' + k + ']\"][value=\"' + v + '\"]' ); };
	var small = at( 'name_size', 'small' ), large = at( 'name_size', 'large' ), moved = false;
	document.addEventListener( 'change', function ( e ) {
		if ( e.target === at( 'name_face', 'titles' ) && small.checked ) { large.checked = moved = true; }
		else if ( e.target === at( 'name_face', 'menu' ) && moved ) { small.checked = true; moved = false; }
		else if ( e.target.name === small.name ) { moved = false; }
	} );
} )();"
	);
}
add_action( 'admin_footer-appearance_page_architrave', 'architrave_name_page_script' );
