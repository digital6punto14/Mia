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
		add_action( 'init', array( self::class, 'senza_emoji_esterne' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'senza_attesa' ), 100 );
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

	/**
	 * Le emoji restano quelle del dispositivo: WordPress altrimenti le scarica da s.w.org prima del consenso.
	 */
	public static function senza_emoji_esterne(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}

	/**
	 * Lo script dell'avviso dei cookie non blocca la comparsa della pagina.
	 */
	public static function senza_attesa(): void {
		if ( wp_script_is( 'cookie-notice-front' ) ) {
			wp_script_add_data( 'cookie-notice-front', 'strategy', 'defer' );
		}
	}
}
