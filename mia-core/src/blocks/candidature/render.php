<?php
/**
 * Testo e pulsante secondo lo stato delle candidature.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_stato = Impostazioni::valore( 'candidature', 'aperte' ) ? 'Aperte' : 'Chiuse';
$mia_url   = Impostazioni::indirizzo_candidature();
$mia_testo = $attributes[ 'testo' . $mia_stato ];
$mia_nome  = $attributes[ 'pulsante' . $mia_stato ];
if ( '' === $mia_testo && ( '' === $mia_nome || '' === $mia_url ) ) {
	echo Plugin::vuoto( __( 'Nessun testo per lo stato attuale delle candidature.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-candidature' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $mia_testo ) : ?>
		<p><?php echo wp_kses_post( $mia_testo ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $mia_nome && '' !== $mia_url ) : ?>
		<a class="wp-element-button" href="<?php echo esc_url( $mia_url ); ?>"><?php echo esc_html( wp_strip_all_tags( $mia_nome ) ); ?></a>
	<?php endif; ?>
</div>
