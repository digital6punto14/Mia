<?php
/**
 * REST in sola lettura: mia/v1.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Espone il servizio Dati. Sono gli stessi contenuti che si leggono sul sito.
 */
final class Rest {

	public const BASE = 'mia/v1';

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'rest_api_init', array( self::class, 'registra' ) );
	}

	/**
	 * Registra le rotte.
	 */
	public static function registra(): void {
		$quanti = array(
			'type'    => 'integer',
			'minimum' => 1,
			'maximum' => 50,
			'default' => 20,
		);
		$slug   = array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_title',
			'validate_callback' => 'rest_validate_request_arg',
		);
		self::rotta( '/associazione', static fn() => Dati::associazione() );
		self::rotta( '/serate', static fn() => Dati::serate() );
		self::rotta( '/aiutare', static fn() => Dati::aiutare() );
		self::rotta( '/progetti', static fn( \WP_REST_Request $r ) => Dati::progetti( $r->get_params() ), array( 'quanti' => $quanti ) );
		self::rotta(
			'/notizie',
			static fn( \WP_REST_Request $r ) => Dati::notizie( $r->get_params() ),
			array(
				'categoria' => $slug,
				'quanti'    => $quanti,
			)
		);
		self::rotta(
			'/ricerca',
			static fn( \WP_REST_Request $r ) => Dati::cerca( (string) $r['q'], (int) $r['quanti'] ),
			array(
				'q'      => array(
					'type'              => 'string',
					'required'          => true,
					'minLength'         => 2,
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => 'rest_validate_request_arg',
				),
				'quanti' => array_merge( $quanti, array( 'default' => 10 ) ),
			)
		);
	}

	/**
	 * Registra una rotta in sola lettura.
	 *
	 * @param string   $percorso  Percorso.
	 * @param callable $leggi     Lettura.
	 * @param array    $argomenti Argomenti.
	 */
	private static function rotta( string $percorso, callable $leggi, array $argomenti = array() ): void {
		register_rest_route(
			self::BASE,
			$percorso,
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => static fn( \WP_REST_Request $r ) => rest_ensure_response( $leggi( $r ) ),
				'permission_callback' => '__return_true', // Dati già pubblici sul sito.
				'args'                => $argomenti,
			)
		);
	}
}
