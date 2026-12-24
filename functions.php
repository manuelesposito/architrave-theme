<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_icons() {
	static $icons = null;
	if ( null === $icons ) {
		$icons = require get_template_directory() . '/inc/quire-icons.php';
	}
	return $icons;
}

function architrave_icon( $name, $attrs = '' ) {
	$icons = architrave_icons();
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	$attrs = architrave_icon_attrs( $attrs );
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"'
		. ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"'
		. ( $attrs ? ' ' . $attrs : '' ) . '>' . $icons[ $name ] . '</svg>';
}

function architrave_icon_attrs( $attrs ) {
	if ( ! is_string( $attrs ) || '' === trim( $attrs ) ) {
		return '';
	}

	if ( ! preg_match_all( '/\G(?:\A\s*|\s+)([A-Za-z][A-Za-z0-9_:.-]*)\s*=\s*"([^"]*)"(?=\s|\z)/', $attrs, $pairs, PREG_SET_ORDER ) ) {
		return '';
	}
	$allowed = array( 'class', 'role', 'focusable', 'aria-hidden', 'aria-label', 'data-icon' );
	$out     = array();
	foreach ( $pairs as $pair ) {
		$name = strtolower( $pair[1] );
		if ( in_array( $name, $allowed, true ) ) {
			$out[ $name ] = $name . '="' . esc_attr( wp_specialchars_decode( $pair[2], ENT_QUOTES ) ) . '"';
		}
	}
	return implode( ' ', $out );
}

function architrave_icon_placeholders( $block_content ) {
	if ( false === strpos( $block_content, 'data-quire-icon' ) ) {
		return $block_content;
	}
	return preg_replace_callback(

		'/<span\s+data-quire-icon="([a-z0-9-]+)"(?:\s+data-quire-icon-attrs=\'([^\']*)\')?\s*><\/span>/',
		static function ( $m ) {
			return architrave_icon( $m[1], isset( $m[2] ) ? $m[2] : '' );
		},
		$block_content
	);
}
add_filter( 'render_block', 'architrave_icon_placeholders', 5 );

function architrave_more_trigger_label( $block_content ) {
	if ( false === strpos( $block_content, 'rail-more-trigger' ) ) {
		return $block_content;
	}

	$block_content = str_replace( 'class="rail-more-trigger"', 'class="rail-more-trigger quire-surface"', $block_content );
	return str_replace(
		'<span>More</span>',
		'<span>' . esc_html__( 'More', 'architrave' ) . '</span>',
		$block_content
	);
}
add_filter( 'render_block', 'architrave_more_trigger_label' );

function architrave_settings_words() {

	return apply_filters(
		'architrave_settings_words',
		array(

		'Settings'     => __( 'Settings', 'architrave' ),
			'Keyboard shortcuts' => __( 'Keyboard shortcuts', 'architrave' ),

		'Smaller'      => __( 'Smaller', 'architrave' ),
		'Larger'       => __( 'Larger', 'architrave' ),
		'Back to the default' => __( 'Back to the default', 'architrave' ),
		'Reset' => __( 'Reset', 'architrave' ),
		'Reset text size' => __( 'Reset text size', 'architrave' ),
		'Close'        => __( 'Close', 'architrave' ),
		'Copied'       => __( 'Copied', 'architrave' ),
		'Quotes'       => __( 'Quotes', 'architrave' ),
		'Tiny' => __( 'Tiny', 'architrave' ),
		'Huge' => __( 'Huge', 'architrave' ),

		'Violet light'  => __( 'Violet light', 'architrave' ),
		'Sun clay'      => __( 'Sun clay', 'architrave' ),
		'Radar night'   => __( 'Radar night', 'architrave' ),
		'Ash blue'      => __( 'Ash blue', 'architrave' ),
		'Night fire'    => __( 'Night fire', 'architrave' ),
		'Paper'         => __( 'Paper', 'architrave' ),
		'Site'         => __( 'Site', 'architrave' ),
		'Focus mode'   => __( 'Focus mode', 'architrave' ),
		'Colours'      => __( 'Colours', 'architrave' ),
		'Reading size' => __( 'Reading size', 'architrave' ),
		'Mode'         => __( 'Mode', 'architrave' ),
		'Appearance'   => __( 'Appearance', 'architrave' ),
		'Text size'    => __( 'Text size', 'architrave' ),
		'Top bar'        => __( 'Top bar', 'architrave' ),
		'Hide on scroll' => __( 'Hide on scroll', 'architrave' ),
		'Always show'    => __( 'Always show', 'architrave' ),
		'Automatic'    => __( 'Automatic', 'architrave' ),
		'Colour'       => __( 'Colour', 'architrave' ),
		'Grey'         => __( 'Grey', 'architrave' ),
		'System'       => __( 'System', 'architrave' ),
		'Light'        => __( 'Light', 'architrave' ),
		'Dark'         => __( 'Dark', 'architrave' ),
		'Small'        => __( 'Small', 'architrave' ),
		'Compact'      => __( 'Compact', 'architrave' ),
		'Default'      => __( 'Default', 'architrave' ),
		'Comfortable'  => __( 'Comfortable', 'architrave' ),
		'Large'        => __( 'Large', 'architrave' ),
		)
	);
}

function architrave_settings_word( $en ) {
	$words = architrave_settings_words();
	return isset( $words[ $en ] ) ? $words[ $en ] : $en;
}

function architrave_settings_words_in_markup( $block_content ) {
	if (
		false === strpos( $block_content, 'data-branch' )
		&& false === strpos( $block_content, 'data-opens="settings"' )
		&& false === strpos( $block_content, 'quire-nav-section-heading">Settings<' )
	) {
		return $block_content;
	}
	foreach ( architrave_settings_words() as $en => $word ) {
		if ( $word === $en ) {
			continue;
		}
		$word          = esc_html( $word );
		$block_content = str_replace(
			array(
				'<span class="quire-menu-label">' . $en . '</span>',
				'<span>' . $en . '</span>',
				'quire-nav-section-heading">' . $en . '</h2>',
				'aria-label="' . $en . '"',
			),
			array(
				'<span class="quire-menu-label">' . $word . '</span>',
				'<span>' . $word . '</span>',
				'quire-nav-section-heading">' . $word . '</h2>',
				'aria-label="' . esc_attr( $word ) . '"',
			),
			$block_content
		);
	}
	return $block_content;
}
add_filter( 'render_block', 'architrave_settings_words_in_markup' );

function architrave_skip_link() {
	echo '<a class="skip-link" href="#content">' . esc_html__( 'Skip to content', 'architrave' ) . '</a>';
}
add_action( 'wp_body_open', 'architrave_skip_link' );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' );

require_once get_theme_file_path( 'inc/duotone-filter.php' );

add_action( 'wp_body_open', 'architrave_duotone_filter' );

function architrave_page_turn_flag() {
	echo '<script>addEventListener("pagereveal",function(e){if(!e.viewTransition)return;var a=window.navigation&&navigation.activation,b=!!(a&&a.navigationType==="traverse"&&a.from&&a.entry&&a.entry.index<a.from.index),r=document.documentElement;r.setAttribute("data-turn",b?"back":"forward");e.viewTransition.finished.finally(function(){r.removeAttribute("data-turn");});});</script>' . "\n";
}
add_action( 'wp_head', 'architrave_page_turn_flag', 1 );

function architrave_rail_sections_flag() {

	echo '<script>(function(){try{var s=JSON.parse(localStorage.getItem("architraveRailSections")||"{}"),c="",x="",ok=/^[\\w-]+$/;function r(b){return \':has(>\'+b+\')+.quire-nav-section-body{grid-template-rows:0fr}:has(>\'+b+\')+.quire-nav-section-body>*{overflow-clip-margin:0px}\'+b+\' .quire-nav-section-chevron{transform:rotate(-90deg)}\';}for(var k in s){if(!ok.test(k))continue;if(s[k]===false)c+=r(\'button.quire-nav-section-head[data-section="\'+k+\'"]\');else if(s[k]===true)x+=\'[data-section]:not([data-section="\'+k+\'"])\';}c+=r(\'button.quire-nav-section-head[data-default="shut"]\'+x);var e=document.createElement("style");e.id="architrave-rail-shut";e.textContent=c;document.head.appendChild(e);}catch(e){}})();</script>' . "\n";
}
add_action( 'wp_head', 'architrave_rail_sections_flag', 1 );

if ( ! defined( 'ARCHITRAVE_PANEL_HOST' ) ) {
	define( 'ARCHITRAVE_PANEL_HOST', 5 );
}

if ( ! defined( 'ARCHITRAVE_PANEL_NEEDS' ) ) {
	define( 'ARCHITRAVE_PANEL_NEEDS', '0.5.0' );
}
function architrave_panel_active() {
	$there = defined( 'ARCHITRAVE_PANEL_VERSION' ) && version_compare( ARCHITRAVE_PANEL_VERSION, ARCHITRAVE_PANEL_NEEDS, '>=' );
	return (bool) apply_filters( 'architrave_panel_active', $there );
}

function architrave_more_may_leave() {
	return ! defined( 'ARCHITRAVE_PANEL_VERSION' ) || version_compare( ARCHITRAVE_PANEL_VERSION, '0.58.13', '>=' );
}

