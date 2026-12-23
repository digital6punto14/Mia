<?php
/**
 * Copertine: grandezza del titolo, foto e punto focale della singola pagina.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Come nel progetto originale: i titoli brevi sono enormi, quelli lunghi più piccoli.
 */
final class Copertine {

	public const META = 'mia_copertina';

	/** Foto scelta per la copertina che si sta mostrando. */
	private static int $foto = 0;

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_filter( 'render_block_core/post-title', array( self::class, 'misura' ), 10, 2 );
		add_action( 'init', array( self::class, 'registra' ) );
		add_filter( 'render_block_data', array( self::class, 'prepara' ), 10, 3 );
		add_filter( 'render_block_core/cover', array( self::class, 'chiudi' ), 10, 2 );
		add_filter( 'post_thumbnail_id', array( self::class, 'scambia' ), 10, 2 );
	}

	/**
	 * La scelta della pagina: foto in evidenza, un'altra foto o il cielo, con il punto focale.
	 */
	public static function registra(): void {
		foreach ( array( 'page', 'post', Contenuti::PROGETTO ) as $tipo ) {
			register_post_meta(
				$tipo,
				self::META,
				array(
					'type'              => 'object',
					'single'            => true,
					'default'           => array(),
					'show_in_rest'      => array(
						'schema' => array(
							'type'                 => 'object',
							'additionalProperties' => false,
							'properties'           => array(
								'tipo' => array(
									'type' => 'string',
									'enum' => array( '', 'foto', 'cielo' ),
								),
								'foto' => array( 'type' => 'integer' ),
								'x'    => array( 'type' => 'number' ),
								'y'    => array( 'type' => 'number' ),
							),
						),
					),
					'sanitize_callback' => array( self::class, 'pulisci' ),
					'auth_callback'     => static fn( $ok, $chiave, $id ) => current_user_can( 'edit_post', $id ),
				)
			);
		}
	}

	/**
	 * Pulisce la scelta.
	 *
	 * @param mixed $valore Valore.
	 */
	public static function pulisci( mixed $valore ): array {
		$v     = is_array( $valore ) ? $valore : array();
		$esito = array();
		if ( in_array( $v['tipo'] ?? '', array( 'foto', 'cielo' ), true ) ) {
			$esito['tipo'] = $v['tipo'];
		}
		if ( ! empty( $v['foto'] ) ) {
			$esito['foto'] = absint( $v['foto'] );
		}
		if ( isset( $v['x'], $v['y'] ) && is_numeric( $v['x'] ) && is_numeric( $v['y'] ) ) {
			$esito['x'] = max( 0, min( 1, (float) $v['x'] ) );
			$esito['y'] = max( 0, min( 1, (float) $v['y'] ) );
		}
		return $esito;
	}

	/**
	 * Vero per la copertina del template, che usa l'immagine in evidenza della pagina aperta.
	 *
	 * @param array $blocco Blocco.
	 */
	private static function del_template( array $blocco ): bool {
		return 'core/cover' === ( $blocco['blockName'] ?? '' ) && ! empty( $blocco['attrs']['useFeaturedImage'] ) && is_singular() && ( ! in_the_loop() || get_the_ID() === get_queried_object_id() );
	}

	/**
	 * Applica la scelta alla copertina.
	 *
	 * @param array          $blocco Blocco.
	 * @param array          $origine Blocco originale.
	 * @param \WP_Block|null $padre  Blocco che lo contiene.
	 */
	public static function prepara( array $blocco, array $origine, ?\WP_Block $padre ): array {
		if ( ! self::del_template( $blocco ) || ( $padre && 'core/post-template' === $padre->name ) ) {
			return $blocco;
		}
		$scelta = self::pulisci( get_post_meta( get_queried_object_id(), self::META, true ) );
		if ( 'cielo' === ( $scelta['tipo'] ?? '' ) ) {
			$blocco['attrs']['useFeaturedImage'] = false;
			return $blocco;
		}
		if ( 'foto' === ( $scelta['tipo'] ?? '' ) && ! empty( $scelta['foto'] ) ) {
			self::$foto = $scelta['foto'];
		}
		if ( isset( $scelta['x'] ) ) {
			$blocco['attrs']['focalPoint'] = array(
				'x' => $scelta['x'],
				'y' => $scelta['y'],
			);
		}
		return $blocco;
	}

	/**
	 * Finita la copertina, l'immagine in evidenza torna quella vera.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function chiudi( string $html, array $blocco ): string {
		if ( ! empty( $blocco['attrs']['useFeaturedImage'] ) ) {
			self::$foto = 0;
		}
		// La foto dell'elenco notizie sta nel template: WordPress non ne conosce le misure e non le dà la precedenza.
		if ( is_home() && str_contains( $blocco['attrs']['className'] ?? '', 'is-style-casa' ) ) {
			$tag = new \WP_HTML_Tag_Processor( $html );
			if ( $tag->next_tag( 'img' ) && null === $tag->get_attribute( 'fetchpriority' ) ) {
				$tag->set_attribute( 'fetchpriority', 'high' );
				return $tag->get_updated_html();
			}
		}
		return $html;
	}

	/**
	 * La foto scelta al posto di quella in evidenza, solo dentro la copertina.
	 *
	 * @param int|false          $id   Immagine in evidenza.
	 * @param int|\WP_Post|null $post Contenuto.
	 */
	public static function scambia( int|false $id, mixed $post ): int|false {
		$post = get_post( $post );
		return self::$foto && $post && get_queried_object_id() === $post->ID ? self::$foto : $id;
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
