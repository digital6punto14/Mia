<?php
/**
 * Registrazione dei blocchi del plugin.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Blocchi e categoria.
 */
final class Blocchi {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'init', array( self::class, 'registra' ) );
		add_filter( 'block_categories_all', array( self::class, 'categoria' ) );
	}

	/**
	 * Registra i blocchi della build.
	 */
	public static function registra(): void {
		$build = MIA_CORE_DIR . 'build';
		// Elementi comuni a più blocchi (pausa, avviso, stato vuoto, video): si carica solo con i blocchi che lo chiedono.
		wp_register_style( 'mia-comune', MIA_CORE_URL . 'assets/css/comune.css', array(), self::versione( 'assets/css/comune.css' ) );
		wp_style_add_data( 'mia-comune', 'path', MIA_CORE_DIR . 'assets/css/comune.css' );
		if ( is_readable( $build . '/blocks-manifest.php' ) ) {
			wp_register_block_types_from_metadata_collection( $build . '/blocks', $build . '/blocks-manifest.php' );
		}
	}

	/**
	 * Spazio tra gli elementi scelto nel blocco, come variabile CSS.
	 *
	 * @param array $attributi Attributi del blocco.
	 */
	public static function spazio( array $attributi ): string {
		$valore = $attributi['style']['spacing']['blockGap'] ?? '';
		$valore = is_array( $valore ) ? ( $valore['left'] ?? $valore['top'] ?? '' ) : $valore;
		$valore = preg_replace( '/^var:preset\|spacing\|([\w-]+)$/', 'var(--wp--preset--spacing--$1)', (string) $valore );
		return preg_match( '/^(var\(--wp--preset--spacing--[\w-]+\)|[\d.]+(px|rem|em|%|vw|svh)?)$/', $valore ) ? "--mia-spazio:{$valore};" : '';
	}

	/**
	 * Un'immagine scelta nel blocco: dalla Libreria con tutte le misure, altrimenti dal suo indirizzo.
	 *
	 * @param array $immagine  Id, indirizzo e testo alternativo.
	 * @param array $focale    Punto focale, da 0 a 1.
	 * @param array $attributi Attributi HTML.
	 */
	public static function immagine( array $immagine, array $focale = array(), array $attributi = array() ): string {
		if ( isset( $focale['x'], $focale['y'] ) ) {
			$attributi['style'] = sprintf( 'object-position:%s%% %s%%', round( 100 * (float) $focale['x'], 1 ), round( 100 * (float) $focale['y'], 1 ) );
		}
		$attributi += array( 'alt' => (string) ( $immagine['alt'] ?? '' ) );
		$html       = empty( $immagine['id'] ) ? '' : wp_get_attachment_image( (int) $immagine['id'], 'full', false, $attributi );
		if ( '' !== $html || empty( $immagine['url'] ) ) {
			return $html;
		}
		$attributi += array( 'loading' => 'lazy' );
		$testo      = '';
		foreach ( $attributi as $nome => $valore ) {
			$testo .= sprintf( ' %s="%s"', esc_attr( $nome ), esc_attr( $valore ) );
		}
		return sprintf( '<img src="%s"%s>', esc_url( $immagine['url'] ), $testo );
	}

	/**
	 * Versione di un file: cambia quando cambia il file.
	 *
	 * @param string $file Percorso dentro il plugin.
	 */
	public static function versione( string $file ): string {
		return is_readable( MIA_CORE_DIR . $file ) ? (string) filemtime( MIA_CORE_DIR . $file ) : MIA_CORE_VERSION;
	}

	/**
	 * Registra un modulo JavaScript della build.
	 *
	 * @param string $nome Nome del file in build/moduli.
	 */
	public static function modulo( string $nome ): string {
		$id   = 'mia-core/' . $nome;
		$file = MIA_CORE_DIR . 'build/moduli/' . $nome . '.asset.php';
		$dati = is_readable( $file ) ? require $file : array();
		wp_register_script_module( $id, MIA_CORE_URL . 'build/moduli/' . $nome . '.js', $dati['dependencies'] ?? array(), $dati['version'] ?? MIA_CORE_VERSION );
		return $id;
	}

	/**
	 * Categoria «MIA» in cima all'inseritore.
	 *
	 * @param array $categorie Categorie.
	 */
	public static function categoria( array $categorie ): array {
		array_unshift(
			$categorie,
			array(
				'slug'  => 'mia',
				'title' => __( 'MIA', 'mia-core' ),
			)
		);
		return $categorie;
	}
}
