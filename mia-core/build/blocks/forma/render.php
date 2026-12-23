<?php
/**
 * Una forma del rifugio.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-forma' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo Blocchi::immagine( $attributes['immagine'], $attributes['focale'], array( 'sizes' => '100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<p><?php echo wp_kses_post( $attributes['testo'] ); ?></p>
</div>
