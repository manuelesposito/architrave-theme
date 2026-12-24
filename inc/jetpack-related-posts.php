<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_related_posts_possible() {
	if ( defined( 'ARCHITRAVE_FAKE_RELATED' ) && ARCHITRAVE_FAKE_RELATED ) {
		return true;
	}
	return class_exists( 'Jetpack' ) && Jetpack::is_module_active( 'related-posts' );
}

function architrave_related_posts_assets() {
	$css = get_theme_file_path( 'assets/css/related-posts.css' );
	wp_register_style(
		'architrave-related-posts',
		get_theme_file_uri( 'assets/css/related-posts.css' ),
		array( 'quire' ),
		file_exists( $css ) ? (string) filemtime( $css ) : wp_get_theme()->get( 'Version' )
	);

	if ( is_singular( 'post' ) && architrave_related_posts_possible() && architrave_part_shown( 'related' ) ) {
		wp_enqueue_style( 'architrave-related-posts' );
	}
}
add_action( 'wp_enqueue_scripts', 'architrave_related_posts_assets' );

function architrave_related_posts_extract( $html ) {
	if ( '' === trim( $html ) || ! class_exists( 'DOMDocument' ) ) {
		return array();
	}

	$doc  = new DOMDocument();
	$prev = libxml_use_internal_errors( true );

	$loaded = $doc->loadHTML( '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">' . $html );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	if ( ! $loaded ) {
		return array();
	}

	$xpath = new DOMXPath( $doc );
	$items = $xpath->query(
		'//*[contains(concat(" ", normalize-space(@class), " "), " jp-related-posts-i2__post ")]'
		. ' | //*[contains(concat(" ", normalize-space(@class), " "), " jp-relatedposts-post ")]'
	);

	$posts = array();
	foreach ( $items as $item ) {
		$href  = '';
		$title = '';
		$date  = '';
		$img   = '';

		foreach ( $item->getElementsByTagName( 'a' ) as $a ) {
			if ( '' === $href ) {
				$href = trim( $a->getAttribute( 'href' ) );
			}

			if ( '' === $title ) {
				$title = trim( $a->textContent );
			}
			if ( '' !== $href && '' !== $title ) {
				break;
			}
		}

		foreach ( $xpath->query( './/*[contains(@class, "post-date")]', $item ) as $node ) {
			$date = trim( $node->textContent );
			break;
		}

		foreach ( $item->getElementsByTagName( 'img' ) as $image ) {
			$img = trim( $image->getAttribute( 'src' ) );
			if ( '' === $img ) {

				$img = trim( $image->getAttribute( 'data-src' ) );
			}
			break;
		}

		if ( '' === $href || '' === $title ) {
			continue;
		}

		$posts[] = compact( 'href', 'title', 'date', 'img' );
	}

	return $posts;
}

function architrave_related_posts_bar( $posts ) {

	if ( function_exists( 'architrave_release_themes_for_post' )
		&& architrave_release_themes_for_post( get_the_ID() ) ) {
		return '';
	}

	$posts = array_slice( $posts, 0, 5 );
	$rows  = '';
	foreach ( $posts as $post ) {

		$date = ! empty( $post['id'] ) ? get_the_date( 'j M', (int) $post['id'] ) : $post['date'];
		$rows .= '<a class="related-row" href="' . esc_url( $post['href'] ) . '">'
			. '<span class="related-row-title">' . esc_html( $post['title'] ) . '</span>'
			. ( '' !== $date ? '<span class="related-row-date">' . esc_html( $date ) . '</span>' : '' )
			. '</a>';
	}

	return '<div class="article-tail">'
		. '<h2 class="related-title" id="related-title">' . esc_html__( 'Related posts', 'architrave' ) . '</h2>'
		. '<nav class="related-list" aria-labelledby="related-title">'
		. $rows
		. '</nav>'
		. '</div>';
}

function architrave_related_posts_reshape( $html ) {
	$posts = architrave_related_posts_extract( $html );
	if ( empty( $posts ) ) {
		return null;
	}

	wp_enqueue_style( 'architrave-related-posts' );

	return architrave_related_posts_bar( $posts );
}

function architrave_related_posts_stash( $set = null ) {
	static $bar = '';
	if ( null !== $set ) {
		$bar = $set;
	}
	return $bar;
}