function architrave_tag_cloud_floor( $metadata ) {
	if ( isset( $metadata['name'], $metadata['attributes']['smallestFontSize'] ) && 'core/tag-cloud' === $metadata['name'] ) {
		$metadata['attributes']['smallestFontSize']['default'] = '10pt';
	}
	return $metadata;
}
add_filter( 'block_type_metadata', 'architrave_tag_cloud_floor' );
function architrave_panel_too_old_scripts() {
	if ( defined( 'ARCHITRAVE_PANEL_VERSION' ) && ! architrave_panel_active() ) {
		foreach ( array( 'architrave-reading-panel', 'architrave-presets', 'architrave-reading-face', 'architrave-reading-leading' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'architrave_panel_too_old_scripts', 99 );

function architrave_asset_version( $rel ) {
	$path = get_theme_file_path( $rel );
	return file_exists( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' );
}

function architrave_enqueue_scripts() {

	wp_enqueue_script(
		'quire-modes',
		get_theme_file_uri( 'assets/js/quire.modes.js' ),
		[],
		architrave_asset_version( 'assets/js/quire.modes.js' ),
		array( 'in_footer' => false )
	);

	wp_enqueue_script(
		'quire-icons',
		get_theme_file_uri( 'assets/js/quire.icons.js' ),
		[],
		architrave_asset_version( 'assets/js/quire.icons.js' ),
		array( 'in_footer' => false )
	);

	$words = array_filter(
		architrave_settings_words(),
		static function ( $word, $en ) {
			return $word !== $en;
		},
		ARRAY_FILTER_USE_BOTH
	);
	wp_add_inline_script(
		'quire-icons',
		'window.architraveWords = ' . wp_json_encode( $words ) . ';',
		'before'
	);

	wp_enqueue_script(
		'architrave-focus-mode',
		get_theme_file_uri( 'assets/js/focus-mode.js' ),
		[],
		architrave_asset_version( 'assets/js/focus-mode.js' ),
		array( 'in_footer' => false )
	);

	wp_add_inline_script(
		'architrave-focus-mode',
		'window.architravePanelActive = ' . ( architrave_panel_active() ? 'true' : 'false' ) . ';' . ( architrave_focus_shown() ? '' : 'window.architraveNoFocus = true;' ) . architrave_fixed_side_script(),
		'before'
	);
	wp_enqueue_script(
		'architrave-color-mode',
		get_theme_file_uri( 'assets/js/color-mode.js' ),
		[ 'quire-modes', 'quire-icons' ],
		architrave_asset_version( 'assets/js/color-mode.js' ),
		array( 'in_footer' => false )
	);

	wp_enqueue_script(
		'quire-reading',
		get_theme_file_uri( 'assets/js/quire.reading.js' ),
		[],
		architrave_asset_version( 'assets/js/quire.reading.js' ),
		array( 'in_footer' => false )
	);

	wp_enqueue_script(
		'architrave-reading-scale',
		get_theme_file_uri( 'assets/js/reading-scale.js' ),
		[ 'quire-reading', 'quire-icons' ],
		architrave_asset_version( 'assets/js/reading-scale.js' ),
		array( 'in_footer' => false )
	);

	wp_enqueue_script(
		'architrave-picture-note',
		get_theme_file_uri( 'assets/js/picture-note.js' ),
		array(),
		architrave_asset_version( 'assets/js/picture-note.js' ),
		array( 'in_footer' => true )
	);
	wp_add_inline_script(
		'architrave-picture-note',
		'window.architravePictureNote = ' . wp_json_encode(
			array(
				'one'  => __( 'Show picture', 'architrave' ),
				/* translators: %d: number of pictures in a gallery */
				'many' => __( 'Show %d pictures', 'architrave' ),
			)
		) . ';',
		'before'
	);

	wp_enqueue_script(
		'architrave-paper-stack',
		get_theme_file_uri( 'assets/js/paper-stack.js' ),
		[ 'quire-icons' ],
		architrave_asset_version( 'assets/js/paper-stack.js' ),
		array( 'in_footer' => true )
	);

	$architrave_parked = function_exists( 'architrave_parked' ) && architrave_parked();
	if ( ! $architrave_parked && is_singular( 'post' ) && function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {
		wp_enqueue_script(
			'architrave-focus',
			get_theme_file_uri( 'assets/js/focus.js' ),
			[ 'architrave-scroll-root' ],
			architrave_asset_version( 'assets/js/focus.js' ),
			array( 'in_footer' => true )
		);
	}

	if ( ! architrave_panel_active() ) {

		wp_enqueue_style(
			'architrave-reading-window',
			get_theme_file_uri( 'assets/css/reading-window.css' ),
			[],
			architrave_asset_version( 'assets/css/reading-window.css' )
		);
		wp_enqueue_script(
			'architrave-tiny-panel',
			get_theme_file_uri( 'assets/js/tiny-panel.js' ),
			[ 'architrave-reading-scale', 'architrave-color-mode', 'quire-icons' ],
			architrave_asset_version( 'assets/js/tiny-panel.js' ),
			array( 'in_footer' => true )
		);
	}

	wp_enqueue_script(
		'architrave-scroll-root',
		get_theme_file_uri( 'assets/js/scroll-root.js' ),
		[],
		architrave_asset_version( 'assets/js/scroll-root.js' ),
		array( 'in_footer' => false )
	);

	wp_enqueue_script(
		'architrave-frame-fade',
		get_theme_file_uri( 'assets/js/frame-fade.js' ),
		[ 'architrave-scroll-root' ],
		architrave_asset_version( 'assets/js/frame-fade.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'architrave-fold',
		get_theme_file_uri( 'assets/js/fold.js' ),
		[],
		architrave_asset_version( 'assets/js/fold.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'architrave-rail-collapse',
		get_theme_file_uri( 'assets/js/rail-collapse.js' ),
		[ 'architrave-fold' ],
		architrave_asset_version( 'assets/js/rail-collapse.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	if ( function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {
		wp_enqueue_script(
			'architrave-rail-peek',
			get_theme_file_uri( 'assets/js/rail-peek.js' ),
			[ 'architrave-rail-collapse' ],
			architrave_asset_version( 'assets/js/rail-peek.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	}

	wp_enqueue_script(
		'architrave-search-control',
		get_theme_file_uri( 'assets/js/search-control.js' ),
		[],
		architrave_asset_version( 'assets/js/search-control.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'architrave-nav-panel',
		get_theme_file_uri( 'assets/js/nav-panel.js' ),

		[ 'architrave-fold', 'architrave-search-control' ],
		architrave_asset_version( 'assets/js/nav-panel.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_localize_script(
		'architrave-nav-panel',
		'architraveNavPanel',
		array(
			'closeMenu'   => __( 'Close menu', 'architrave' ),
			'closeSearch' => __( 'Close search', 'architrave' ),
		)
	);

	wp_enqueue_script(
		'architrave-comments-fold',
		get_theme_file_uri( 'assets/js/comments-fold.js' ),
		[ 'architrave-fold' ],
		architrave_asset_version( 'assets/js/comments-fold.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	if ( is_singular( 'post' ) || is_home() || is_archive() || is_search() ) {
		wp_enqueue_script(
			'architrave-post-share',
			get_theme_file_uri( 'assets/js/post-share.js' ),
			[],
			architrave_asset_version( 'assets/js/post-share.js' ),
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}

	if ( is_singular( 'post' ) && function_exists( 'architrave_post_sections' )
		&& count( architrave_post_sections( get_queried_object_id() ) ) >= ARCHITRAVE_SECTIONS_MINIMUM ) {
		wp_enqueue_script(
			'architrave-post-sections',
			get_theme_file_uri( 'assets/js/post-sections.js' ),
			[ 'architrave-scroll-root' ],
			architrave_asset_version( 'assets/js/post-sections.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	}

	if ( is_singular() && has_block( 'core/code', get_queried_object_id() ) ) {
		wp_enqueue_script(
			'architrave-code-copy',
			get_theme_file_uri( 'assets/js/code-copy.js' ),
			[],
			architrave_asset_version( 'assets/js/code-copy.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

		wp_localize_script(
			'architrave-code-copy',
			'architraveCodeCopy',
			array(
				'copied' => __( 'Copied', 'architrave' ),
				/* translators: ⌘C is the copy shortcut. Shown when the browser refused to copy the code. */
				'failed' => __( 'Press ⌘C', 'architrave' ),
				/* translators: the accessible name of a code block that scrolls sideways. */
				'region' => __( 'Code, scrollable', 'architrave' ),
			)
		);

		wp_enqueue_script(
			'architrave-code-colour',
			get_theme_file_uri( 'assets/js/code-colour.js' ),
			[],
			architrave_asset_version( 'assets/js/code-colour.js' ),
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'architrave_enqueue_scripts' );

function architrave_scripts_wait() {
	return ! architrave_panel_active();
}

function architrave_late_scripts() {
	if ( ! architrave_scripts_wait() ) {
		return;
	}
	$late = array(
		'quire-modes',
		'quire-icons',
		'quire-reading',
		'architrave-focus-mode',
		'architrave-color-mode',
		'architrave-reading-scale',
		'architrave-scroll-root',
		'architrave-paper-stack',
		'architrave-contents-drawer',
		'architrave-focus',
		'architrave-tiny-panel',
		'architrave-post-ruler',
	);
	foreach ( $late as $handle ) {
		if ( wp_script_is( $handle, 'registered' ) ) {
			wp_script_add_data( $handle, 'strategy', 'defer' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'architrave_late_scripts', 100 );

function architrave_first_look() {
	if ( ! architrave_scripts_wait() ) {
		return;
	}
	$fixed = architrave_fixed_side();
	wp_print_inline_script_tag(
		'(function(){var r=document.documentElement;function g(k){try{return localStorage.getItem(k)}catch(e){return null}}' .
		'var s=g("quire-side"),o=g("quire-palette")?null:g("quire-theme")||g("colorMode");' .
		'if(o)s=/(-dark|^night|^bark|^moss)$/.test(o)?"dark":/(-light|^day|^oat|^clay|^camel|^concrete)$/.test(o)?"light":"auto";' .
		( $fixed ? 's="' . $fixed . '";' : '' ) .
		'if(s!=="light"&&s!=="dark")s=window.matchMedia&&matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light";' .
		'if(s==="dark")r.setAttribute("data-theme","neutral-dark");else r.removeAttribute("data-theme");r.style.colorScheme=s;' .
		'var z=g("architrave-reading");if(/^(tiny|small|compact|default|comfortable|large|huge)$/.test(z||""))r.setAttribute("data-reading",z);' .
		( architrave_focus_shown() ? 'if(g("architrave-focus")==="on")r.setAttribute("data-focus-on","");' : '' ) . '})();',
		array( 'id' => 'architrave-first-look' )
	);
}
add_action( 'wp_head', 'architrave_first_look', 1 );

function architrave_panel_body_class( $classes ) {
	if ( ! architrave_panel_active() ) {
		$classes[] = 'no-design-panel';
	}
	return $classes;
}
add_filter( 'body_class', 'architrave_panel_body_class' );

function architrave_setup() {

	load_theme_textdomain( 'architrave', get_template_directory() . '/languages' );

	$architrave_mo = get_template_directory() . '/languages/' . determine_locale() . '.mo';
	if ( file_exists( $architrave_mo ) ) {
		load_textdomain( 'architrave', $architrave_mo );
	}
	add_theme_support( 'editor-styles' );

	add_theme_support( 'custom-logo', array(
		'height'      => 512,
		'width'       => 512,
		'flex-height' => false,
		'flex-width'  => false,
	) );

	add_editor_style( array( 'assets/css/quire.css', 'assets/css/quire.pairs.css', 'assets/css/quire.website.css', 'editor-style.css' ) );
	add_theme_support( 'post-formats', array(
		'aside',
		'audio',
		'gallery',
		'image',
		'link',
		'quote',
		'status',
		'video',
	) );
}
add_action( 'after_setup_theme', 'architrave_setup' );

function architrave_viewport_meta() {
	remove_action( 'wp_head', '_block_template_viewport_meta_tag', 0 );
	add_action( 'wp_head', function () {
		echo '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />' . "\n";
	}, 0 );

	add_action( 'wp_head', 'architrave_preload_first_picture', 0 );
}
add_action( 'template_redirect', 'architrave_viewport_meta' );

add_filter( 'comment_form_defaults', function( $defaults ) {
	foreach ( array( 'comment_notes_before', 'logged_in_as' ) as $key ) {
		if ( ! empty( $defaults[ $key ] ) ) {
			$defaults[ $key ] = str_replace( ' <span class="required">', '&nbsp;<span class="required">', $defaults[ $key ] );
		}
	}
	return $defaults;
}, 20 );

add_filter( 'comment_form_defaults', function( $defaults ) {
	$defaults['label_submit'] = __( 'Submit', 'architrave' );
	return $defaults;
} );

function architrave_format_post_card( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( empty( $block['attrs']['className'] ) || ! str_contains( $block['attrs']['className'], 'post-card' ) ) {
		return $block_content;
	}

	$format = get_post_format();
	if ( ! $format ) {
		return $block_content;
	}

	static $rendering = false;
	if ( $rendering ) {
		return $block_content;
	}

	$template_path = get_theme_file_path( 'parts/post-format-' . $format . '.html' );
	if ( file_exists( $template_path ) ) {
		$rendering = true;
		$rendered  = do_blocks( file_get_contents( $template_path ) );
		$rendering = false;
		return $rendered;
	}

	return str_replace(
		'class="wp-block-group post-card',
		'class="wp-block-group post-card format-' . esc_attr( $format ),
		$block_content
	);
}
add_filter( 'render_block', 'architrave_format_post_card', 10, 2 );

function architrave_sticky_post_badge( $block_content, $block, $instance ) {
	if ( 'core/post-date' !== ( $block['blockName'] ?? null ) ) {
		return $block_content;
	}
	$classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '', -1, PREG_SPLIT_NO_EMPTY );
	if ( ! in_array( 'post-meta', $classes, true ) ) {
		return $block_content;
	}
	$post_id = $instance->context['postId'] ?? 0;
	if ( ! $post_id || ! is_sticky( $post_id ) ) {
		return $block_content;
	}
	$closing = strrpos( $block_content, '</div>' );
	if ( false === $closing ) {
		return $block_content;
	}
	$badge = '<span class="quire-badge">' . esc_html__( 'Pinned', 'architrave' ) . '</span>';
	return substr_replace( $block_content, $badge, $closing, 0 );
}
add_filter( 'render_block', 'architrave_sticky_post_badge', 20, 3 );

function architrave_format_single_title( $block_content, $block ) {
	if ( 'core/post-title' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $block_content;
	}
	if ( ! get_post_format( $block['context']['postId'] ?? get_the_ID() ) ) {
		return $block_content;
	}
	return preg_replace( '/^(\s*<h[1-6]\b[^>]*\sclass=")/', '$1quire-visually-hidden ', $block_content, 1 );
}
add_filter( 'render_block', 'architrave_format_single_title', 10, 2 );

function architrave_featured_image_sizes( $block_content, $block ) {
	if ( 'core/post-featured-image' !== $block['blockName'] || ! str_contains( $block_content, ' sizes="' ) ) {
		return $block_content;
	}
	$cap  = architrave_site_default_picture_is_wide() ? 1120 : 700;
	$hint = sprintf( '(max-width: %dpx) 100vw, %dpx', $cap + 32, $cap );
	return preg_replace( '/ sizes="[^"]*"/', ' sizes="' . esc_attr( $hint ) . '"', $block_content, 1 );
}
add_filter( 'render_block', 'architrave_featured_image_sizes', 10, 2 );

function architrave_site_default_picture_is_wide() {
	static $wide = null;
	if ( null !== $wide ) {
		return $wide;
	}
	$wide  = false;
	$state = json_decode( (string) get_option( 'architrave_panel_site_styles', '' ), true );
	if ( empty( $state['default'] ) || empty( $state['styles'] ) || ! is_array( $state['styles'] ) ) {
		return $wide;
	}
	foreach ( $state['styles'] as $style ) {
		if ( ! is_array( $style ) || ( $style['id'] ?? null ) !== $state['default'] ) {
			continue;
		}
		$width = $style['pictureWidth'] ?? ( ! empty( $style['widepicture'] ) ? 'wide' : 'content' );
		$wide  = in_array( $width, array( 'wide', 'full' ), true );
		break;
	}
	return $wide;
}

function architrave_list_head( $block_content, $block ) {
	if ( 'core/query-title' !== $block['blockName'] ) {
		return $block_content;
	}

	$found = (int) ( $GLOBALS['wp_query']->found_posts ?? 0 );
	$count = '';

	if ( is_search() ) {
		$count = $found
			/* translators: %s: number of search results. */
			? sprintf( _n( '%s result', '%s results', $found, 'architrave' ), number_format_i18n( $found ) )
			: __( 'No results', 'architrave' );

		if ( preg_match( '#^(\s*<(h[1-6])\b[^>]*>)(.*)(</\2>\s*)$#s', $block_content, $m ) ) {
			$block_content = $m[1] . esc_html( get_search_query() ) . $m[4];
		}
	} elseif ( ! ( is_category() || is_tag() || is_author() || is_date() || is_tax() ) ) {
		return $block_content;
	}

	if ( '' === $count ) {
		/* translators: %s: number of posts in an archive. */
		$count = sprintf( _n( '%s post', '%s posts', $found, 'architrave' ), number_format_i18n( $found ) );
	}

	return '<div class="head-row">' . $block_content
		. '<p class="head-count">' . esc_html( $count ) . '</p></div>';
}
add_filter( 'render_block', 'architrave_list_head', 10, 2 );

function architrave_lead_style() {
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'lead',
			'label' => __( 'Lead', 'architrave' ),
		)
	);
}
add_action( 'init', 'architrave_lead_style' );

function architrave_format_mark_name( $format ) {
	$marks = array(
		'aside'   => 'pencil-line',
		'audio'   => 'audio-lines',
		'gallery' => 'images',
		'image'   => 'image',
		'link'    => 'link',
		'quote'   => 'quote',
		'status'  => 'message-circle',
		'video'   => 'video',
	);

	return ( $format && isset( $marks[ $format ] ) ) ? $marks[ $format ] : 'feather';
}

function architrave_format_mark( $format ) {
	$name = architrave_format_mark_name( $format );

	return '<svg class="arch-mark" aria-hidden="true">'
		. '<use href="#arch-mark-' . esc_attr( $name ) . '"/></svg>';
}

function architrave_mark_sprite( $names ) {
	$icons = architrave_icons();
	$out   = '';

	foreach ( array_unique( $names ) as $name ) {
		if ( ! isset( $icons[ $name ] ) ) {
			continue;
		}
		$out .= '<symbol id="arch-mark-' . esc_attr( $name ) . '" viewBox="0 0 24 24">'
			. $icons[ $name ] . '</symbol>';
	}

	if ( '' === $out ) {
		return '';
	}

	return '<svg class="arch-mark-sprite" aria-hidden="true" focusable="false"'
		. ' width="0" height="0" style="position:absolute">' . $out . '</svg>';
}

function architrave_archive_cache_version() {
	$v = (int) get_option( 'architrave_archive_version', 0 );

	if ( ! $v ) {
		$v = 1;
		update_option( 'architrave_archive_version', $v, false );
	}

	return $v;
}

function architrave_archive_cache_bust() {
	update_option( 'architrave_archive_version', architrave_archive_cache_version() + 1, false );
}

add_action( 'save_post_post', 'architrave_archive_cache_bust' );
add_action( 'deleted_post', 'architrave_archive_cache_bust' );
add_action( 'trashed_post', 'architrave_archive_cache_bust' );
add_action( 'untrashed_post', 'architrave_archive_cache_bust' );
add_action( 'set_object_terms', 'architrave_archive_cache_bust' );

function architrave_archive_cache_key() {
	$lang = apply_filters( 'wpml_current_language', null );

	if ( ! is_string( $lang ) || '' === $lang ) {
		$lang = get_locale();
	}

	return 'architrave_archive_' . architrave_archive_cache_version() . '_' . $lang;
}

function architrave_archive_years( $block_content, $block ) {
	if ( 'core/html' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'archive-year-list' ) ) {
		return $block_content;
	}

	wp_enqueue_script(
		'architrave-archive-years',
		get_theme_file_uri( 'assets/js/archive-years.js' ),
		array( 'architrave-fold' ),
		architrave_asset_version( 'assets/js/archive-years.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	$use_cache = apply_filters( 'architrave_archive_cache', ! is_preview() );
	$key       = architrave_archive_cache_key();

	if ( $use_cache ) {
		$cached = get_transient( $key );

		if ( is_string( $cached ) && '' !== $cached ) {
			return $cached;
		}
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',

			'posts_per_page'         => apply_filters( 'architrave_archive_max_posts', -1 ),
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'ignore_sticky_posts'    => true,

			'no_found_rows'          => true,

			'update_post_meta_cache'  => false,
			'update_post_term_cache'  => true,
		)
	);

	$out = '<div class="archive-year-list">';

	if ( ! $query->have_posts() ) {

		$out .= '<p class="empty-note">'
			. esc_html__( 'No posts yet.', 'architrave' )
			. '</p></div>';

		if ( $use_cache ) {
			set_transient( $key, $out, DAY_IN_SECONDS );
		}

		return $out;
	}

	$by_year = array();
	foreach ( $query->posts as $post ) {
		$by_year[ get_the_date( 'Y', $post ) ][] = $post;
	}

	$used = array();
	foreach ( $query->posts as $post ) {
		$used[] = architrave_format_mark_name( get_post_format( $post ) );
	}

	$out .= architrave_mark_sprite( $used );
	$out .= '<div class="arch-list">';

	foreach ( $by_year as $year => $posts ) {
		$head_id = 'arch-year-' . $year;
		$fold_id = 'arch-fold-' . $year;

		$out .= '<section class="arch-group" aria-labelledby="' . esc_attr( $head_id ) . '">';

		$out .= sprintf(
			'<h2 class="arch-year quire-nav-section-heading" id="%1$s">'
			. '<button type="button" class="quire-nav-section-head" aria-expanded="true"'
			. ' aria-controls="%2$s" data-archive-year><span>%3$s</span>%4$s</button></h2>',
			esc_attr( $head_id ),
			esc_attr( $fold_id ),
			esc_html( (string) $year ),
			architrave_section_chevron()
		);

		$out .= '<div class="quire-nav-section-body arch-year-fold" id="' . esc_attr( $fold_id ) . '">';
		$out .= '<div class="arch-year-rows">';

		foreach ( $posts as $post ) {
			$out .= '<a class="arch-row" href="' . esc_url( get_permalink( $post ) ) . '">'
				. architrave_format_mark( get_post_format( $post ) )
				. '<span class="arch-row-title">' . esc_html( get_the_title( $post ) ) . '</span>'
				. '<span class="arch-row-date">' . esc_html( get_the_date( 'j M', $post ) ) . '</span>'
				. '</a>';
		}

		$out .= '</div></div></section>';
	}

	$out .= '</div></div>';

	wp_reset_postdata();

	if ( $use_cache ) {
		set_transient( $key, $out, DAY_IN_SECONDS );
	}

	return $out;
}
add_filter( 'render_block', 'architrave_archive_years', 10, 2 );

function architrave_post_count_token( $block_content, $block ) {
	if ( 'core/paragraph' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, '{{post-count}}' ) ) {
		return $block_content;
	}

	$q     = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	$count = $q->found_posts;
	return str_replace( '{{post-count}}', number_format_i18n( $count ), $block_content );
}
add_filter( 'render_block', 'architrave_post_count_token', 10, 2 );

function architrave_stamp_link_class( $html, $class ) {
	if ( ! preg_match( '/<a\b[^>]*>/', $html, $tag ) ) {
		return $html;
	}
	if ( str_contains( $tag[0], $class ) ) {
		return $html;
	}

	if ( preg_match( '/\sclass=("|\')([^"\']*)\1/', $tag[0] ) ) {
		$merged = preg_replace(
			'/\sclass=("|\')([^"\']*)\1/',
			' class="$2 ' . $class . '"',
			$tag[0],
			1
		);
	} else {
		$merged = preg_replace( '/<a\b/', '<a class="' . $class . '"', $tag[0], 1 );
	}

	return str_replace( $tag[0], $merged, $html );
}

function architrave_link_contract( $block_content, $block ) {

	if ( 'core/site-title' === $block['blockName'] ) {
		$block_content = architrave_stamp_link_class( $block_content, 'quire-masthead' );

		if ( ! is_front_page() && 0 === strpos( $block_content, '<h1' ) ) {
			$block_content = preg_replace( '/^<h1\b/', '<p', $block_content, 1 );
			$block_content = preg_replace( '/<\/h1>\s*$/', '</p>', $block_content, 1 );
		}

		if ( is_front_page() && 0 === (int) ( $block['attrs']['level'] ?? 1 ) && 0 === strpos( $block_content, '<p' ) ) {
			$block_content = preg_replace( '/^<p\b/', '<p role="heading" aria-level="1"', $block_content, 1 );
		}
		return $block_content;
	}

	if ( 'core/comment-reply-link' === $block['blockName'] ) {
		return architrave_stamp_link_class( $block_content, 'quire-link' );
	}

	$variants = [
		'core/post-terms'          => 'quire-link fade',

		'core/comment-date'        => 'quire-link',

		'core/comment-author-name' => 'quire-link fade',

		'core/post-title'          => 'quire-link fade',
		'core/post-date'           => 'quire-link',
		'core/post-featured-image' => 'quire-link bare',
	];

	if ( in_array(
		$block['blockName'],
		array( 'core/post-content', 'core/post-author-biography', 'core/comment-content' ),
		true
	) ) {

		return preg_replace( '/<a\b(?![^>]*\bclass=)/', '<a class="quire-link underlined"', $block_content );
	}

	if ( 'core/post-comments-form' === $block['blockName'] ) {

		$block_content = preg_replace(
			'/<a\b(?![^>]*\bclass=)([^>]*\bid="cancel-comment-reply-link")/',
			'<a class="quire-link"$1',
			$block_content
		);
		return preg_replace(
			'/<a\b(?![^>]*\bclass=)/',
			'<a class="quire-link underlined"',
			$block_content
		);
	}

	if ( null === $block['blockName'] || ! isset( $variants[ $block['blockName'] ] ) ) {
		return $block_content;
	}

	return preg_replace_callback(
		'/<a\b([^>]*)>/',
		function ( $m ) use ( $variants, $block ) {
			$attrs = $m[1];
			$class = $variants[ $block['blockName'] ];
			if ( str_contains( $attrs, 'quire-link' ) ) {
				return $m[0];
			}

			if ( preg_match( '/\sclass=("|\')([^"\']*)\1/', $attrs ) ) {
				return '<a' . preg_replace( '/\sclass=("|\')([^"\']*)\1/', ' class="$2 ' . $class . '"', $attrs, 1 ) . '>';
			}
			return '<a class="' . $class . '"' . $attrs . '>';
		},
		$block_content
	);
}
add_filter( 'render_block', 'architrave_link_contract', 10, 2 );

function architrave_site_logo_not_a_second_stop( $block_content, $block ) {
	if ( 'core/site-logo' !== $block['blockName'] || '' === trim( (string) $block_content ) ) {
		return $block_content;
	}

	$block_content = preg_replace(
		'/<a\b(?![^>]*\baria-hidden=)/',
		'<a aria-hidden="true" tabindex="-1"',
		$block_content,
		1
	);

	return preg_replace( '/\salt=("|\')[^"\']*\1/', ' alt=""', $block_content, 1 );
}
add_filter( 'render_block', 'architrave_site_logo_not_a_second_stop', 10, 2 );

function architrave_site_logo_stencil( $block_content, $block ) {
	if ( 'core/site-logo' !== $block['blockName'] || '' === trim( (string) $block_content ) ) {
		return $block_content;
	}

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		return $block_content;
	}

	$src = wp_get_attachment_image_url( $logo_id, 'full' );
	if ( ! $src ) {
		return $block_content;
	}

	$meta  = wp_get_attachment_metadata( $logo_id );
	$ratio = ( is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) )
		? round( (float) $meta['width'] / (float) $meta['height'], 4 )
		: 1;

	$stencil = sprintf(
		' class="wp-block-site-logo has-stencil-logo" style="--architrave-logo-stencil:url(%s);--architrave-logo-ratio:%s"',
		esc_url( $src ),
		esc_attr( (string) $ratio )
	);

	return preg_replace(
		'/\sclass="wp-block-site-logo"/',
		$stencil,
		$block_content,
		1
	);
}
add_filter( 'render_block', 'architrave_site_logo_stencil', 10, 2 );

function architrave_collapsible_section_head( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] ) {
		return $block_content;
	}
	$class = $block['attrs']['className'] ?? '';
	if ( ! str_contains( $class, 'quire-nav-section-head' ) ) {
		return $block_content;
	}
	if ( ! preg_match( '#<h([1-6])[^>]*>(.*?)</h\1>#s', $block_content, $m ) ) {
		return $block_content;
	}

	$level = $m[1];
	$label = $m[2];

	$id = 'rail-section-' . substr( md5( wp_strip_all_tags( $label ) ), 0, 8 );

	$shut = str_contains( $class, 'nav-section-shut' );

	return sprintf(
		'<h%1$s class="quire-nav-section-heading"><button type="button" class="quire-nav-section-head" aria-expanded="%5$s" data-section="%2$s"%6$s><span>%3$s</span>%4$s</button></h%1$s>',
		$level,
		esc_attr( $id ),
		$label,
		architrave_section_chevron(),
		$shut ? 'false' : 'true',
		$shut ? ' data-default="shut"' : ''
	);
}
add_filter( 'render_block', 'architrave_collapsible_section_head', 10, 2 );

function architrave_section_chevron() {
	return architrave_icon( 'chevron-down', 'class="quire-nav-section-chevron"' );
}

function architrave_section_body( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] ) {
		return $block_content;
	}
	$class = $block['attrs']['className'] ?? '';
	if ( ! str_contains( $class, 'quire-nav-section-items' ) ) {
		return $block_content;
	}

	if ( str_contains( $class, 'nav-lead' ) ) {
		return $block_content;
	}
	return '<div class="quire-nav-section-body">' . $block_content . '</div>';
}
add_filter( 'render_block', 'architrave_section_body', 10, 2 );

function architrave_in_nav_part( $step = 0 ) {
	static $depth = 0;
	$depth = max( 0, $depth + (int) $step );
	return $depth > 0;
}

function architrave_in_rail_nav( $step = 0 ) {
	static $depth = 0;
	$depth = max( 0, $depth + (int) $step );
	return $depth > 0;
}

function architrave_nav_part_scope( $args, $name ) {
	if ( 'core/template-part' !== $name ) {
		return $args;
	}
	$render = $args['render_callback'] ?? null;
	if ( ! is_callable( $render ) ) {
		return $args;
	}
	$args['render_callback'] = static function ( $attributes, $content = '', $block = null ) use ( $render ) {
		$ours = in_array( $attributes['slug'] ?? '', array( 'sidebar', 'mobile-nav', 'rail-nav', 'more-nav' ), true );
		if ( ! $ours ) {
			return $render( $attributes, $content, $block );
		}
		$rail_nav = 'rail-nav' === ( $attributes['slug'] ?? '' );
		architrave_in_nav_part( 1 );
		if ( $rail_nav ) {
			architrave_in_rail_nav( 1 );
		}
		try {
			return $render( $attributes, $content, $block );
		} finally {
			architrave_in_nav_part( -1 );
			if ( $rail_nav ) {
				architrave_in_rail_nav( -1 );
			}
		}
	};
	return $args;
}
add_filter( 'register_block_type_args', 'architrave_nav_part_scope', 10, 2 );

function architrave_block_string( $text ) {
	return serialize_block_attributes( (string) $text );
}

function architrave_sheet_takeover_attrs( $block_content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'sheet-takeover' ) ) {
		return $block_content;
	}
	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag() && $tags->has_class( 'sheet-takeover' ) ) {
		$tags->set_attribute( 'data-panel', 'search' );
		$tags->set_attribute( 'hidden', true );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'architrave_sheet_takeover_attrs', 10, 2 );

function architrave_nav_tree( $block_content, $block ) {
	$blocks = [ 'core/navigation', 'core/page-list' ];
	if ( ! in_array( $block['blockName'] ?? '', $blocks, true ) ) {
		return $block_content;
	}

	if ( ! architrave_in_nav_part() ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'submenu-container' ) ) {

		return $block_content;
	}
	if ( ! class_exists( 'DOMDocument' ) ) {
		return $block_content;
	}

	$doc = new DOMDocument();
	$previous = libxml_use_internal_errors( true );
	$loaded = $doc->loadHTML(
		architrave_fragment_charset() . '<div id="architrave-fragment">' . $block_content . '</div>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );
	if ( ! $loaded ) {
		return $block_content;
	}
	$xpath = new DOMXPath( $doc );
	$fragment = $xpath->query( '//div[@id="architrave-fragment"]' )->item( 0 );
	if ( ! $fragment ) {
		return $block_content;
	}

	foreach ( iterator_to_array( $xpath->query( '//button[contains(@class, "submenu__toggle")]' ) ) as $toggle ) {
		$toggle->parentNode->removeChild( $toggle );
	}
	foreach ( iterator_to_array( $xpath->query( '//span[contains(@class, "submenu-icon")]' ) ) as $icon ) {
		$icon->parentNode->removeChild( $icon );
	}
	foreach ( $xpath->query( '//*[@*[starts-with(name(), "data-wp-")]]' ) as $el ) {
		foreach ( iterator_to_array( $el->attributes ) as $attr ) {
			if ( str_starts_with( $attr->name, 'data-wp-' ) ) {
				$el->removeAttribute( $attr->name );
			}
		}
		$el->removeAttribute( 'tabindex' );
	}

	foreach ( $xpath->query( '//a' ) as $anchor ) {
		$depth = 0;
		for ( $node = $anchor->parentNode; $node; $node = $node->parentNode ) {
			if ( ! $node instanceof DOMElement ) {
				continue;
			}
			$class = $node->getAttribute( 'class' );
			if ( str_contains( $class, 'submenu-container' ) ) {
				$depth++;
			}
		}
		if ( $depth ) {
			$style = trim( $anchor->getAttribute( 'style' ) );
			$style = $style ? rtrim( $style, ';' ) . '; ' : '';
			$anchor->setAttribute( 'style', $style . '--row-depth: ' . $depth );
		}
	}

	$out = '';
	foreach ( $fragment->childNodes as $child ) {
		$out .= $doc->saveHTML( $child );
	}
	return $out;
}
add_filter( 'render_block', 'architrave_nav_tree', 10, 2 );

function architrave_external_never_current( $block_content, $block ) {
	$blocks = [ 'core/navigation', 'core/page-list' ];
	if ( ! in_array( $block['blockName'] ?? '', $blocks, true ) ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'current-menu-item' ) && ! str_contains( $block_content, 'current_page_item' ) ) {
		return $block_content;
	}
	if ( ! class_exists( 'DOMDocument' ) ) {
		return $block_content;
	}

	$doc = new DOMDocument();
	$previous = libxml_use_internal_errors( true );
	$loaded = $doc->loadHTML(
		architrave_fragment_charset() . '<div id="architrave-fragment">' . $block_content . '</div>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );
	if ( ! $loaded ) {
		return $block_content;
	}
	$xpath    = new DOMXPath( $doc );
	$fragment = $xpath->query( '//div[@id="architrave-fragment"]' )->item( 0 );
	if ( ! $fragment ) {
		return $block_content;
	}

	foreach ( $xpath->query( '//a[@href]' ) as $anchor ) {
		if ( ! architrave_is_external_url( $anchor->getAttribute( 'href' ) ) ) {
			continue;
		}
		$nodes = iterator_to_array( $xpath->query( 'ancestor::li[1] | . | .//*[@class or @aria-current]', $anchor ) );
		foreach ( $nodes as $node ) {
			if ( $node->hasAttribute( 'class' ) && str_contains( $node->getAttribute( 'class' ), 'current' ) ) {
				$class = preg_replace( '/\bcurrent[-_a-z]*\b/', '', $node->getAttribute( 'class' ) );
				$node->setAttribute( 'class', trim( preg_replace( '/\s+/', ' ', $class ) ) );
			}
			$node->removeAttribute( 'aria-current' );
		}
	}

	$out = '';
	foreach ( $fragment->childNodes as $child ) {
		$out .= $doc->saveHTML( $child );
	}
	return $out;
}
add_filter( 'render_block', 'architrave_external_never_current', 10, 2 );

function architrave_is_external_url( $url ) {
	$host = wp_parse_url( trim( (string) $url ), PHP_URL_HOST );
	if ( ! $host ) {
		return false;
	}
	$strip = static function ( $h ) {
		return preg_replace( '/^www\./i', '', strtolower( $h ) );
	};
	return $strip( $host ) !== $strip( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
}

const ARCHITRAVE_CODE_FOLD_MIN = 12;

function architrave_code_chrome( $block_content, $block ) {
	if ( 'core/code' !== $block['blockName'] ) {
		return $block_content;
	}

	$lines = 0;
	$block_content = preg_replace_callback(
		'#(<code[^>]*>)(.*?)(</code>)#s',
		function ( $m ) use ( &$lines ) {
			$rows = explode( "\n", $m[2] );

			if ( '' === end( $rows ) ) {
				array_pop( $rows );
			}
			$lines   = count( $rows );
			$wrapped = '';
			foreach ( $rows as $row ) {

				$wrapped .= '<span class="code-line">' . $row . '</span>';
			}
			return $m[1] . $wrapped . $m[3];
		},
		$block_content,
		1
	);

	$fold = '';
	if ( $lines > ARCHITRAVE_CODE_FOLD_MIN ) {
		/* translators: %d is the total number of lines in the code block. */
		$folded_label = sprintf( __( 'Show all %d lines', 'architrave' ), $lines );
		$open_label   = __( 'Show fewer lines', 'architrave' );
		$fold         = '<span class="quire-tooltip code-block-fold-tip" data-side="top">'
			. '<button type="button" class="quire-icon-button code-block-fold"'
			. ' aria-label="' . esc_attr( $folded_label ) . '"'

			. ' data-label-open="' . esc_attr( $open_label ) . '" hidden>'
			. architrave_icon( 'unfold', 'class="code-block-icon"' )
			. architrave_icon( 'fold', 'class="code-block-icon is-open"' )
			. '</button>'
			. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html( $folded_label ) . '</span>'
			. '</span>';
	}

	$label = esc_attr__( 'Copy code', 'architrave' );
	$copy  = '<span class="quire-tooltip code-block-copy-tip" data-side="top">'
		. '<button type="button" class="quire-icon-button code-block-copy"'
		. ' aria-label="' . $label . '" hidden>'
		. architrave_icon( 'copy', 'class="code-block-icon"' )
		. architrave_icon( 'check', 'class="code-block-icon is-done"' )
		. '</button>'
		. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html__( 'Copy code', 'architrave' ) . '</span>'
		. '</span>';

	$more = '';
	if ( $lines > ARCHITRAVE_CODE_FOLD_MIN ) {
		$more = '<div class="code-block-more-row">'
			. '<button type="button" class="code-block-fold code-block-more quire-button small"'
			. ' aria-label="' . esc_attr( $folded_label ) . '"'
			. ' data-label-open="' . esc_attr( $open_label ) . '" hidden>'
			. esc_html( $folded_label )
			. '</button></div>';
	}

	return '<figure class="code-block quire-fill-fade" data-lines="' . (int) $lines . '">'
		. '<div class="code-block-controls quire-surface">' . $fold . $copy . '</div>'
		. $block_content
		. $more
		. '</figure>';
}
add_filter( 'render_block', 'architrave_code_chrome', 10, 2 );

function architrave_comment_avatar( $block_content, $block, $instance ) {
	if ( ! in_array( $block['blockName'], array( 'core/avatar', 'core/post-author' ), true ) || ! get_option( 'show_avatars' ) ) {
		return $block_content;
	}

	if ( 'core/avatar' === $block['blockName'] ) {
		$comment_id = $instance->context['commentId'] ?? null;
		if ( ! $comment_id ) {
			return $block_content;
		}
		$comment = get_comment( $comment_id );
		if ( ! $comment ) {
			return $block_content;
		}

		$user_id = (int) $comment->user_id;
		if ( ! $user_id && $comment->comment_author_email ) {
			$user    = get_user_by( 'email', $comment->comment_author_email );
			$user_id = $user ? (int) $user->ID : 0;
		}
		if ( $user_id ) {
			$photo = architrave_author_photo( $user_id );
			if ( '' !== $photo ) {
				return $photo;
			}
		}

		return architrave_mark_avatar( $comment->comment_author, '', $comment );
	}

	if ( 'core/post-author' === $block['blockName'] ) {
		$post_id   = $instance->context['postId'] ?? get_the_ID();
		$author_id = (int) get_post_field( 'post_author', $post_id );
		$block_content = preg_replace(
			'/<div class="wp-block-post-author__avatar">.*?<\/div>/s',
			architrave_author_avatar( $author_id, ' is-large' ),
			$block_content,
			1
		);

		return $block_content;
	}

	return $block_content;
}
add_filter( 'render_block', 'architrave_comment_avatar', 10, 3 );

function architrave_author_photo_ids() {
	return apply_filters( 'architrave_author_photo_ids', array() );
}

function architrave_author_photo_id_for_slug( $slug ) {
	$slug = (string) $slug;
	if ( '' === $slug ) {
		return 0;
	}
	$ids = architrave_author_photo_ids();
	return isset( $ids[ $slug ] ) ? (int) $ids[ $slug ] : 0;
}

function architrave_author_avatar( $author_id, $variant = '' ) {
	$photo = architrave_author_photo( $author_id, $variant );
	if ( '' !== $photo ) {
		return $photo;
	}

	$user = get_userdata( $author_id );
	$name = $user ? $user->display_name : '';

	return architrave_initial_avatar( $name, $variant, $author_id );
}

function architrave_author_photo( $user_id, $variant = '' ) {
	$user = get_userdata( $user_id );
	$slug = $user ? $user->user_nicename : '';
	if ( '' === $slug ) {
		return '';
	}

	$id = architrave_author_photo_id_for_slug( $slug );
	if ( ! $id ) {
		return '';
	}

	$image = wp_get_attachment_image(
		$id,
		'thumbnail',
		false,
		array(
			'class'    => 'quire-avatar' . $variant,
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);

	return $image ? $image : '';
}

function architrave_initial_avatar( $name, $variant = '', $identity = null ) {
	$name = trim( (string) $name ) ?: __( 'Anonymous', 'architrave' );

	$photo = '';

	if ( null !== $identity && get_option( 'show_avatars' ) ) {
		$url = get_avatar_url( $identity, array( 'default' => '404', 'size' => 128 ) );
		if ( $url ) {
			$photo = sprintf(
				'<img src="%s" alt="" loading="lazy" decoding="async" onerror="this.remove()" />',
				esc_url( $url )
			);
		}
	}

	return sprintf(
		'<span class="quire-avatar%s" aria-hidden="true">%s%s</span>',
		esc_attr( $variant ),
		esc_html( mb_strtoupper( mb_substr( $name, 0, 1 ) ) ),
		$photo
	);
}

function architrave_avatar_mark_url() {
	static $url = null;
	if ( null !== $url ) {
		return $url;
	}

	$mark_id = (int) get_option( 'architrave_avatar_mark' );
	$url     = $mark_id ? (string) wp_get_attachment_image_url( $mark_id, 'full' ) : '';
	if ( '' === $url ) {
		$icon_id = (int) get_option( 'site_icon' );
		$url     = $icon_id ? (string) wp_get_attachment_image_url( $icon_id, 'full' ) : '';
	}
	if ( '' === $url ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$url     = $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	}
	return $url;
}

function architrave_mark_avatar( $name, $variant = '', $identity = null ) {
	if ( ! get_option( 'show_avatars' ) ) {
		return '';
	}

	$picture = (string) apply_filters( 'architrave_avatar_picture', '', $name, $identity );
	$mark    = '' !== $picture ? $picture : architrave_avatar_mark_url();
	if ( '' === $mark ) {
		return architrave_initial_avatar( $name, $variant, $identity );
	}

	$photo = '';
	if ( null !== $identity ) {
		$url = get_avatar_url( $identity, array( 'default' => '404', 'size' => 128 ) );
		if ( $url ) {
			$photo = sprintf(
				'<img src="%s" alt="" loading="lazy" decoding="async" onerror="this.remove()" />',
				esc_url( $url )
			);
		}
	}

	return sprintf(
		'<span class="quire-avatar has-mark%s%s" aria-hidden="true" style="--architrave-avatar-mark:url(%s)">%s</span>',
		esc_attr( $variant ),
		'' !== $picture ? ' is-picture' : ( architrave_avatar_mark_is_tile( $mark ) ? ' is-tile' : '' ),
		esc_url( $mark ),
		$photo
	);
}

function architrave_avatar_mark_is_tile( $url ) {
	static $seen = array();
	if ( isset( $seen[ $url ] ) ) {
		return $seen[ $url ];
	}
	$key    = 'architrave_mark_tile_' . md5( $url );
	$cached = get_transient( $key );
	if ( 'tile' === $cached || 'clear' === $cached ) {
		$seen[ $url ] = ( 'tile' === $cached );
		return $seen[ $url ];
	}

	$tile = false;
	if ( function_exists( 'imagecreatefromstring' ) ) {
		$bytes = '';
		$id    = attachment_url_to_postid( $url );
		$path  = $id ? get_attached_file( $id ) : '';
		if ( $path && is_readable( $path ) ) {
			$bytes = (string) file_get_contents( $path );
		}

		$image = '' !== $bytes ? @imagecreatefromstring( $bytes ) : false;
		if ( $image ) {
			$w = imagesx( $image );
			$h = imagesy( $image );
			if ( $w > 2 && $h > 2 ) {
				$opaque = 0;
				foreach ( array( array( intdiv( $w, 2 ), 0 ), array( intdiv( $w, 2 ), $h - 1 ), array( 0, intdiv( $h, 2 ) ), array( $w - 1, intdiv( $h, 2 ) ) ) as $point ) {
					$alpha = ( imagecolorat( $image, $point[0], $point[1] ) >> 24 ) & 0x7F;
					if ( $alpha < 64 ) {
						$opaque++;
					}
				}
				$tile = ( 4 === $opaque );
			}
			imagedestroy( $image );
			set_transient( $key, $tile ? 'tile' : 'clear', 30 * DAY_IN_SECONDS );
		} else {

			set_transient( $key, 'clear', DAY_IN_SECONDS );
		}
	}
	$seen[ $url ] = $tile;
	return $tile;
}

function architrave_site_icon_full( $url, $size, $blog_id ) {
	if ( '' === (string) $url || ( $blog_id && (int) $blog_id !== get_current_blog_id() ) ) {
		return $url;
	}
	$id = (int) get_option( 'site_icon' );
	if ( ! $id ) {
		return $url;
	}
	$meta = wp_get_attachment_metadata( $id );
	if ( isset( $meta['sizes'][ 'site_icon-' . (int) $size ] ) ) {
		return $url;
	}
	$full = wp_get_attachment_image_url( $id, 'full' );
	return $full ? $full : $url;
}
add_filter( 'get_site_icon_url', 'architrave_site_icon_full', 10, 3 );

function architrave_comments_title( $block_content, $block ) {
	if ( 'core/comments-title' !== $block['blockName'] ) {
		return $block_content;
	}

	if ( 0 === (int) get_comments_number() ) {
		return preg_replace(
			'#^(\s*<(h[1-6])\b[^>]*>)(.*)(</\2>\s*)$#s',
			'$1' . esc_html__( 'No comments yet', 'architrave' ) . '$4',
			$block_content,
			1
		);
	}

	return str_replace(
		[ 'responses', 'response' ],
		[ __( 'comments', 'architrave' ), __( 'comment', 'architrave' ) ],
		$block_content
	);
}
add_filter( 'render_block', 'architrave_comments_title', 10, 2 );

function architrave_comment_author_badge( $block_content, $block, $instance ) {
	if ( 'core/comment-author-name' !== $block['blockName'] ) {
		return $block_content;
	}
	$comment_id = $instance->context['commentId'] ?? null;
	if ( ! $comment_id ) {
		return $block_content;
	}
	$comment = get_comment( $comment_id );
	if ( ! $comment || ! $comment->user_id ) {
		return $block_content;
	}
	$post_author = (int) get_post_field( 'post_author', $comment->comment_post_ID );
	if ( (int) $comment->user_id !== $post_author ) {
		return $block_content;
	}

	if ( function_exists( 'architrave_is_former_author' )
		&& architrave_is_former_author( $post_author ) ) {
		return $block_content;
	}

	return $block_content . sprintf(
		'<span class="quire-badge comment-badge">%s</span>',
		esc_html__( 'Author', 'architrave' )
	);
}
add_filter( 'render_block', 'architrave_comment_author_badge', 10, 3 );

function architrave_comment_pending_badge( $block_content, $block, $instance ) {
	if ( 'core/comment-author-name' !== $block['blockName'] ) {
		return $block_content;
	}
	$comment_id = $instance->context['commentId'] ?? null;
	if ( ! $comment_id ) {
		return $block_content;
	}
	$comment = get_comment( $comment_id );
	if ( ! $comment || '0' !== $comment->comment_approved ) {
		return $block_content;
	}

	return $block_content . sprintf(
		'<span class="quire-badge comment-badge">%s</span>',
		esc_html__( 'Awaiting approval', 'architrave' )
	);
}
add_filter( 'render_block', 'architrave_comment_pending_badge', 10, 3 );

function architrave_comment_replying_to( $block_content, $block, $instance ) {
	if ( 'core/comment-content' !== $block['blockName'] ) {
		return $block_content;
	}
	$comment_id = $instance->context['commentId'] ?? null;
	if ( ! $comment_id ) {
		return $block_content;
	}
	$comment = get_comment( $comment_id );
	if ( ! $comment || ! $comment->comment_parent ) {
		return $block_content;
	}
	$parent = get_comment( $comment->comment_parent );
	if ( ! $parent ) {
		return $block_content;
	}

	$name = get_comment_author( $parent );

	return sprintf(
		'<p class="comment-replying-to">%s</p>',
		sprintf(
			/* translators: %s: the name of the person being replied to. */
			esc_html__( 'Replying to %s', 'architrave' ),
			'<span class="comment-replying-to-name">' . esc_html( $name ) . '</span>'
		)
	) . $block_content;
}
add_filter( 'render_block', 'architrave_comment_replying_to', 10, 3 );

function architrave_comment_reply_link_at_depth( $block_content, $block, $instance ) {
	if ( 'core/comment-reply-link' !== $block['blockName'] ) {
		return $block_content;
	}

	if ( str_contains( $block_content, '<a' ) ) {
		return $block_content;
	}
	$comment_id = $instance->context['commentId'] ?? null;
	if ( ! $comment_id ) {
		return $block_content;
	}
	$comment = get_comment( $comment_id );
	if ( ! $comment || ! comments_open( $comment->comment_post_ID ) ) {
		return $block_content;
	}

	$link = get_comment_reply_link(
		array(
			'depth'     => 1,
			'max_depth' => 3,
		),
		$comment,
		$comment->comment_post_ID
	);
	if ( ! $link ) {
		return $block_content;
	}

	return '<div class="wp-block-comment-reply-link">'
		. architrave_stamp_link_class( $link, 'quire-link' )
		. '</div>';
}
add_filter( 'render_block', 'architrave_comment_reply_link_at_depth', 10, 3 );

function architrave_comment_pending_note( $block_content, $block, $instance ) {
	if ( 'core/comment-content' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'comment-awaiting-moderation' ) ) {
		return $block_content;
	}

	$block_content = preg_replace(
		'#<p>\s*<em class="comment-awaiting-moderation">.*?</em>\s*</p>#s',
		'',
		$block_content
	);

	return $block_content . sprintf(
		'<p class="comment-pending-note">%s</p>',
		esc_html__( 'Only you can see this until it is approved.', 'architrave' )
	);
}
add_filter( 'render_block', 'architrave_comment_pending_note', 10, 3 );

function architrave_comment_code_block( $block_content, $block ) {
	if ( 'core/comment-content' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, '<p' ) ) {
		return $block_content;
	}

	$to_block = static function ( $inner ) {

		$text = preg_replace( '#<br\s*/?>\r?\n?#i', "\n", $inner );
		$text = preg_replace( '#\r?\n?</p>\s*<p>#i', "\n", $text );
		$text = wp_strip_all_tags( $text );
		$text = str_replace(
			array( '&#8216;', '&#8217;', '&#8220;', '&#8221;', '&#8211;', '&#8212;', '&#8230;' ),
			array( '&#039;', '&#039;', '&quot;', '&quot;', '-', '--', '...' ),
			$text
		);
		$text = trim( $text, "\n\r" );
		return '<pre class="comment-code"><code>' . $text . '</code></pre>';
	};

	$block_content = preg_replace_callback(
		'#(?:<p>\s*)?<code>(.*?)</code>(?:\s*</p>)?#s',
		static function ( $m ) use ( $to_block ) {
			$inner = $m[1];
			if ( ! preg_match( '#<br\s*/?>|</p>#i', $inner ) ) {
				return $m[0];
			}
			return $to_block( $inner );
		},
		$block_content
	);

	$is_code_line = static function ( $line ) {
		$line = trim( wp_strip_all_tags( $line ) );
		if ( '' === $line ) {
			return false;
		}
		if ( preg_match( '#[{};]$#', $line ) ) {
			return true;
		}
		return (bool) preg_match(
			'#^(&lt;\?php|\?&gt;|function\s|add_(action|filter)\s*\(|remove_(action|filter)\s*\(|wp_[a-z_]+\s*\(|\$[a-zA-Z_]|if\s*\(|else|foreach\s*\(|return\b|//|/\*|\*/?|\#[a-z]|[.\#@]?[a-zA-Z][\w-]*(\s*[,>+~]\s*[.\#]?[a-zA-Z][\w-]*)*\s*\{|[a-z-]+\s*:\s*[^:]+;|&lt;/?[a-z][\w-]*[^&]*&gt;)#',
			$line
		);
	};

	$parts = preg_split( '#(<p>.*?</p>)#s', $block_content, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	$out   = '';
	$run   = array();
	$lines = 0;

	$flush = static function () use ( &$out, &$run, &$lines, $to_block ) {
		if ( $lines >= 2 ) {
			$out .= $to_block( implode( '</p><p>', array_column( $run, 0 ) ) );
		} else {
			$out .= implode( '', array_column( $run, 1 ) );
		}
		$run   = array();
		$lines = 0;
	};

	foreach ( $parts as $part ) {
		if ( ! preg_match( '#^<p>(.*)</p>$#s', $part, $m ) || str_contains( $part, '<pre' ) ) {
			$flush();
			$out .= $part;
			continue;
		}
		$plines = preg_split( '#<br\s*/?>#i', $m[1] );
		$plines = array_values( array_filter( array_map( 'trim', $plines ), 'strlen' ) );
		$codey  = count( array_filter( $plines, $is_code_line ) );
		if ( $codey > 0 && $codey >= ceil( count( $plines ) * 0.6 ) ) {
			$run[]  = array( $m[1], $part );
			$lines += $codey;
		} else {
			$flush();
			$out .= $part;
		}
	}
	$flush();

	return $out;
}
add_filter( 'render_block', 'architrave_comment_code_block', 9, 2 );

function architrave_rail_collapse_control( $block_content, $block ) {
	if ( 'core/html' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'rail-collapse-slot' ) ) {
		return $block_content;
	}

	if ( function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {
		return '<span class="rail-head-language">' . architrave_language_square( 'bottom' ) . '</span>';
	}
	return architrave_rail_toggle( 'collapse' );
}
add_filter( 'render_block', 'architrave_rail_collapse_control', 10, 2 );

function architrave_rail_toggle( $which ) {
	$is_collapse = 'collapse' === $which;
	$label = $is_collapse
		? __( 'Collapse sidebar', 'architrave' )
		: __( 'Expand sidebar', 'architrave' );

	if ( function_exists( 'architrave_nav_position' ) && in_array( architrave_nav_position(), array( 'top', 'bottom' ), true ) ) {
		$label = $is_collapse
			? __( 'Hide navigation', 'architrave' )
			: __( 'Show navigation', 'architrave' );
	}

	$icon = architrave_icon( $is_collapse ? 'panel-close' : 'panel-open' );

	$side = $is_collapse ? 'bottom' : 'right';

	if ( ! $is_collapse && function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {
		$side = 'bottom';
	}

	$surface = '';
	if ( ! $is_collapse && function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {
		$surface = ' quire-surface';
	}

	$kind = function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled()
		? 'quire-button copy-md-btn paper-stack-btn'
		: 'quire-icon-button';

	return sprintf(
		'<span class="quire-tooltip rail-%1$s' . $surface . '" data-side="%5$s">'
			. '<button type="button" class="' . $kind . ' rail-%1$s-btn"'
			. ' aria-label="%2$s" aria-controls="architrave-rail" aria-expanded="%3$s">%4$s</button>'
			. '<span class="quire-tooltip-bubble" role="tooltip">%2$s'
			. '<span class="quire-keys"><kbd>&#8984;</kbd><kbd>B</kbd></span></span>'
			. '</span>',
		esc_attr( $which ),
		esc_html( $label ),
		$is_collapse ? 'true' : 'false',
		$icon,
		esc_attr( $side )
	);
}

function architrave_rail_early_collapse() {

	$look = isset( $_GET['rail'] ) && function_exists( 'architrave_nav_preview_allowed' ) && architrave_nav_preview_allowed() ? sanitize_key( wp_unslash( $_GET['rail'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
	if ( 'folded' === $look || 'open' === $look ) {
		echo '<script>window.architraveRailLook=' . wp_json_encode( $look ) . ';' . ( 'folded' === $look ? 'document.documentElement.setAttribute("data-rail-collapsed","");' : '' ) . '</script>' . "\n";
		return;
	}
	echo '<script>(function(){try{if(localStorage.getItem("architraveRailCollapsed")==="1"){document.documentElement.setAttribute("data-rail-collapsed","");}}catch(e){}})();</script>' . "\n";
}
add_action( 'wp_head', 'architrave_rail_early_collapse', 1 );

function architrave_theme_color_meta() {

	$fixed = architrave_fixed_side();
	if ( $fixed ) {
		echo '<meta name="theme-color" content="' . ( 'dark' === $fixed ? '#2b2b2b' : '#f2f2f2' ) . '">' . "\n";
		return;
	}
	echo '<meta name="theme-color" content="#f2f2f2" media="(prefers-color-scheme: light)">' . "\n";
	echo '<meta name="theme-color" content="#2b2b2b" media="(prefers-color-scheme: dark)">' . "\n";
}
add_action( 'wp_head', 'architrave_theme_color_meta', 1 );

function architrave_preload_faces() {
	$faces = array( 'newsreader-latin-opsz-normal', 'inter-latin-opsz-normal' );

	if ( is_home() || is_archive() || is_search() || is_singular( 'post' ) ) {
		array_splice( $faces, 1, 0, 'newsreader-latin-opsz-italic' );
	}
	foreach ( $faces as $face ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/webfonts/' . $face . '.woff2' ) )
		);
	}
}
add_action( 'wp_head', 'architrave_preload_faces', 1 );

function architrave_first_picture( $block_content = null, $block = array() ) {
	static $picture = null;
	if ( null === $block_content ) {
		return $picture;
	}
	if ( null === $picture && 'core/post-featured-image' === ( $block['blockName'] ?? '' ) && str_contains( $block_content, 'fetchpriority="high"' ) ) {
		$tag = new WP_HTML_Tag_Processor( $block_content );
		while ( $tag->next_tag( 'img' ) ) {
			if ( 'high' === $tag->get_attribute( 'fetchpriority' ) ) {
				$picture = array(
					'src'    => (string) $tag->get_attribute( 'src' ),
					'srcset' => (string) $tag->get_attribute( 'srcset' ),
					'sizes'  => (string) $tag->get_attribute( 'sizes' ),
				);
				break;
			}
		}
	}
	return $block_content;
}
add_filter( 'render_block', 'architrave_first_picture', PHP_INT_MAX, 2 );

function architrave_preload_first_picture() {
	$picture = architrave_first_picture();
	if ( null === $picture ) {
		return;
	}
	if ( '' !== $picture['srcset'] ) {
		printf(
			'<link rel="preload" as="image" fetchpriority="high" imagesrcset="%s" imagesizes="%s">' . "\n",
			esc_attr( $picture['srcset'] ),
			esc_attr( $picture['sizes'] )
		);
	} elseif ( '' !== $picture['src'] ) {
		printf( '<link rel="preload" as="image" fetchpriority="high" href="%s">' . "\n", esc_url( $picture['src'] ) );
	}
}

function architrave_rail_expand_control() {
	echo architrave_rail_toggle( 'expand' ); // phpcs:ignore WordPress.Security.EscapeOutput

	if ( function_exists( 'architrave_frame_enabled' ) && architrave_frame_enabled() ) {

		echo '<span class="rail-collapse-corner quire-surface">' . architrave_rail_toggle( 'collapse' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput

	}

	echo architrave_paper_stack(); // phpcs:ignore WordPress.Security.EscapeOutput
}

function architrave_language_square( $side ) {
	$langs = function_exists( 'architrave_languages' ) ? architrave_languages() : array();
	if ( count( $langs ) < 2 ) {
		return '';
	}
	$rows = '';
	foreach ( $langs as $lang ) {
		$rows .= '<li><a class="quire-menu-item" role="menuitemradio" href="' . esc_url( $lang['url'] ) . '" hreflang="' . esc_attr( $lang['code'] ) . '"'
			. ( $lang['active'] ? ' aria-checked="true" aria-current="true"' : ' aria-checked="false"' ) . '>'
			. '<span class="quire-menu-label">' . esc_html( $lang['label'] ) . '</span>'
			. ( $lang['active'] ? architrave_icon( 'check', 'class="quire-menu-check"' ) : '' )
			. '</a></li>';
	}

	return '<span class="paper-stack-item paper-stack-language quire-tooltip" data-side="' . esc_attr( $side ) . '">'
		. '<button type="button" class="quire-button copy-md-btn paper-stack-btn" data-stack-menu-toggle aria-haspopup="menu" aria-expanded="false" aria-label="' . esc_attr__( 'Language', 'architrave' ) . '">'
		. architrave_icon( 'earth' )
		. '</button>'
		. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html__( 'Language', 'architrave' ) . '</span>'
		. '<ul class="quire-menu quire-surface paper-stack-menu" role="menu" data-stack-menu hidden>' . $rows . '</ul>'
		. '</span>';
}

function architrave_square_is_design() {
	return architrave_panel_active() && current_user_can( 'edit_theme_options' );
}

function architrave_design_square() {
	return '<span class="paper-stack-item quire-tooltip rail-foot-design" data-side="top" data-align="end" data-live-design-slot>'

		. '<button type="button" class="quire-button copy-md-btn paper-stack-btn rail-reading-btn" data-reading-panel-open'
		. ' aria-haspopup="dialog" aria-expanded="false" aria-label="' . esc_attr__( 'Settings', 'architrave' ) . '">'

		. ( architrave_panel_active() ? ( function_exists( 'architrave_panel_door_glyph' ) ? architrave_panel_door_glyph() : architrave_icon( 'sliders-horizontal' ) ) : architrave_icon( 'sliders-horizontal' ) )
		. '</button>'
		. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html__( 'Settings', 'architrave' ) . '<span class="quire-keys"><kbd>&#8997;</kbd><kbd>S</kbd></span>' . '</span>'
		. '</span>';
}

function architrave_design_square_foot( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || false === strpos( $block['attrs']['className'] ?? '', 'rail-foot' ) ) {
		return $block_content;
	}
	if ( false !== strpos( $block_content, 'data-live-design-slot' ) || ! architrave_settings_shown() ) {
		return $block_content;
	}

	$more = strpos( $block_content, 'rail-more-trigger' );
	$at   = false === $more ? false : strpos( $block_content, '</button>', $more );
	if ( false === $at ) {
		return $block_content;
	}
	$at += strlen( '</button>' );
	return substr( $block_content, 0, $at ) . architrave_design_square() . substr( $block_content, $at );
}
add_filter( 'render_block', 'architrave_design_square_foot', 5, 2 );

function architrave_paper_stack() {
	if ( ! function_exists( 'architrave_frame_enabled' ) || ! architrave_frame_enabled() ) {
		return '';
	}

	$out = '';

	$has_sections = is_singular( 'post' ) && architrave_contents_shown() && function_exists( 'architrave_post_sections' )
		&& count( architrave_post_sections( get_queried_object_id() ) ) >= ARCHITRAVE_SECTIONS_MINIMUM;
	if ( $has_sections ) {

		$out = '<span class="paper-stack-item quire-tooltip" data-side="bottom" data-stack-contents>'
			. '<button type="button" class="quire-button copy-md-btn paper-stack-btn" data-stack-menu-toggle aria-haspopup="menu" aria-expanded="false" aria-label="' . esc_attr__( 'Contents', 'architrave' ) . '">'
			. architrave_icon( 'contents' )
			. '</button>'

			. '<span class="quire-tooltip-bubble" role="tooltip">' . esc_html__( 'Contents', 'architrave' )
			. '<span class="quire-keys"><kbd>&#8997;</kbd><kbd>C</kbd></span></span>'
			. '<ul class="quire-menu quire-surface paper-stack-menu paper-stack-contents" role="menu" data-stack-menu hidden></ul>'
			. '</span>' . $out;
	}

	$focus = '<span class="paper-stack-item paper-stack-focus quire-tooltip" data-side="right">'
		. '<button type="button" class="quire-button copy-md-btn paper-stack-btn" data-focus-toggle aria-pressed="false" aria-label="' . esc_attr__( 'Focus mode', 'architrave' ) . '">'

		. architrave_icon( 'eye', 'class="focus-eye-open"' )
		. architrave_icon( 'eye-closed', 'class="focus-eye-shut"' )
		. '</button>'
		. '<span class="quire-tooltip-bubble" role="tooltip"><span class="focus-tip-enter">' . esc_html__( 'Focus mode', 'architrave' ) . '</span><span class="focus-tip-exit">' . esc_html__( 'Exit focus mode', 'architrave' ) . '</span>'
		. '<span class="quire-keys"><kbd>&#8997;</kbd><kbd>F</kbd></span></span>'
		. '</span>';

	return ( '' !== $out ? '<div class="paper-stack quire-surface">' . $out . '</div>' : '' )
		. ( architrave_focus_shown() ? '<div class="paper-stack paper-corner-foot quire-surface">' . $focus . '</div>' : '' );
}
add_action( 'wp_footer', 'architrave_rail_expand_control' );

function architrave_language_corner() {
	if ( ! function_exists( 'architrave_frame_enabled' ) || ! architrave_frame_enabled() ) {
		return '';
	}
	if ( ! function_exists( 'architrave_languages' ) ) {
		return '';
	}

	return architrave_language_code_track(
		architrave_languages(),
		'rail-expand-language'
	);
}

function architrave_rail_id( $block_content, $block ) {
	if ( 'core/column' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'sidebar-column' ) ) {
		return $block_content;
	}
	return preg_replace( '/<div /', '<div id="architrave-rail" ', $block_content, 1 );
}
add_filter( 'render_block', 'architrave_rail_id', 10, 2 );

function architrave_comment_form_fields( $fields ) {
	foreach ( [ 'author', 'email', 'url' ] as $name ) {
		if ( isset( $fields[ $name ] ) ) {
			$fields[ $name ] = str_replace(
				'<input id="' . $name . '"',
				'<input class="quire-input" id="' . $name . '"',
				$fields[ $name ]
			);
		}
	}

	if ( is_user_logged_in() ) {
		return $fields;
	}

	$row = '';
	foreach ( [ 'author', 'email', 'url' ] as $name ) {
		if ( isset( $fields[ $name ] ) ) {
			$row .= $fields[ $name ];
			unset( $fields[ $name ] );
		}
	}
	if ( '' !== $row ) {
		$fields = array_merge(
			[ 'architrave_row' => '<div class="comment-form-row">' . $row . '</div>' ],
			$fields
		);
	}

	if ( isset( $fields['cookies'] ) ) {
		$id = 'wp-comment-cookies-consent';
		$label = __( 'Save my name, email, and website in this browser for the next time I comment.', 'architrave' );
		$fields['cookies'] = sprintf(
			'<p class="comment-form-cookies-consent">'
				. '<label class="quire-checkbox" for="%1$s">'
				. '<input id="%1$s" name="%1$s" type="checkbox" value="yes" />'
				. '<i></i>%2$s</label></p>',
			esc_attr( $id ),
			esc_html( $label )
		);
	}

	return $fields;
}
add_filter( 'comment_form_default_fields', 'architrave_comment_form_fields' );

function architrave_jetpack_notify_boxes( $html ) {
	return preg_replace_callback(
		'#<input\b([^>]*\btype="checkbox"[^>]*\bid="([^"]+)"[^>]*)/?>\s*<label\b[^>]*\bfor="\2"[^>]*>(.*?)</label>#s',
		function ( $m ) {
			$attrs = preg_replace( '#\s*style="[^"]*"#', '', $m[1] );
			return '<label class="quire-checkbox" for="' . esc_attr( $m[2] ) . '"><input' . rtrim( $attrs ) . ' /><i></i>' . $m[3] . '</label>';
		},
		$html
	);
}
add_filter( 'jetpack_comment_subscription_form', 'architrave_jetpack_notify_boxes' );

add_filter( 'comment_form_defaults', function ( $defaults ) {
	$defaults['comment_field'] = str_replace(
		'<textarea',
		'<textarea class="quire-textarea"',
		$defaults['comment_field']
	);
	return $defaults;
} );

function architrave_comment_submit( $block_content, $block ) {
	if ( 'core/post-comments-form' !== $block['blockName'] ) {
		return $block_content;
	}
	$block_content = str_replace(
		'class="wp-block-button__link wp-element-button"',
		'class="quire-button primary"',
		$block_content
	);

	return preg_replace_callback(
		'/<p class="logged-in-as">.*?<\/p>/s',
		static function ( $m ) {
			return str_replace( '<a href', '<a class="quire-link" href', $m[0] );
		},
		$block_content
	);
}
add_filter( 'render_block', 'architrave_comment_submit', 10, 2 );

function architrave_pagination_words( $block_content, $block ) {
	$name = $block['blockName'] ?? '';

	if ( 'core/query-pagination-previous' === $name || 'core/query-pagination-next' === $name ) {
		$label = $block['attrs']['label'] ?? '';
		if ( '' === $label ) {
			return $block_content;
		}
		// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- the template's own label is the source string.
		$translated = translate( $label, 'architrave' );
		if ( $translated === $label ) {
			return $block_content;
		}
		return str_replace( '>' . esc_html( $label ) . '<', '>' . esc_html( $translated ) . '<', $block_content );
	}

	if ( 'core/query-pagination-numbers' !== $name || '' === $block_content ) {
		return $block_content;
	}

	/* translators: the archive page's slug, as it appears in the URL. */
	$slug = _x( 'archive', 'archive page slug', 'architrave' );
	$id   = url_to_postid( home_url( '/' . $slug . '/' ) );

	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return $block_content;
	}

	$link = sprintf(
		'<a class="page-numbers archive-link" href="%s">%s</a>',
		esc_url( get_permalink( $id ) ),
		esc_html__( 'All posts', 'architrave' )
	);

	return preg_replace( '/<\/div>\s*$/', $link . '</div>', $block_content, 1 );
}
add_filter( 'render_block', 'architrave_pagination_words', 10, 2 );

function architrave_search_icon( $block_content, $block ) {
	if ( 'core/search' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( ! str_contains( $block_content, 'quire-search-field' ) ) {
		return $block_content;
	}
	$icon = architrave_icon( 'search' );
	return preg_replace( '/(<label[^>]*>.*?<\/label>)/s', '$1' . $icon, $block_content, 1 );
}
add_filter( 'render_block', 'architrave_search_icon', 10, 2 );

function architrave_search_keycap( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] ) {
		return $block_content;
	}

	$classes = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( ! in_array( 'sidebar-search', preg_split( '/\s+/', $classes ), true ) || ! str_contains( $block_content, 'quire-search-field' ) ) {
		return $block_content;
	}
	$keys = '<span class="quire-keys" aria-hidden="true"><kbd>&#8984;</kbd><kbd>K</kbd></span>';
	$at   = strrpos( $block_content, '</form>' );
	if ( false === $at ) {
		return $block_content;
	}
	return substr( $block_content, 0, $at ) . $keys . substr( $block_content, $at );
}
add_filter( 'render_block', 'architrave_search_keycap', 11, 2 );

function architrave_block_has_class( $block, $class ) {
	$classes = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	return in_array( $class, preg_split( '/\s+/', $classes ), true );
}

function architrave_in_nav_middle( $step = 0 ) {
	static $depth = 0;
	$depth = max( 0, $depth + (int) $step );
	return $depth > 0;
}

function architrave_nav_middle_enter( $parsed_block ) {
	if ( 'core/group' === ( $parsed_block['blockName'] ?? '' ) && architrave_block_has_class( $parsed_block, 'nav-middle' ) ) {
		architrave_in_nav_middle( 1 );
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'architrave_nav_middle_enter' );

function architrave_nav_middle_leave( $block_content, $block ) {
	if ( 'core/group' === ( $block['blockName'] ?? '' ) && architrave_block_has_class( $block, 'nav-middle' ) ) {
		architrave_in_nav_middle( -1 );
	}
	return $block_content;
}
add_filter( 'render_block', 'architrave_nav_middle_leave', 10, 2 );

function architrave_rail_nav_drops_search( $block_content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || ! architrave_block_has_class( $block, 'sidebar-search' ) ) {
		return $block_content;
	}
	if ( ! architrave_in_rail_nav() || ! architrave_in_nav_middle() ) {
		return $block_content;
	}
	return '';
}
add_filter( 'render_block', 'architrave_rail_nav_drops_search', 9, 2 );

function architrave_take_inner_block( &$parent, $index ) {
	$taken = $parent['innerBlocks'][ $index ];
	array_splice( $parent['innerBlocks'], $index, 1 );
	$seen = -1;
	foreach ( $parent['innerContent'] as $at => $chunk ) {
		if ( null === $chunk && ++$seen === $index ) {
			array_splice( $parent['innerContent'], $at, 1 );
			break;
		}
	}
	return $taken;
}

function architrave_append_inner_block( &$parent, $child ) {
	$parent['innerBlocks'][] = $child;
	$last                    = count( $parent['innerContent'] ) - 1;
	if ( $last >= 0 && is_string( $parent['innerContent'][ $last ] ) ) {
		array_splice( $parent['innerContent'], $last, 0, array( null ) );
	} else {
		$parent['innerContent'][] = null;
	}
}

function architrave_nav_frame_off_search( $parsed_block ) {
	if ( 'core/column' !== ( $parsed_block['blockName'] ?? '' ) || ! architrave_block_has_class( $parsed_block, 'sidebar-column' ) ) {
		return $parsed_block;
	}

	$place  = architrave_nav_search();
	$wanted = 'end' !== $place;
	if ( ( architrave_frame_enabled() && ! $wanted ) || empty( $parsed_block['innerBlocks'] ) ) {
		return $parsed_block;
	}
	$start = null;
	$end   = null;
	foreach ( $parsed_block['innerBlocks'] as $i => $inner ) {
		if ( 'core/group' !== ( $inner['blockName'] ?? '' ) ) {
			continue;
		}
		if ( architrave_block_has_class( $inner, 'nav-start' ) ) {
			$start = $i;
		} elseif ( architrave_block_has_class( $inner, 'nav-end' ) ) {
			$end = $i;
		}
	}
	if ( null === $start || null === $end ) {
		return $parsed_block;
	}
	foreach ( $parsed_block['innerBlocks'][ $end ]['innerBlocks'] as $j => $inner ) {
		if ( 'core/group' === ( $inner['blockName'] ?? '' ) && architrave_block_has_class( $inner, 'sidebar-search' ) ) {
			$search = architrave_take_inner_block( $parsed_block['innerBlocks'][ $end ], $j );
			if ( 'hidden' !== $place ) {
				architrave_append_inner_block( $parsed_block['innerBlocks'][ $start ], $search );
			}
			break;
		}
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'architrave_nav_frame_off_search' );

function architrave_fragment_charset() {
	return '<?xml encoding="utf-8" ?>';
}

function architrave_mark_current_nav( $block_content, $block ) {
	if ( 'core/navigation-link' !== $block['blockName'] ) {
		return $block_content;
	}
	$url = $block['attrs']['url'] ?? '';
	if ( '' === $url ) {
		return $block_content;
	}
	$here = wp_parse_url( home_url( add_query_arg( [] ) ), PHP_URL_PATH ) ?: '/';
	$there = wp_parse_url( $url, PHP_URL_PATH ) ?: '/';
	if ( untrailingslashit( $here ) !== untrailingslashit( $there ) ) {
		return $block_content;
	}
	return str_replace(
		'class="wp-block-navigation-item',
		'aria-current="page" class="current-menu-item wp-block-navigation-item',
		$block_content
	);
}
add_filter( 'render_block', 'architrave_mark_current_nav', 10, 2 );

function architrave_reading_attribute( $output ) {
	if ( str_contains( $output, 'data-reading' ) ) {
		return $output;
	}
	return $output . ' data-reading="default"';
}
add_filter( 'language_attributes', 'architrave_reading_attribute' );

function architrave_standard_at_rest( $output ) {
	if ( architrave_panel_active() ) {
		return $output;
	}

	$dials = array(
		'data-widehead' => 'off',
		'data-widepicture' => 'off',
		'data-rounded' => 'on',
		'data-lines' => 'off',
		'data-hairlines' => 'off',
		'data-fills' => 'on',
		'data-tagsfollow' => 'off',
		'data-picturehover' => 'off',
		'data-picturedim' => 'off',
		'data-pictureframe' => 'off',
		'data-picturefade' => 'off',
		'data-justify' => 'off',
		'data-dropcap' => 'off',
		'data-alternates' => 'off',
		'data-darkground' => 'off',
		'data-soft' => 'off',
		'data-marker' => 'off',
		'data-reading-base' => 'default',
		'data-hyphens' => 'off',
		'data-tint' => 'purple',
		'data-sans' => 'inter',
		'data-scope' => 'all',
		'data-accent' => 'off',
	);
	$roles = array(
		'--head-face' => 'var(--font-reading)',
		'--head-size' => '1',
		'--head-case' => 'none',
		'--read-size' => '1',
		'--read-case' => 'none',
		'--reading-tracking' => '0em',
		'--reading-word-gap' => 'normal',
		'--quote-face' => 'var(--font-reading)',
		'--quote-size' => '1',
		'--quote-case' => 'none',
		'--kicker-face' => 'var(--font-reading)',
		'--kicker-size' => '1',
		'--kicker-case' => 'none',
		'--kicker-style' => 'italic',
		'--small-face' => 'var(--font-sans)',
		'--small-size' => '1',
		'--small-case' => 'none',
		'--comment-face' => 'var(--font-sans)',
		'--comment-size' => '1',
		'--comment-case' => 'none',
		'--ui-size' => '1',
		'--ui-case' => 'none',
		'--title-face' => 'var(--font-sans)',
		'--title-size' => '1',
		'--title-case' => 'none',
	);

	foreach ( $dials as $attr => $value ) {
		$output .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
	}
	$style = '';
	foreach ( $roles as $prop => $value ) {
		$style .= ( '' === $style ? '' : ' ' ) . $prop . ': ' . $value . ';';
	}
	return $output . ' style="' . esc_attr( $style ) . '"';
}
add_filter( 'language_attributes', 'architrave_standard_at_rest', 11 );

function architrave_editor_ladder() {
	if ( ! is_admin() ) {
		return;
	}
	$ladder = get_theme_file_path( 'assets/css/editor-ladder.css' );
	wp_enqueue_style(
		'architrave-editor-ladder',
		get_theme_file_uri( 'assets/css/editor-ladder.css' ),
		array(),
		file_exists( $ladder ) ? (string) filemtime( $ladder ) : null
	);

	$canvas = get_theme_file_path( 'assets/css/editor-canvas.css' );
	wp_enqueue_style(
		'architrave-editor-canvas',
		get_theme_file_uri( 'assets/css/editor-canvas.css' ),
		array( 'architrave-editor-ladder' ),
		file_exists( $canvas ) ? (string) filemtime( $canvas ) : null
	);

	$name = architrave_nav_saved();
	$size = array( 'small' => array( 13, 18 ), 'medium' => array( 16, 20 ), 'large' => array( 20, 24 ) )[ $name['name_size'] ];
	wp_add_inline_style(
		'architrave-editor-canvas',
		sprintf(
			'.editor-styles-wrapper :is(.sidebar-column, .mobile-nav-bar) .wp-block-site-title{font-family:var(--wp--preset--font-family--font-%1$s) !important;font-size:%2$dpx}.editor-styles-wrapper .mobile-nav-bar .wp-block-site-title{font-size:%3$dpx}',
			'titles' === $name['name_face'] ? 'serif' : 'sans',
			$size[0],
			$size[1]
		)
	);
}
add_action( 'enqueue_block_assets', 'architrave_editor_ladder' );

function architrave_enqueue_styles() {

	$quire = get_theme_file_path( 'assets/css/quire.css' );
	wp_enqueue_style(
		'quire',
		get_theme_file_uri( 'assets/css/quire.css' ),
		array(),
		file_exists( $quire ) ? (string) filemtime( $quire ) : null
	);

	$pairs = get_theme_file_path( 'assets/css/quire.pairs.css' );
	wp_enqueue_style(
		'quire-pairs',
		get_theme_file_uri( 'assets/css/quire.pairs.css' ),
		array( 'quire' ),
		file_exists( $pairs ) ? (string) filemtime( $pairs ) : null
	);

	$profile = get_theme_file_path( 'assets/css/quire.website.css' );
	wp_enqueue_style(
		'quire-website',
		get_theme_file_uri( 'assets/css/quire.website.css' ),
		array( 'quire-pairs' ),
		file_exists( $profile ) ? (string) filemtime( $profile ) : null
	);

	$reading = get_theme_file_path( 'assets/css/quire.reading.css' );
	wp_enqueue_style(
		'quire-reading',
		get_theme_file_uri( 'assets/css/quire.reading.css' ),
		array( 'quire-website' ),
		file_exists( $reading ) ? (string) filemtime( $reading ) : null
	);

	$style = get_theme_file_path( 'style.css' );
	wp_enqueue_style(
		'architrave-style',
		get_stylesheet_uri(),
		array( 'quire', 'quire-website' ),
		file_exists( $style ) ? (string) filemtime( $style ) : wp_get_theme()->get( 'Version' )
	);

	do_action( 'architrave_style_enqueued' );
}
add_action( 'wp_enqueue_scripts', 'architrave_enqueue_styles' );

foreach ( array( 'frame', 'navigation-position', 'reader-side', 'show-hide', 'site-title', 'comments-fold', 'comments-side', 'comments-mentions', 'post-sections', 'post-actions', 'post-ruler', 'content-image-size', 'page-updated', 'post-tags', 'post-neighbours', 'link-card', 'gallery-card', 'shortcuts', 'jetpack-related-posts' , 'site-styles'  )  as $architrave_part ) {
	if ( 'site-styles' === $architrave_part ) {
		continue;
	}
	if ( 'jetpack-related-posts' === $architrave_part && function_exists( 'architrave_related_posts_possible' ) ) {
		continue;
	}
	$architrave_file = get_theme_file_path( "inc/{$architrave_part}.php" );
	if ( file_exists( $architrave_file ) ) {
		require $architrave_file;
	}
}
unset( $architrave_part, $architrave_file );
