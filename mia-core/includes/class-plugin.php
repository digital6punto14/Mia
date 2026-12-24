<?php
/**
 * Avvio del plugin.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Punto di ingresso: ogni area ha la sua classe.
 */
final class Plugin {

	/**
	 * Avvia le aree.
	 */
	public static function avvia(): void {
		foreach ( array( Contenuti::class, Campi::class, Impostazioni::class, Theme_Bridge::class, Collegamenti::class, Blocchi::class, Stili::class, Copertine::class, Animazioni::class, Evidenza::class, Globali::class, Video::class, Consenso::class, Jetpack::class, Schema::class, Rest::class, Abilities::class, Editor::class ) as $area ) {
			$area::avvia();
		}
	}

	/**
	 * Attivazione: registra i tipi e aggiorna gli indirizzi.
	 */
	public static function attiva(): void {
		Contenuti::registra();
		flush_rewrite_rules();
	}

	/**
	 * Disattivazione.
	 */
	public static function disattiva(): void {
		flush_rewrite_rules();
	}

	/**
	 * Stato vuoto di un blocco dinamico: nascosto sul sito, spiegato nell'editor.
	 *
	 * @param string $testo Spiegazione per chi modifica.
	 */
	public static function vuoto( string $testo ): string {
		if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ) ) {
			return '';
		}
		return '<div class="mia-vuoto"><p>' . esc_html( $testo ) . '</p></div>';
	}

	/**
	 * Il pulsante che ferma tutto ciò che si muove da solo. È uno solo per pagina, sempre nello stesso posto.
	 */
	public static function pausa(): string {
		wp_enqueue_style( 'mia-comune' );
		wp_enqueue_script_module( Blocchi::modulo( 'pausa' ) );
		return sprintf(
			'<button type="button" class="mia-pausa" data-mia-pausa data-ferma="%1$s" data-riprendi="%2$s">%1$s</button>',
			esc_attr__( 'Ferma le animazioni', 'mia-core' ),
			esc_attr__( 'Riprendi le animazioni', 'mia-core' )
		);
	}
}
