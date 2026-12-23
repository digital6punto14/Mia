<?php
/**
 * Parti del sito ancora da completare.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Elenco in Impostazioni sito: testi di esempio rimasti nelle pagine, foto e loghi mancanti, dati vuoti.
 */
final class Segnaposto {

	/**
	 * Testi di esempio dei pattern.
	 */
	private static function esempi(): array {
		return array( 'Scrivi qui', 'Descrivi la', 'Titolo della sezione', 'Titolo della pagina', 'Numero di volontari' );
	}

	/**
	 * Vero se il testo contiene un esempio non ancora sostituito.
	 *
	 * @param string $testo Testo.
	 */
	public static function contiene( string $testo ): bool {
		foreach ( self::esempi() as $e ) {
			if ( str_contains( $testo, $e ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Tutto ciò che resta da completare.
	 *
	 * @return array<int,array{titolo:string,cosa:string,link:string}>
	 */
	public static function elenco(): array {
		$voci     = array();
		$aggiungi = static function ( \WP_Post $post, string $cosa ) use ( &$voci ): void {
			$voci[] = array(
				'titolo' => get_the_title( $post ),
				'cosa'   => $cosa,
				'link'   => (string) get_edit_post_link( $post->ID, 'raw' ),
			);
		};
		foreach ( get_posts(
			array(
				'post_type'   => array( 'page', 'post', Contenuti::PROGETTO, Contenuti::SOSTENITORE ),
				'post_status' => 'publish',
				'numberposts' => -1,
				'orderby'     => 'title',
				'order'       => 'ASC',
			)
		) as $post ) {
			if ( self::contiene( $post->post_content ) || preg_match( '/<!-- wp:pattern \{"slug":"mia-theme\/(attacco|titolo-a-lato|locandina-testo|foto-larga|mosaico|striscia|dati-progetto|copertina-)/', $post->post_content ) ) {
				$aggiungi( $post, __( 'Testi o foto di esempio', 'mia-core' ) );
			}
			if ( Contenuti::PROGETTO === $post->post_type && ! has_post_thumbnail( $post ) ) {
				$aggiungi( $post, __( 'Manca la foto in evidenza', 'mia-core' ) );
			}
			if ( Contenuti::SOSTENITORE === $post->post_type && ! has_post_thumbnail( $post ) ) {
				$aggiungi( $post, __( 'Manca il logo: non si vede sul sito', 'mia-core' ) );
			}
		}
		return $voci;
	}

	/**
	 * Tabella in Impostazioni sito.
	 */
	public static function tabella(): void {
		$voci = self::elenco();
		echo '<h2>' . esc_html__( 'Ancora da completare', 'mia-core' ) . '</h2>';
		if ( ! $voci ) {
			echo '<p>' . esc_html__( 'Tutto completo.', 'mia-core' ) . '</p>';
			return;
		}
		echo '<table class="widefat striped" style="max-width:760px"><thead><tr><th scope="col">' . esc_html__( 'Contenuto', 'mia-core' ) . '</th><th scope="col">' . esc_html__( 'Che cosa manca', 'mia-core' ) . '</th></tr></thead><tbody>';
		foreach ( $voci as $v ) {
			printf( '<tr><td><a href="%s">%s</a></td><td>%s</td></tr>', esc_url( $v['link'] ), esc_html( $v['titolo'] ), esc_html( $v['cosa'] ) );
		}
		echo '</tbody></table>';
	}
}
