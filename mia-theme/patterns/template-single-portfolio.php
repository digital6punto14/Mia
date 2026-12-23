<?php
/**
 * Title: Template single-portfolio
 * Slug: mia-theme/template-single-portfolio
 * Inserter: no
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","className":"is-style-schema-alba","layout":{"type":"default"}} -->
<main class="wp-block-group alignfull is-style-schema-alba"><!-- wp:cover {"useFeaturedImage":true,"isUserOverlayColor":true,"gradient":"velo-copertina","contentPosition":"bottom left","align":"full","className":"is-style-casa","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left is-style-casa"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-velo-copertina-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:yoast-seo/breadcrumbs /-->

<!-- wp:post-title {"level":1} /--></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","className":"is-style-schema-notte mia-dati-progetto","style":{"spacing":{"padding":{"top":"var:preset|spacing|media","bottom":"var:preset|spacing|media","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-schema-notte mia-dati-progetto" style="padding-top:var(--wp--preset--spacing--media);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--media);padding-left:var(--wp--custom--margine)"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"mia/campo","args":{"campo":"gt_client_name"}}}}} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"mia/campo","args":{"campo":"gt_project_date"}}}}} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|grande","bottom":"var:preset|spacing|molto-grande","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--grande);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--molto-grande);padding-left:var(--wp--custom--margine)"><!-- wp:post-navigation-link {"label":"Prossimo progetto","showTitle":true,"className":"is-style-con-foto"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/project/' ) ); ?>">Tutti i progetti</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
