<?php

defined( 'ABSPATH' ) || exit;

function architrave_post_neighbour_card( $post, $direction ) {
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	$title = get_the_title( $post );
	if ( '' === trim( wp_strip_all_tags( $title ) ) ) {
		$title = get_the_date( '', $post );
	}
	$label = 'previous' === $direction
		/* translators: small line on the card that links to the older post, above its title. */
		? __( 'Previous post', 'architrave' )
		/* translators: small line on the card that links to the newer post, above its title. */
		: __( 'Next post', 'architrave' );

	$url = get_permalink( $post );

	$excerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 32 );
	$more    = '';
	$panel   = '';
	if ( '' !== trim( $excerpt ) && ! post_password_required( $post ) ) {
		$panel_id = 'post-neighbour-summary-' . $direction;
		$more     = sprintf(
			'<button type="button" class="post-neighbour-more" aria-expanded="false" aria-controls="%1$s" aria-label="%2$s">%3$s</button>',
			esc_attr( $panel_id ),
			/* translators: name of the small button on a previous/next post card that shows the post's summary, read by screen readers. */
			esc_attr__( 'Show a summary', 'architrave' ),
			architrave_icon( 'more', 'class="post-neighbour-more-icon"' )
		);
		$panel    = sprintf(
			'<div class="post-neighbour-summary" id="%1$s"><div class="post-neighbour-summary-inner"><p class="post-neighbour-excerpt">%2$s</p><a class="quire-button small post-neighbour-view" href="%3$s" tabindex="-1">%4$s</a></div></div>',
			esc_attr( $panel_id ),
			esc_html( $excerpt ),
			esc_url( $url ),
			/* translators: button under the summary on a previous/next post card. */
			esc_html__( 'View post', 'architrave' )
		);
	}

	$date_html = '';
	if ( '' !== trim( wp_strip_all_tags( get_the_title( $post ) ) ) ) {
		$date_html = sprintf(
			'<time class="post-neighbour-date" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( 'c', $post ) ),
			esc_html( get_the_date( '', $post ) )
		);
	}
	$label_html = sprintf(
		'<small class="post-neighbour-label"><span>%1$s</span>%2$s</small>',
		esc_html( $label ),
		$date_html
	);

	return sprintf(
		'<div class="post-neighbour is-%1$s"><div class="post-neighbour-head">%2$s%3$s</div><a class="post-neighbour-title" href="%4$s" rel="%5$s">%6$s</a>%7$s</div>',
		esc_attr( $direction ),
		$label_html,
		$more,
		esc_url( $url ),
		'previous' === $direction ? 'prev' : 'next',
		wp_kses_post( $title ),
		$panel
	);
}

function architrave_post_neighbours_script() {
	if ( ! is_singular( 'post' ) || ! architrave_part_shown( 'neighbours' ) ) {
		return;
	}
	wp_enqueue_script(
		'architrave-post-neighbours',
		get_theme_file_uri( 'assets/js/post-neighbours.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/post-neighbours.js' ) ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'architrave_post_neighbours_script' );

function architrave_render_post_neighbours() {
	if ( ! is_singular( 'post' ) || ! architrave_part_shown( 'neighbours' ) ) {
		return '';
	}
	$previous = architrave_post_neighbour_card( get_previous_post(), 'previous' );
	$next     = architrave_post_neighbour_card( get_next_post(), 'next' );
	if ( '' === $previous && '' === $next ) {
		return '';
	}
	return sprintf(
		'<nav class="post-neighbours" aria-label="%1$s">%2$s%3$s</nav>',
		/* translators: name of the navigation to the previous and next post, read by screen readers. */
		esc_attr__( 'More posts', 'architrave' ),
		$previous,
		$next
	);
}

function architrave_post_neighbours_slot( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || false === strpos( $block['attrs']['className'] ?? '', 'post-neighbours-slot' ) ) {
		return $block_content;
	}
	return architrave_render_post_neighbours();
}
add_filter( 'render_block', 'architrave_post_neighbours_slot', 10, 2 );
