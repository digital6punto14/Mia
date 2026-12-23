<?php
/**
 * Title: Copertina con foto
 * Slug: mia-theme/copertina-foto
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/img/volontari-notte.webp' ) ); ?>","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.5},"gradient":"velo-copertina","contentPosition":"bottom left","align":"full","className":"is-style-casa","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left is-style-casa"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/volontari-notte.webp' ) ); ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-velo-copertina-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Titolo della pagina</h1>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->
