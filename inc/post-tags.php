<?php

defined( 'ABSPATH' ) || exit;

function architrave_post_tags_prefix( $parsed ) {
	if ( ! is_array( $parsed ) || 'core/post-terms' !== ( $parsed['blockName'] ?? '' ) ) {
		return $parsed;
	}
	$classes = preg_split( '/\s+/', (string) ( $parsed['attrs']['className'] ?? '' ) );
	if ( in_array( 'article-tags', $classes, true ) ) {
		/* translators: label before a post's list of tags, followed by the tags. */
		$parsed['attrs']['prefix'] = __( 'Tags:', 'architrave' ) . ' ';
	}
	return $parsed;
}
add_filter( 'render_block_data', 'architrave_post_tags_prefix' );

function architrave_post_tags_off_release( $block_content, $block ) {
	if ( 'core/post-terms' !== ( $block['blockName'] ?? '' ) || ! is_singular( 'post' ) ) {
		return $block_content;
	}
	$classes = preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ) );
	if ( ! array_intersect( array( 'article-tags', 'article-categories' ), $classes ) ) {
		return $block_content;
	}
	if ( function_exists( 'architrave_release_themes_for_post' ) && architrave_release_themes_for_post( get_the_ID() ) ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block', 'architrave_post_tags_off_release', 10, 2 );

function architrave_hide_uncategorized( $block_content, $block ) {
	if ( 'category' !== ( $block['attrs']['term'] ?? '' ) ) {
		return $block_content;
	}
	$terms = get_the_terms( get_the_ID(), 'category' );
	if ( ! is_array( $terms ) || 1 !== count( $terms ) ) {
		return $block_content;
	}
	$only = reset( $terms );
	if ( (int) get_option( 'default_category' ) === (int) $only->term_id && 'uncategorized' === $only->slug ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block_core/post-terms', 'architrave_hide_uncategorized', 10, 2 );
