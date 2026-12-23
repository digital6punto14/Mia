<?php
/**
 * Title: Piè di pagina
 * Slug: mia-theme/pie-di-pagina
 * Inserter: no
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|molto-grande"},"blockGap":"0"}},"gradient":"cielo-basso","layout":{"type":"default"},"anchor":"contatti"} -->
<div class="wp-block-group alignfull has-cielo-basso-gradient-background has-background" id="contatti" style="padding-top:var(--wp--preset--spacing--molto-grande)"><!-- wp:columns {"style":{"spacing":{"padding":{"left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}}} -->
<div class="wp-block-columns" style="padding-right:var(--wp--custom--margine);padding-left:var(--wp--custom--margine)"><!-- wp:column {"width":"48%"} -->
<div class="wp-block-column" style="flex-basis:48%"><!-- wp:heading {"style":{"typography":{"fontSize":"clamp(1.8rem,3vw,3rem)"}}} -->
<h2 class="wp-block-heading" style="font-size:clamp(1.8rem,3vw,3rem)">MIA Milano in Azione ODV</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:info@milanoinazione.org">info@milanoinazione.org</a><br><a href="tel:+393270611411">327 061 1411</a><br>Sede operativa: Via Antonio Aldini, 74 - 20157 Milano (Mi)</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&amp;hosted_button_id=CAQEPCKXXBFAW">Dona tramite PayPal</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"Pagine"} -->
<!-- wp:navigation-link {"label":"Organi e documenti","url":"<?php echo esc_url( home_url( '/organi-e-documenti/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Amici","url":"<?php echo esc_url( home_url( '/amici/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Stampa \u0026amp; eventi","url":"<?php echo esc_url( home_url( '/notizie/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"5×1000","url":"<?php echo esc_url( home_url( '/5x1000_2017/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Privacy","url":"<?php echo esc_url( home_url( '/privacyweb/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Privacy selezione volontari","url":"<?php echo esc_url( home_url( '/privacyselezionevolontari/' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"27%"} -->
<div class="wp-block-column" style="flex-basis:27%"><!-- wp:social-links {"className":"is-style-cartone-social"} -->
<ul class="wp-block-social-links is-style-cartone-social"><!-- wp:social-link {"url":"https://www.facebook.com/milanoazione/","service":"facebook"} /-->

<!-- wp:social-link {"url":"https://twitter.com/milanoinazione","service":"x"} /-->

<!-- wp:social-link {"url":"https://www.youtube.com/channel/UC-2N5sCzrsR2nCfCzEhCEPQ","service":"youtube"} /-->

<!-- wp:social-link {"url":"https://www.linkedin.com/company/mia-milano-in-azione-onlus/","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"mia-buonanotte","style":{"typography":{"fontSize":"clamp(2.7rem,11.2vw,13rem)","lineHeight":".9","letterSpacing":"-0.05em"},"spacing":{"margin":{"top":"clamp(70px,9vw,140px)"},"padding":{"left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}}} -->
<p class="mia-buonanotte" style="margin-top:clamp(70px,9vw,140px);padding-right:var(--wp--custom--margine);padding-left:var(--wp--custom--margine);font-size:clamp(2.7rem,11.2vw,13rem);letter-spacing:-0.05em;line-height:.9">Buonanotte, Milano.</p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"full","className":"is-style-skyline","style":{"spacing":{"margin":{"top":"clamp(10px,2vw,30px)","bottom":"0"}}}} -->
<figure class="wp-block-image alignfull size-full is-style-skyline" style="margin-top:clamp(10px,2vw,30px);margin-bottom:0"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/milano.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"mia-legale","style":{"color":{"text":"#b9c1df"},"typography":{"fontSize":"1rem"},"spacing":{"padding":{"top":"16px","bottom":"22px","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"},"margin":{"top":"0"}}},"backgroundColor":"notte-fonda"} -->
<p class="mia-legale has-notte-fonda-background-color has-text-color has-background" style="color:#b9c1df;margin-top:0;padding-top:16px;padding-right:var(--wp--custom--margine);padding-bottom:22px;padding-left:var(--wp--custom--margine);font-size:1rem">© 2026 MIA Milano in Azione ODV. Associazione costituita a Milano da cittadini con e senza dimora per fornire sostegno alle fasce deboli della società.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
