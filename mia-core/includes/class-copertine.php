<?php
/**
 * Titoli delle copertine: la grandezza segue la lunghezza.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Come nel progetto originale: i titoli brevi sono enormi, quelli lunghi più piccoli.
 */
final class Copertine {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_filter( 'render_block_core/post-title', array( self::class, 'misura' ), 10, 2 );
	}

	/**
	 * Grandezza adatta a un titolo.
	 *
	 * @param string $titolo Titolo.
	 */
	public static function grandezza( string $titolo ): string {
		$titolo = trim( html_entity_decode( wp_strip_all_tags( $titolo ), ENT_QUOTES, 'UTF-8' ) );
		$lungo  = mb_strlen( $titolo );
		$parola = max( array_map( 'mb_strlen', (array) preg_split( '/\s+/u', $titolo ) ) );
		if ( $lungo <= 17 && $parola <= 11 ) {
			return 'copertina-grande';
		}
		return $lungo <= 34 ? 'copertina' : 'copertina-media';
	}

	/**
	 * Mette la grandezza al titolo principale, se non è stata scelta nell'editor.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function misura( string $html, array $blocco ): string {
		$a = $blocco['attrs'];
		if ( 1 !== (int) ( $a['level'] ?? 2 ) || ! empty( $a['fontSize'] ) || ! empty( $a['style']['typography']['fontSize'] ) ) {
			return $html;
		}
		$tag = new \WP_HTML_Tag_Processor( $html );
		if ( $tag->next_tag() ) {
			$tag->add_class( 'has-' . self::grandezza( $html ) . '-font-size' );
		}
		return $tag->get_updated_html();
	}
}
