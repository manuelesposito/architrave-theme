<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_parts_offered() {
	return array(
		'settings'   => array( __( 'Settings button', 'architrave' ), __( 'Text size, light and dark, for readers.', 'architrave' ) ),
		'share'      => array( __( 'Share buttons', 'architrave' ), __( 'Copy URL on articles and post lists.', 'architrave' ) ),
		'comments'   => array( __( 'Comments', 'architrave' ), __( 'Icons, counts, comments and the form. Nothing is deleted.', 'architrave' ) ),
		'contents'   => array( __( 'Contents button', 'architrave' ), __( 'The list of an article\'s headings.', 'architrave' ) ),
		'focus'      => array( __( 'Focus button', 'architrave' ), __( 'Hides everything around the text.', 'architrave' ) ),
		'author'     => array( __( 'Author', 'architrave' ), __( 'Name, picture and bio under a post.', 'architrave' ) ),
		'neighbours' => array( __( 'Previous and next post', 'architrave' ), __( 'The two cards at the end of a post.', 'architrave' ) ),
		'related'    => array( __( 'Related posts', 'architrave' ), __( 'The list from Jetpack under a post.', 'architrave' ) ),
	);
}

function architrave_part_asked( $part ) {
	return 'related' !== $part || ( function_exists( 'architrave_related_posts_possible' ) && architrave_related_posts_possible() );
}

function architrave_part_shown( $part ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
	foreach ( array( 'ldp-hide' => 'architrave_nav_owner_preview', 'hide' => 'architrave_nav_preview_allowed' ) as $key => $may ) {
		if ( isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) && $may() ) {
			return ! in_array( $part, explode( ',', sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) ), true );
		}
	}
	// phpcs:enable
	$saved = architrave_nav_saved();
	return 'hide' !== ( $saved[ 'part_' . $part ] ?? 'show' );
}

function architrave_settings_shown() {
	if ( architrave_part_shown( 'settings' ) ) {
		return true;
	}
	return architrave_panel_active() && current_user_can( 'edit_theme_options' ) && ! architrave_nav_owner_preview();
}

function architrave_share_shown() {
	return architrave_part_shown( 'share' );
}

function architrave_comments_shown() {
	return architrave_part_shown( 'comments' );
}

function architrave_search_shown() {
	return 'hidden' !== architrave_nav_search();
}

function architrave_settings_gone_style() {
	if ( architrave_settings_shown() || ! architrave_panel_active() ) {
		return;
	}
	wp_register_style( 'architrave-settings-gone', false, array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_style( 'architrave-settings-gone' );
	wp_add_inline_style( 'architrave-settings-gone', '[data-reading-panel-open]{display:none!important}' );
}
add_action( 'wp_enqueue_scripts', 'architrave_settings_gone_style', 13 );

function architrave_settings_body_class( $classes ) {
	if ( ! architrave_settings_shown() ) {
		$classes[] = 'settings-hidden';
	}
	return $classes;
}
add_filter( 'body_class', 'architrave_settings_body_class' );

function architrave_comments_not_drawn( $html, $block ) {
	$blocks = array( 'core/comments', 'core/post-comments', 'core/post-comments-form', 'core/post-comments-count', 'core/post-comments-link', 'core/latest-comments' );
	if ( ! in_array( $block['blockName'] ?? '', $blocks, true ) || is_admin() || wp_is_serving_rest_request() || architrave_comments_shown() ) {
		return $html;
	}
	return '';
}
add_filter( 'pre_render_block', 'architrave_comments_not_drawn', 10, 2 );

function architrave_author_not_drawn( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || ! architrave_block_has_class( $block, 'author-box' ) ) {
		return $block_content;
	}
	return architrave_part_shown( 'author' ) ? $block_content : '';
}
add_filter( 'render_block', 'architrave_author_not_drawn', 10, 2 );

function architrave_related_not_asked( $enabled ) {
	return $enabled && architrave_part_shown( 'related' );
}
add_filter( 'jetpack_relatedposts_filter_enabled_for_request', 'architrave_related_not_asked', 99 );

