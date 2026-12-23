<?php
/**
 * Dati pubblici del sito: un solo servizio per REST, abilities e schema.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Solo contenuti pubblicati e visibili nelle pagine.
 */
final class Dati {

	/**
	 * L'associazione e i suoi contatti.
	 */
	public static function associazione(): array {
		$i = Impostazioni::tutte();
		$a = $i['associazione'];
		return array(
			'nome'           => $a['nome'],
			'descrizione'    => $a['descrizione'],
			'codice_fiscale' => $i['donazioni']['cf'],
			'email'          => $a['email'],
			'telefono'       => Collegamenti::telefono( $a['telefono'] ),
			'indirizzo'      => array(
				'via'       => $a['indirizzo'],
				'cap'       => $a['cap'],
				'citta'     => $a['citta'],
				'provincia' => strtoupper( $a['provincia'] ),
				'paese'     => 'IT',
			),
			'sito'           => home_url( '/' ),
			'profili'        => array_values( array_filter( array( $a['facebook'], $a['x'], $a['youtube'], $a['linkedin'] ) ) ),
		);
	}

	/**
	 * Le uscite serali delle Unità di strada.
	 */
	public static function serate(): array {
		return array(
			'frase'  => Impostazioni::frase_serate(),
			'uscite' => array_map(
				static fn( array $s ): array => array(
					'giorno' => $s['nome'],
					'zona'   => $s['zona'],
				),
				Impostazioni::serate()
			),
		);
	}

	/**
	 * Modi per aiutare: donare, 5×1000, diventare volontario.
	 */
	public static function aiutare(): array {
		$i = Impostazioni::tutte();
		$d = $i['donazioni'];
		return array(
			'pagina'         => home_url( '/#aiutaci' ),
			'paypal'         => self::paypal(),
			'bonifico'       => array(
				'intestato' => $d['intestato'],
				'banca'     => $d['banca'],
				'iban'      => $d['iban'],
			),
			'cinquepermille' => array( 'codice_fiscale' => $d['cf'] ),
			'volontariato'   => array(
				'candidature_aperte' => $i['candidature']['aperte'],
				'url'                => Impostazioni::indirizzo_candidature(),
			),
		);
	}

	/**
	 * Indirizzo per donare con PayPal.
	 */
	public static function paypal(): string {
		$codice = (string) Impostazioni::valore( 'donazioni', 'paypal' );
		return '' === $codice ? '' : 'https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=' . rawurlencode( $codice );
	}

	/**
	 * Progetti, nell'ordine del sito.
	 *
	 * @param array $arg Quanti.
	 */
	public static function progetti( array $arg = array() ): array {
		return array_map(
			static fn( \WP_Post $p ): array => self::scheda( $p ) + array(
				'periodo' => Campi::testo( 'gt_project_date', $p->ID ),
				'partner' => Campi::testo( 'gt_client_name', $p->ID ),
			),
			Contenuti::progetti( array(), array(), self::quanti( $arg ) )
		);
	}

	/**
	 * Notizie, dalla più recente.
	 *
	 * @param array $arg Filtri: categoria (slug), quanti.
	 */
	public static function notizie( array $arg = array() ): array {
		$query = array(
			'numberposts'  => self::quanti( $arg ),
			'post_status'  => 'publish',
			'has_password' => false,
		);
		if ( ! empty( $arg['categoria'] ) ) {
			$query['category_name'] = sanitize_title( (string) $arg['categoria'] );
		}
		return array_map(
			static fn( \WP_Post $p ): array => self::scheda( $p ) + array(
				'data'      => (string) get_the_date( 'Y-m-d', $p ),
				'categorie' => array_map( array( self::class, 'testo' ), wp_get_post_categories( $p->ID, array( 'fields' => 'names' ) ) ),
			),
			get_posts( $query )
		);
	}

	/**
	 * Ricerca nei contenuti pubblici.
	 *
	 * @param string $testo  Testo cercato.
	 * @param int    $quanti Quanti risultati.
	 */
	public static function cerca( string $testo, int $quanti = 10 ): array {
		$testo = sanitize_text_field( $testo );
		if ( mb_strlen( $testo ) < 2 ) {
			return array();
		}
		return array_map(
			static fn( \WP_Post $p ): array => array( 'tipo' => self::testo( (string) get_post_type_object( $p->post_type )?->labels->singular_name ) ) + self::scheda( $p ),
			get_posts(
				array(
					'post_type'    => array( 'page', 'post', Contenuti::PROGETTO ),
					'post_status'  => 'publish',
					'has_password' => false,
					's'            => $testo,
					'numberposts'  => max( 1, min( 50, $quanti ) ),
					'orderby'      => 'relevance',
				)
			)
		);
	}

	/**
	 * Voce comune a tutti gli elenchi.
	 *
	 * @param \WP_Post $p Contenuto.
	 */
	private static function scheda( \WP_Post $p ): array {
		$descrizione = trim( $p->post_excerpt );
		if ( '' === $descrizione ) {
			$descrizione = trim( (string) get_post_meta( $p->ID, '_yoast_wpseo_metadesc', true ) );
		}
		if ( '' === $descrizione ) {
			// Gli stessi primi periodi che si leggono negli elenchi, senza caricare i blocchi.
			$descrizione = wp_trim_words( (string) preg_replace( '#</(p|h\d|li|div)>|<br\s*/?>#', '$0 ', excerpt_remove_blocks( $p->post_content ) ), 30 );
		}
		return array(
			'id'          => $p->ID,
			'titolo'      => self::testo( get_the_title( $p ) ),
			'descrizione' => self::testo( $descrizione ),
			'url'         => (string) get_permalink( $p ),
		);
	}

	/**
	 * Testo semplice.
	 *
	 * @param string $html Testo con entità o tag.
	 */
	public static function testo( string $html ): string {
		return trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
	}

	/**
	 * Quanti elementi, tra 1 e 50.
	 *
	 * @param array $arg Argomenti.
	 */
	private static function quanti( array $arg ): int {
		return isset( $arg['quanti'] ) ? max( 1, min( 50, (int) $arg['quanti'] ) ) : 20;
	}
}
