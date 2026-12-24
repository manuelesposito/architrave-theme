<?php
/**
 * Title: Phone navigation
 * Slug: architrave/hidden-mobile-nav
 * Inserter: no
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php  ?>
<?php  ?>
<!-- wp:group {"className":"mobile-nav-bar quire-surface","layout":{"type":"default"}} -->
<div class="wp-block-group mobile-nav-bar quire-surface"><!-- wp:site-title {"level":0,"isLink":true,"fontFamily":"font-sans"} /-->

<!-- wp:html -->
<div class="sheet-actions">
	<button type="button" class="quire-icon-button mobile-panel-trigger" aria-expanded="false" aria-controls="mobile-panel" aria-label="<?php echo esc_attr__( 'Open menu', 'architrave' ); ?>">
		<span data-quire-icon="panel-open" data-quire-icon-attrs='data-icon="closed"'></span>
		<span data-quire-icon="close" data-quire-icon-attrs='data-icon="open"'></span>
	</button>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<?php

?>
<!-- wp:group {"anchor":"mobile-panel","className":"mobile-panel quire-surface","layout":{"type":"default"}} -->
<div id="mobile-panel" class="wp-block-group mobile-panel quire-surface"><!-- wp:group {"className":"sheet-takeover","layout":{"type":"default"}} -->
<div class="wp-block-group sheet-takeover"><!-- wp:html -->
<form class="quire-search-field" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span data-quire-icon="search"></span>
		<input type="search" name="s" placeholder="<?php echo esc_attr__( 'Search', 'architrave' ); ?>" aria-label="<?php echo esc_attr__( 'Search', 'architrave' ); ?>" spellcheck="false" autocomplete="off" />
</form>
<!-- /wp:html -->

<?php  ?>
<!-- wp:latest-posts {"postsToShow":8} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mobile-panel-scroll","layout":{"type":"default"}} -->
<div class="wp-block-group mobile-panel-scroll"><!-- wp:template-part {"slug":"rail-nav"} /-->

<!-- wp:template-part {"slug":"more-nav"} /-->

<!-- wp:html -->
<div class="mobile-language-rows" data-architrave-language-rows></div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="mobile-dock">
	<button type="button" class="mobile-dock-search" data-search aria-expanded="false" aria-haspopup="dialog">
		<span data-quire-icon="search"></span>
		<span class="mobile-dock-word"><?php echo esc_html__( 'Search', 'architrave' ); ?></span>
	</button>
	<span class="mobile-live-design-slot" data-live-design-slot="menu">
		<button type="button" class="quire-icon-button mobile-settings-trigger" data-reading-panel-open aria-haspopup="dialog" aria-expanded="false" aria-label="<?php echo esc_attr( architrave_settings_word( 'Settings' ) ); ?>">
			<span data-quire-icon="sliders-horizontal"></span>
		</button>
	</span>
</div>
<div class="quire-scrim" aria-hidden="true"></div>
<ul class="quire-menu quire-surface rail-more-sub mobile-modal-sub" data-modal-sub="settings" role="menu" aria-label="<?php echo esc_attr( architrave_settings_word( 'Settings' ) ); ?>" hidden>
	<li><button type="button" class="quire-menu-item" role="menuitem" aria-haspopup="menu" data-branch="mode"><span class="quire-menu-icon" aria-hidden="true"><span data-quire-icon="palette"></span></span><span class="quire-menu-label"><?php echo esc_html( architrave_settings_word( 'Colours' ) ); ?></span><span data-quire-icon="chevron-right" data-quire-icon-attrs='class="quire-menu-chevron"'></span></button></li>
	<li><button type="button" class="quire-menu-item" role="menuitem" aria-haspopup="menu" data-branch="reading"><span class="quire-menu-icon" aria-hidden="true"><span data-quire-icon="a-large-small"></span></span><span class="quire-menu-label"><?php echo esc_html( architrave_settings_word( 'Reading size' ) ); ?></span><span data-quire-icon="chevron-right" data-quire-icon-attrs='class="quire-menu-chevron"'></span></button></li>
</ul>
<div class="quire-menu quire-surface rail-more-sub mobile-modal-sub" data-modal-sub="mode" data-quire-modes="palette" hidden></div>
<ul class="quire-menu quire-surface rail-more-sub mobile-modal-sub" data-modal-sub="reading" role="menu" aria-label="<?php echo esc_attr( architrave_settings_word( 'Reading size' ) ); ?>" data-quire-reading="menu" hidden></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
