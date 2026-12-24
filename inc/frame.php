<?php

defined( 'ABSPATH' ) || exit;

function architrave_frame_enabled() {

	if ( isset( $_GET['frame'] ) && function_exists( 'architrave_nav_preview_allowed' ) && architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$asked = sanitize_key( wp_unslash( $_GET['frame'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'off' === $asked || 'on' === $asked ) {
			return 'on' === $asked;
		}
	}

	return (bool) apply_filters( 'architrave_frame_enabled', 'on' === architrave_nav_saved()['frame'] );
}

function architrave_frame_body_class( $classes ) {
	if ( architrave_frame_enabled() ) {
		$classes[] = 'has-frame';
	}
	return $classes;
}
add_filter( 'body_class', 'architrave_frame_body_class' );

function architrave_main_landmark( $content, $block ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'content-column' ) ) {
		return $content;
	}
	$content = trim( $content );

	if ( ! preg_match( '/^<div\b[^>]*>/i', $content ) || '</div>' !== strtolower( substr( $content, -6 ) ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( ! $tags->next_tag() || ! $tags->has_class( 'content-column' ) ) {
		return $content;
	}
	$tags->set_attribute( 'id', 'content' );

	$tags->set_attribute( 'tabindex', '-1' );
	$content = $tags->get_updated_html();
	return '<main' . substr( $content, 4, -6 ) . '</main>';
}

function architrave_frame_wrap_paper( $content, $block ) {
	if ( ! architrave_frame_enabled() ) {
		return $content;
	}
	if ( empty( $block['attrs']['className'] ) ) {
		return $content;
	}

	if ( false === strpos( $block['attrs']['className'], 'content-column' ) ) {
		return $content;
	}

	$region = function_exists( 'architrave_post_sections_markup' )
		? architrave_post_sections_markup()
		: '';

	return '<div class="frame-paper">' . $region . $content . '</div>';
}

function architrave_site_credit() {
	$site  = html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$theme = wp_get_theme( get_template() )->get( 'Name' );
	return sprintf(
		/* translators: 1: site name, 2: year, 3: theme name. */
		__( '© %1$s %2$s. Theme: %3$s', 'architrave' ),
		$site,
		'{year}',
		$theme
	);
}

function architrave_site_credit_linked() {
	$theme = wp_get_theme( get_template() );
	$name  = $theme->get( 'Name' );
	$uri   = $theme->get( 'ThemeURI' );
	$line  = esc_html( architrave_site_credit() );
	if ( ! $uri || ! $name ) {
		return $line;
	}
	$pos = strrpos( $line, esc_html( $name ) );
	if ( false === $pos ) {
		return $line;
	}
	return substr( $line, 0, $pos )
		. '<a href="' . esc_url( $uri ) . '">' . esc_html( $name ) . '</a>'
		. substr( $line, $pos + strlen( esc_html( $name ) ) );
}

function architrave_credit_part( $content, $block ) {
	if ( 'credit' !== ( $block['attrs']['slug'] ?? '' ) ) {
		return $content;
	}
	$content = trim( $content );
	if ( preg_match( '/^<([a-z0-9]+)\b[^>]*\bwp-block-template-part\b[^>]*>(.*)<\/\1>$/s', $content, $part ) ) {
		$content = trim( $part[2] );
	}
	if ( '' === trim( wp_strip_all_tags( $content ) ) && ! preg_match( '/<(?:img|svg|video|iframe|input|button)\b/i', $content ) ) {
		return '';
	}
	return str_replace( '{year}', esc_html( date_i18n( 'Y' ) ), $content );
}
add_filter( 'render_block_core/template-part', 'architrave_credit_part', 9, 2 );
add_filter( 'render_block_core/column', 'architrave_main_landmark', 9, 2 );
add_filter( 'render_block_core/column', 'architrave_frame_wrap_paper', 10, 2 );

function architrave_frame_peek_strip( $content, $block ) {
	if ( ! architrave_frame_enabled() ) {
		return $content;
	}
	if ( empty( $block['attrs']['slug'] ) || 'sidebar' !== $block['attrs']['slug'] ) {
		return $content;
	}
	return '<div class="rail-peek" aria-hidden="true"></div>' . $content;
}
add_filter( 'render_block_core/template-part', 'architrave_frame_peek_strip', 10, 2 );
