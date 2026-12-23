<?php

defined( 'ABSPATH' ) || exit;

function architrave_frame_enabled() {

	if ( isset( $_GET['frame'] ) && function_exists( 'architrave_nav_preview_allowed' ) && architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$asked = sanitize_key( wp_unslash( $_GET['frame'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'off' === $asked || 'on' === $asked ) {
			return 'on' === $asked;
		}
	}

	return (bool) apply_filters( 'architrave_frame_enabled', get_theme_mod( 'architrave_frame', true ) );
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
		date_i18n( 'Y' ),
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

function architrave_paper_credit( $content, $block ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'content-column' ) ) {
		return $content;
	}
	$close = strrpos( $content, '</div>' );
	if ( false === $close ) {
		return $content;
	}
	return substr( $content, 0, $close )
		. '<p class="paper-credit">' . architrave_site_credit_linked() . '</p>'
		. substr( $content, $close );
}
add_filter( 'render_block_core/column', 'architrave_paper_credit', 8, 2 );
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

function architrave_frame_customize( $wp_customize ) {
	$wp_customize->add_section(
		'architrave_layout',
		array(
			'title'    => __( 'Layout', 'architrave' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'architrave_frame',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',

			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'architrave_frame',
		array
		(
			'type'        => 'checkbox',
			'section'     => 'architrave_layout',
			'label'       => __( 'Frame the page', 'architrave' ),
			'description' => __( 'Insets the site from the edge of the window and lifts the reading column onto its own surface. The column scrolls instead of the window. Turn this off if scrolling or jumping to a heading misbehaves.', 'architrave' ),
		)
	);
}
add_action( 'customize_register', 'architrave_frame_customize' );
