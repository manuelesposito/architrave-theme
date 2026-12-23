<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ARCHITRAVE_IMAGE_SIZE_META = '_architrave_image_size_1';

function architrave_image_src_to_path( $src ) {
	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	$strip = static function ( $url ) {
		return preg_replace( '#^https?:#i', '', (string) $url );
	};

	$base = $strip( $uploads['baseurl'] );
	$want = $strip( $src );
	if ( '' === $base || 0 !== strpos( $want, $base . '/' ) ) {
		return '';
	}

	$relative = substr( $want, strlen( $base ) + 1 );
	$relative = explode( '?', $relative )[0];
	$relative = explode( '#', $relative )[0];
	$relative = rawurldecode( $relative );
	if ( '' === $relative || false !== strpos( $relative, '..' ) ) {
		return '';
	}

	return $uploads['basedir'] . '/' . $relative;
}

function architrave_image_file_size( $src ) {
	$path = architrave_image_src_to_path( $src );
	if ( '' === $path || ! is_readable( $path ) ) {
		return null;
	}
	$size = @getimagesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( ! is_array( $size ) || empty( $size[0] ) || empty( $size[1] ) ) {
		return null;
	}
	return array( (int) $size[0], (int) $size[1] );
}

function architrave_image_sizes_for_post( $post_id, $srcs ) {
	sort( $srcs );
	$key   = md5( implode( "\n", $srcs ) );
	$saved = $post_id ? get_post_meta( $post_id, ARCHITRAVE_IMAGE_SIZE_META, true ) : '';

	if ( is_array( $saved ) && ( $saved['key'] ?? '' ) === $key && isset( $saved['sizes'] ) ) {
		$sizes = (array) $saved['sizes'];
	} else {
		$sizes = array();
		foreach ( $srcs as $src ) {
			$sizes[ $src ] = architrave_image_file_size( $src ) ?? 0;
		}
		if ( $post_id ) {
			update_post_meta( $post_id, ARCHITRAVE_IMAGE_SIZE_META, array( 'key' => $key, 'sizes' => $sizes ) );
		}
	}

	return array_filter( $sizes, 'is_array' );
}

function architrave_content_image_size( $content ) {
	if ( '' === $content || false === stripos( $content, '<img' ) ) {
		return $content;
	}

	if ( ! preg_match_all( '#<img\s[^>]*>#i', $content, $tags ) ) {
		return $content;
	}

	$needy = array();
	foreach ( $tags[0] as $tag ) {
		if ( preg_match( '#\s(?:width|height)\s*=#i', $tag ) || preg_match( '#\bwp-image-\d+\b#', $tag ) ) {
			continue;
		}
		if ( preg_match( '#\ssrc\s*=\s*(["\'])(.*?)\1#i', $tag, $m ) ) {
			$needy[ $tag ] = $m[2];
		}
	}
	if ( ! $needy ) {
		return $content;
	}

	$sizes = architrave_image_sizes_for_post( (int) get_the_ID(), array_values( array_unique( $needy ) ) );
	if ( ! $sizes ) {
		return $content;
	}

	$replacements = array();
	foreach ( $needy as $tag => $src ) {
		if ( ! isset( $sizes[ $src ] ) ) {
			continue;
		}
		list( $width, $height ) = $sizes[ $src ];
		$replacements[ $tag ]   = preg_replace(
			'#^<img\s#i',
			sprintf( '<img width="%d" height="%d" ', $width, $height ),
			$tag,
			1
		);
	}

	return $replacements ? strtr( $content, $replacements ) : $content;
}
add_filter( 'the_content', 'architrave_content_image_size', 11 );
