<?php

defined( 'ABSPATH' ) || exit;

function architrave_link_post_url( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || ! preg_match( '/<a\s[^>]*href=(["\'])(.*?)\1/i', $post->post_content, $m ) ) {
		return '';
	}
	return html_entity_decode( $m[2], ENT_QUOTES );
}

function architrave_link_card( $post_id ) {
	$url = architrave_link_post_url( $post_id );
	if ( ! $url ) {
		return '';
	}

	$host  = preg_replace( '/^www\./i', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$title = get_the_title( $post_id );
	$label = $host ? $title . ' (' . $host . ')' : $title;

	$shot = get_the_post_thumbnail(
		$post_id,
		'medium_large',
		array(
			'class'   => 'post-link-shot',
			'alt'     => '',
			'loading' => 'lazy',
		)
	);

	$out  = '<div class="post-link-card quire-surface ' . ( $shot ? 'has-shot' : 'no-shot' ) . '">';
	$out .= '<a class="card-cover" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '"></a>';
	$out .= $shot;

	$out .= '<span class="card-text">';
	$out .= '<span class="card-title">' . esc_html( $title ) . '</span>';
	if ( $host ) {
		$out .= '<span class="card-sub">' . esc_html( $host ) . '</span>';
	}
	$out .= '</span>';

	$out .= '</div>';
	return $out;
}

function architrave_link_card_in_content( $block_content, $block ) {
	if ( 'core/post-content' !== $block['blockName'] ) {
		return $block_content;
	}
	$post_id = $block['context']['postId'] ?? get_the_ID();
	if ( 'link' !== get_post_format( $post_id ) ) {
		return $block_content;
	}
	$card = architrave_link_card( $post_id );
	if ( ! $card ) {
		return $block_content;
	}

	$block_content = preg_replace(
		'#(<div\b[^>]*\bclass="[^"]*\bentry-content\b[^"]*"[^>]*>)\s*<p\b[^>]*>\s*<a\b[^>]*>.*?</a>\s*</p>#s',
		'$1',
		$block_content,
		1
	);

	return preg_replace_callback(
		'#<div\b[^>]*\bclass="[^"]*\bentry-content\b[^"]*"[^>]*>#',
		static function ( $m ) use ( $card ) {
			return $m[0] . $card;
		},
		$block_content,
		1
	);
}
add_filter( 'render_block', 'architrave_link_card_in_content', 11, 2 );

function architrave_link_card_owns_featured_image( $block_content, $block ) {
	if ( 'core/post-featured-image' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $block_content;
	}
	if ( 'link' !== get_post_format( $block['context']['postId'] ?? get_the_ID() ) ) {
		return $block_content;
	}
	return '';
}
add_filter( 'render_block', 'architrave_link_card_owns_featured_image', 10, 2 );
