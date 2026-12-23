<?php
/**
 * Title: Rifugio che cambia forma
 * Slug: mia-theme/rifugio
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:mia/rifugio {"etichettaTitolo":"30 €","etichettaTesto":"Regala un rifugio","etichettaLink":"<?php echo esc_url( home_url( '/#aiutaci' ) ); ?>","anchor":"rifugio"} -->
<!-- wp:group {"className":"mia-rifugio__intro","layout":{"type":"default"}} -->
<div class="wp-block-group mia-rifugio__intro"><!-- wp:heading -->
<h2 class="wp-block-heading">The Moving Shelter</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Quando l’inverno finisce, l’emergenza continua.</strong> A Milano vivono circa 3.000 persone senza dimora: i censimenti sono difficili e quindi è un dato indicativo, ma sicuramente rende l’idea della gravità della situazione.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-collegamento"} -->
<div class="wp-block-button is-style-collegamento"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/project/the-shelter-box/' ) ); ?>">Scopri di più sul progetto</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:mia/forma {"testo":"Di giorno è una borsa.","immagine":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/rifugio-borsa.webp' ) ); ?>","alt":"Il rifugio di cartone chiuso, da portare come una borsa"}} /-->

<!-- wp:mia/forma {"testo":"Si apre in una scatola.","immagine":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/rifugio-scatola.webp' ) ); ?>","alt":"Il rifugio aperto come una scatola"}} /-->

<!-- wp:mia/forma {"testo":"Diventa un tavolo.","immagine":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/rifugio-tavolo.webp' ) ); ?>","alt":"Il rifugio usato come tavolo"}} /-->

<!-- wp:mia/forma {"testo":"Poi una sedia.","immagine":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/rifugio-sedia.webp' ) ); ?>","alt":"Il rifugio usato come sedia"}} /-->

<!-- wp:mia/forma {"testo":"Di notte è un letto.","immagine":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/rifugio-letto.webp' ) ); ?>","alt":"Il rifugio disteso come un letto"}} /-->
<!-- /wp:mia/rifugio -->
