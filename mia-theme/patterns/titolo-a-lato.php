<?php
/**
 * Title: Titolo a sinistra, testo a destra
 * Slug: mia-theme/titolo-a-lato
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-alba","style":{"spacing":{"padding":{"top":"var:preset|spacing|molto-grande","bottom":"var:preset|spacing|grande","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignfull is-style-schema-alba" style="padding-top:var(--wp--preset--spacing--molto-grande);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--grande);padding-left:var(--wp--custom--margine)"><!-- wp:columns {"className":"is-style-titolo-a-lato"} -->
<div class="wp-block-columns is-style-titolo-a-lato"><!-- wp:column {"width":"41.67%"} -->
<div class="wp-block-column" style="flex-basis:41.67%"><!-- wp:heading -->
<h2 class="wp-block-heading">Titolo della sezione</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.33%"} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:paragraph -->
<p>Scrivi qui il testo della sezione.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
