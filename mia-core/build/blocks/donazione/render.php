<?php
/**
 * Pulsante PayPal.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_codice = (string) Impostazioni::valore( 'donazioni', 'paypal' );
if ( '' === $mia_codice || '' === trim( $attributes['testo'] ) ) {
	echo Plugin::vuoto( __( 'Manca il codice PayPal in Impostazioni sito, oppure il testo del pulsante.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<form <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-donazione' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_blank">
	<input type="hidden" name="cmd" value="_s-xclick">
	<input type="hidden" name="hosted_button_id" value="<?php echo esc_attr( $mia_codice ); ?>">
	<button type="submit" class="wp-element-button"><?php echo esc_html( wp_strip_all_tags( $attributes['testo'] ) ); ?></button>
</form>
