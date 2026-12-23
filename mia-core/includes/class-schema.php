<?php
/**
 * Estende lo schema di Yoast SEO. Non stampa dati strutturati propri.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Solo informazioni visibili nel sito.
 */
final class Schema {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_filter( 'wpseo_schema_organization', array( self::class, 'associazione' ) );
		add_filter( 'wpseo_schema_webpage', array( self::class, 'elenco' ), 11 );
		add_filter( 'wpseo_schema_article', array( self::class, 'articolo' ), 11, 2 );
		add_filter( 'wpseo_schema_needs_author', '__return_false' );
	}

	/**
	 * MIA: organizzazione non profit, con i dati di Impostazioni sito.
	 *
	 * @param array $dati Organizzazione di Yoast.
	 */
	public static function associazione( $dati ): array {
		$dati                = (array) $dati;
		$a                   = Dati::associazione();
		$dati['@type']       = array( 'Organization', 'NGO' );
		$dati['legalName']   = $a['nome'];
		$dati['description'] = $a['descrizione'];
		$dati['taxID']       = $a['codice_fiscale'];
		$dati['email']       = $a['email'];
		$dati['telephone']   = $a['telefono'];
		$dati['address']     = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $a['indirizzo']['via'],
				'postalCode'      => $a['indirizzo']['cap'],
				'addressLocality' => $a['indirizzo']['citta'],
				'addressRegion'   => $a['indirizzo']['provincia'],
				'addressCountry'  => $a['indirizzo']['paese'],
			)
		);
		$dati['sameAs']      = array_values( array_unique( array_merge( (array) ( $dati['sameAs'] ?? array() ), $a['profili'] ) ) );
		if ( Dati::paypal() ) {
			$dati['potentialAction'] = array(
				'@type'  => 'DonateAction',
				'name'   => __( 'Dona tramite PayPal', 'mia-core' ),
				'target' => Dati::paypal(),
			);
		}
		return array_filter( $dati );
	}

	/**
	 * Gli elenchi di progetti e notizie, con ciò che la pagina mostra.
	 *
	 * @param array $dati Pagina di Yoast.
	 */
	public static function elenco( $dati ): array {
		$dati = (array) $dati;
		if ( ! is_home() && ! is_post_type_archive( Contenuti::PROGETTO ) && ! is_category() ) {
			return $dati;
		}
		$voci = array();
		foreach ( (array) $GLOBALS['wp_query']->posts as $n => $p ) {
			$voci[] = array(
				'@type'    => 'ListItem',
				'position' => $n + 1,
				'name'     => Dati::testo( get_the_title( $p ) ),
				'url'      => (string) get_permalink( $p ),
			);
		}
		if ( $voci ) {
			$dati['mainEntity'] = array(
				'@type'           => 'ItemList',
				'numberOfItems'   => count( $voci ),
				'itemListElement' => $voci,
			);
		}
		return $dati;
	}

	/**
	 * Le notizie sono pubblicate da MIA: il sito non mostra gli autori.
	 *
	 * @param array  $dati     Articolo di Yoast.
	 * @param object $contesto Contesto di Yoast.
	 */
	public static function articolo( $dati, $contesto ): array {
		$dati = (array) $dati;
		if ( isset( $contesto->site_url ) ) {
			$dati['author'] = array( '@id' => $contesto->site_url . '#organization' );
		}
		return $dati;
	}
}
