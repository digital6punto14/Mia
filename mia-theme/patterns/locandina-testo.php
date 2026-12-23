<?php
/**
 * Title: Locandina appesa e testo
 * Slug: mia-theme/locandina-testo
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-alba","style":{"spacing":{"padding":{"top":"var:preset|spacing|molto-grande","bottom":"var:preset|spacing|grande","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignfull is-style-schema-alba" style="padding-top:var(--wp--preset--spacing--molto-grande);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--grande);padding-left:var(--wp--custom--margine)"><!-- wp:columns {"className":"is-style-titolo-a-lato"} -->
<div class="wp-block-columns is-style-titolo-a-lato"><!-- wp:column {"width":"41.67%"} -->
<div class="wp-block-column" style="flex-basis:41.67%"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none","className":"is-style-appesa"} -->
<figure class="wp-block-image size-full is-style-appesa"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-1.webp' ) ); ?>" alt="Descrivi la locandina"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.33%"} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:paragraph -->
<p>Scrivi qui il testo della sezione.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
