<?php
/**
 * IBAN o codice fiscale, da copiare.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_cf     = 'cf' === $attributes['dato'];
$mia_valore = (string) Impostazioni::valore( 'donazioni', $mia_cf ? 'cf' : 'iban' );
if ( '' === $mia_valore ) {
	echo Plugin::vuoto( __( 'Il dato manca: scrivilo in Impostazioni sito.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
$mia_testo = '' !== $attributes['testo'] ? $attributes['testo'] : ( $mia_cf ? __( 'Copia il codice fiscale', 'mia-core' ) : __( 'Copia l’IBAN', 'mia-core' ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-dato' . ( $attributes['cornice'] ? ' con-cornice' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<span class="mia-dato__valore"><?php echo esc_html( $mia_valore ); ?></span>
	<button type="button" data-copia="<?php echo esc_attr( (string) preg_replace( '/\s+/', '', $mia_valore ) ); ?>" data-fatto="<?php echo esc_attr( $mia_cf ? __( 'Codice fiscale copiato', 'mia-core' ) : __( 'IBAN copiato', 'mia-core' ) ); ?>" data-errore="<?php esc_attr_e( 'Copia non riuscita. Seleziona il numero a mano.', 'mia-core' ); ?>"><?php echo esc_html( $mia_testo ); ?></button>
</div>
