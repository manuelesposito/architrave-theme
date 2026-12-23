<?php

defined( 'ABSPATH' ) || exit;

function architrave_post_ruler_showing() {
	if ( ! function_exists( 'architrave_frame_enabled' ) || ! architrave_frame_enabled() ) {
		return false;
	}
	return is_home() || is_archive() || is_search() || is_page();
}

function architrave_post_ruler_assets() {
	if ( ! architrave_post_ruler_showing() ) {
		return;
	}

	$css = get_theme_file_path( 'assets/css/post-ruler.css' );
	wp_enqueue_style(
		'architrave-post-ruler',
		get_theme_file_uri( 'assets/css/post-ruler.css' ),
		array( 'quire', 'architrave-style' ),
		file_exists( $css ) ? (string) filemtime( $css ) : wp_get_theme()->get( 'Version' )
	);

	$js = get_theme_file_path( 'assets/js/post-ruler.js' );
	wp_enqueue_script(
		'architrave-post-ruler',
		get_theme_file_uri( 'assets/js/post-ruler.js' ),
		array( 'architrave-scroll-root' ),
		file_exists( $js ) ? (string) filemtime( $js ) : wp_get_theme()->get( 'Version' ),
		true
	);
	wp_localize_script(
		'architrave-post-ruler',
		'architravePostRuler',
		array(
			'label'      => __( 'The posts on this page', 'architrave' ),
			'yearsLabel' => __( 'The years on this page', 'architrave' ),
			/* translators: %s: number of posts in one year of the archive. */
			'onePost'    => __( '%s post', 'architrave' ),
			/* translators: %s: number of posts in one year of the archive. */
			'posts'      => __( '%s posts', 'architrave' ),
			/* translators: %s: the position of a post without a title in the list, counted from 1. */
			'postNumber' => __( 'Post %s', 'architrave' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'architrave_post_ruler_assets' );
