<?php
/**
 * Title: Sidebar
 * Slug: architrave/hidden-sidebar
 * Inserter: no
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:column {"width":"270px","className":"sidebar-column quire-surface"} -->
<div class="wp-block-column sidebar-column quire-surface" style="flex-basis:270px">
<!-- wp:group {"className":"nav-compartment nav-start","layout":{"type":"default"}} -->
<div class="wp-block-group nav-compartment nav-start"><!-- wp:group {"className":"sidebar-logo-section","style":{"border":{"bottom":{"color":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dborder)","style":"solid","width":"1px"}}}} -->
<div class="wp-block-group sidebar-logo-section" style=""><!-- wp:site-logo {"width":36,"isLink":true} /-->

<!-- wp:site-title {"level":1,"fontFamily":"font-sans"} /-->

<!-- wp:site-tagline {"textColor":"text-secondary","fontSize":"font-size-s","fontFamily":"font-sans"} /-->

<!-- wp:html -->
<span class="rail-collapse-slot"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"nav-compartment nav-middle","layout":{"type":"default"}} -->
<div class="wp-block-group nav-compartment nav-middle"><!-- wp:template-part {"slug":"rail-nav"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nav-compartment nav-end","layout":{"type":"default"}} -->
<div class="wp-block-group nav-compartment nav-end">
<!-- wp:group {"className":"sidebar-section sidebar-search"} -->
<div class="wp-block-group sidebar-section sidebar-search"><!-- wp:search {"label":<?php echo architrave_block_string( __( 'Search', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"showLabel":false,"placeholder":<?php echo architrave_block_string( __( 'Search', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"buttonText":<?php echo architrave_block_string( __( 'Search', 'architrave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>,"buttonPosition":"no-button","className":"quire-search-field"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rail-foot","layout":{"type":"default"}} -->
<div class="wp-block-group rail-foot"><!-- wp:html -->
<button type="button" class="rail-more-trigger" aria-expanded="false" aria-controls="rail-more-menu">
	<span data-quire-icon="more-vertical" data-quire-icon-attrs='class="quire-menu-chevron rail-more-chevron" aria-hidden="true"'></span>
	<span><?php esc_html_e( 'More', 'architrave' ); ?></span>
</button>
<!-- /wp:html -->

<!-- wp:group {"className":"quire-menu quire-surface rail-more-menu","layout":{"type":"default"}} -->
<div class="wp-block-group quire-menu quire-surface rail-more-menu" id="rail-more-menu"><!-- wp:template-part {"slug":"more-nav"} /-->

<!-- wp:html -->
<div class="rail-more-controls">
	<h2 class="quire-nav-section-heading"><button type="button" class="quire-nav-section-head rail-more-controls-head" aria-expanded="true" data-section="rail-section-settings"><span><?php echo esc_html( architrave_settings_word( 'Settings' ) ); ?></span><span data-quire-icon="chevron-down" data-quire-icon-attrs='class="quire-nav-section-chevron"'></span></button></h2>
	<div class="quire-nav-section-body"><div class="rail-more-controls-rows">
	<button type="button" class="quire-menu-item" aria-haspopup="menu" aria-expanded="false" data-branch="colour"><span class="quire-menu-icon" aria-hidden="true"><span data-quire-icon="sun-moon"></span></span><span class="quire-menu-label"><?php echo esc_html( architrave_settings_word( 'Colours' ) ); ?></span><span data-quire-icon="chevron-right" data-quire-icon-attrs='class="quire-menu-chevron"'></span></button>
	<div class="quire-menu quire-surface rail-more-sub rail-more-sub-colour" data-quire-modes="palette" hidden></div>
	<button type="button" class="quire-menu-item" aria-haspopup="menu" aria-expanded="false" data-branch="reading"><span class="quire-menu-icon" aria-hidden="true"><span data-quire-icon="a-large-small"></span></span><span class="quire-menu-label"><?php echo esc_html( architrave_settings_word( 'Reading size' ) ); ?></span><span data-quire-icon="chevron-right" data-quire-icon-attrs='class="quire-menu-chevron"'></span></button>
	<ul class="quire-menu quire-surface rail-more-sub rail-more-sub-reading" role="menu" aria-label="<?php echo esc_attr( architrave_settings_word( 'Reading size' ) ); ?>" data-quire-reading="menu" hidden></ul>
		</div></div>
</div>
<div class="rail-more-language-region" data-architrave-language-switch></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
