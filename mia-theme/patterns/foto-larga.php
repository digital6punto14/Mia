<?php
/**
 * Title: Foto a tutta larghezza
 * Slug: mia-theme/foto-larga
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:image {"aspectRatio":"2","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/stampa.webp' ) ); ?>" alt="Descrivi la foto" style="aspect-ratio:2;object-fit:cover"/></figure>
<!-- /wp:image -->
