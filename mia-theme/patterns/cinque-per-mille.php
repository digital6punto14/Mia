<?php
/**
 * Title: Cartello del 5×1000
 * Slug: mia-theme/cinque-per-mille
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-cartello","layout":{"type":"default"}} -->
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
<!-- /wp:group -->
