<?php
/**
 * Jetpack: solo statistiche e protezione degli accessi.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Vale al primo collegamento: i moduli scelti dopo, nelle impostazioni di Jetpack, restano come sono.
 */
final class Jetpack {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_filter( 'jetpack_get_default_modules', array( self::class, 'moduli' ), 100 );
		// Titoli, descrizioni e immagini per i social li scrive Yoast.
		add_filter( 'jetpack_enable_open_graph', '__return_false', 100 );
	}

	/**
	 * I moduli che si accendono da soli.
	 *
	 * @param array $moduli Quelli previsti da Jetpack.
	 */
	public static function moduli( $moduli ): array {
		return array_values( array_intersect( array( 'stats', 'protect' ), (array) $moduli ) );
	}
}
