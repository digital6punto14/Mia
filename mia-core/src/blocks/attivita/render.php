<?php
/**
 * Attività: voci che si aprono, con una foto per ognuna.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_foto = array();
$mia_su   = 0;
foreach ( $block->parsed_block['innerBlocks'] as $mia_i => $mia_voce ) {
	$mia_foto[] = array( (array) ( $mia_voce['attrs']['immagine'] ?? array() ), (array) ( $mia_voce['attrs']['focale'] ?? array() ) );
	if ( ! empty( $mia_voce['attrs']['aperta'] ) ) {
		$mia_su = $mia_i;
	}
}
if ( ! $mia_foto ) {
	return;
}
$mia_con_foto = (bool) array_filter( $mia_foto, static fn( $f ) => ! empty( $f[0]['url'] ) );
$mia_wrapper  = get_block_wrapper_attributes( array( 'class' => 'mia-attivita' . ( $mia_con_foto ? '' : ' senza-foto' ) . ( Impostazioni::anima( 'attivita' ) ? '' : ' senza-moto' ) ) );
?>
<div <?php echo $mia_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $mia_con_foto ) : ?>
		<div class="mia-attivita__foto">
			<?php
			foreach ( $mia_foto as $mia_i => $mia_f ) {
				// Una voce senza foto lascia il posto vuoto, così le altre restano abbinate.
				$mia_img = Blocchi::immagine( $mia_f[0], $mia_f[1], array( 'sizes' => '(max-width: 860px) 100vw, 45vw' ) );
				printf( '<span%s>%s</span>', $mia_i === $mia_su ? ' class="is-attiva"' : '', $mia_img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	<?php endif; ?>
	<div class="mia-attivita__voci"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blocchi già resi. ?></div>
</div>
