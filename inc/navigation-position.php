<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function architrave_nav_positions() {
	return array(
		'left'  => __( 'Left', 'architrave' ),
		'right' => __( 'Right', 'architrave' ),
		'top'    => __( 'Top', 'architrave' ),
		'bottom' => __( 'Bottom', 'architrave' ),
	);
}

function architrave_nav_owner_preview() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a view of the page; it saves nothing.
	return isset( $_GET['nav'], $_GET['ldp-dock'] ) && ! is_admin() && current_user_can( 'edit_theme_options' );
}

function architrave_nav_preview_no_cache() {
	if ( ! architrave_nav_owner_preview() ) {
		return;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- the cache plugins' own name for it.
	}
	nocache_headers();
	header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private', true );
}
add_action( 'send_headers', 'architrave_nav_preview_no_cache' );

function architrave_nav_position() {

	if ( isset( $_GET['nav'] ) && ( architrave_nav_preview_allowed() || architrave_nav_owner_preview() ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$asked = sanitize_key( wp_unslash( $_GET['nav'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( array_key_exists( $asked, architrave_nav_positions() ) ) {
			return $asked;
		}
	}
	$settings = get_option( 'architrave_settings', array() );
	$position = is_array( $settings ) && isset( $settings['nav_position'] ) ? $settings['nav_position'] : 'left';
	return array_key_exists( $position, architrave_nav_positions() ) ? $position : 'left';
}

function architrave_nav_search_places() {
	return array(
		'end'   => __( 'With More, at the end', 'architrave' ),
		'start' => __( 'With the site name, at the start', 'architrave' ),
		'hidden' => __( 'Hidden', 'architrave' ),
	);
}

function architrave_nav_search() {

	if ( isset( $_GET['ldp-search'] ) && architrave_nav_owner_preview() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$asked = sanitize_key( wp_unslash( $_GET['ldp-search'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( array_key_exists( $asked, architrave_nav_search_places() ) ) {
			return $asked;
		}
	}
	if ( isset( $_GET['search'] ) && architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$asked = sanitize_key( wp_unslash( $_GET['search'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( array_key_exists( $asked, architrave_nav_search_places() ) ) {
			return $asked;
		}
	}
	$settings = get_option( 'architrave_settings', array() );
	$place    = is_array( $settings ) && isset( $settings['nav_search'] ) ? $settings['nav_search'] : 'end';
	return array_key_exists( $place, architrave_nav_search_places() ) ? $place : 'end';
}

function architrave_nav_preview_allowed() {
	if ( 'local' === wp_get_environment_type() ) {
		return true;
	}
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return in_array( $host, array( 'localhost', '127.0.0.1', '::1' ), true );
}

function architrave_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();

	$saved    = get_option( 'architrave_settings', array() );
	$saved    = is_array( $saved ) ? $saved : array();
	$input    = array_merge( $saved, $input );
	$position = isset( $input['nav_position'] ) ? sanitize_key( $input['nav_position'] ) : 'left';
	$search   = isset( $input['nav_search'] ) ? sanitize_key( $input['nav_search'] ) : 'end';
	$out      = array(
		'nav_position' => array_key_exists( $position, architrave_nav_positions() ) ? $position : 'left',
		'nav_search'   => array_key_exists( $search, architrave_nav_search_places() ) ? $search : 'end',
	);
	$side               = isset( $input['reader_side'] ) ? sanitize_key( $input['reader_side'] ) : 'auto';
	$out['reader_side'] = array_key_exists( $side, architrave_reader_sides() ) ? $side : 'auto';

	$out['frame'] = isset( $input['frame'] ) ? ( 'off' === $input['frame'] ? 'off' : 'on' ) : ( get_theme_mod( 'architrave_frame', true ) ? 'on' : 'off' );

	$shown = isset( $input['name_shown'] ) && is_string( $input['name_shown'] ) ? $input['name_shown'] : '';
	if ( '' !== $shown && ! isset( $saved['name_face'] ) && ! isset( $saved['name_size'] ) && ( $input['name_face'] ?? '' ) . '|' . ( $input['name_size'] ?? '' ) === $shown ) {
		unset( $input['name_face'], $input['name_size'] );
	}
	foreach ( architrave_name_choices() as $key => $known ) {
		$value = isset( $input[ $key ] ) ? sanitize_key( $input[ $key ] ) : '';
		if ( isset( $known[ $value ] ) ) {
			$out[ $key ] = $value;
		}
	}

	foreach ( array_keys( architrave_parts_offered() ) as $part ) {
		$out[ 'part_' . $part ] = 'hide' === ( $input[ 'part_' . $part ] ?? 'show' ) ? 'hide' : 'show';
	}
	return $out;
}

function architrave_register_settings() {

	add_filter(
		'option_page_capability_architrave_settings',
		function () {
			return 'edit_theme_options';
		}
	);
	$parts = array();
	foreach ( array_keys( architrave_parts_offered() ) as $part ) {
		$parts[ 'part_' . $part ] = array(
			'type' => 'string',
			'enum' => array( 'show', 'hide' ),
		);
	}
	register_setting(
		'architrave_settings',
		'architrave_settings',
		array(
			'type'              => 'object',
			'default'           => array(
				'nav_position' => 'left',
				'nav_search'   => 'end',
				'reader_side'  => 'auto',
				'frame'        => get_theme_mod( 'architrave_frame', true ) ? 'on' : 'off',
			) + array_fill_keys( array_keys( $parts ), 'show' ),
			'sanitize_callback' => 'architrave_sanitize_settings',
			'show_in_rest'      => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'nav_position' => array(
							'type' => 'string',
							'enum' => array_keys( architrave_nav_positions() ),
						),
						'nav_search'   => array(
							'type' => 'string',
							'enum' => array_keys( architrave_nav_search_places() ),
						),
						'reader_side'  => array(
							'type' => 'string',
							'enum' => array_keys( architrave_reader_sides() ),
						),
						'frame'        => array(
							'type' => 'string',
							'enum' => array( 'on', 'off' ),
						),
						'name_face'    => array(
							'type' => 'string',
							'enum' => array_keys( architrave_name_choices()['name_face'] ),
						),
						'name_size'    => array(
							'type' => 'string',
							'enum' => array_keys( architrave_name_choices()['name_size'] ),
						),
					) + $parts,
				),
			),
		)
	);
}
add_action( 'init', 'architrave_register_settings' );

function architrave_nav_saved() {
	$saved = architrave_sanitize_settings( array() );
	return $saved + architrave_name_rest( 'on' === $saved['frame'], $saved['name_face'] ?? '' );
}

function architrave_host_options() {
	if ( is_admin() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$saved   = architrave_nav_saved();
	$choices = function ( $pairs ) {
		$out = array();
		foreach ( $pairs as $id => $label ) {
			$out[] = array(
				'id'    => $id,
				'label' => $label,
			);
		}
		return $out;
	};
	$options = array(
		'url'         => esc_url_raw( rest_url( 'architrave-theme/v1/navigation' ) ),
		'nonce'       => wp_create_nonce( 'wp_rest' ),

		'frame'       => function_exists( 'architrave_frame_enabled' ) ? (bool) architrave_frame_enabled() : true,
		'navPosition' => array(
			'key'     => 'position',
			'label'   => __( 'Navigation', 'architrave' ),
			'value'   => $saved['nav_position'],
			'choices' => $choices( architrave_nav_positions() ),
		),
		'navSearch'   => array(
			'key'     => 'search',
			'label'   => __( 'Search', 'architrave' ),
			'value'   => $saved['nav_search'],
			'choices' => $choices( architrave_nav_search_places() ),
		),

		'readerSide'  => array(
			'key'     => 'readers',
			'label'   => __( 'Readers see', 'architrave' ),
			'value'   => $saved['reader_side'],
			'choices' => $choices( architrave_reader_sides() ),
		),
	);

	$options['nameFace'] = array(
		'key'     => 'name_face',
		'label'   => __( 'Site title font', 'architrave' ),
		'value'   => $saved['name_face'],
		'choices' => $choices( architrave_name_choices()['name_face'] ),
	);
	$options['nameSize'] = array(
		'key'     => 'name_size',
		'label'   => __( 'Site title size', 'architrave' ),
		'value'   => $saved['name_size'],
		'choices' => $choices( architrave_name_choices()['name_size'] ),
	);

	foreach ( array_filter( architrave_parts_offered(), 'architrave_part_asked', ARRAY_FILTER_USE_KEY ) as $part => $say ) {
		$options[ 'show' . ucfirst( $part ) ] = array(
			'key'     => $part,
			'label'   => $say[0],
			'value'   => $saved[ 'part_' . $part ],
			'choices' => $choices(
				array(
					'show' => __( 'Show', 'architrave' ),
					'hide' => __( 'Hide', 'architrave' ),
				)
			),
		);
	}
	wp_print_inline_script_tag( 'window.architraveHostOptions = ' . wp_json_encode( $options ) . ';' );
}
add_action( 'wp_head', 'architrave_host_options', 5 );

function architrave_nav_route() {
	$keys = array(
		'position' => 'nav_position',
		'search'   => 'nav_search',
		'readers'  => 'reader_side',
	);
	$args = array(
		'position' => array(
			'type' => 'string',
			'enum' => array_keys( architrave_nav_positions() ),
		),
		'search'   => array(
			'type' => 'string',
			'enum' => array_keys( architrave_nav_search_places() ),
		),
		'readers'  => array(
			'type' => 'string',
			'enum' => array_keys( architrave_reader_sides() ),
		),
	);
	foreach ( architrave_name_choices() as $key => $known ) {
		$keys[ $key ] = $key;
		$args[ $key ] = array(
			'type' => 'string',
			'enum' => array_keys( $known ),
		);
	}
	foreach ( array_keys( architrave_parts_offered() ) as $part ) {
		$keys[ $part ] = 'part_' . $part;
		$args[ $part ] = array(
			'type' => 'string',
			'enum' => array( 'show', 'hide' ),
		);
	}
	register_rest_route(
		'architrave-theme/v1',
		'/navigation',
		array(
			'methods'             => 'POST',
			'permission_callback' => function () {
				return current_user_can( 'edit_theme_options' );
			},
			'args'                => $args,
			'callback'            => function ( WP_REST_Request $request ) use ( $keys ) {
				$next = array();
				foreach ( $keys as $asked => $kept ) {
					if ( null !== $request->get_param( $asked ) ) {
						$next[ $kept ] = $request->get_param( $asked );
					}
				}
				if ( $next ) {
					update_option( 'architrave_settings', architrave_sanitize_settings( $next ) );
				}
				$saved = architrave_nav_saved();
				return rest_ensure_response(
					array_map(
						function ( $kept ) use ( $saved ) {
							return $saved[ $kept ];
						},
						$keys
					)
				);
			},
		)
	);
}
add_action( 'rest_api_init', 'architrave_nav_route' );

function architrave_nav_purge() {
	do_action( 'edge_cache_purge_domain' );
}
add_action( 'add_option_architrave_settings', 'architrave_nav_purge' );
add_action( 'update_option_architrave_settings', 'architrave_nav_purge' );

function architrave_nav_position_body_class( $classes ) {
	$position = architrave_nav_position();
	if ( 'left' !== $position ) {
		$classes[] = 'nav-' . $position;
	}
	if ( 'start' === architrave_nav_search() ) {
		$classes[] = 'nav-search-start';
	}

	$float = isset( $_GET['bar'] ) && 'float' === $_GET['bar'] && architrave_nav_preview_allowed(); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
	if ( 'top' === $position && $float ) {
		$classes[] = 'bar-float';
	}

	if ( isset( $_GET['contents'] ) && 'bar' === $_GET['contents'] && architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		$classes[] = 'contents-bar';
	}

	if ( architrave_contents_opposite() ) {
		$classes[] = 'contents-opposite';
	}
	if ( architrave_parked() ) {
		$classes[] = 'parked';
	}
	if ( ! architrave_contents_shown() ) {
		$classes[] = 'contents-parked';
	}
	if ( ! architrave_focus_shown() ) {
		$classes[] = 'focus-parked';
	}
	if ( ! architrave_search_shown() ) {
		$classes[] = 'search-hidden';
	}
	return $classes;
}
add_filter( 'body_class', 'architrave_nav_position_body_class' );

function architrave_nav_position_assets() {
	if ( ! in_array( architrave_nav_position(), array( 'top', 'bottom' ), true ) ) {
		return;
	}
	$css = get_theme_file_path( 'assets/css/nav-top.css' );
	wp_enqueue_style(
		'architrave-nav-top',
		get_theme_file_uri( 'assets/css/nav-top.css' ),
		array( 'architrave-style' ),
		file_exists( $css ) ? (string) filemtime( $css ) : wp_get_theme()->get( 'Version' )
	);
	$js = get_theme_file_path( 'assets/js/nav-top.js' );
	wp_enqueue_script(
		'architrave-nav-top',
		get_theme_file_uri( 'assets/js/nav-top.js' ),
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'architrave_nav_position_assets', 20 );

function architrave_whole_pixels_assets() {
	$js = get_theme_file_path( 'assets/js/whole-pixels.js' );
	wp_enqueue_script(
		'architrave-whole-pixels',
		get_theme_file_uri( 'assets/js/whole-pixels.js' ),
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'architrave_whole_pixels_assets', 20 );

function architrave_rail_arrows_assets() {
	if ( in_array( architrave_nav_position(), array( 'top', 'bottom' ), true ) ) {
		return;
	}
	$js = get_theme_file_path( 'assets/js/rail-arrows.js' );
	wp_enqueue_script(
		'architrave-rail-arrows',
		get_theme_file_uri( 'assets/js/rail-arrows.js' ),
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'architrave_rail_arrows_assets', 20 );

function architrave_contents_drawer_assets() {
	if ( ! is_singular( 'post' ) || ! architrave_contents_shown() ) {
		return;
	}
	$css = get_theme_file_path( 'assets/css/contents-drawer.css' );
	wp_enqueue_style(
		'architrave-contents-drawer',
		get_theme_file_uri( 'assets/css/contents-drawer.css' ),
		array( 'architrave-style' ),
		file_exists( $css ) ? (string) filemtime( $css ) : wp_get_theme()->get( 'Version' )
	);
	$drawer = get_theme_file_path( 'assets/js/contents-drawer.js' );
	wp_enqueue_script(
		'architrave-contents-drawer',
		get_theme_file_uri( 'assets/js/contents-drawer.js' ),
		array( 'architrave-paper-stack' ),
		file_exists( $drawer ) ? (string) filemtime( $drawer ) : wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'architrave_contents_drawer_assets', 21 );

function architrave_settings_menu() {
	add_theme_page(
		__( 'Architrave', 'architrave' ),
		__( 'Architrave', 'architrave' ),
		'edit_theme_options',
		'architrave',
		'architrave_settings_page'
	);
}
add_action( 'admin_menu', 'architrave_settings_menu' );

function architrave_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$current = architrave_nav_position();
	$search  = architrave_nav_search();
	$saved   = architrave_nav_saved();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Architrave', 'architrave' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'architrave_settings' ); ?>
			<input type="hidden" name="architrave_settings[name_shown]" value="<?php echo esc_attr( $saved['name_face'] . '|' . $saved['name_size'] ); ?>" />
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Navigation', 'architrave' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><span><?php esc_html_e( 'Navigation', 'architrave' ); ?></span></legend>
							<?php foreach ( architrave_nav_positions() as $value => $label ) : ?>
								<label>
									<input type="radio" name="architrave_settings[nav_position]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $current, $value ); ?> />
									<?php echo esc_html( $label ); ?>
								</label><br />
							<?php endforeach; ?>
							<p class="description"><?php esc_html_e( 'The side of the screen the navigation stands on. Phones keep their own layout.', 'architrave' ); ?></p>
						</fieldset>
					</td>
				</tr>
				<?php foreach ( array( 'name_face' => __( 'Site title font', 'architrave' ), 'name_size' => __( 'Site title size', 'architrave' ) ) as $key => $heading ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $heading ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><span><?php echo esc_html( $heading ); ?></span></legend>
							<?php foreach ( architrave_name_choices()[ $key ] as $value => $label ) : ?>
								<label>
									<input type="radio" name="architrave_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $saved[ $key ], $value ); ?> />
									<?php echo esc_html( $label ); ?>
								</label><br />
							<?php endforeach; ?>
						</fieldset>
					</td>
				</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Search', 'architrave' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><span><?php esc_html_e( 'Search', 'architrave' ); ?></span></legend>
							<?php foreach ( architrave_nav_search_places() as $value => $label ) : ?>
								<label>
									<input type="radio" name="architrave_settings[nav_search]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $search, $value ); ?> />
									<?php echo esc_html( $label ); ?>
								</label><br />
							<?php endforeach; ?>
							<p class="description"><?php esc_html_e( 'Where the search field stands in the navigation.', 'architrave' ); ?></p>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Readers see', 'architrave' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><span><?php esc_html_e( 'Readers see', 'architrave' ); ?></span></legend>
							<?php foreach ( architrave_reader_sides() as $value => $label ) : ?>
								<label>
									<input type="radio" name="architrave_settings[reader_side]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $saved['reader_side'], $value ); ?> />
									<?php echo esc_html( $label ); ?>
								</label><br />
							<?php endforeach; ?>
							<p class="description"><?php esc_html_e( 'Automatic follows each reader\'s own system, and readers may choose light or dark in Settings. With Light or Dark everyone sees that side and there is no choice.', 'architrave' ); ?></p>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Show on the site', 'architrave' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><span><?php esc_html_e( 'Show on the site', 'architrave' ); ?></span></legend>
							<?php foreach ( array_filter( architrave_parts_offered(), 'architrave_part_asked', ARRAY_FILTER_USE_KEY ) as $part => $say ) : ?>
								<label>
									<input type="hidden" name="architrave_settings[part_<?php echo esc_attr( $part ); ?>]" value="hide" />
									<input type="checkbox" name="architrave_settings[part_<?php echo esc_attr( $part ); ?>]" value="show" <?php checked( $saved[ 'part_' . $part ], 'show' ); ?> />
									<?php echo esc_html( $say[0] ); ?>
								</label>
								<p class="description"><?php echo esc_html( $say[1] ); ?></p><br />
							<?php endforeach; ?>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Frame', 'architrave' ); ?></th>
					<td>
						<label>
							<input type="hidden" name="architrave_settings[frame]" value="off" />
							<input type="checkbox" name="architrave_settings[frame]" value="on" <?php checked( $saved['frame'], 'on' ); ?> />
							<?php esc_html_e( 'Frame the page', 'architrave' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'The page stands on its own surface and scrolls inside it. Without the frame the whole window scrolls and the navigation is on the left.', 'architrave' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function architrave_parked() {
	return (bool) apply_filters( 'architrave_parked', true );
}

function architrave_contents_shown() {
	return (bool) apply_filters( 'architrave_contents_shown', architrave_part_shown( 'contents' ) );
}

function architrave_focus_shown() {
	return (bool) apply_filters( 'architrave_focus_shown', architrave_part_shown( 'focus' ) );
}

function architrave_long_menu_preview( $block_content, $block ) {
	static $inside = false;
	if ( $inside || 'core/group' !== ( $block['blockName'] ?? '' ) ) {
		return $block_content;
	}
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'sidebar-nav' ) ) {
		return $block_content;
	}
	if ( ! isset( $_GET['menu'] ) || 'long' !== $_GET['menu'] || ! architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		return $block_content;
	}
	$nav = function ( $label, $rows ) {
		$links = '';
		foreach ( $rows as $row ) {
			$links .= '<!-- wp:navigation-link ' . wp_json_encode(
				array(
					'label'          => $row,
					'url'            => '/' . sanitize_title( $row ) . '/',
					'kind'           => 'custom',
					'isTopLevelLink' => true,
				)
			) . ' /-->';
		}
		return '<!-- wp:navigation {"overlayMenu":"never","ariaLabel":' . wp_json_encode( $label ) . ',"textColor":"text-muted","style":{"spacing":{"blockGap":"var:preset|spacing|spacing-xs"}},"fontFamily":"font-sans","layout":{"type":"flex","orientation":"vertical"}} -->' . $links . '<!-- /wp:navigation -->';
	};
	$lead     = array( 'About', 'Newsletter', 'Archive', 'Podcast', 'Talks', 'Uses', 'Now', 'Contact', 'Colophon', 'Reading list', 'Bookmarks', 'Guestbook' );
	$sections = array(
		'Writing'   => array( 'Essays', 'Notes', 'Tutorials', 'Reviews', 'Interviews', 'Series' ),
		'Topics'    => array( 'WordPress', 'Web design', 'Typography', 'Accessibility', 'Performance', 'Artificial intelligence', 'Tools', 'Business' ),
		'Formats'   => array( 'Links', 'Quotes', 'Pictures', 'Videos', 'Asides' ),
		'Projects'  => array( 'Themes', 'Plugins', 'Fonts', 'Icons', 'Templates', 'Open source', 'Experiments' ),
		'Resources' => array( 'Guides', 'Cheat sheets', 'Checklists', 'Glossary', 'Downloads', 'Courses' ),
		'Community' => array( 'Forum', 'Events', 'Meetups', 'Contributors', 'Code of conduct' ),
		'Studio'    => array( 'Team', 'Clients', 'Work with us', 'Press', 'Careers', 'Imprint' ),
		'Elsewhere' => array( 'GitHub', 'Mastodon', 'YouTube', 'Dribbble', 'RSS feed' ),
	);
	$markup = '<!-- wp:group {"className":"sidebar-section sidebar-nav quire-rail-scroll","layout":{"type":"default"}} --><div class="wp-block-group sidebar-section sidebar-nav quire-rail-scroll">'
		. '<!-- wp:group {"className":"quire-nav-section-items nav-lead","layout":{"type":"default"}} --><div class="wp-block-group quire-nav-section-items nav-lead">' . $nav( 'Site', $lead ) . '</div><!-- /wp:group -->';
	foreach ( $sections as $title => $rows ) {
		$markup .= '<!-- wp:group {"tagName":"section","className":"quire-nav-section","layout":{"type":"default"}} --><section class="wp-block-group quire-nav-section">'
			. '<!-- wp:group {"className":"quire-nav-section-head","layout":{"type":"default"}} --><div class="wp-block-group quire-nav-section-head"><!-- wp:heading {"level":2,"fontFamily":"font-sans"} --><h2 class="wp-block-heading has-font-sans-font-family">' . esc_html( $title ) . '</h2><!-- /wp:heading --></div><!-- /wp:group -->'
			. '<!-- wp:group {"className":"quire-nav-section-items","layout":{"type":"default"}} --><div class="wp-block-group quire-nav-section-items">' . $nav( $title, $rows ) . '</div><!-- /wp:group -->'
			. '</section><!-- /wp:group -->';
	}
	$markup .= '</div><!-- /wp:group -->';
	$inside  = true;
	$html    = do_blocks( $markup );
	$inside  = false;
	return $html;
}
add_filter( 'render_block', 'architrave_long_menu_preview', 5, 2 );

function architrave_long_more_preview( $block_content, $block ) {
	static $inside = false;
	if ( $inside || 'core/template-part' !== ( $block['blockName'] ?? '' ) || 'more-nav' !== ( $block['attrs']['slug'] ?? '' ) ) {
		return $block_content;
	}
	if ( ! isset( $_GET['menu'] ) || 'long' !== $_GET['menu'] || ! architrave_nav_preview_allowed() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
		return $block_content;
	}
	$sections = array(
		'Follow'    => array( 'GitHub', 'Mastodon', 'YouTube', 'Bluesky' ),
		'Subscribe' => array( 'Newsletter', 'RSS feed', 'Podcast feed' ),
		'Legal'     => array( 'Imprint', 'Privacy', 'Cookies', 'Terms' ),
	);
	$markup = '';
	foreach ( $sections as $title => $rows ) {
		$links = '';
		foreach ( $rows as $row ) {
			$links .= '<!-- wp:navigation-link ' . wp_json_encode(
				array(
					'label'          => $row,
					'url'            => '/' . sanitize_title( $row ) . '/',
					'kind'           => 'custom',
					'isTopLevelLink' => true,
				)
			) . ' /-->';
		}
		$markup .= '<!-- wp:group {"tagName":"section","className":"quire-nav-section","layout":{"type":"default"}} --><section class="wp-block-group quire-nav-section">'
			. '<!-- wp:group {"className":"quire-nav-section-head","layout":{"type":"default"}} --><div class="wp-block-group quire-nav-section-head"><!-- wp:heading {"level":2,"fontFamily":"font-sans"} --><h2 class="wp-block-heading has-font-sans-font-family">' . esc_html( $title ) . '</h2><!-- /wp:heading --></div><!-- /wp:group -->'
			. '<!-- wp:group {"className":"quire-nav-section-items","layout":{"type":"default"}} --><div class="wp-block-group quire-nav-section-items"><!-- wp:navigation {"overlayMenu":"never","ariaLabel":' . wp_json_encode( $title ) . ',"textColor":"text-muted","fontFamily":"font-sans","layout":{"type":"flex","orientation":"vertical"}} -->' . $links . '<!-- /wp:navigation --></div><!-- /wp:group -->'
			. '</section><!-- /wp:group -->';
	}
	$inside = true;
	$html   = '<div class="wp-block-template-part">' . do_blocks( $markup ) . '</div>';
	$inside = false;
	return $html;
}
add_filter( 'render_block', 'architrave_long_more_preview', 5, 2 );

function architrave_nav_preview_carry() {
	if ( ! architrave_nav_preview_allowed() ) {
		return;
	}
	$kept = array();
	foreach ( array( 'nav', 'menu', 'search', 'frame', 'bar', 'contents', 'rail', 'hide', 'readers', 'name_face', 'name_size' ) as $key ) {
		if ( isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
			$kept[ $key ] = sanitize_text_field( wp_unslash( $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
	}
	if ( ! $kept ) {
		return;
	}
	?>
<script>
( function () {
	var kept = <?php echo wp_json_encode( $kept ); ?>;
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest && e.target.closest( 'a[href]' );
		if ( ! a ) { return; }
		var url;
		try { url = new URL( a.href, location.href ); } catch ( err ) { return; }
		if ( url.origin !== location.origin || url.pathname.indexOf( '/wp-admin' ) === 0 ) { return; }
		Object.keys( kept ).forEach( function ( k ) {
			if ( ! url.searchParams.has( k ) ) { url.searchParams.set( k, kept[ k ] ); }
		} );
		a.href = url.toString();
	}, true );
} )();
</script>
	<?php
}
add_action( 'wp_footer', 'architrave_nav_preview_carry' );

function architrave_contents_opposite() {
	return isset( $_GET['contents'] ) && 'opposite' === $_GET['contents'] && architrave_nav_preview_allowed(); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a read-only look, nothing is saved.
}
