<?php
/**
 * Title: Page not found
 * Slug: architrave/hidden-404
 * Inserter: no
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"header","className":"list-head","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
	<header class="wp-block-group list-head"><!-- wp:heading {"level":1,"className":"head-name","textColor":"text-primary","fontFamily":"font-serif"} -->
	<h1 class="wp-block-heading head-name has-text-primary-color has-text-color has-font-serif-font-family"><?php esc_html_e( 'Page not found', 'architrave' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"page-updated"} -->
	<p class="page-updated"><?php esc_html_e( 'Error 404', 'architrave' ); ?></p>
	<!-- /wp:paragraph --></header>
	<!-- /wp:group -->

	<!-- wp:group {"className":"list-empty","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group list-empty"><!-- wp:paragraph {"className":"empty-note","textColor":"text-muted","fontFamily":"font-serif"} -->
	<p class="empty-note has-text-muted-color has-text-color has-font-serif-font-family"><?php esc_html_e( 'The page may have moved, or the address may have a typo in it. Searching usually finds it faster than guessing.', 'architrave' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":<?php echo architrave_block_string( __( 'Search', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"showLabel":false,"placeholder":<?php echo architrave_block_string( __( 'Search', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"buttonText":<?php echo architrave_block_string( __( 'Search', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"buttonPosition":"no-button","className":"quire-search-field"} /-->

	<!-- wp:paragraph {"className":"empty-back","fontFamily":"font-sans"} -->
	<p class="empty-back has-font-sans-font-family"><a class="quire-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the blog', 'architrave' ); ?></a></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->
