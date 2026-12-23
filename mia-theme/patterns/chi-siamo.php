<?php
/**
 * Title: Chi siamo, con parole che si accendono
 * Slug: mia-theme/chi-siamo
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-notte mia-fascio","style":{"spacing":{"padding":{"top":"var:preset|spacing|sezione","bottom":"var:preset|spacing|sezione","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"gradient":"alba-notte","layout":{"type":"default"},"anchor":"chi-siamo"} -->
<section class="wp-block-group alignfull is-style-schema-notte mia-fascio has-alba-notte-gradient-background has-background" id="chi-siamo" style="padding-top:var(--wp--preset--spacing--sezione);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--sezione);padding-left:var(--wp--custom--margine)"><!-- wp:heading -->
<h2 class="wp-block-heading">Chi siamo</h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|grande","bottom":"var:preset|spacing|molto-grande"}}},"layout":{"type":"constrained","contentSize":"30em","justifyContent":"right"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--grande);margin-bottom:var(--wp--preset--spacing--molto-grande)"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.35"}},"fontSize":"medio"} -->
<p class="has-medio-font-size" style="line-height:1.35">MIA Milano in Azione ODV è un’associazione di volontariato nata nel 2012 per dare assistenza alle persone gravemente emarginate e povere di Milano, con particolare attenzione a chi è anche senza dimora.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-si-accende"} -->
<p class="is-style-si-accende">La nostra missione è il loro reinserimento sociale, che deve iniziare da una relazione di fiducia: per questo siamo costantemente accanto a chi ha bisogno di noi, portando generi di prima necessità, ascoltando le storie della strada e cercando insieme possibili soluzioni.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|molto-grande"}}},"layout":{"type":"constrained","contentSize":"calc(34 * var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-size\u002d\u002dmedio))","justifyContent":"right"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--molto-grande)"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.35"}},"fontSize":"medio"} -->
<p class="has-medio-font-size" style="line-height:1.35">Ci attiviamo per creare opportunità che diano valore alle competenze e ai desideri delle persone che assistiamo, con l’obiettivo di far trovare loro un lavoro e quindi una casa.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/organi-e-documenti/' ) ); ?>">Scopri di più: organi e documenti</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:gallery {"imageCrop":false,"linkTo":"none","className":"is-style-striscia","style":{"spacing":{"margin":{"top":"var:preset|spacing|molto-grande"}}}} -->
<figure class="wp-block-gallery has-nested-images columns-default is-style-striscia" style="margin-top:var(--wp--preset--spacing--molto-grande)"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-1.webp' ) ); ?>" alt="Il furgone di MIA di notte"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-2.webp' ) ); ?>" alt="Persone in fila davanti al furgone di MIA"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-3.webp' ) ); ?>" alt="Due volontarie di spalle con il gilet rosso"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-4.webp' ) ); ?>" alt="Una volontaria parla con un uomo seduto"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></section>
<!-- /wp:group -->
