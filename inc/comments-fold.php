<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_comments_fold_label( $count ) {
	if ( $count < 1 ) {
		return __( 'Leave a comment', 'architrave' );
	}
	return sprintf(
		/* translators: %s: number of comments. */
		_n( 'Show %s comment', 'Show %s comments', $count, 'architrave' ),
		number_format_i18n( $count )
	);
}

function architrave_comments_fold( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) ) {
		return $block_content;
	}
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'comments-section' ) ) {
		return $block_content;
	}

	if ( ! architrave_comments_shown() ) {
		return '';
	}

	$count = (int) get_comments_number();
	if ( ! comments_open() && $count < 1 ) {
		return $block_content;
	}

	$label = architrave_comments_fold_label( $count );

	return '<div class="comments-fold-seam">'

		. '<button type="button" class="quire-button" aria-expanded="false"'
		. ' aria-controls="comments-fold" data-comments-fold'
		. ' data-label-closed="' . esc_attr( $label ) . '"'

		. ' data-label-open="' . esc_attr(
			$count < 1
				? __( 'Hide comment form', 'architrave' )
				: __( 'Hide comments', 'architrave' )
		) . '">'
		. esc_html( $label )
		. '</button>'

		. apply_filters( 'architrave_comments_actions', '', get_the_ID() )
		. '</div>'
		. '<div class="quire-nav-section-body comments-fold-body" id="comments-fold">'
		. '<div>' . $block_content . '</div></div>';
}
add_filter( 'render_block', 'architrave_comments_fold', 15, 2 );
