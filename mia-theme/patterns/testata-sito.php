<?php
/**
 * Title: Testata
 * Slug: mia-theme/testata-sito
 * Inserter: no
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:site-logo {"width":104,"shouldSyncIcon":false} /-->

<!-- wp:group {"className":"mia-barra","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group mia-barra"><!-- wp:navigation {"hasIcon":false,"ariaLabel":"Principale"} -->
<!-- wp:navigation-link {"label":"Chi siamo","url":"<?php echo esc_url( home_url( '/#chi-siamo' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Attività","url":"<?php echo esc_url( home_url( '/#attivita' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Idee \u0026amp; progetti","url":"<?php echo esc_url( home_url( '/project/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Come aiutarci","url":"<?php echo esc_url( home_url( '/#aiutaci' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Stampa \u0026amp; eventi","url":"<?php echo esc_url( home_url( '/notizie/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Amici","url":"<?php echo esc_url( home_url( '/amici/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Contatti","url":"#contatti","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-cartone"} -->
<div class="wp-block-button is-style-cartone"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#aiutaci' ) ); ?>">Dona</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