function architrave_phone_dock_parts( $block_content, $block ) {
	if ( 'core/group' === ( $block['blockName'] ?? '' ) && architrave_block_has_class( $block, 'sheet-takeover' ) ) {
		return architrave_search_shown() ? $block_content : '';
	}
	if ( 'core/html' !== ( $block['blockName'] ?? '' ) || ! str_contains( $block_content, 'class="mobile-dock"' ) ) {
		return $block_content;
	}
	$out = $block_content;
	if ( ! architrave_search_shown() ) {
		$out = preg_replace( '~<button\b[^>]*\bmobile-dock-search\b.*?</button>\s*~s', '', $out, 1 ) ?? $out;
	}
	if ( ! architrave_settings_shown() ) {
		$out = preg_replace( '~<span\b[^>]*\bmobile-live-design-slot\b.*?</button>\s*</span>\s*~s', '', $out, 1 ) ?? $out;
	}
	return preg_replace( '~<div class="mobile-dock">\s*</div>\s*~', '', $out, 1 ) ?? $out;
}
add_filter( 'render_block', 'architrave_phone_dock_parts', 100, 2 );

function architrave_more_holds_something( $foot ) {

	if ( isset( $_GET['menu'] ) && 'none' === $_GET['menu'] && architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		return false;
	}
	$at = strpos( $foot, 'id="rail-more-menu"' );
	if ( false === $at ) {
		return true;
	}
	$menu     = preg_replace( '/<!--.*?-->/s', '', substr( $foot, $at ) );
	$settings = strpos( $menu, 'class="rail-more-controls"' );
	$language = strpos( $menu, 'rail-more-language-region' );
	$own      = false === $settings ? $menu : substr( $menu, 0, $settings );
	if ( false !== $settings && false !== $language && $language > $settings ) {
		$own .= substr( $menu, $language );
	}
	return (bool) preg_match( '/<(?:a\s[^>]*\bhref|button\b|input\b|select\b)/', $own );
}

function architrave_foot_one_line( $block_content, $block ) {
	static $search = '', $moved = false;
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) ) {
		return $block_content;
	}
	if ( architrave_block_has_class( $block, 'sidebar-search' ) ) {
		$search = $block_content;
		$moved  = false;
		return $block_content;
	}
	if ( architrave_block_has_class( $block, 'nav-end' ) ) {
		$at = $moved && '' !== $search ? strpos( $block_content, $search ) : false;
		if ( false !== $at ) {
			$block_content = substr( $block_content, 0, $at ) . substr( $block_content, $at + strlen( $search ) );
		}
		$search = '';
		$moved  = false;
		return $block_content;
	}
	if ( ! architrave_block_has_class( $block, 'rail-foot' ) ) {
		return $block_content;
	}
	if ( ! architrave_frame_enabled() ) {

		$empty = ! architrave_settings_shown() && ! architrave_more_holds_something( $block_content );
		return $empty ? preg_replace( '/\brail-foot\b/', 'rail-foot no-more', $block_content, 1 ) : $block_content;
	}
	$says    = array();
	$no_more = architrave_more_may_leave() && ! architrave_more_holds_something( $block_content );
	$more    = strpos( $block_content, 'rail-more-trigger' );
	$button  = false === $more ? false : strrpos( substr( $block_content, 0, $more ), '<button' );
	if ( $no_more ) {
		$says[] = 'no-more';
		if ( false !== $button && '' !== $search && 'end' === architrave_nav_search() ) {
			$block_content = substr( $block_content, 0, $button ) . $search . substr( $block_content, $button );
			$moved         = true;
			$says[]        = 'has-search';
		}
	}
	if ( ! str_contains( $block_content, 'rail-foot-design' ) ) {
		$says[] = 'no-settings';

		if ( $no_more && ! $moved && false !== $button && '' === trim( preg_replace( '/^\s*<div\b[^>]*>/', '', substr( $block_content, 0, $button ) ) ) ) {
			$says[] = 'is-empty';
		}
	}
	return $says ? preg_replace( '/\brail-foot\b/', 'rail-foot ' . implode( ' ', $says ), $block_content, 1 ) : $block_content;
}
add_filter( 'render_block', 'architrave_foot_one_line', 100, 2 );
