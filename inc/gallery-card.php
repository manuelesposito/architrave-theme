<?php

defined( 'ABSPATH' ) || exit;

const ARCHITRAVE_GALLERY_FOLD = 6;

function architrave_gallery_post_id( $block ) {
	$post_id = $block['context']['postId'] ?? get_the_ID();
	if ( ! $post_id || 'gallery' !== get_post_format( $post_id ) ) {
		return false;
	}
	return $post_id;
}

function architrave_gallery_card( $block_content, $block ) {
	if ( 'core/gallery' !== $block['blockName'] ) {
		return $block_content;
	}
	$post_id = architrave_gallery_post_id( $block );
	if ( ! $post_id ) {
		return architrave_gallery_set( $block_content );
	}

	$caption = '';
	$figure  = preg_replace_callback(
		'#<figcaption\b[^>]*\bblocks-gallery-caption\b[^>]*>(.*?)</figcaption>#s',
		static function ( $m ) use ( &$caption ) {
			$caption = $m[1];
			return '';
		},
		$block_content,
		1
	);

	$count = preg_match_all( '#<figure\b[^>]*\bwp-block-image\b#', $figure );

	if ( ! preg_match( '#<figure\b[^>]*\bclass="[^"]*\bis-cropped\b#', $figure ) ) {
		$figure = preg_replace(
			'#(<figure\b[^>]*\bclass="[^"]*\bwp-block-gallery\b)#',
			'$1 is-cropped',
			$figure,
			1
		);
	}

	$figure = '<div class="post-gallery-field">' . $figure . '</div>';

	if ( ! is_singular( 'post' ) ) {

		if ( $count > ARCHITRAVE_GALLERY_FOLD ) {
			$figure = preg_replace(
				'#(<figure\b[^>]*\bclass="[^"]*\bwp-block-gallery\b)#',
				'$1 is-folded',
				$figure,
				1
			);
		}

		if ( $count > ARCHITRAVE_GALLERY_FOLD ) {
			$n    = 0;
			$more = sprintf(
				'<a class="post-gallery-more" href="%s" aria-label="%s">+%s</a>',
				esc_url( get_permalink( $post_id ) ),
				esc_attr( sprintf(
					/* translators: 1: number of pictures not shown, 2: post title */
					_n( '%1$s more picture in %2$s', '%1$s more pictures in %2$s', $count - ARCHITRAVE_GALLERY_FOLD, 'architrave' ),
					number_format_i18n( $count - ARCHITRAVE_GALLERY_FOLD ),
					get_the_title( $post_id )
				) ),
				esc_html( number_format_i18n( $count - ARCHITRAVE_GALLERY_FOLD ) )
			);
			$figure = preg_replace_callback(
				'#<figure\b[^>]*\bwp-block-image\b.*?</figure>\s*#s',
				static function ( $m ) use ( &$n, $more ) {
					$n++;
					if ( $n > ARCHITRAVE_GALLERY_FOLD ) {
						return '';
					}
					if ( ARCHITRAVE_GALLERY_FOLD !== $n ) {
						return $m[0];
					}
					return str_replace( '</figure>', $more . '</figure>', $m[0] );
				},
				$figure
			);
		}

	}

	if ( '' !== trim( wp_strip_all_tags( $caption ) ) ) {
		$caption = '<p class="wp-element-caption post-gallery-caption">' . $caption . '</p>';
	} else {
		$caption = '';
	}

	return '<div class="post-gallery">' . $figure . $caption . '</div>';
}
add_filter( 'render_block', 'architrave_gallery_card', 10, 2 );

function architrave_gallery_set( $block_content ) {
	if ( false === strpos( $block_content, 'wp-block-gallery' ) ) {
		return $block_content;
	}
	$caption = '';
	$figure  = preg_replace_callback(
		'#<figcaption\b[^>]*\bblocks-gallery-caption\b[^>]*>(.*?)</figcaption>#s',
		static function ( $m ) use ( &$caption ) {
			$caption = $m[1];
			return '';
		},
		$block_content,
		1
	);
	if ( null === $figure ) {
		return $block_content;
	}
	if ( '' !== trim( wp_strip_all_tags( $caption ) ) ) {
		$caption = '<p class="wp-element-caption post-gallery-caption">' . $caption . '</p>';
	} else {
		$caption = '';
	}
	return '<div class="post-gallery-set"><div class="post-gallery-field">' . $figure . '</div>' . $caption . '</div>';
}

function architrave_gallery_owns_featured_image( $block_content, $block ) {
	if ( 'core/post-featured-image' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $block_content;
	}
	if ( ! architrave_gallery_post_id( $block ) ) {
		return $block_content;
	}
	return '';
}
add_filter( 'render_block', 'architrave_gallery_owns_featured_image', 10, 2 );
