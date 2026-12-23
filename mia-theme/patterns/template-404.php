<?php
/**
 * Title: Template 404
 * Slug: mia-theme/template-404
 * Inserter: no
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","className":"mia-persa","gradient":"cielo","layout":{"type":"default"}} -->
<main class="wp-block-group alignfull mia-persa has-cielo-gradient-background has-background"><!-- wp:group {"className":"is-style-cartello-storto","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-cartello-storto"><!-- wp:paragraph -->
<p>404</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="padding-right:var(--wp--custom--margine);padding-left:var(--wp--custom--margine)"><!-- wp:heading {"level":1,"fontSize":"copertina-media"} -->
<h1 class="wp-block-heading has-copertina-media-font-size">Strada sbagliata.<br>Ti riaccompagniamo.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medio"} -->
<p class="has-medio-font-size">La pagina che cerchi non esiste o ha cambiato indirizzo.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-lampione"} -->
<div class="wp-block-button is-style-lampione"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">Torna alla home</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/project/' ) ); ?>">Idee &amp; progetti</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/notizie/' ) ); ?>">Stampa &amp; eventi</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="#contatti">Contatti</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
