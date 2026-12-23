<?php
/**
 * Title: Apertura con video e cartello delle serate
 * Slug: mia-theme/apertura-video
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:mia/apertura {"immagine":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/unita-di-strada.webp' ) ); ?>","alt":"Di notte, un volontario di MIA con il gilet rosso porta in spalla un rifugio di cartone"},"focale":{"x":0.5,"y":0.4},"video":"https://www.youtube.com/watch?v=uc-IpLfssvs","tratti":"43-73, 83-134"} -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Un posto sicuro,<br>anche di notte.</h1>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"48px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.25"}},"fontSize":"medio"} -->
<p class="has-medio-font-size" style="line-height:1.25">Associazione per l’assistenza dei senzadimora a Milano.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#aiutaci' ) ); ?>">Dona ora</a></div>
<!-- /wp:button -->

<!-- wp:button {"metadata":{"bindings":{"url":{"source":"mia/sito","args":{"campo":"candidature"}}}},"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://forms.gle/DG6QNmxA3TeBzfig8">Diventa volontario</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:mia/cartello /-->
<!-- /wp:mia/apertura -->
