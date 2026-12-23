<?php

defined( 'ABSPATH' ) || exit;

function architrave_page_updated_asked() {
	if ( ! is_singular( 'page' ) ) {
		return false;
	}

	$page = get_queried_object();
	if ( ! $page instanceof WP_Post ) {
		return false;
	}

	return str_contains( $page->post_content, 'page-updated' );
}

function architrave_page_updated_line( $page ) {
	$human   = get_post_modified_time( get_option( 'date_format' ), false, $page, true );
	$machine = get_post_modified_time( 'Y-m-d', false, $page );

	$time = sprintf( '<time datetime="%s">%s</time>', esc_attr( $machine ), esc_html( $human ) );

	return sprintf(
		'<p class="page-updated">%s</p>',
		sprintf(
			/* translators: %s: the date the page was last edited. */
			esc_html__( 'Last updated %s', 'architrave' ),
			$time
		)
	);
}

function architrave_page_updated_block( $block_content, $block ) {
	$name = isset( $block['blockName'] ) ? $block['blockName'] : '';

	if ( 'core/html' === $name && str_contains( $block_content, 'page-updated' ) ) {
		return '';
	}

	if ( 'core/post-title' !== $name || ! architrave_page_updated_asked() ) {
		return $block_content;
	}

	if ( (int) get_the_ID() !== (int) get_queried_object_id() ) {
		return $block_content;
	}

	return $block_content . architrave_page_updated_line( get_queried_object() );
}
add_filter( 'render_block', 'architrave_page_updated_block', 9, 2 );

