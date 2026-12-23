<?php
/**
 * Notizie: righe con foto e testo, oppure raggruppate per anno.
 *
 * @package MiaCore
 *
 * @var array     $attributes Attributi.
 * @var string    $content    Blocchi interni.
 * @var \WP_Block $block      Blocco.
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

$mia_anni    = 'anni' === $attributes['formato'];
$mia_eredita = $attributes['eredita'] && ( is_home() || is_archive() );
$mia_notizie = $mia_eredita ? $GLOBALS['wp_query']->posts : get_posts(
	array(
		'numberposts' => $attributes['quante'] > 0 && ! $attributes['eredita'] ? (int) $attributes['quante'] : -1,
		'cat'         => (int) $attributes['categoria'],
	)
);
if ( ! $mia_notizie ) {
	echo $mia_eredita && '' !== $attributes['vuoto'] ? '<p>' . esc_html( $attributes['vuoto'] ) . '</p>' : Plugin::vuoto( __( 'Nessuna notizia da mostrare.', 'mia-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
$mia_foto    = static fn( \WP_Post $p, string $misura, string $sizes ): string => get_the_post_thumbnail(
	$p,
	$misura,
	array(
		'alt'   => '',
		'sizes' => $sizes,
	)
);
$mia_wrapper = get_block_wrapper_attributes( array( 'class' => 'mia-notizie is-' . ( $mia_anni ? 'anni' : 'righe' ) ) );
if ( $mia_anni ) {
	$mia_gruppi = array();
	foreach ( $mia_notizie as $mia_n ) {
		$mia_gruppi[ get_the_date( 'Y', $mia_n ) ][] = $mia_n;
	}
	?>
	<div <?php echo $mia_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php foreach ( $mia_gruppi as $mia_anno => $mia_voci ) : ?>
			<section>
				<h2><?php echo esc_html( (string) $mia_anno ); ?></h2>
				<ul>
					<?php foreach ( $mia_voci as $mia_n ) : ?>
						<li><a href="<?php echo esc_url( (string) get_permalink( $mia_n ) ); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $mia_n ) ); ?>"><?php echo esc_html( get_the_date( 'j F', $mia_n ) ); ?></time><h3><?php echo esc_html( wp_strip_all_tags( get_the_title( $mia_n ) ) ); ?></h3><?php echo $mia_foto( $mia_n, 'medium', '170px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
	return;
}
?>
<ul <?php echo $mia_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $mia_notizie as $mia_n ) : ?>
		<?php $mia_img = $mia_foto( $mia_n, 'medium_large', '290px' ); ?>
		<li<?php echo $mia_img ? '' : ' class="senza-foto"'; ?>><a href="<?php echo esc_url( (string) get_permalink( $mia_n ) ); ?>"><?php echo $mia_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><div><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $mia_n ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y', $mia_n ) ); ?></time><h3><?php echo esc_html( wp_strip_all_tags( get_the_title( $mia_n ) ) ); ?></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $mia_n ), max( 1, (int) $attributes['parole'] ) ) ); ?></p></div></a></li>
	<?php endforeach; ?>
</ul>
