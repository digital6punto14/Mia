<?php
/**
 * Title: Template home
 * Slug: mia-theme/template-home
 * Inserter: no
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","className":"is-style-schema-alba","layout":{"type":"default"}} -->
<main class="wp-block-group alignfull is-style-schema-alba"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/stampa.webp' ) ); ?>","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.15},"gradient":"velo-copertina","contentPosition":"bottom left","align":"full","className":"is-style-casa","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left is-style-casa"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/stampa.webp' ) ); ?>" style="object-position:50% 15%" data-object-fit="cover" data-object-position="50% 15%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-velo-copertina-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"fontSize":"copertina-grande"} -->
<h1 class="wp-block-heading has-copertina-grande-font-size">Stampa &amp; eventi</h1>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|molto-grande","bottom":"var:preset|spacing|sezione","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--molto-grande);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--sezione);padding-left:var(--wp--custom--margine)"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/notizie/' ) ); ?>">Tutte</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/category/news/' ) ); ?>">News</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/category/eventi/' ) ); ?>">Eventi</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:search {"label":"Cerca nel sito","showLabel":false,"placeholder":"Che cosa cerchi?","buttonText":"Cerca"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|grande"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--grande)"><!-- wp:query {"query":{"inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"className":"is-style-riga","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-riga"><!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->

<!-- wp:post-title {"isLink":true} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"sizeSlug":"large"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|grande"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"Pagina precedente"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Pagina successiva"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Non ci sono ancora notizie.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
