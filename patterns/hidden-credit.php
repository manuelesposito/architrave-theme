<?php
/**
 * Title: Credit line
 * Slug: architrave/hidden-credit
 * Inserter: no
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:paragraph {"align":"center","className":"paper-credit"} -->
<p class="has-text-align-center paper-credit"><?php echo architrave_site_credit_linked(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped where it is built. ?></p>
<!-- /wp:paragraph -->
