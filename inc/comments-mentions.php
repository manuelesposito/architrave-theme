<?php

defined( 'ABSPATH' ) || exit;

function architrave_in_comments_block( $step = 0 ) {
	static $depth = 0;
	$depth = max( 0, $depth + (int) $step );
	return $depth > 0;
}

function architrave_comments_block_scope( $args, $name ) {
	if ( ! in_array( $name, array( 'core/comments', 'core/post-comments' ), true ) ) {
		return $args;
	}
	$render = $args['render_callback'] ?? null;
	if ( ! is_callable( $render ) ) {
		return $args;
	}
	$args['render_callback'] = static function ( $attributes, $content, $block ) use ( $render ) {
		architrave_in_comments_block( 1 );
		try {
			return $render( $attributes, $content, $block );
		} finally {
			architrave_in_comments_block( -1 );
		}
	};
	return $args;
}
add_filter( 'register_block_type_args', 'architrave_comments_block_scope', 10, 2 );

function architrave_comments_people_only( $query ) {
	if ( is_admin() || ! architrave_in_comments_block() ) {
		return;
	}
	$type = $query->query_vars['type'] ?? '';
	if ( '' === $type || 'all' === $type || ( is_array( $type ) && empty( $type ) ) ) {
		$query->query_vars['type'] = 'comment';
	}
}
add_action( 'pre_get_comments', 'architrave_comments_people_only' );

function architrave_comment_page_counts_people( $comment_args ) {
	$type = $comment_args['type'] ?? '';
	if ( ! is_admin() && ( '' === $type || 'all' === $type ) ) {
		$comment_args['type'] = 'comment';
	}
	return $comment_args;
}
add_filter( 'get_page_of_comment_query_args', 'architrave_comment_page_counts_people' );

function architrave_comments_number_people_only( $count, $post_id ) {

	if ( is_admin() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $count;
	}
	static $cache = array();
	$post_id = (int) $post_id;
	if ( ! isset( $cache[ $post_id ] ) ) {
		$cache[ $post_id ] = (int) get_comments(
			array(
				'post_id' => $post_id,
				'type'    => 'comment',
				'status'  => 'approve',
				'count'   => true,
			)
		);
	}
	return $cache[ $post_id ];
}
add_filter( 'get_comments_number', 'architrave_comments_number_people_only', 10, 2 );

function architrave_comment_mentions( $post_id ) {
	return get_comments(
		array(
			'post_id' => (int) $post_id,
			'type'    => 'pings',
			'status'  => 'approve',
			'orderby' => 'comment_date_gmt',
			'order'   => 'ASC',
		)
	);
}

function architrave_comment_mention_title( $title ) {
	$title = trim( html_entity_decode( (string) $title, ENT_QUOTES, 'UTF-8' ) );
	$site  = trim( html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' !== $site ) {
		foreach ( array( ' – ', ' — ', ' - ', ' | ' ) as $sep ) {
			$tail = $sep . $site;
			if ( mb_strlen( $title ) > mb_strlen( $tail ) && str_ends_with( $title, $tail ) ) {
				return trim( mb_substr( $title, 0, -mb_strlen( $tail ) ) );
			}
		}
	}
	return $title;
}

function architrave_comments_mentions_block( $block_content, $block ) {
	if ( 'core/post-comments-form' !== ( $block['blockName'] ?? '' ) || is_admin() ) {
		return $block_content;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return $block_content;
	}
	$mentions = architrave_comment_mentions( $post_id );
	if ( empty( $mentions ) ) {
		return $block_content;
	}

	$rows = '';
	foreach ( $mentions as $mention ) {
		$title = architrave_comment_mention_title( $mention->comment_author );
		if ( '' === $title ) {
			$title = (string) $mention->comment_author_url;
		}
		$url  = esc_url( $mention->comment_author_url );
		$date = esc_html( date_i18n( function_exists( 'architrave_date_format' ) ? architrave_date_format() : 'j F Y', strtotime( $mention->comment_date ) ) );
		$rows .= '<li>'
			. ( '' !== $url
				? '<a href="' . $url . '">' . esc_html( $title ) . '</a>'
				: '<span>' . esc_html( $title ) . '</span>' )
			. '<span class="comments-mentions-date">' . $date . '</span>'
			. '</li>';
	}

	return '<section class="comments-mentions">'
		. '<h2 class="comments-mentions-title">' . esc_html__( 'Pingbacks', 'architrave' )  . '</h2>'
		. '<ul class="comments-mentions-list">' . $rows . '</ul>'
		. '</section>'
		. $block_content;
}
add_filter( 'render_block', 'architrave_comments_mentions_block', 10, 2 );
