<?php
/**
 * Cartello delle serate, con i dati di Impostazioni sito.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_sere = Impostazioni::serate();
if ( ! $mia_sere ) {
	echo Plugin::vuoto( __( 'Nessuna uscita serale: scrivile in Impostazioni sito.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
// Il nome comincia con la scritta visibile: chi usa i comandi vocali dice quello che legge.
$mia_elenco = implode( ', ', array_map( static fn( $s ) => mb_strtolower( $s['nome'] ) . ' ' . $s['zona'], $mia_sere ) );
$mia_piu    = count( $mia_sere ) > 1;
/* translators: %s: elenco di giorni e zone. */
$mia_nome    = sprintf( __( 'Uscite serali: %s.', 'mia-core' ), $mia_elenco ) . ( $mia_piu ? ' ' . __( 'Mostra la sera successiva', 'mia-core' ) : '' );
$mia_tag     = $mia_piu ? 'button' : 'div';
$mia_wrapper = get_block_wrapper_attributes(
	array(
		'class'        => 'mia-cartello',
		'data-sere'    => (string) wp_json_encode( $mia_sere ),
		'data-secondi' => (string) max( 2, (float) $attributes['secondi'] ),
		'data-gira'    => $mia_piu && Impostazioni::anima( 'gira' ) ? '1' : '',
		'data-dondola' => Impostazioni::anima( 'dondola' ) ? '1' : '',
	)
);
?>
<div <?php echo $mia_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<<?php echo tag_escape( $mia_tag ); ?> class="mia-cartello__gira"<?php echo $mia_piu ? ' type="button"' : ' role="img"'; ?> aria-label="<?php echo esc_attr( $mia_sere[0]['nome'] . ' ' . __( 'sera', 'mia-core' ) . ' ' . $mia_sere[0]['zona'] . '. ' . $mia_nome ); ?>">
		<svg class="mia-cartello__spago" viewBox="0 0 280 200" preserveAspectRatio="none" aria-hidden="true"><path d="M140 0 26 200M140 0 254 200"/></svg>
		<span class="mia-cartello__cartone" aria-hidden="true">
			<b><?php echo esc_html( $mia_sere[0]['nome'] . ' ' . __( 'sera', 'mia-core' ) ); ?></b>
			<span class="mia-cartello__zona"><?php echo esc_html( $mia_sere[0]['zona'] ); ?></span>
			<?php if ( $mia_piu && $attributes['punti'] ) : ?>
				<span class="mia-cartello__punti"><?php echo '<i class="is-acceso"></i>' . str_repeat( '<i></i>', count( $mia_sere ) - 1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML fisso. ?></span>
			<?php endif; ?>
		</span>
	</<?php echo tag_escape( $mia_tag ); ?>>
</div>
