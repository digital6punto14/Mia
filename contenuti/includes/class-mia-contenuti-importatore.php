<?php
/**
 * Importazione a passi brevi: si può interrompere e riprendere.
 *
 * @package MiaContenuti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prima i file, poi i contenuti vuoti (per avere gli indirizzi), infine i testi e le impostazioni.
 */
final class Mia_Contenuti_Importatore {

	private const STATO = 'mia_contenuti_stato';
	private const FATTO = 'mia_contenuti_importati';

	/** Dati preparati dagli script del progetto. */
	private array $dati;

	/** Avanzamento. */
	private array $stato;

	/**
	 * Riprende da dove era rimasta, o comincia.
	 *
	 * @param bool $riscrivi Vero per riscrivere anche ciò che è già a blocchi.
	 * @param bool $nuova    Vero per ricominciare.
	 */
	public function __construct( bool $riscrivi, bool $nuova = true ) {
		$this->dati  = (array) json_decode( (string) file_get_contents( MIA_CONTENUTI_DIR . 'dati.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- File del plugin.
		$salvato     = get_option( self::STATO );
		$this->stato = ! $nuova && is_array( $salvato ) ? $salvato : array(
			'riscrivi'  => $riscrivi,
			'fase'      => 'media',
			'indice'    => 0,
			'id'        => array(),
			'toccati'   => array(),
			'creati'    => 0,
			'convertiti' => 0,
			'riscritti' => 0,
			'lasciati'  => 0,
			'a_blocchi' => array(),
			'avvisi'    => array(),
		);
	}

	/**
	 * Lavora per un certo tempo.
	 *
	 * @param int $secondi Tempo massimo, 0 senza limite.
	 */
	public function passo( int $secondi = 8 ): array {
		if ( ! post_type_exists( 'portfolio' ) || ! post_type_exists( 'mia_sostenitore' ) || 'mia-theme' !== get_template() ) {
			$this->stato['avvisi'] = array( __( 'Attiva prima il tema MIA e il plugin MIA Core.', 'mia-contenuti' ) );
			return $this->esito( true );
		}
		$fine = $secondi ? microtime( true ) + $secondi : INF;
		$fasi = array(
			'media'       => $this->dati['media'],
			'sostenitori' => $this->dati['sostenitori'],
			'contenuti'   => $this->dati['contenuti'],
			'testi'       => $this->dati['contenuti'],
			'opzioni'     => array( true ),
			'seo'         => $this->dati['contenuti'],
			'llms'        => array( true ),
		);
		$nomi = array_keys( $fasi );
		add_filter( 'pre_wp_unique_post_slug', array( self::class, 'slug_numerico' ), 10, 5 );
		while ( 'fine' !== $this->stato['fase'] && microtime( true ) < $fine ) {
			$fase = $this->stato['fase'];
			$i    = $this->stato['indice'];
			if ( ! isset( $fasi[ $fase ][ $i ] ) ) {
				$this->stato['fase']   = $nomi[ array_search( $fase, $nomi, true ) + 1 ] ?? 'fine';
				$this->stato['indice'] = 0;
				continue;
			}
			$this->{'fai_' . $fase}( $fasi[ $fase ][ $i ], $i );
			++$this->stato['indice'];
		}
		$finito = 'fine' === $this->stato['fase'];
		if ( $finito ) {
			delete_option( self::STATO );
			update_option( self::FATTO, time(), false );
			flush_rewrite_rules();
		} else {
			update_option( self::STATO, $this->stato, false );
		}
		return $this->esito( $finito );
	}

	/**
	 * La notizia /452/ deve tenere il suo indirizzo: WordPress lo cambierebbe in 452-2 a ogni salvataggio.
	 *
	 * @param string|null $scelto Indirizzo già scelto.
	 * @param string      $slug   Indirizzo chiesto.
	 * @param int         $id     Contenuto.
	 * @param string      $stato  Stato.
	 * @param string      $tipo   Post type.
	 */
	public static function slug_numerico( ?string $scelto, string $slug, int $id, string $stato, string $tipo ): ?string {
		if ( 'post' !== $tipo || ! ctype_digit( $slug ) ) {
			return $scelto;
		}
		$altro = get_page_by_path( $slug, OBJECT, 'post' );
		return ! $altro || $altro->ID === $id ? $slug : $scelto;
	}

	/**
	 * Riassunto per chi sta importando.
	 *
	 * @param bool $finito Finito.
	 */
	private function esito( bool $finito ): array {
		$totale = count( $this->dati['media'] ) + count( $this->dati['sostenitori'] ) + 3 * count( $this->dati['contenuti'] ) + 2;
		$prima  = array(
			'media'       => 0,
			'sostenitori' => count( $this->dati['media'] ),
			'contenuti'   => count( $this->dati['media'] ) + count( $this->dati['sostenitori'] ),
			'testi'       => count( $this->dati['media'] ) + count( $this->dati['sostenitori'] ) + count( $this->dati['contenuti'] ),
			'opzioni'     => $totale - 2 - count( $this->dati['contenuti'] ),
			'seo'         => $totale - 1 - count( $this->dati['contenuti'] ),
			'llms'        => $totale - 1,
			'fine'        => $totale,
		);
		return array(
			'finito'  => $finito,
			'fatti'   => $prima[ $this->stato['fase'] ] + $this->stato['indice'],
			'totale'  => $totale,
			'fase'    => $this->stato['fase'],
		) + array_intersect_key( $this->stato, array_flip( array( 'creati', 'convertiti', 'riscritti', 'lasciati', 'a_blocchi', 'avvisi' ) ) );
	}

	/**
	 * Vero se l'importazione è già stata fatta.
	 */
	public static function gia_fatta(): bool {
		return (bool) get_option( self::FATTO );
	}

	/**
	 * Un file.
	 *
	 * @param array $m File.
	 */
	private function fai_media( array $m ): void {
		$this->stato['id'][ $m['codice'] ] = Mia_Contenuti_Libreria::carica( $m, $this->stato['avvisi'] );
	}

	/**
	 * Un sostenitore, con il suo tipo.
	 *
	 * @param array $s Sostenitore.
	 * @param int   $i Posizione.
	 */
	private function fai_sostenitori( array $s, int $i ): void {
		$tipo    = $this->dati['tipi'][ $s['tipo'] ];
		$termine = term_exists( $s['tipo'], 'mia_tipo_sostenitore' );
		if ( ! $termine ) {
			$termine = wp_insert_term( $tipo['nome'], 'mia_tipo_sostenitore', array( 'slug' => $s['tipo'] ) );
		}
		$termine                               = is_wp_error( $termine ) ? 0 : (int) $termine['term_id'];
		$this->stato['id'][ $tipo['codice'] ] = $termine;
		$chiave                                = 'sostenitore:' . sanitize_title( $s['nome'] );
		$id                                    = Mia_Contenuti_Libreria::trova( $chiave, 'mia_sostenitore' );
		if ( $id && ! $this->stato['riscrivi'] ) {
			++$this->stato['lasciati'];
			return;
		}
		$nuovo = wp_insert_post(
			wp_slash(
				array(
					'ID'          => $id,
					'post_type'   => 'mia_sostenitore',
					'post_status' => 'publish',
					'post_title'  => $s['nome'],
					'menu_order'  => $i,
				)
			),
			true
		);
		if ( is_wp_error( $nuovo ) ) {
			$this->stato['avvisi'][] = $s['nome'] . ': ' . $nuovo->get_error_message();
			return;
		}
		++$this->stato[ $id ? 'riscritti' : 'creati' ];
		update_post_meta( $nuovo, Mia_Contenuti_Libreria::CHIAVE, $chiave );
		wp_set_object_terms( $nuovo, $termine, 'mia_tipo_sostenitore' );
		set_post_thumbnail( $nuovo, $this->stato['id'][ $s['logo'] ] );
		$this->campi(
			$nuovo,
			array(
				'sito'    => $s['sito'],
				'in_home' => $s['home'] ? 1 : 0,
			)
		);
	}

	/**
	 * Salva i campi ACF, o i metadati se ACF è spento.
	 *
	 * @param int   $id    Contenuto.
	 * @param array $campi Nome e valore.
	 */
	private function campi( int $id, array $campi ): void {
		foreach ( $campi as $nome => $valore ) {
			$campo = function_exists( 'acf_get_field' ) ? acf_get_field( $nome ) : false;
			if ( $campo ) {
				update_field( $campo['key'], $valore, $id );
			} else {
				update_post_meta( $id, $nome, wp_slash( $valore ) );
			}
		}
	}

	/**
	 * Trova o crea un contenuto. Il testo arriva dopo, quando ci sono tutti gli indirizzi.
	 *
	 * @param array $c Contenuto.
	 */
	private function fai_contenuti( array $c ): void {
		$id  = Mia_Contenuti_Libreria::trova( $c['chiave'], $c['tipo'] );
		$mio = (bool) $id;
		if ( ! $id ) {
			$pagina = get_page_by_path( $c['slug'], OBJECT, $c['tipo'] );
			$id     = $pagina ? $pagina->ID : 0;
		}
		$post = $id ? get_post( $id ) : null;
		if ( $post ) {
			$nuovo = ! empty( $c['vuota'] ) || '' === trim( $post->post_content );
			$scrivi = $this->stato['riscrivi'] || ( ! $mio && ( $nuovo || ! has_blocks( $post->post_content ) ) );
			$this->stato['id'][ $c['chiave'] ] = $id;
			if ( isset( $c['codice'] ) ) {
				$this->stato['id'][ $c['codice'] ] = $id;
			}
			if ( ! $scrivi ) {
				++$this->stato['lasciati'];
				if ( ! $mio ) {
					$this->stato['a_blocchi'][] = html_entity_decode( wp_strip_all_tags( $post->post_title ), ENT_QUOTES, 'UTF-8' );
				}
				return;
			}
			// La versione di prima resta tra le revisioni.
			if ( '' !== trim( $post->post_content ) ) {
				wp_save_post_revision( $id );
			}
			++$this->stato[ $mio || has_blocks( $post->post_content ) ? 'riscritti' : 'convertiti' ];
			$this->stato['toccati'][] = $c['chiave'];
			return;
		}
		$dati = array(
			'post_type'      => $c['tipo'],
			'post_name'      => $c['slug'],
			'post_title'     => $c['titolo'],
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		);
		if ( ! empty( $c['data'] ) ) {
			$dati['post_date'] = $c['data'];
		}
		$id = wp_insert_post( wp_slash( $dati ), true );
		if ( is_wp_error( $id ) ) {
			$this->stato['avvisi'][] = $c['titolo'] . ': ' . $id->get_error_message();
			return;
		}
		++$this->stato['creati'];
		$this->stato['toccati'][]          = $c['chiave'];
		$this->stato['id'][ $c['chiave'] ] = $id;
		if ( isset( $c['codice'] ) ) {
			$this->stato['id'][ $c['codice'] ] = $id;
		}
	}

	/**
	 * Testo, foto, categorie e campi di un contenuto creato o convertito.
	 *
	 * @param array $c Contenuto.
	 */
	private function fai_testi( array $c ): void {
		if ( ! in_array( $c['chiave'], $this->stato['toccati'], true ) ) {
			return;
		}
		$id   = (int) $this->stato['id'][ $c['chiave'] ];
		$dati = array(
			'ID'           => $id,
			'post_content' => empty( $c['vuota'] ) ? $this->testo( $c['chiave'] ) : '',
		);
		if ( ! empty( $c['riassunto'] ) && '' === get_post( $id )->post_excerpt ) {
			$dati['post_excerpt'] = $c['riassunto'];
		}
		if ( isset( $c['ordine'] ) ) {
			$dati['menu_order'] = $c['ordine'];
		}
		if ( 'page' === $c['tipo'] ) {
			$dati['post_title'] = $c['titolo'];
		}
		wp_update_post( wp_slash( $dati ) );
		update_post_meta( $id, Mia_Contenuti_Libreria::CHIAVE, wp_slash( $c['chiave'] ) );
		if ( array_key_exists( 'evidenza', $c ) ) {
			if ( $c['evidenza'] ) {
				set_post_thumbnail( $id, (int) $this->stato['id'][ $c['evidenza'] ] );
			} else {
				delete_post_thumbnail( $id );
			}
		}
		if ( ! empty( $c['copertina'] ) ) {
			if ( isset( $c['copertina']['foto'] ) ) {
				$c['copertina']['foto'] = (int) $this->stato['id'][ $c['copertina']['foto'] ];
			}
			update_post_meta( $id, 'mia_copertina', $c['copertina'] );
		}
		$this->campi( $id, $c['campi'] ?? array() );
		if ( ! empty( $c['categorie'] ) ) {
			$termini = array();
			foreach ( $c['categorie'] as $slug ) {
				$t = term_exists( $slug, 'category' );
				if ( ! $t ) {
					$t = wp_insert_term( ucfirst( $slug ), 'category', array( 'slug' => $slug ) );
				}
				if ( ! is_wp_error( $t ) ) {
					$termini[] = (int) $t['term_id'];
				}
			}
			wp_set_post_terms( $id, $termini, 'category' );
			wp_set_post_terms( $id, $c['tag'] ?? array(), 'post_tag' );
		}
	}

	/**
	 * Blocchi di un contenuto, con indirizzi e ID di questo sito.
	 *
	 * @param string $chiave Contenuto.
	 */
	private function testo( string $chiave ): string {
		$testo = trim( (string) file_get_contents( MIA_CONTENUTI_DIR . 'pagine/' . $chiave . '.html' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- File del plugin.
		$url   = array();
		foreach ( $this->dati['media'] as $m ) {
			$url[ $m['file'] ] = (string) wp_get_attachment_url( (int) $this->stato['id'][ $m['codice'] ] );
		}
		$testo = str_replace( 'https://u.mia', untrailingslashit( home_url() ), $testo );
		$testo = (string) preg_replace_callback( '#https://img\.mia/([\w./-]+)#', static fn( $m ) => $url[ $m[1] ] ?? $m[0], $testo );
		return (string) preg_replace_callback( '/\b77[012]0\d{3}\b/', fn( $m ) => (string) ( $this->stato['id'][ (int) $m[0] ] ?? $m[0] ), $testo );
	}

	/**
	 * Titolo e descrizione per i motori di ricerca, anche nei contenuti lasciati com'erano.
	 *
	 * @param array $c Contenuto.
	 */
	private function fai_seo( array $c ): void {
		Mia_Contenuti_Seo::contenuto( $c['chiave'], (int) ( $this->stato['id'][ $c['chiave'] ] ?? 0 ), $this->stato['riscrivi'] );
	}

	/**
	 * Le pagine per gli agenti AI, alla fine: Yoast scrive il file con gli indirizzi e i testi già pronti.
	 */
	private function fai_llms(): void {
		if ( Mia_Contenuti_Seo::attivo() && ( ! self::gia_fatta() || $this->stato['riscrivi'] ) ) {
			Mia_Contenuti_Seo::llms( $this->stato['id'] );
		}
	}

	/**
	 * Impostazioni del sito: solo la prima volta, o quando si riscrive.
	 */
	private function fai_opzioni(): void {
		$id = $this->stato['id'];
		if ( self::gia_fatta() && ! $this->stato['riscrivi'] ) {
			return;
		}
		update_option( 'blogname', 'MIA Milano in Azione ODV' );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id['home'] ?? 0 );
		update_option( 'page_for_posts', $id['notizie'] ?? 0 );
		update_option( 'wp_page_for_privacy_policy', $id['page-privacyweb'] ?? 0 );
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		if ( ! get_theme_mod( 'custom_logo' ) ) {
			$logo = Mia_Contenuti_Libreria::carica(
				array(
					'file'    => 'logo-mia.png',
					'origine' => 'logo-mia.png',
					'alt'     => 'MIA Milano in Azione',
				),
				$this->stato['avvisi']
			);
			set_theme_mod( 'custom_logo', $logo );
		}
		if ( Mia_Contenuti_Seo::attivo() ) {
			$foto = Mia_Contenuti_Libreria::carica(
				array(
					'file'    => 'condivisione.jpg',
					'origine' => 'mia-condivisione.jpg',
					'alt'     => 'Una persona di MIA di spalle, di notte, con il gilet rosso e una scatola di cartone a tracolla',
				),
				$this->stato['avvisi']
			);
			Mia_Contenuti_Seo::impostazioni( $foto );
			Mia_Contenuti_Seo::condivisione( array( $id['home'] ?? 0, $id['notizie'] ?? 0 ), $foto );
		} else {
			$this->stato['avvisi'][] = __( 'Yoast SEO non è attivo: titoli e descrizioni per i motori di ricerca non sono stati impostati.', 'mia-contenuti' );
		}
		$this->cookie();
		$this->newsletter();
		$this->duplicazione();
		$this->esempi();
	}

	/**
	 * Avviso dei cookie in italiano, con il rifiuto. Non tocca il collegamento all'account.
	 */
	private function cookie(): void {
		$ora = get_option( 'cookie_notice_options' );
		if ( ! class_exists( 'Cookie_Notice' ) ) {
			return;
		}
		$ora           = is_array( $ora ) ? $ora : array();
		$nuove         = array(
			'message_text' => 'Usiamo cookie tecnici e, solo se accetti, statistiche e video di YouTube. Puoi rifiutare: il sito funziona lo stesso.',
			'accept_text'  => 'Accetto',
			'refuse_text'  => 'Rifiuto',
			'refuse_opt'   => true,
			'on_scroll'    => false,
			'on_click'     => false,
			'see_more'     => true,
			'link_target'  => '_self',
			'position'     => 'bottom',
			'translate'    => false,
			'revoke_cookies' => true,
			'revoke_cookies_opt' => 'manual',
			'revoke_message_text' => 'Puoi cambiare la tua scelta quando vuoi.',
			'revoke_text'  => 'Cambia la scelta sui cookie',
			'colors'       => array(
				'text'        => '#f1f3fa',
				'button'      => '#c5302b',
				'bar'         => '#0b1026',
				'bar_opacity' => 100,
			),
			'see_more_opt' => array(
				'text'      => 'Informativa privacy',
				'link_type' => 'page',
				'id'        => (int) ( $this->stato['id']['page-privacyweb'] ?? 0 ),
				'link'      => '',
				'sync'      => false,
			),
		);
		update_option( 'cookie_notice_options', array_merge( $ora, $nuove ) );
	}

	/**
	 * Il modulo della newsletter: si crea solo se non ce n'è già uno. Il consenso non è mai già spuntato.
	 */
	private function newsletter(): void {
		if ( ! post_type_exists( 'mc4wp-form' ) ) {
			return;
		}
		$moduli = get_posts(
			array(
				'post_type'   => 'mc4wp-form',
				'post_status' => 'publish',
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( ! $moduli ) {
			$moduli = array(
				wp_insert_post(
					array(
						'post_type'    => 'mc4wp-form',
						'post_status'  => 'publish',
						'post_title'   => 'Newsletter',
						'post_content' => '<p><label>Nome<input type="text" name="FNAME" autocomplete="given-name" required></label></p><p><label>Cognome<input type="text" name="LNAME" autocomplete="family-name" required></label></p><p><label>Indirizzo e-mail<input type="email" name="EMAIL" autocomplete="email" required></label></p><p><label class="mia-consenso"><input type="checkbox" name="AGREE_TO_TERMS" value="1" required><span>Do il <a href="' . esc_url( home_url( '/informativa-sulla-privacy-web/' ) ) . '">consenso al trattamento dei miei dati personali</a></span></label></p><p><input type="submit" value="Iscriviti"></p>',
					)
				),
			);
		}
		if ( ! get_option( 'mc4wp_default_form_id' ) ) {
			update_option( 'mc4wp_default_form_id', (int) $moduli[0] );
		}
	}

	/**
	 * «Duplica» anche per progetti e sostenitori. Le scelte già fatte restano.
	 */
	private function duplicazione(): void {
		$tipi = (array) get_option( 'duplicate_post_types_enabled', array( 'post', 'page' ) );
		update_option( 'duplicate_post_types_enabled', array_values( array_unique( array_merge( $tipi, array( 'portfolio', 'mia_sostenitore' ) ) ) ) );
	}

	/**
	 * Toglie gli esempi di WordPress, solo se nessuno li ha modificati.
	 */
	private function esempi(): void {
		foreach ( array( 'hello-world' => 'post', 'ciao-mondo' => 'post', 'sample-page' => 'page', 'pagina-di-esempio' => 'page' ) as $slug => $tipo ) {
			$p = get_page_by_path( $slug, OBJECT, $tipo );
			if ( $p && $p->post_date_gmt === $p->post_modified_gmt ) {
				wp_trash_post( $p->ID );
			}
		}
	}
}
