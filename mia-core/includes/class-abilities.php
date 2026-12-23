<?php
/**
 * Abilities in sola lettura per gli agenti AI.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Adattatori del servizio Dati: nessuna scrive nulla.
 */
final class Abilities {

	private const CATEGORIA = 'mia';

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'wp_abilities_api_categories_init', array( self::class, 'categoria' ) );
		add_action( 'wp_abilities_api_init', array( self::class, 'registra' ) );
	}

	/**
	 * Categoria.
	 */
	public static function categoria(): void {
		wp_register_ability_category(
			self::CATEGORIA,
			array(
				'label'       => __( 'MIA Milano in Azione', 'mia-core' ),
				'description' => __( 'Informazioni pubbliche del sito di MIA, in sola lettura.', 'mia-core' ),
			)
		);
	}

	/**
	 * Registra le abilities.
	 */
	public static function registra(): void {
		$testo  = array( 'type' => 'string' );
		$testi  = array(
			'type'  => 'array',
			'items' => $testo,
		);
		$scheda = array(
			'id'          => array( 'type' => 'integer' ),
			'titolo'      => $testo,
			'descrizione' => $testo,
			'url'         => array(
				'type'   => 'string',
				'format' => 'uri',
			),
		);
		$quanti = array(
			'type'        => 'integer',
			'minimum'     => 1,
			'maximum'     => 50,
			'default'     => 20,
			'description' => __( 'Quanti elementi restituire.', 'mia-core' ),
		);

		self::ability(
			'get-association',
			__( 'Associazione e contatti', 'mia-core' ),
			__( 'Nome, descrizione, codice fiscale, email, telefono, sede e profili social di MIA.', 'mia-core' ),
			array(),
			array(
				'type'       => 'object',
				'properties' => array(
					'nome'           => $testo,
					'descrizione'    => $testo,
					'codice_fiscale' => $testo,
					'email'          => $testo,
					'telefono'       => $testo,
					'indirizzo'      => array(
						'type'       => 'object',
						'properties' => array(
							'via'       => $testo,
							'cap'       => $testo,
							'citta'     => $testo,
							'provincia' => $testo,
							'paese'     => $testo,
						),
					),
					'sito'           => $testo,
					'profili'        => $testi,
				),
			),
			static fn() => Dati::associazione()
		);
		self::ability(
			'list-outings',
			__( 'Uscite serali', 'mia-core' ),
			__( 'Giorni e zone di Milano in cui escono le Unità di strada.', 'mia-core' ),
			array(),
			array(
				'type'       => 'object',
				'properties' => array(
					'frase'  => $testo,
					'uscite' => self::elenco(
						array(
							'giorno' => $testo,
							'zona'   => $testo,
						)
					),
				),
			),
			static fn() => Dati::serate()
		);
		self::ability(
			'get-ways-to-help',
			__( 'Modi per aiutare', 'mia-core' ),
			__( 'Donazione con PayPal o bonifico, 5×1000 e candidatura come volontario.', 'mia-core' ),
			array(),
			array(
				'type'       => 'object',
				'properties' => array(
					'pagina'         => $testo,
					'paypal'         => $testo,
					'bonifico'       => array(
						'type'       => 'object',
						'properties' => array(
							'intestato' => $testo,
							'banca'     => $testo,
							'iban'      => $testo,
						),
					),
					'cinquepermille' => array(
						'type'       => 'object',
						'properties' => array( 'codice_fiscale' => $testo ),
					),
					'volontariato'   => array(
						'type'       => 'object',
						'properties' => array(
							'candidature_aperte' => array( 'type' => 'boolean' ),
							'url'                => $testo,
						),
					),
				),
			),
			static fn() => Dati::aiutare()
		);
		self::ability(
			'list-projects',
			__( 'Progetti', 'mia-core' ),
			__( 'Progetti di MIA, con periodo e partner.', 'mia-core' ),
			array( 'quanti' => $quanti ),
			self::elenco(
				$scheda + array(
					'periodo' => $testo,
					'partner' => $testo,
				)
			),
			static fn( $i ) => Dati::progetti( (array) $i )
		);
		self::ability(
			'list-news',
			__( 'Notizie', 'mia-core' ),
			__( 'Notizie ed eventi, dal più recente. Si possono filtrare per categoria.', 'mia-core' ),
			array(
				'categoria' => array(
					'type'        => 'string',
					'description' => __( 'Slug della categoria: news o eventi.', 'mia-core' ),
				),
				'quanti'    => $quanti,
			),
			self::elenco(
				$scheda + array(
					'data'      => array(
						'type'   => 'string',
						'format' => 'date',
					),
					'categorie' => $testi,
				)
			),
			static fn( $i ) => Dati::notizie( (array) $i )
		);
		self::ability(
			'search-content',
			__( 'Ricerca nel sito', 'mia-core' ),
			__( 'Cerca nelle pagine, nelle notizie e nei progetti pubblicati.', 'mia-core' ),
			array(
				'q'      => array(
					'type'        => 'string',
					'minLength'   => 2,
					'description' => __( 'Testo da cercare.', 'mia-core' ),
				),
				'quanti' => array_merge( $quanti, array( 'default' => 10 ) ),
			),
			self::elenco( array( 'tipo' => $testo ) + $scheda ),
			static fn( $i ) => Dati::cerca( (string) ( $i['q'] ?? '' ), (int) ( $i['quanti'] ?? 10 ) ),
			array( 'q' )
		);
	}

	/**
	 * Schema di un elenco.
	 *
	 * @param array $proprieta Proprietà di ogni voce.
	 */
	private static function elenco( array $proprieta ): array {
		return array(
			'type'  => 'array',
			'items' => array(
				'type'       => 'object',
				'properties' => $proprieta,
			),
		);
	}

	/**
	 * Registra una ability in sola lettura.
	 *
	 * @param string   $nome         Nome.
	 * @param string   $etichetta    Etichetta.
	 * @param string   $descrizione  Descrizione.
	 * @param array    $ingresso     Proprietà in ingresso.
	 * @param array    $uscita       Schema in uscita.
	 * @param callable $esegui       Lettura.
	 * @param array    $obbligatorie Proprietà obbligatorie.
	 */
	private static function ability( string $nome, string $etichetta, string $descrizione, array $ingresso, array $uscita, callable $esegui, array $obbligatorie = array() ): void {
		$arg = array(
			'label'               => $etichetta,
			'description'         => $descrizione,
			'category'            => self::CATEGORIA,
			'output_schema'       => $uscita,
			'execute_callback'    => $esegui,
			'permission_callback' => array( self::class, 'permesso' ),
			'meta'                => array(
				'show_in_rest' => true,
				'mcp'          => array(
					'public' => true,
					'type'   => 'tool',
				),
				'annotations'  => array(
					'readonly'    => true,
					'destructive' => false,
					'idempotent'  => true,
				),
			),
		);
		if ( $ingresso ) {
			$arg['input_schema'] = array(
				'type'                 => 'object',
				'properties'           => $ingresso,
				'additionalProperties' => false,
				'default'              => array(),
			);
			if ( $obbligatorie ) {
				$arg['input_schema']['required'] = $obbligatorie;
				unset( $arg['input_schema']['default'] );
			}
		}
		wp_register_ability( self::CATEGORIA . '/' . $nome, $arg );
	}

	/**
	 * Permesso: i dati sono già pubblici sul sito. Si può restringere con il filtro.
	 */
	public static function permesso(): bool {
		/**
		 * Chi può usare le abilities di MIA.
		 *
		 * @param bool $permesso Vero per tutti.
		 */
		return (bool) apply_filters( 'mia_core_permesso_abilities', true );
	}
}
