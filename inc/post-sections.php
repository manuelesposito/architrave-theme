<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ARCHITRAVE_SECTIONS_MINIMUM = 3;

function architrave_section_anchor( $text, $index = 0 ) {
	$slug = sanitize_title( wp_strip_all_tags( $text ) );
	if ( '' === $slug ) {

		$slug = 'section';
	}
	return $index > 0 ? $slug . '-' . ( $index + 1 ) : $slug;
}

function architrave_post_sections( $post = null ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post || '' === trim( $post->post_content ) ) {
		return array();
	}

	static $cache = array();
	if ( isset( $cache[ $post->ID ] ) ) {
		return $cache[ $post->ID ];
	}

	$found = array();

	$seen  = array_fill_keys( array( 'content', 'mobile-panel', 'post-sections', 'post-sections-phone-list', 'rail-more-menu', 'architrave-rail', 'architrave-rail-shut' ), 1 );

	$walk = static function ( $blocks ) use ( &$walk, &$found, &$seen ) {
		foreach ( $blocks as $block ) {
			if ( 'core/heading' === $block['blockName'] ) {
				$level = isset( $block['attrs']['level'] ) ? (int) $block['attrs']['level'] : 2;
				if ( 2 === $level ) {

					$text = trim( wp_strip_all_tags( $block['innerHTML'] ) );
					if ( '' !== $text ) {
						if ( ! empty( $block['attrs']['anchor'] ) ) {
							$id = $block['attrs']['anchor'];
						} else {
							$slug  = sanitize_title( $text );
							$count = isset( $seen[ $slug ] ) ? $seen[ $slug ] : 0;
							$id    = architrave_section_anchor( $text, $count );

							$seen[ $slug ] = $count + 1;
						}
						$found[] = array(
							'id'   => $id,
							'text' => $text,
						);
					}
				}
			}
			if ( ! empty( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};
	$walk( parse_blocks( $post->post_content ) );

	$cache[ $post->ID ] = $found;
	return $found;
}

function architrave_section_heading_anchor( $block_content, $block ) {
	if ( 'core/heading' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $block_content;
	}
	$level = isset( $block['attrs']['level'] ) ? (int) $block['attrs']['level'] : 2;
	if ( 2 !== $level ) {
		return $block_content;
	}

	if ( ! empty( $block['attrs']['anchor'] ) ) {
		return $block_content;
	}

	$sections = architrave_post_sections( get_queried_object_id() );
	if ( ! $sections ) {
		return $block_content;
	}

	$text = trim( wp_strip_all_tags( $block_content ) );

	static $consumed = array();
	$post_id = get_queried_object_id();
	$from    = isset( $consumed[ $post_id ] ) ? $consumed[ $post_id ] : 0;

	for ( $i = $from; $i < count( $sections ); $i++ ) {
		if ( $sections[ $i ]['text'] === $text ) {
			$consumed[ $post_id ] = $i + 1;
			return preg_replace(
				'/<h2\b(?![^>]*\bid=)/i',
				'<h2 id="' . esc_attr( $sections[ $i ]['id'] ) . '"',
				$block_content,
				1
			);
		}
	}

	return $block_content;
}
add_filter( 'render_block', 'architrave_section_heading_anchor', 10, 2 );

function architrave_sections_list( $sections ) {
	$rows  = '';
	$index = 0;
	foreach ( $sections as $section ) {

		$rows .= sprintf(
			'<li style="--row-index:%1$d"><a class="quire-link" href="#%2$s">'
				. '<span class="post-sections-mark" aria-hidden="true">%3$s</span>'
				. '<span>%4$s</span></a></li>',
			max( $index - 1, 0 ),
			esc_attr( $section['id'] ),
			architrave_icon( 'arrow-right' ),
			esc_html( $section['text'] )
		);
		++$index;
	}
	return '<ul class="post-sections-list quire-surface">' . $rows . '</ul>';
}

function architrave_post_sections_markup() {
	if ( ! is_singular( 'post' ) || ! architrave_contents_shown() ) {
		return '';
	}

	$sections = architrave_post_sections( get_queried_object_id() );
	if ( count( $sections ) < ARCHITRAVE_SECTIONS_MINIMUM ) {
		return '';
	}

	$list  = architrave_sections_list( $sections );

	$bar = '<div class="post-sections-bar post-sections-phone" id="post-sections">'
		. '<div class="post-sections-phone-head">'

		. '<span class="post-sections-phone-line">'

		. '<span class="post-sections-glyph" aria-hidden="true">' . architrave_icon( 'contents' ) . '</span>'
		. '<a class="post-sections-phone-name quire-link" href="#' . esc_attr( $sections[0]['id'] ) . '" data-sections-jump data-to-top>'
		. '<span class="post-sections-mark" aria-hidden="true">' . architrave_icon( 'arrow-right' ) . '</span>'

		. '<span data-sections-current data-sections-contents="' . esc_attr__( 'Contents', 'architrave' ) . '">'
		. esc_html__( 'Contents', 'architrave' ) . '</span>'
		. '</a>'

		. '<button type="button" class="post-sections-phone-toggle" aria-expanded="false"'
		. ' aria-controls="post-sections-phone-list"'
		. ' aria-label="' . esc_attr__( 'Show the sections of this article', 'architrave' ) . '" data-sections-phone>'
		. architrave_icon( 'chevron-down' )
		. '<span class="post-sections-keys" aria-hidden="true">'
		. '<kbd class="post-sections-key">&#8997;</kbd>'
		. '<kbd class="post-sections-key">C</kbd>'
		. '</span>'
		. '</button>'
		. '</span>'

		. ( function_exists( 'architrave_contents_opposite' ) && architrave_contents_opposite() ? architrave_sections_comments_link() : '' )
		. '</div>'
		. '<div class="post-sections-phone-body" id="post-sections-phone-list"><div>' . $list . '</div></div>'
		. '</div>';

	return '<div class="post-sections-region">' . $bar . '</div>';
}

function architrave_render_post_sections() {
	if ( function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {
		return '';
	}
	return architrave_post_sections_markup();
}

function architrave_post_sections_slot( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || false === strpos( $block['attrs']['className'] ?? '', 'post-sections-slot' ) ) {
		return $block_content;
	}
	return architrave_render_post_sections();
}
add_filter( 'render_block', 'architrave_post_sections_slot', 10, 2 );

function architrave_sections_comments_link() {
	$post_id = get_queried_object_id();
	$count   = (int) get_comments_number( $post_id );
	if ( ( ! comments_open( $post_id ) && $count < 1 ) || ( function_exists( 'architrave_template_has_comments' ) && ! architrave_template_has_comments() ) ) {
		return '';
	}
	$label = function_exists( 'architrave_comments_fold_label' )
		? architrave_comments_fold_label( $count )
		: __( 'Comments', 'architrave' );
	return '<a class="quire-button copy-md-btn contents-bar-comments" href="#comments-fold" aria-label="' . esc_attr( $label ) . '">'
		. architrave_icon( 'message-circle' )
		. ( $count > 0 ? '<span aria-hidden="true">' . esc_html( number_format_i18n( $count ) ) . '</span>' : '' )
		. '</a>';
}
