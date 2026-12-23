<?php
/**
 * Milano di notte.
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
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-skyline' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-accese="<?php echo esc_attr( (string) min( 100, max( 0, (int) $attributes['accese'] ) ) ); ?>" data-moto="<?php echo Impostazioni::anima( 'finestre' ) ? '1' : ''; ?>">
	<svg viewBox="0 0 1440 330" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false"><image href="<?php echo esc_url( MIA_CORE_URL . 'assets/img/milano.svg' ); ?>" width="1440" height="330"/><g></g></svg>
</div>
