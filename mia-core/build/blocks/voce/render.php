<?php
/**
 * Una voce delle Attività.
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
<details <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-voce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> name="mia-attivita"<?php echo $attributes['aperta'] ? ' open' : ''; ?>>
	<summary><h3 class="mia-voce__titolo"><?php echo wp_kses_post( $attributes['titolo'] ); ?></h3></summary>
	<div class="mia-voce__testo"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blocchi già resi. ?></div>
</details>
