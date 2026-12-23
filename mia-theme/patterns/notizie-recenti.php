<?php
/**
 * Title: Notizie recenti
 * Slug: mia-theme/notizie-recenti
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-alba","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|sezione","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"},"anchor":"notizie"} -->
<section class="wp-block-group alignfull is-style-schema-alba" id="notizie" style="padding-top:0;padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--sezione);padding-left:var(--wp--custom--margine)"><!-- wp:heading -->
<h2 class="wp-block-heading">Stampa &amp; eventi</h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|grande"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--grande)"><!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"className":"is-style-riga-grande","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-riga-grande"><!-- wp:post-featured-image {"sizeSlug":"large"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":40} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-notte"} -->
<div class="wp-block-button is-style-notte"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/notizie/' ) ); ?>">Leggi tutte le notizie dal 2013 a oggi</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
