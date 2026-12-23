<?php
/**
 * Title: Galleria a mosaico
 * Slug: mia-theme/mosaico
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-alba","style":{"spacing":{"padding":{"top":"var:preset|spacing|grande","bottom":"var:preset|spacing|molto-grande","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignfull is-style-schema-alba" style="padding-top:var(--wp--preset--spacing--grande);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--molto-grande);padding-left:var(--wp--custom--margine)"><!-- wp:gallery {"linkTo":"none","className":"is-style-mosaico"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped is-style-mosaico"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-1.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-2.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-3.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-4.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></section>
<!-- /wp:group -->
