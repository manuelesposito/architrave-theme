<?php

defined( 'ABSPATH' ) || exit;

function architrave_template_has_comments() {
	if ( ! architrave_comments_shown() ) {
		return false;
	}
	global $_wp_current_template_content;
	$template = is_string( $_wp_current_template_content ) ? $_wp_current_template_content : '';
	if ( '' === $template || preg_match( '/<!-- wp:(?:post-)?comments[\s-]/', $template ) ) {
		return true;
	}
	$own = preg_replace( '/<!-- wp:template-part \{[^>]*"slug":"(?:sidebar|mobile-nav|credit)"[^>]*\/-->/', '', $template );
	return (bool) preg_match( '/<!-- wp:(?:template-part|pattern|block)\s/', $own );
}

function architrave_comments_side_enabled() {
	if ( ! function_exists( 'architrave_frame_enabled' ) || ! architrave_frame_enabled() ) {
		return false;
	}
	if ( ! is_singular() ) {
		return false;
	}

	if ( ! architrave_template_has_comments() ) {
		return false;
	}

	return (bool) apply_filters( 'architrave_comments_side_enabled', true );
}

function architrave_comments_side_title() {
	$count = (int) get_comments_number();
	if ( $count < 1 ) {
		return __( 'No comments yet', 'architrave' );
	}
	return sprintf(
		/* translators: %s: number of comments. */
		_n( '%s comment', '%s comments', $count, 'architrave' ),
		number_format_i18n( $count )
	);
}

function architrave_comments_side_shell( $content, $block ) {
	if ( empty( $block['attrs']['className'] )
		|| false === strpos( $block['attrs']['className'], 'content-column' ) ) {
		return $content;
	}
	if ( ! architrave_comments_side_enabled() ) {
		return $content;
	}

	$count = (int) get_comments_number();

	if ( ! comments_open() && $count < 1 ) {
		return $content;
	}
	$open_label = $count < 1
		? __( 'Leave a comment', 'architrave' )
		: sprintf(
			/* translators: %s: number of comments. */
			_n( 'Show %s comment', 'Show %s comments', $count, 'architrave' ),
			number_format_i18n( $count )
		);

	$shell = '<span class="comments-open quire-surface quire-tooltip" data-side="bottom" data-align="end">'

		. '<button type="button" class="quire-button ghost comments-open-btn" aria-controls="comments-side" aria-expanded="false" aria-label="' . esc_attr( $open_label ) . '">'
		. architrave_icon( 'message-circle' )
		. '<span>' . esc_html( $open_label ) . '</span>'

		. ( $count > 0 ? '<span class="comments-count" aria-hidden="true">' . esc_html( number_format_i18n( $count ) ) . '</span>' : '' )
		. '</button>'
		. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html( $open_label ) . '</span></span>'

		. '<div class="comments-peek" aria-hidden="true"></div>'
		. '<aside class="comments-side quire-surface" id="comments-side" aria-label="' . esc_attr__( 'Comments', 'architrave' ) . '">'
		. '<div class="comments-side-head">'
		. '<div class="comments-side-head-row">'
		. '<h2 class="comments-side-title">' . esc_html( architrave_comments_side_title() ) . '</h2>'

		. '<span class="comments-side-actions">'
		. '<span class="comments-close">'
		. '<button type="button" class="quire-button ghost comments-close-btn" aria-controls="comments-side" aria-expanded="true">'

		. architrave_icon( 'message-circle' )
		. '<span>' . esc_html__( 'Collapse comments', 'architrave' ) . '</span>'
		. '</button></span>'
		. '</span>'
		. '</div>'
		. '</div>'
		. '<div class="comments-side-scroll"><div class="comments-side-inner"></div></div>'

		. '<div class="comments-side-foot"></div>'
		. '</aside>'

		. '<noscript><style>.comments-open{display:none}</style></noscript>';

	return $content . $shell;
}
add_filter( 'render_block_core/column', 'architrave_comments_side_shell', 11, 2 );

function architrave_comments_side_reply_mark( $content, $block ) {
	if ( 'core/comment-reply-link' !== ( $block['blockName'] ?? '' ) ) {
		return $content;
	}
	if ( false === strpos( $content, '<a' ) || false !== strpos( $content, 'comment-reply-mark' ) ) {
		return $content;
	}
	if ( ! architrave_comments_side_enabled() ) {
		return $content;
	}
	$icon = architrave_icon( 'reply', 'class="comment-reply-mark"' );
	if ( '' === $icon ) {
		return $content;
	}
	return preg_replace(
		'/(<a\b[^>]*>)(.*?)(<\/a>)/s',
		'$1' . $icon . '<span>$2</span>$3',
		$content,
		1
	);
}
add_filter( 'render_block', 'architrave_comments_side_reply_mark', 11, 2 );

function architrave_comments_side_assets() {
	if ( ! architrave_comments_side_enabled() ) {
		return;
	}
	$css = get_theme_file_path( 'assets/css/comments-side.css' );
	wp_enqueue_style(
		'architrave-comments-side',
		get_theme_file_uri( 'assets/css/comments-side.css' ),
		array( 'architrave-style' ),
		file_exists( $css ) ? (string) filemtime( $css ) : wp_get_theme()->get( 'Version' )
	);
	$js = get_theme_file_path( 'assets/js/comments-side.js' );
	wp_enqueue_script(
		'architrave-comments-side',
		get_theme_file_uri( 'assets/js/comments-side.js' ),
		array( 'architrave-comments-fold' ),
		file_exists( $js ) ? (string) filemtime( $js ) : wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	$pin = get_theme_file_path( 'assets/js/post-actions-pin.js' );
	wp_enqueue_script(
		'architrave-post-actions-pin',
		get_theme_file_uri( 'assets/js/post-actions-pin.js' ),
		array( 'architrave-comments-side', 'architrave-scroll-root' ),
		file_exists( $pin ) ? (string) filemtime( $pin ) : wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}

add_action( 'wp_enqueue_scripts', 'architrave_comments_side_assets', 20 );
