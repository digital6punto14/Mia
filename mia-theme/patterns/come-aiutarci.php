<?php
/**
 * Title: Come aiutarci
 * Slug: mia-theme/come-aiutarci
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-alba","style":{"spacing":{"padding":{"top":"var:preset|spacing|sezione","bottom":"var:preset|spacing|sezione","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"},"anchor":"aiutaci"} -->
<section class="wp-block-group alignfull is-style-schema-alba" id="aiutaci" style="padding-top:var(--wp--preset--spacing--sezione);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--sezione);padding-left:var(--wp--custom--margine)"><!-- wp:heading {"style":{"typography":{"fontSize":"clamp(3rem,10.5vw,11rem)","lineHeight":".9"}}} -->
<h2 class="wp-block-heading" style="font-size:clamp(3rem,10.5vw,11rem);line-height:.9">Come aiutarci</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|molto-grande"}}}} -->
<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--molto-grande)"><!-- wp:column {"width":"54.3%"} -->
<div class="wp-block-column" style="flex-basis:54.3%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dona denaro</h3>
<!-- /wp:heading -->

<!-- wp:mia/donazione /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"mia/sito","args":{"campo":"bonifico"}}}}} -->
<p>Oppure con un bonifico intestato a MIA MILANO IN AZIONE<br>Unicredit, IBAN</p>
<!-- /wp:paragraph -->

<!-- wp:mia/dato {"fontSize":"medio"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40.4%"} -->
<div class="wp-block-column" style="flex-basis:40.4%"><!-- wp:group {"className":"is-style-cartello","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-cartello"><!-- wp:heading {"level":3,"fontSize":"titolo-medio"} -->
<h3 class="wp-block-heading has-titolo-medio-font-size">Devolvi il tuo 5×1000</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Codice fiscale</p>
<!-- /wp:paragraph -->

<!-- wp:mia/dato {"dato":"cf","cornice":true,"style":{"typography":{"fontWeight":"900","lineHeight":"1"}},"fontSize":"titolo-medio"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/5x1000_2017/' ) ); ?>">Scopri come</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|molto-grande"}}}} -->
<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--molto-grande)"><!-- wp:column {"width":"54.3%"} -->
<div class="wp-block-column" style="flex-basis:54.3%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Diventa socio volontario</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Non è necessario avere esperienze precedenti, ma è indispensabile aver voglia di mettersi in relazione con le persone che vivono in strada.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Tutti possono fare una prova dell’attività: chi poi deciderà di impegnarsi continuativamente dovrà iscriversi e versare la quota associativa annuale (15 € per gli under 26, 30 € per gli over).</p>
<!-- /wp:paragraph -->

<!-- wp:mia/candidature /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40.4%"} -->
<div class="wp-block-column" style="flex-basis:40.4%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Iscriviti alla newsletter</h3>
<!-- /wp:heading -->

<!-- wp:mailchimp-for-wp/form /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
