<?php
/**
 * Stili di blocco del plugin: aggiungono contenuto, non solo aspetto.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Stile «Con foto» per il link al contenuto vicino.
 */
final class Stili {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'init', array( self::class, 'registra' ) );
		add_filter( 'render_block_core/post-navigation-link', array( self::class, 'vicino' ), 10, 2 );
		add_filter( 'render_block_core/gallery', array( self::class, 'striscia' ), 10, 2 );
	}

	/**
	 * Registra lo stile.
	 */
	public static function registra(): void {
		register_block_style(
			'core/post-navigation-link',
			array(
				'name'  => 'con-foto',
				'label' => __( 'Con la foto nella casa', 'mia-core' ),
			)
		);
		wp_register_style( 'mia-con-foto', MIA_CORE_URL . 'assets/css/con-foto.css', array(), Blocchi::versione( 'assets/css/con-foto.css' ) );
		wp_style_add_data( 'mia-con-foto', 'path', MIA_CORE_DIR . 'assets/css/con-foto.css' );
	}

	/**
	 * Link con la foto. Nei progetti segue l'ordine scelto e dopo l'ultimo riparte dal primo.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function vicino( string $html, array $blocco ): string {
		$a = $blocco['attrs'];
		if ( ! str_contains( $a['className'] ?? '', 'is-style-con-foto' ) || ! is_singular() ) {
			return $html;
		}
		$tipo  = 'previous' === ( $a['type'] ?? 'next' ) ? 'previous' : 'next';
		$altro = Contenuti::PROGETTO === get_post_type() ? self::progetto( 'previous' === $tipo ? -1 : 1 ) : get_adjacent_post( false, '', 'previous' === $tipo );
		if ( ! $altro instanceof \WP_Post ) {
			return '';
		}
		wp_enqueue_style( 'mia-con-foto' );
		$tag    = new \WP_HTML_Tag_Processor( $html );
		$classe = $tag->next_tag() ? (string) $tag->get_attribute( 'class' ) : '';
		$foto   = get_the_post_thumbnail( $altro, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		return sprintf(
			'<div class="%1$s"><a href="%2$s" rel="%3$s"><span class="post-navigation-link__label">%4$s</span><span class="post-navigation-link__title">%5$s</span>%6$s</a></div>',
			esc_attr( $classe ? $classe : "post-navigation-link-{$tipo} wp-block-post-navigation-link is-style-con-foto" ),
			esc_url( (string) get_permalink( $altro ) ),
			'previous' === $tipo ? 'prev' : 'next',
			esc_html( $a['label'] ?? ( 'previous' === $tipo ? __( 'Precedente', 'mia-core' ) : __( 'Successivo', 'mia-core' ) ) ),
			esc_html( wp_strip_all_tags( get_the_title( $altro ) ) ),
			$foto
		);
	}

	/**
	 * Il progetto vicino nell'ordine dell'elenco.
	 *
	 * @param int $passo 1 per il successivo, -1 per il precedente.
	 */
	private static function progetto( int $passo ): ?\WP_Post {
		$tutti = Contenuti::progetti();
		$qui   = array_search( (int) get_the_ID(), wp_list_pluck( $tutti, 'ID' ), true );
		$n     = count( $tutti );
		return false === $qui || $n < 2 ? null : $tutti[ ( $qui + $passo + $n ) % $n ];
	}

	/**
	 * La striscia di foto si scorre anche da tastiera.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function striscia( string $html, array $blocco ): string {
		if ( ! str_contains( $blocco['attrs']['className'] ?? '', 'is-style-striscia' ) ) {
			return $html;
		}
		$tag = new \WP_HTML_Tag_Processor( $html );
		if ( $tag->next_tag() ) {
			$tag->set_attribute( 'tabindex', '0' );
			$tag->set_attribute( 'role', 'group' );
			$tag->set_attribute( 'aria-label', __( 'Fotografie, scorri in orizzontale', 'mia-core' ) );
		}
		return $tag->get_updated_html();
	}
}
