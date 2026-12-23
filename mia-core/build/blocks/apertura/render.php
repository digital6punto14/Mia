<?php
/**
 * Apertura con video.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_video  = preg_match( '~^(?:.*(?:v=|embed/|shorts/|youtu\.be/))?([\w-]{11})(?:[?&].*)?$~', trim( $attributes['video'] ), $mia_m ) ? $mia_m[1] : '';
$mia_tratti = array();
if ( preg_match_all( '/(\d+)\s*-\s*(\d+)/', $attributes['tratti'], $mia_m, PREG_SET_ORDER ) ) {
	foreach ( $mia_m as $mia_t ) {
		if ( (int) $mia_t[2] > (int) $mia_t[1] ) {
			$mia_tratti[] = array( (int) $mia_t[1], (int) $mia_t[2] );
		}
	}
}
$mia_casa    = Impostazioni::anima( 'apertura' );
$mia_auto    = $mia_video && Impostazioni::anima( 'video' );
$mia_gira    = has_block( 'mia/cartello', get_post() ) && Impostazioni::serate() && ( Impostazioni::anima( 'gira' ) || Impostazioni::anima( 'dondola' ) );
$mia_wrapper = get_block_wrapper_attributes( array( 'class' => 'mia-apertura' . ( $mia_casa ? '' : ' senza-casa' ) ) );
$mia_foto    = Blocchi::immagine(
	$attributes['immagine'],
	$attributes['focale'],
	array(
		'class'         => 'mia-apertura__foto',
		'fetchpriority' => 'high',
		'loading'       => 'eager',
		'sizes'         => '100vw',
	)
);
?>
<section <?php echo $mia_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-video="<?php echo esc_attr( $mia_auto ? $mia_video : '' ); ?>" data-tratti="<?php echo esc_attr( (string) wp_json_encode( $mia_tratti ) ); ?>">
	<div class="mia-apertura__scena">
		<?php
		if ( $mia_casa ) {
			// Prima che la pagina si veda: senza JavaScript la foto resta a tutto schermo.
			echo wp_get_inline_script_tag( '(function(s){s.closest("section").classList.add("is-lunga");if(!matchMedia("(prefers-reduced-motion: reduce)").matches&&scrollY<40)s.classList.add("is-chiusa")})(document.currentScript.parentNode)' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
			<p class="mia-apertura__fiducia" aria-hidden="true"><?php echo wp_kses_post( $attributes['fiducia'] ); ?></p>
			<p class="mia-apertura__fiducia is-seconda" aria-hidden="true"><?php echo wp_kses_post( $attributes['casa'] ); ?></p>
		<?php } ?>
		<div class="mia-apertura__casa">
			<div class="mia-apertura__film"><?php echo $mia_foto; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><div class="mia-apertura__lettore"><div></div></div></div>
			<div class="mia-apertura__velo"></div>
		</div>
		<div class="mia-apertura__testi"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blocchi già resi. ?></div>
		<div class="mia-apertura__comandi">
			<?php
			if ( $mia_auto || $mia_gira ) {
				echo Plugin::pausa(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( $mia_video && $attributes['audio'] ) {
				printf( '<a class="mia-apertura__audio" href="%s">%s</a>', esc_url( 'https://www.youtube.com/watch?v=' . $mia_video ), esc_html( $attributes['audio'] ) );
			}
			?>
		</div>
	</div>
	<?php if ( $mia_video ) : ?>
		<dialog class="mia-apertura__cinema" aria-label="<?php esc_attr_e( 'Video con l’audio', 'mia-core' ); ?>" data-lettore="<?php echo esc_url( Video::lettore( 'https://youtu.be/' . $mia_video ) ); ?>">
			<button type="button" class="wp-element-button"><?php esc_html_e( 'Chiudi il video', 'mia-core' ); ?></button>
			<div></div>
		</dialog>
	<?php endif; ?>
</section>
