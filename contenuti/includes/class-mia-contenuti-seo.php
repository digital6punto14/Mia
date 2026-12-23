<?php
/**
 * Yoast SEO: impostazioni, titoli e descrizioni approvati nella fase 0.
 *
 * @package MiaContenuti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Si scrive solo ciò che è vuoto, a meno di riscrivere tutto.
 */
final class Mia_Contenuti_Seo {

	/**
	 * Titolo, descrizione e tipo di pagina.
	 */
	private static function testi(): array {
		return array(
			'home'                             => array( 'MIA Milano in Azione ODV, accanto ai senza dimora', 'Dal 2012 i volontari di MIA aiutano le persone senza dimora a Milano, tre sere a settimana. Dona, diventa volontario o porta una coperta.', '' ),
			'notizie'                          => array( 'Notizie ed eventi di MIA Milano in Azione', 'Raccolte, serate, appelli e rassegna stampa di MIA Milano in Azione, dal 2013 a oggi.', '' ),
			'page-amici'                       => array( 'Sostenitori e partner di MIA Milano in Azione', 'Le aziende, i club e le associazioni che sostengono MIA e il suo lavoro con le persone senza dimora di Milano.', '' ),
			'page-organi-e-documenti'          => array( 'Organi e documenti di MIA Milano in Azione', 'Consiglio direttivo, comitato etico, atto costitutivo e statuto di MIA Milano in Azione ODV.', 'AboutPage' ),
			'portfolio-rivestimi'              => array( 'Rivestimi, guardaroba per i senza dimora', 'Vestiti puliti e in buono stato portati direttamente in strada, a chi ne ha bisogno subito.', '' ),
			'portfolio-cucina-mia'             => array( 'Cucina MIA, pasti per i senza dimora', 'Panini, biscotti e tè ogni sera, e il progetto di una cucina solidale per le stagioni più fredde.', '' ),
			'portfolio-sostegnouds'            => array( 'Unità di strada a Milano, MIA', 'Tre sere a settimana i volontari di MIA portano aiuti e ascolto a chi vive in strada. Come funziona e quanto costa.', '' ),
			'portfolio-the-shelter-box'        => array( 'The Moving Shelter, rifugio di cartone', 'Una borsa che diventa scatola, tavolo, sedia e letto: il rifugio di cartone di MIA per chi dorme in strada.', '' ),
			'portfolio-formazioneristorazione' => array( 'Corso di ristorazione per il reinserimento, MIA', 'Il corso professionale del 2018 per rimettere in gioco persone in percorsi di assistenza.', '' ),
			'portfolio-gruppoama'              => array( 'Gruppo AMA al lavoro, auto-mutuo aiuto', 'Un gruppo di auto-mutuo aiuto con il Centro Aiuto della Stazione Centrale e le biblioteche di Milano.', '' ),
			// Due coppie di notizie hanno lo stesso titolo: qui si distinguono per anno.
			'post-allertafreddo_gennaio2018'   => array( 'Allerta freddo, gennaio 2018 | MIA', '', '' ),
			'post-lamiacenadinatale2015'       => array( 'La MIA cena di Natale 2015 | MIA', '', '' ),
			'page-privacyweb'                  => array( '', 'Come MIA Milano in Azione tratta i dati personali di chi naviga nel sito.', '' ),
			'page-informativa-sulla-privacy-web' => array( '', 'Informativa sulla privacy del sito di MIA Milano in Azione.', '' ),
			'page-privacyselezionevolontari'   => array( '', 'Come MIA Milano in Azione tratta i dati personali di chi si candida come volontario.', '' ),
			'portfolio-lamiaterra'             => array( 'La MIA terra, orto biologico solidale', 'Un orto biologico a Bollate che dal 2014 al 2016 ha dato lavoro a persone in grave difficoltà.', '' ),
		);
	}

	/**
	 * Vero se Yoast SEO è attivo.
	 */
	public static function attivo(): bool {
		return class_exists( 'WPSEO_Options' ) && function_exists( 'YoastSEO' );
	}

	/**
	 * Titolo, descrizione e visibilità di un contenuto.
	 *
	 * @param string $chiave   Contenuto.
	 * @param int    $id       ID.
	 * @param bool   $riscrivi Vero per sostituire ciò che c'è.
	 */
	public static function contenuto( string $chiave, int $id, bool $riscrivi ): void {
		if ( ! self::attivo() || ! $id ) {
			return;
		}
		$t    = self::testi()[ $chiave ] ?? array( '', '', '' );
		$meta = array(
			'_yoast_wpseo_title'               => $t[0],
			'_yoast_wpseo_metadesc'            => $t[1],
			'_yoast_wpseo_schema_page_type'    => $t[2],
			// Pagine che si raggiungono solo dopo un modulo: fuori dai motori di ricerca.
			'_yoast_wpseo_meta-robots-noindex' => in_array( $chiave, array( 'page-grazie', 'page-chiusura-candidature' ), true ) ? '1' : '',
		);
		foreach ( array_filter( $meta ) as $nome => $valore ) {
			if ( $riscrivi || '' === (string) get_post_meta( $id, $nome, true ) ) {
				update_post_meta( $id, $nome, wp_slash( $valore ) );
			}
		}
		// Yoast tiene una copia di titoli e indirizzi: si aggiorna senza cambiare la data di modifica.
		try {
			$copie = YoastSEO()->classes->get( 'Yoast\\WP\\SEO\\Repositories\\Indexable_Repository' );
			$copia = $copie->find_by_id_and_type( $id, 'post', false );
			YoastSEO()->classes->get( 'Yoast\\WP\\SEO\\Builders\\Indexable_Builder' )->build_for_id_and_type( $id, 'post', $copia );
		} catch ( Throwable $e ) {
			// Yoast la rifà da solo alla prossima modifica.
			unset( $e );
		}
	}

