<?php
/**
 * Consenso ai cookie: statistiche ferme finché non c'è.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Il controllo avviene nel browser, così vale anche con le pagine in cache.
 */
final class Consenso {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_filter( 'script_loader_tag', array( self::class, 'ferma' ), 20, 3 );
	}

	/**
	 * Lo script delle statistiche di Jetpack resta spento: lo accende il modulo dopo il consenso.
	 *
	 * @param string $tag    HTML.
	 * @param string $handle Nome.
	 * @param string $src    Indirizzo.
	 */
	public static function ferma( string $tag, string $handle, string $src ): string {
		if ( is_admin() || 'stats.wp.com' !== wp_parse_url( $src, PHP_URL_HOST ) ) {
			return $tag;
		}
		wp_enqueue_script_module( Blocchi::modulo( 'consenso' ) );
		$html = new \WP_HTML_Tag_Processor( $tag );
		while ( $html->next_tag( 'SCRIPT' ) ) {
			if ( $html->get_attribute( 'src' ) ) {
				$html->set_attribute( 'data-mia-consenso', (string) $html->get_attribute( 'src' ) );
				$html->set_attribute( 'type', 'text/plain' );
				$html->remove_attribute( 'src' );
			}
		}
		return $html->get_updated_html();
	}
}