function architrave_related_posts_from_jetpack() {
	if ( ! class_exists( 'Jetpack_RelatedPosts' ) || ! method_exists( 'Jetpack_RelatedPosts', 'init' ) ) {
		return array();
	}

	$post_id = is_singular( 'post' ) ? (int) get_queried_object_id() : 0;
	if ( ! $post_id ) {
		return array();
	}

	$engine = Jetpack_RelatedPosts::init();
	if ( ! is_object( $engine ) || ! method_exists( $engine, 'get_for_post_id' ) ) {
		return array();
	}

	$related = $engine->get_for_post_id( $post_id, array( 'size' => 6 ) );
	if ( ! is_array( $related ) ) {
		return array();
	}

	$posts = array();
	foreach ( $related as $item ) {
		$href  = isset( $item['url'] ) ? trim( (string) $item['url'] ) : '';
		$title = isset( $item['title'] ) ? trim( (string) $item['title'] ) : '';
		if ( '' === $href || '' === $title ) {
			continue;
		}
		$posts[] = array(
			'id'    => isset( $item['id'] ) ? (int) $item['id'] : 0,
			'href'  => $href,
			'title' => $title,
			'date'  => isset( $item['date'] ) ? trim( (string) $item['date'] ) : '',

			'img'   => isset( $item['img']['src'] ) ? trim( (string) $item['img']['src'] ) : '',
		);
	}

	return $posts;
}

function architrave_related_posts_after_comments( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) ) {
		return $block_content;
	}
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'comments-section' ) ) {
		return $block_content;
	}

	if ( ! architrave_part_shown( 'related' ) ) {
		architrave_related_posts_stash( '' );
		return $block_content;
	}

	$bar = architrave_related_posts_stash();
	if ( '' !== $bar ) {
		architrave_related_posts_stash( '' );
		return $block_content . $bar;
	}

	$posts = architrave_related_posts_from_jetpack();
	if ( empty( $posts ) ) {
		return $block_content;
	}

	wp_enqueue_style( 'architrave-related-posts' );

	return $block_content . architrave_related_posts_bar( $posts );
}
add_filter( 'render_block', 'architrave_related_posts_after_comments', 20, 2 );

function architrave_related_posts_block( $block_content ) {
	if ( ! is_singular( 'post' ) || '' === trim( (string) $block_content ) ) {
		return $block_content;
	}
	if ( ! architrave_part_shown( 'related' ) ) {
		return '';
	}
	$bar = architrave_related_posts_reshape( $block_content );
	if ( null === $bar ) {
		return $block_content;
	}
	architrave_related_posts_stash( $bar );
	return '';
}
add_filter( 'render_block_jetpack/related-posts', 'architrave_related_posts_block', 10 );

function architrave_related_posts_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( false === strpos( $content, 'jp-relatedposts' ) ) {
		return $content;
	}

	$at = strpos( $content, '<div id="jp-relatedposts"' );
	if ( false === $at ) {
		return $content;
	}

	$chunk = substr( $content, $at );
	$bar   = architrave_related_posts_reshape( $chunk );
	if ( null === $bar ) {
		return $content;
	}

	architrave_related_posts_stash( $bar );
	return substr( $content, 0, $at );
}
add_filter( 'the_content', 'architrave_related_posts_content', 45 );

function architrave_related_posts_fake_markup() {

	$thumb = get_theme_file_uri( 'screenshot.png' );
	$posts = array(
		array( 'What a placeholder menu costs', '12 Jun 2026' ),
		array( 'The rail that folds', '3 May 2026' ),
		array( 'Measuring instead of looking', '28 Apr 2026' ),
	);
	$html  = '<nav class="jp-relatedposts-i2" data-layout="grid"><div class="jp-related-posts-i2__row" data-post-count="3">';
	foreach ( $posts as $post ) {
		$html .= '<div class="jp-related-posts-i2__post">'
			. '<a class="jp-related-posts-i2__post-link" href="#">' . esc_html( $post[0] ) . '</a>'
			. '<a class="jp-related-posts-i2__post-img-link" href="#"><img class="jp-related-posts-i2__post-img" src="' . $thumb . '" alt="" /></a>'
			. '<div class="jp-related-posts-i2__post-date">' . esc_html( $post[1] ) . '</div>'
			. '</div>';
	}
	return $html . '</div></nav>';
}

function architrave_related_posts_fake( $content ) {
	if ( ! defined( 'ARCHITRAVE_FAKE_RELATED' ) || ! ARCHITRAVE_FAKE_RELATED ) {
		return $content;
	}
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( false !== strpos( $content, 'jp-relatedposts' ) || false !== strpos( $content, 'jp-related-posts' ) ) {
		return $content;
	}

	$bar = architrave_related_posts_reshape( architrave_related_posts_fake_markup() );
	if ( null !== $bar ) {

		architrave_related_posts_stash( $bar );
	}
	return $content;
}
add_filter( 'the_content', 'architrave_related_posts_fake', 46 );