	/**
	 * Impostazioni generali.
	 *
	 * @param int $foto Immagine per i social.
	 */
	public static function impostazioni( int $foto ): void {
		$logo    = (int) get_theme_mod( 'custom_logo' );
		$url     = $foto ? (string) wp_get_attachment_url( $foto ) : '';
		$opzioni = array(
			'separator'                      => 'sc-pipe',
			'breadcrumbs-enable'             => true,
			'breadcrumbs-sep'                => '/',
			'breadcrumbs-home'               => 'Home',
			'breadcrumbs-archiveprefix'      => '',
			'breadcrumbs-display-blog-page'  => true,
			'title-page'                     => '%%title%% %%page%% %%sep%% %%sitename%%',
			'title-post'                     => '%%title%% %%page%% %%sep%% MIA',
			'metadesc-post'                  => '%%excerpt%%',
			'title-portfolio'                => '%%title%% %%page%% %%sep%% MIA',
			'metadesc-portfolio'             => '%%excerpt%%',
			'title-ptarchive-portfolio'      => 'Progetti per i senza dimora a Milano, MIA',
			'metadesc-ptarchive-portfolio'   => 'Guardaroba itinerante, cucina solidale, rifugi di cartone, formazione: i progetti di MIA per chi vive in strada a Milano.',
			'bctitle-ptarchive-portfolio'    => 'Idee & progetti',
			'schema-page-type-portfolio'     => 'WebPage',
			'schema-article-type-portfolio'  => 'None',
			'schema-article-type-post'       => 'Article',
			'title-tax-category'             => '%%term_title%% %%page%% %%sep%% %%sitename%%',
			'metadesc-tax-category'          => '%%term_title%% di MIA Milano in Azione, dal 2013 a oggi.',
			'title-search-wpseo'             => 'Ricerca: %%searchphrase%% %%page%% %%sep%% %%sitename%%',
			'title-404-wpseo'                => 'Pagina non trovata %%sep%% %%sitename%%',
			'disable-author'                 => true,
			'disable-date'                   => true,
			'disable-post_format'            => true,
			'disable-attachment'             => true,
			'noindex-tax-post_tag'           => true,
			'company_or_person'              => 'company',
			'company_name'                   => 'MIA Milano in Azione ODV',
			'company_alternate_name'         => 'MIA',
			'website_name'                   => 'MIA Milano in Azione',
			'company_logo'                   => $logo ? (string) wp_get_attachment_url( $logo ) : '',
			'company_logo_id'                => $logo,
			'opengraph'                      => true,
			'twitter'                        => true,
			'og_default_image'               => $url,
			'og_default_image_id'            => $foto,
			'enable_xml_sitemap'             => true,
		);
		foreach ( $opzioni as $chiave => $valore ) {
			WPSEO_Options::set( $chiave, $valore );
		}
	}

	/**
	 * Immagine per i social nelle pagine senza una foto in evidenza.
	 *
	 * @param int[] $pagine Pagine.
	 * @param int   $foto   Immagine.
	 */
	public static function condivisione( array $pagine, int $foto ): void {
		$url = $foto ? (string) wp_get_attachment_url( $foto ) : '';
		foreach ( array_filter( $url ? $pagine : array() ) as $id ) {
			foreach ( array( 'opengraph', 'twitter' ) as $rete ) {
				if ( '' === (string) get_post_meta( $id, "_yoast_wpseo_$rete-image", true ) ) {
					update_post_meta( $id, "_yoast_wpseo_$rete-image", esc_url_raw( $url ) );
					update_post_meta( $id, "_yoast_wpseo_$rete-image-id", $foto );
				}
			}
		}
	}

	/**
	 * Pagine scelte per llms.txt. In un colpo solo e prima di accenderlo: Yoast riscrive il file a ogni modifica.
	 *
	 * @param array $id ID dei contenuti, per chiave.
	 */
	public static function llms( array $id ): void {
		$altre = array( 'notizie', 'page-amici', 'portfolio-sostegnouds', 'portfolio-rivestimi', 'portfolio-cucina-mia', 'portfolio-the-shelter-box', 'post-5x1000_2017' );
		update_option(
			'wpseo_llmstxt',
			array(
				'llms_txt_selection_mode' => 'manual',
				'about_us_page'           => (int) ( $id['page-organi-e-documenti'] ?? 0 ),
				'contact_page'            => (int) ( $id['home'] ?? 0 ),
				'privacy_policy_page'     => (int) ( $id['page-privacyweb'] ?? 0 ),
				'other_included_pages'    => array_values( array_filter( array_map( static fn( $c ) => (int) ( $id[ $c ] ?? 0 ), $altre ) ) ),
			) + (array) get_option( 'wpseo_llmstxt', array() )
		);
		WPSEO_Options::set( 'enable_llms_txt', true );
	}
}
