<?php
/**
 * Title: Due progetti in evidenza
 * Slug: mia-theme/progetti-appesi
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-alba","style":{"spacing":{"padding":{"top":"var:preset|spacing|sezione","bottom":"var:preset|spacing|sezione","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"},"anchor":"progetti"} -->
<section class="wp-block-group alignfull is-style-schema-alba" id="progetti" style="padding-top:var(--wp--preset--spacing--sezione);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--sezione);padding-left:var(--wp--custom--margine)"><!-- wp:heading -->
<h2 class="wp-block-heading">Idee &amp; progetti</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"mia-appese","style":{"spacing":{"margin":{"top":"var:preset|spacing|grande"}}}} -->
<div class="wp-block-columns mia-appese" style="margin-top:var(--wp--preset--spacing--grande)"><!-- wp:column {"width":"58.33%"} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/project/rivestimi/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/rivestimi.webp' ) ); ?>" alt="Una volontaria tiene in mano un vestito pulito appeso a una gruccia" style="aspect-ratio:4/3;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-cartellino"} -->
<p class="is-style-cartellino">Rivestimi</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"elements":{"link":{"typography":{"textDecoration":"none"}}}}} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/project/rivestimi/' ) ); ?>">Un guardaroba itinerante per chi non ha più niente</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Il progetto “Rivestimi” vuole offrire alle persone senza dimora un servizio “guardaroba itinerante” attraverso il quale poter ricevere direttamente sulla strada gli indumenti di cui hanno un bisogno immediato.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"41.67%"} -->
<div class="wp-block-column" style="flex-basis:41.67%"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/project/cucina-mia/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/cucina.webp' ) ); ?>" alt="Due mani si passano un sacchetto accanto a un thermos di tè" style="aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-cartellino"} -->
<p class="is-style-cartellino">Cucina MIA</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"elements":{"link":{"typography":{"textDecoration":"none"}}}}} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/project/cucina-mia/' ) ); ?>">La cucina solidale, una cucina per gli ultimi</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Con l’Unità di strada raggiungiamo chi vive per strada nei luoghi dove si appresta a passare la notte per consegnare generi di prima necessità o “salvavita”, ma soprattutto per dialogare e costruire con loro una relazione di fiducia.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-notte"} -->
<div class="wp-block-button is-style-notte"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/project/' ) ); ?>">Tutti i progetti</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
