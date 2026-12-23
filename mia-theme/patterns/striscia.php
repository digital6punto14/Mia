<?php
/**
 * Title: Striscia di foto a scorrimento
 * Slug: mia-theme/striscia
 * Categories: mia-sezioni
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"is-style-schema-notte","style":{"spacing":{"padding":{"top":"var:preset|spacing|molto-grande","bottom":"var:preset|spacing|molto-grande","left":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)","right":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dmargine)"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignfull is-style-schema-notte" style="padding-top:var(--wp--preset--spacing--molto-grande);padding-right:var(--wp--custom--margine);padding-bottom:var(--wp--preset--spacing--molto-grande);padding-left:var(--wp--custom--margine)"><!-- wp:gallery {"imageCrop":false,"linkTo":"none","className":"is-style-striscia"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-style-striscia"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-1.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-2.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-3.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/striscia-4.webp' ) ); ?>" alt="Descrivi la foto"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></section>
<!-- /wp:group -->
