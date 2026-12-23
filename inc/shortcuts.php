<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_shortcut_groups() {
	$groups = array(
		array(
			'title' => '',
			'rows'  => array(
				array( 'label' => __( 'Search', 'architrave' ), 'keys' => array( '⌘', 'K' ), 'when' => '.sidebar-search' ),
				array( 'label' => __( 'Show or hide the menu', 'architrave' ), 'keys' => array( '⌘', 'B' ), 'when' => '.rail-collapse-btn' ),
				array( 'label' => __( 'Contents of the article', 'architrave' ), 'keys' => array( '⌥', 'C' ), 'when' => '.post-sections-bar' ),
				array( 'label' => __( 'Show or hide the comments', 'architrave' ), 'keys' => array( '⌥', 'M' ), 'when' => '#comments-side' ),
				array( 'label' => __( 'Focus mode', 'architrave' ), 'keys' => array( '⌥', 'F' ), 'when' => '[data-focus-toggle]' ),
				array( 'label' => __( 'Settings', 'architrave' ), 'keys' => array( '⌥', 'S' ), 'when' => '[data-reading-panel-open]' ),
				array( 'label' => __( 'Close what is open', 'architrave' ), 'keys' => array( 'Esc' ), 'when' => '' ),
				array( 'label' => __( 'This list', 'architrave' ), 'keys' => array( '?' ), 'when' => '' ),
			),
		),
	);
	return (array) apply_filters( 'architrave_shortcut_groups', $groups );
}

function architrave_shortcuts_sheet() {
	if ( is_admin() || is_feed() || is_embed() ) {
		return;
	}
	echo '<dialog class="shortcuts-sheet" id="shortcuts-sheet" aria-labelledby="shortcuts-sheet-title"><div class="shortcuts-card">';
	echo '<h2 class="shortcuts-title" id="shortcuts-sheet-title">' . esc_html__( 'Keyboard shortcuts', 'architrave' ) . '</h2>';
	foreach ( architrave_shortcut_groups() as $group ) {
		if ( empty( $group['rows'] ) || ! is_array( $group['rows'] ) ) {
			continue;
		}
		echo '<div class="shortcuts-group">';
		if ( ! empty( $group['title'] ) ) {
			echo '<h3 class="shortcuts-group-title">' . esc_html( $group['title'] ) . '</h3>';
		}
		echo '<dl class="shortcuts-list">';
		foreach ( $group['rows'] as $row ) {
			$when = isset( $row['when'] ) ? (string) $row['when'] : '';
			echo '<div class="shortcuts-row"' . ( '' !== $when ? ' data-when="' . esc_attr( $when ) . '"' : '' ) . '>';
			echo '<dt>' . esc_html( (string) $row['label'] ) . '</dt><dd class="quire-keys">';
			foreach ( (array) $row['keys'] as $key ) {
				echo '<kbd>' . esc_html( (string) $key ) . '</kbd>';
			}
			echo '</dd></div>';
		}
		echo '</dl></div>';
	}
	echo '<div class="shortcuts-buttons"><button type="button" class="quire-button primary small" data-shortcuts-close>' . esc_html__( 'Done', 'architrave' ) . '</button></div>';
	echo '</div></dialog>';
}
add_action( 'wp_footer', 'architrave_shortcuts_sheet' );

function architrave_shortcuts_assets() {
	wp_enqueue_style( 'architrave-shortcuts', get_theme_file_uri( 'assets/css/shortcuts.css' ), array(), architrave_asset_version( 'assets/css/shortcuts.css' ) );
	wp_enqueue_script( 'architrave-shortcuts', get_theme_file_uri( 'assets/js/shortcuts.js' ), array(), architrave_asset_version( 'assets/js/shortcuts.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'architrave_shortcuts_assets' );
