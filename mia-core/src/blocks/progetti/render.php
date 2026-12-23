<?php
/**
 * Elenco dei progetti.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_progetti = Contenuti::progetti( $attributes['scelti'], $attributes['escludi'], (int) $attributes['quanti'] );
if ( ! $mia_progetti ) {
	echo Plugin::vuoto( __( 'Nessun progetto da mostrare.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
$mia_griglia = 'griglia' === $attributes['formato'];
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-progetti is-' . ( $mia_griglia ? 'griglia' : 'righe' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $mia_progetti as $mia_p ) : ?>
		<?php
		$mia_foto = get_the_post_thumbnail(
			$mia_p,
			$mia_griglia ? 'large' : 'thumbnail',
			array(
				'alt'   => '',
				'sizes' => $mia_griglia ? '(max-width: 860px) 100vw, 45vw' : '150px',
			)
		);
		?>
		<li<?php echo $mia_foto ? '' : ' class="senza-foto"'; ?>><a href="<?php echo esc_url( (string) get_permalink( $mia_p ) ); ?>"><?php echo $mia_foto; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><h3><?php echo esc_html( wp_strip_all_tags( get_the_title( $mia_p ) ) ); ?></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $mia_p ), max( 1, (int) $attributes['parole'] ) ) ); ?></p></a></li>
	<?php endforeach; ?>
</ul>
