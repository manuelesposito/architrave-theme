<?php
/**
 * Title: Latest posts
 * Slug: architrave/hidden-posts-index
 * Inserter: no
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
	<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0px"}}} -->
	<!-- wp:group {"tagName":"article","className":"post-card","layout":{"type":"default"}} -->
	<article class="wp-block-group post-card"><!-- wp:post-title {"isLink":true,"style":{"typography":{"lineHeight":"1.12"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"text-primary","fontSize":"font-size-xl","fontFamily":"font-serif"} /-->

	<?php  ?>
	<!-- wp:post-terms {"term":"category","separator":"·","className":"post-kicker","textColor":"text-primary","fontFamily":"font-serif"} /-->

	<!-- wp:post-date {"format":"j F Y","isLink":true,"className":"post-meta","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"textColor":"text-muted","fontFamily":"font-sans"} /-->

	<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"post-media"} /-->

	<!-- wp:group {"className":"post-body","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<?php  ?>
	<div class="wp-block-group post-body"><!-- wp:post-excerpt {"moreText":"","excerptLength":55} /--></div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"post-foot","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex"}} -->
	<div class="wp-block-group post-foot"><!-- wp:read-more {"content":<?php echo architrave_block_string( __( 'Read more', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"className":"post-more quire-button"} /--></div>
	<!-- /wp:group --></article>
	<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"paginationArrow":"none","className":"index-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
	<!-- wp:query-pagination-previous {"label":<?php echo architrave_block_string( __( 'Previous', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"className":"quire-button ghost"} /-->
	<!-- wp:query-pagination-numbers /-->
	<!-- wp:query-pagination-next {"label":<?php echo architrave_block_string( __( 'Next', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"className":"quire-button ghost"} /-->
	<!-- /wp:query-pagination --></div>
	<!-- /wp:query -->
