<?php
/**
 * Comportamenti di tutto il sito, accesi e spenti da Impostazioni sito.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Il tema contiene gli effetti; qui si spengono quelli non voluti.
 */
final class Globali {

	/** Regole che spengono un effetto CSS del tema. */
	private const SPENTI = array(
		'copertine' => '.wp-block-cover.is-style-casa>img{animation:none!important}',
		'storto'    => '.is-style-cartello-storto>*{animation:none!important}',
		'mouse'     => '@media(hover:hover){.is-style-appesa,.is-style-appesa:hover{rotate:-1.4deg!important}.is-style-cartellino{rotate:none!important}.is-style-cartone-social .wp-block-social-link{rotate:none!important;scale:none!important}.is-style-mosaico figure img{scale:none!important}:is(.is-style-foto-casa,.is-style-riga,.is-style-con-foto) img{transition:none!important}.mia-sostenitori li{transform:none!important}}',
	);

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'carica' ), 20 );
		add_action( 'wp_footer', array( self::class, 'togli' ), 1 );
		add_filter( 'render_block_core/table', array( self::class, 'tabella' ) );
		add_filter( 'render_block_core/group', array( self::class, 'ferma_404' ), 10, 2 );
	}

	/**
	 * Passaggio tra le pagine ed effetti spenti.
	 */
	public static function carica(): void {
		$imp = Impostazioni::tutte()['animazioni'];
		if ( $imp['passaggio'] ) {
			wp_enqueue_style( 'mia-passaggio', MIA_CORE_URL . 'assets/css/passaggio.css', array(), Blocchi::versione( 'assets/css/passaggio.css' ) );
			wp_style_add_data( 'mia-passaggio', 'path', MIA_CORE_DIR . 'assets/css/passaggio.css' );
		}
		$css = implode( '', array_filter( self::SPENTI, static fn( $k ) => ! $imp[ $k ], ARRAY_FILTER_USE_KEY ) );
		if ( $css ) {
			wp_register_style( 'mia-spenti', false, array(), MIA_CORE_VERSION );
			wp_enqueue_style( 'mia-spenti' );
			wp_add_inline_style( 'mia-spenti', $css );
		}
	}

	/**
	 * Script del tema che non servono.
	 */
	public static function togli(): void {
		foreach ( array( 'parole', 'barra' ) as $nome ) {
			if ( ! Impostazioni::anima( $nome ) ) {
				wp_dequeue_script( 'mia-theme-' . $nome );
			}
		}
	}

	/**
	 * Il cartello della 404 dondola senza sosta: anche lì c'è il pulsante per fermarlo.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function ferma_404( string $html, array $blocco ): string {
		return str_contains( $blocco['attrs']['className'] ?? '', 'is-style-cartello-storto' ) && Impostazioni::anima( 'storto' )
			? $html . Plugin::pausa()
			: $html;
	}

	/**
	 * Una tabella larga scorre anche da tastiera.
	 *
	 * @param string $html HTML.
	 */
	public static function tabella( string $html ): string {
		$tag = new \WP_HTML_Tag_Processor( $html );
		if ( $tag->next_tag( 'FIGURE' ) ) {
			$tag->set_attribute( 'tabindex', '0' );
			$tag->set_attribute( 'role', 'region' );
			$tag->set_attribute( 'aria-label', __( 'Tabella', 'mia-core' ) );
		}
		return $tag->get_updated_html();
	}
}
