<?php
/**
 * Rifugio: una forma per ogni tratto di scorrimento.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_forme = count( array_filter( $block->parsed_block['innerBlocks'], static fn( $b ) => 'mia/forma' === $b['blockName'] ) );
if ( ! $mia_forme ) {
	echo Plugin::vuoto( __( 'Aggiungi almeno una forma.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
$mia_nav     = in_array( $attributes['navigazione'], array( 'punti', 'freccia', 'entrambi' ), true ) ? $attributes['navigazione'] : '';
$mia_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'mia-rifugio' . ( $attributes['numero'] ? ' con-numero' : '' ),
		'style' => '--n:' . $mia_forme,
	)
);
?>
<section <?php echo $mia_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo Impostazioni::anima( 'rifugio' ) ? ' data-vivo' : ''; ?>>
	<div class="mia-rifugio__scena">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blocchi già resi. ?>
		<?php if ( '' !== $attributes['etichettaTitolo'] ) : ?>
			<?php $mia_tag = $attributes['etichettaLink'] ? 'a' : 'div'; ?>
			<<?php echo tag_escape( $mia_tag ); ?> class="mia-rifugio__etichetta"<?php echo $attributes['etichettaLink'] ? ' href="' . esc_url( $attributes['etichettaLink'] ) . '"' : ''; ?>>
				<svg viewBox="0 0 60 90" preserveAspectRatio="none" aria-hidden="true"><path d="M30 90C24 60 44 40 26 0"/></svg>
				<span><b><?php echo wp_kses_post( $attributes['etichettaTitolo'] ); ?></b><?php echo wp_kses_post( $attributes['etichettaTesto'] ); ?></span>
			</<?php echo tag_escape( $mia_tag ); ?>>
		<?php endif; ?>
		<?php if ( $mia_nav ) : ?>
			<div class="mia-rifugio__comandi">
				<?php if ( 'freccia' !== $mia_nav ) : ?>
					<div class="mia-rifugio__punti">
						<?php for ( $mia_i = 1; $mia_i <= $mia_forme; $mia_i++ ) : ?>
							<?php /* translators: 1: numero della forma, 2: totale. */ ?>
							<button type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Vai alla forma %1$d di %2$d', 'mia-core' ), $mia_i, $mia_forme ) ); ?>"></button>
						<?php endfor; ?>
					</div>
				<?php endif; ?>
				<?php if ( 'punti' !== $mia_nav ) : ?>
					<button type="button" class="mia-rifugio__scorri"><?php esc_html_e( 'Scorri', 'mia-core' ); ?></button>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
