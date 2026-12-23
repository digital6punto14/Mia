<?php
/**
 * Loghi dei sostenitori.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_loghi = Contenuti::sostenitori( (int) $attributes['tipo'], (bool) $attributes['soloHome'] );
if ( ! $mia_loghi ) {
	echo Plugin::vuoto( __( 'Nessun logo da mostrare: aggiungili dal menu Sostenitori.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => 'mia-sostenitori' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php
	foreach ( $mia_loghi as $mia_s ) {
		$mia_url = Campi::testo( 'sito', $mia_s->ID );
		$mia_img = get_the_post_thumbnail(
			$mia_s,
			'medium',
			array(
				'alt'   => get_the_title( $mia_s ),
				'sizes' => '190px',
			)
		);
		printf( $mia_url ? '<li><a href="%2$s">%1$s</a></li>' : '<li><span>%1$s</span></li>', $mia_img, esc_url( $mia_url ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	?>
</ul>
