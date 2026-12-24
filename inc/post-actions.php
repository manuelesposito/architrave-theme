<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_share_control() {

	$arrows = (bool) apply_filters( 'architrave_post_arrows_shown', false );
	$all    = architrave_share_split( get_queried_object_id() ) . ( $arrows ? architrave_post_arrows( get_queried_object_id() ) : '' );
	return '' === $all ? '' : '<span class="post-actions">' . $all . '</span>';
}

function architrave_share_split( $post_id ) {
	$copied = ' data-copied="' . esc_attr__( 'Copied', 'architrave' ) . '"'
		. ' data-failed="' . esc_attr__( 'Could not copy', 'architrave' ) . '"';
	$comments = architrave_share_comments( $post_id );
	if ( ! architrave_share_shown() ) {
		return '' === $comments ? '' : '<span class="post-share-split">' . $comments . '</span>';
	}
	return '<span class="post-share-split">'
		. '<span class="quire-tooltip post-share" data-side="top">'
		. '<button type="button" class="quire-button copy-md-btn copy-url-btn" aria-label="' . esc_attr__( 'Copy URL', 'architrave' ) . '" data-post-copy'
		. ' data-post-copy-url="' . esc_url( get_permalink( $post_id ) ) . '">'
		. architrave_icon( 'link' )
		. '</button>'
		. '<span class="quire-tooltip-bubble" role="tooltip" data-post-copy-tip' . $copied . '>'
		. esc_html__( 'Copy URL', 'architrave' ) . '</span>'
		. '</span>'
		. apply_filters( 'architrave_share_more', '', $post_id )
		. $comments
		. '</span>';
}

function architrave_post_arrows( $post_id ) {
	if ( ! $post_id || ! is_singular( 'post' ) || ! architrave_part_shown( 'neighbours' ) ) {
		return '';
	}
	$older = get_previous_post();
	$newer = get_next_post();
	$arrow = function ( $to, $icon, $what ) {
		if ( ! $to ) {
			return '';
		}
		/* translators: 1: "Older post" or "Newer post", 2: the post's title. */
		$label = sprintf( __( '%1$s: %2$s', 'architrave' ), $what, get_the_title( $to ) );
		return '<span class="quire-tooltip post-arrow" data-side="top">'
			. '<a class="quire-button copy-md-btn post-arrow-btn" href="' . esc_url( get_permalink( $to ) ) . '" aria-label="' . esc_attr( $label ) . '">'
			. architrave_icon( $icon )
			. '</a>'
			. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html( $label ) . '</span>'
			. '</span>';
	};
	return $arrow( $older, 'arrow-left', __( 'Older post', 'architrave' ) )
		. $arrow( $newer, 'arrow-right', __( 'Newer post', 'architrave' ) );
}

function architrave_comments_pill( $post_id ) {
	$count = (int) get_comments_number( $post_id );

	$icon = architrave_icon( 'message-circle' );

	if ( $count < 1 ) {
		return '<a class="quire-button ghost comments-pill comments-pill-empty" href="' . esc_url( get_comments_link( $post_id ) ) . '">'
			. $icon
			. '<span class="screen-reader-text">' . esc_html__( 'Leave a comment', 'architrave' ) . '</span>'
			. '</a>';
	}
	return '<a class="quire-button ghost comments-pill" href="' . esc_url( get_comments_link( $post_id ) ) . '">'
		. $icon
		. '<span>' . esc_html( number_format_i18n( $count ) ) . '</span>'
		. '<span class="screen-reader-text">' . esc_html__( 'comments', 'architrave' ) . '</span>'
		. '</a>';
}

function architrave_listen_count_on_date( $block_content, $block ) {
	if ( 'core/post-date' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $block_content;
	}
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'article-meta' ) ) {
		return $block_content;
	}

	$post_id = get_queried_object_id();

	$pill = architrave_share_control();

	$author = apply_filters( 'architrave_show_byline', false )
		? get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) )
		: '';
	if ( $author ) {
		$byline = '<span class="article-byline">'
			/* translators: %s: the writer's name. */
			. sprintf( esc_html__( 'by %s', 'architrave' ), '<span class="article-byline-name">' . esc_html( $author ) . '</span>' )
			. '</span><span class="article-meta-dot" aria-hidden="true">&middot;</span>';
		$open = strpos( $block_content, '>' );
		if ( false !== $open ) {
			$block_content = substr( $block_content, 0, $open + 1 ) . $byline . substr( $block_content, $open + 1 );
		}
	}

	$at = strrpos( $block_content, '</' );
	if ( false === $at ) {
		return $block_content;
	}

	return substr( $block_content, 0, $at ) . $pill . substr( $block_content, $at );
}
add_filter( 'render_block', 'architrave_listen_count_on_date', 10, 2 );

function architrave_card_count_on_date( $block_content, $block, $instance ) {
	if ( 'core/post-date' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'post-meta' ) ) {
		return $block_content;
	}

	$post_id = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : get_the_ID();
	if ( ! $post_id ) {
		return $block_content;
	}

	$pill = architrave_comments_shown() && ( get_comments_number( $post_id ) || comments_open( $post_id ) )
		? architrave_comments_pill( $post_id )
		: '';

	$pill .= architrave_share_split( $post_id );
	if ( '' === $pill ) {
		return $block_content;
	}
	$pill = '<span class="post-actions">' . $pill . '</span>';

	$at = strrpos( $block_content, '</' );
	if ( false === $at ) {
		return $block_content;
	}

	return substr( $block_content, 0, $at ) . $pill . substr( $block_content, $at );
}
add_filter( 'render_block', 'architrave_card_count_on_date', 10, 3 );

function architrave_share_comments( $post_id ) {
	if ( ! is_singular( 'post' ) || (int) get_queried_object_id() !== (int) $post_id || ! function_exists( 'architrave_sections_comments_link' ) ) {
		return '';
	}
	$link = architrave_sections_comments_link();
	if ( '' === $link ) {
		return '';
	}
	$count = (int) get_comments_number( $post_id );
	$label = function_exists( 'architrave_comments_fold_label' ) ? architrave_comments_fold_label( $count ) : __( 'Comments', 'architrave' );
	return '<span class="quire-tooltip contents-bar-tip" data-side="top">' . $link
		. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html( $label ) . '</span></span>';
}
