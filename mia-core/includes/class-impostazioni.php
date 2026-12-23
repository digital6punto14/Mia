<?php
/**
 * Pagina «Impostazioni sito».
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Un'unica opzione, salvata con la Settings API e disponibile nella REST API per gli amministratori.
 */
final class Impostazioni {

	public const OPZIONE = 'mia_impostazioni';
	private const GRUPPO = 'mia_impostazioni_gruppo';
	private const PAGINA = 'mia-impostazioni';

	/** Quante uscite serali si possono scrivere. */
	private const SERE = 5;

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'init', array( self::class, 'registra' ) );
		add_action( 'admin_init', array( self::class, 'sezioni' ) );
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		foreach ( array( 'add_option_', 'update_option_', 'delete_option_' ) as $evento ) {
			add_action( $evento . self::OPZIONE, 'wp_clean_theme_json_cache', 10, 0 );
		}
	}

	/**
	 * Valori predefiniti: i dati pubblicati su milanoinazione.org.
	 */
	public static function predefinite(): array {
		$serate = array(
			'giorno_1' => '2',
			'zona_1'   => 'Area Ovest',
			'giorno_2' => '5',
			'zona_2'   => 'Area Centro',
			'giorno_3' => '7',
			'zona_3'   => 'Area Ovest',
		);
		for ( $i = 4; $i <= self::SERE; $i++ ) {
			$serate += array(
				'giorno_' . $i => '',
				'zona_' . $i   => '',
			);
		}
		return array(
			'serate'       => $serate,
			'candidature'  => array(
				'aperte' => true,
				'modulo' => 'https://forms.gle/DG6QNmxA3TeBzfig8',
				'chiuse' => '/chiusura-candidature/',
			),
			'associazione' => array(
				'nome'        => 'MIA Milano in Azione ODV',
				'descrizione' => 'Associazione costituita a Milano da cittadini con e senza dimora per fornire sostegno alle fasce deboli della società.',
				'email'       => 'info@milanoinazione.org',
				'telefono'    => '327 061 1411',
				'indirizzo'   => 'Via Antonio Aldini, 74',
				'cap'         => '20157',
				'citta'       => 'Milano',
				'provincia'   => 'Mi',
				'facebook'    => 'https://www.facebook.com/milanoazione/',
				'x'           => 'https://twitter.com/milanoinazione',
				'youtube'     => 'https://www.youtube.com/channel/UC-2N5sCzrsR2nCfCzEhCEPQ',
				'linkedin'    => 'https://www.linkedin.com/company/mia-milano-in-azione-onlus/',
			),
			'donazioni'    => array(
				'iban'        => 'IT 57 M 02008 01730 000102343569',
				'banca'       => 'Unicredit',
				'intestato'   => 'MIA MILANO IN AZIONE',
				'cf'          => '97633910159',
				'paypal'      => 'CAQEPCKXXBFAW',
			),
			'colori'       => array(
				'notte'    => '#121936',
				'lampione' => '#ffc978',
				'rosso'    => '#c5302b',
				'alba'     => '#dde2ef',
				'luna'     => '#f1f3fa',
			),
			'caratteri'    => array(
				'testo'  => 'apfel',
				'titoli' => 'apfel',
			),
			'animazioni'   => array(
				'titoli'    => 'dissolvenza',
				'testi'     => 'nessuna',
				'durata'    => 900,
				'ritardo'   => 0,
				'ripeti'    => false,
				'apertura'  => true,
				'video'     => true,
				'gira'      => true,
				'dondola'   => true,
				'parole'    => true,
				'attivita'  => true,
				'rifugio'   => true,
				'copertine' => true,
				'finestre'  => true,
				'barra'     => true,
				'storto'    => true,
				'mouse'     => true,
				'passaggio' => true,
			),
		);
	}

	/**
	 * Tutte le impostazioni, complete dei valori predefiniti.
	 */
	public static function tutte(): array {
		$salvate = get_option( self::OPZIONE, array() );
		return array_replace_recursive( self::predefinite(), is_array( $salvate ) ? $salvate : array() );
	}

	/**
	 * Un valore.
	 *
	 * @param string $gruppo Gruppo.
	 * @param string $chiave Chiave.
	 */
	public static function valore( string $gruppo, string $chiave ): mixed {
		return self::tutte()[ $gruppo ][ $chiave ] ?? null;
	}

	/**
	 * Vero se un'animazione è accesa.
	 *
	 * @param string $nome Animazione.
	 */
	public static function anima( string $nome ): bool {
		return (bool) self::valore( 'animazioni', $nome );
	}

	/**
	 * Giorni della settimana, da lunedì.
	 */
	public static function giorni(): array {
		return array(
			'1' => __( 'Lunedì', 'mia-core' ),
			'2' => __( 'Martedì', 'mia-core' ),
			'3' => __( 'Mercoledì', 'mia-core' ),
			'4' => __( 'Giovedì', 'mia-core' ),
			'5' => __( 'Venerdì', 'mia-core' ),
			'6' => __( 'Sabato', 'mia-core' ),
			'7' => __( 'Domenica', 'mia-core' ),
		);
	}

	/**
	 * Uscite serali compilate, nell'ordine della settimana.
	 *
	 * @return array<int,array{giorno:int,nome:string,zona:string}>
	 */
	public static function serate(): array {
		$s     = self::tutte()['serate'];
		$sere  = array();
		$nomi  = self::giorni();
		for ( $i = 1; $i <= self::SERE; $i++ ) {
			$giorno = (string) $s[ 'giorno_' . $i ];
			if ( isset( $nomi[ $giorno ] ) && '' !== $s[ 'zona_' . $i ] ) {
				$sere[] = array(
					'giorno' => (int) $giorno,
					'nome'   => $nomi[ $giorno ],
					'zona'   => $s[ 'zona_' . $i ],
				);
			}
		}
		usort( $sere, static fn( $a, $b ) => $a['giorno'] <=> $b['giorno'] );
		return $sere;
	}

	/**
	 * La frase sulle serate, composta dai giorni e dalle zone.
	 */
	public static function frase_serate(): string {
		$giorni = array(
			1 => __( 'i lunedì', 'mia-core' ),
			2 => __( 'i martedì', 'mia-core' ),
			3 => __( 'i mercoledì', 'mia-core' ),
			4 => __( 'i giovedì', 'mia-core' ),
			5 => __( 'i venerdì', 'mia-core' ),
			6 => __( 'i sabati', 'mia-core' ),
			7 => __( 'le domeniche', 'mia-core' ),
		);
		$zone   = array();
		foreach ( self::serate() as $s ) {
			$zone[ $s['zona'] ][] = $giorni[ $s['giorno'] ];
		}
		if ( ! $zone ) {
			return '';
		}
		$parti = array();
		foreach ( $zone as $zona => $quando ) {
			$ultimo  = array_pop( $quando );
			$elenco  = $quando ? implode( ', ', $quando ) . ' ' . __( 'e', 'mia-core' ) . ' ' . $ultimo : $ultimo;
			$dove    = str_starts_with( $zona, 'Area ' ) ? 'nell’' . $zona : 'in ' . $zona;
			$parti[] = $elenco . ' ' . $dove . ( $parti ? '' : ' ' . __( 'di Milano', 'mia-core' ) );
		}
		/* translators: %s: giorni e zone. */
		return sprintf( __( 'Le Unità di strada sono operative la sera: %s.', 'mia-core' ), implode( ', ', $parti ) );
	}

	/**
	 * Dove porta la candidatura, secondo lo stato.
	 */
	public static function indirizzo_candidature(): string {
		$c   = self::tutte()['candidature'];
		$url = $c['aperte'] ? $c['modulo'] : $c['chiuse'];
		return str_starts_with( $url, '/' ) ? home_url( $url ) : $url;
	}

	/**
	 * Registra l'opzione.
	 */
	public static function registra(): void {
		$proprieta = array();
		foreach ( self::predefinite() as $gruppo => $campi ) {
			$proprieta[ $gruppo ] = array(
				'type'                 => 'object',
				'additionalProperties' => false,
				'properties'           => array_map( static fn( $v ) => array( 'type' => is_bool( $v ) ? 'boolean' : ( is_int( $v ) ? 'integer' : 'string' ) ), $campi ),
			);
		}
		register_setting(
			self::GRUPPO,
			self::OPZIONE,
			array(
				'type'              => 'object',
				'label'             => __( 'Impostazioni sito MIA', 'mia-core' ),
				'default'           => self::predefinite(),
				'sanitize_callback' => array( self::class, 'pulisci' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => $proprieta,
					),
				),
			)
		);
	}

	/**
	 * Pulisce i valori. Quelli non inviati restano come sono: un salvataggio parziale non azzera gli altri.
	 *
	 * @param mixed $inviati Valori inviati.
	 */
	public static function pulisci( mixed $inviati ): array {
		$esito = self::tutte();
		if ( ! is_array( $inviati ) ) {
			return $esito;
		}
		foreach ( self::predefinite() as $gruppo => $campi ) {
			foreach ( $campi as $chiave => $base ) {
				if ( isset( $inviati[ $gruppo ][ $chiave ] ) && is_scalar( $inviati[ $gruppo ][ $chiave ] ) ) {
					$esito[ $gruppo ][ $chiave ] = self::pulisci_valore( $gruppo, $chiave, $inviati[ $gruppo ][ $chiave ], $base );
				}
			}
		}
		return $esito;
	}

	/**
	 * Pulisce un valore secondo il suo tipo.
	 *
	 * @param string $gruppo Gruppo.
	 * @param string $chiave Chiave.
	 * @param mixed  $v      Valore inviato.
	 * @param mixed  $base   Valore predefinito.
	 */
	private static function pulisci_valore( string $gruppo, string $chiave, mixed $v, mixed $base ): mixed {
		if ( is_bool( $base ) ) {
			return rest_sanitize_boolean( $v );
		}
		if ( is_int( $base ) ) {
			return min( 5000, absint( $v ) );
		}
		$v = (string) $v;
		if ( 'colori' === $gruppo ) {
			return sanitize_hex_color( $v ) ?? $base;
		}
		if ( 'caratteri' === $gruppo ) {
			return array_key_exists( $v, self::caratteri() ) ? $v : $base;
		}
		if ( 'animazioni' === $gruppo ) {
			return array_key_exists( $v, Animazioni::tipi() ) ? $v : $base;
		}
		if ( str_starts_with( $chiave, 'giorno_' ) ) {
			return array_key_exists( $v, self::giorni() ) ? $v : '';
		}
		if ( self::e_indirizzo( $gruppo, $chiave ) ) {
			return esc_url_raw( trim( $v ) );
		}
		return match ( $chiave ) {
			'email'  => sanitize_email( $v ),
			'paypal' => strtoupper( (string) preg_replace( '/[^A-Za-z0-9]/', '', $v ) ),
			default  => sanitize_text_field( $v ),
		};
	}

	/**
	 * Vero se il campo contiene un indirizzo web.
	 *
	 * @param string $gruppo Gruppo.
	 * @param string $chiave Chiave.
	 */
	private static function e_indirizzo( string $gruppo, string $chiave ): bool {
		return ( 'associazione' === $gruppo && in_array( $chiave, array( 'facebook', 'x', 'youtube', 'linkedin' ), true ) ) || ( 'candidature' === $gruppo && 'aperte' !== $chiave );
	}

	/**
	 * Caratteri disponibili.
	 */
	public static function caratteri(): array {
		return array(
			'apfel'   => __( 'Apfel Grotezk', 'mia-core' ),
			'sistema' => __( 'Font del dispositivo', 'mia-core' ),
		);
	}

	/**
	 * Voci di menu.
	 */
	public static function menu(): void {
		add_menu_page( __( 'Impostazioni sito', 'mia-core' ), __( 'Impostazioni sito', 'mia-core' ), 'manage_options', self::PAGINA, array( self::class, 'pagina' ), 'dashicons-admin-site-alt3', 59 );
	}

	/**
	 * Nomi dei campi.
	 */
	private static function nomi(): array {
		$nomi = array(
			'candidature.aperte'       => __( 'Candidature aperte', 'mia-core' ),
			'candidature.modulo'       => __( 'Indirizzo del questionario', 'mia-core' ),
			'candidature.chiuse'       => __( 'Pagina da mostrare quando sono chiuse', 'mia-core' ),
			'associazione.nome'        => __( 'Nome', 'mia-core' ),
			'associazione.descrizione' => __( 'Descrizione breve', 'mia-core' ),
			'associazione.email'       => __( 'Email', 'mia-core' ),
			'associazione.telefono'    => __( 'Telefono', 'mia-core' ),
			'associazione.indirizzo'   => __( 'Sede operativa: via', 'mia-core' ),
			'associazione.cap'         => __( 'CAP', 'mia-core' ),
			'associazione.citta'       => __( 'Città', 'mia-core' ),
			'associazione.provincia'   => __( 'Provincia', 'mia-core' ),
			'associazione.facebook'    => 'Facebook',
			'associazione.x'           => 'X',
			'associazione.youtube'     => 'YouTube',
			'associazione.linkedin'    => 'LinkedIn',
			'donazioni.iban'           => __( 'IBAN', 'mia-core' ),
			'donazioni.banca'          => __( 'Banca', 'mia-core' ),
			'donazioni.intestato'      => __( 'Conto intestato a', 'mia-core' ),
			'donazioni.cf'             => __( 'Codice fiscale', 'mia-core' ),
			'donazioni.paypal'         => __( 'Codice del pulsante PayPal', 'mia-core' ),
			'colori.notte'             => __( 'Notte', 'mia-core' ),
			'colori.lampione'          => __( 'Lampione', 'mia-core' ),
			'colori.rosso'             => __( 'Rosso gilet', 'mia-core' ),
			'colori.alba'              => __( 'Alba', 'mia-core' ),
			'colori.luna'              => __( 'Luna', 'mia-core' ),
			'caratteri.testo'          => __( 'Testi', 'mia-core' ),
			'caratteri.titoli'         => __( 'Titoli', 'mia-core' ),
			'animazioni.titoli'        => __( 'Ingresso dei titoli', 'mia-core' ),
			'animazioni.testi'         => __( 'Ingresso dei testi', 'mia-core' ),
			'animazioni.durata'        => __( 'Durata dell’ingresso (millisecondi)', 'mia-core' ),
			'animazioni.ritardo'       => __( 'Ritardo dell’ingresso (millisecondi)', 'mia-core' ),
			'animazioni.ripeti'        => __( 'Ripeti l’ingresso a ogni passaggio', 'mia-core' ),
			'animazioni.apertura'      => __( 'Home: si entra dalla sagoma della casa', 'mia-core' ),
			'animazioni.video'         => __( 'Home: il video parte da solo, dopo il consenso ai cookie', 'mia-core' ),
			'animazioni.gira'          => __( 'Cartello: gira da solo sulle sere', 'mia-core' ),
			'animazioni.dondola'       => __( 'Cartello: dondola', 'mia-core' ),
			'animazioni.parole'        => __( 'Parole che si accendono', 'mia-core' ),
			'animazioni.attivita'      => __( 'Attività: voci e foto si aprono gradualmente', 'mia-core' ),
			'animazioni.rifugio'       => __( 'Rifugio: cambia forma con lo scorrimento', 'mia-core' ),
			'animazioni.copertine'     => __( 'Copertine: la foto si apre dalla casa', 'mia-core' ),
			'animazioni.finestre'      => __( 'Milano: le finestre si accendono poco alla volta', 'mia-core' ),
			'animazioni.barra'         => __( 'Menu: sparisce vicino al piè di pagina', 'mia-core' ),
			'animazioni.storto'        => __( 'Pagina 404: il cartello dondola', 'mia-core' ),
			'animazioni.mouse'         => __( 'Effetti al passaggio del mouse', 'mia-core' ),
			'animazioni.passaggio'     => __( 'Passaggio sfumato tra le pagine', 'mia-core' ),
		);
		for ( $i = 1; $i <= self::SERE; $i++ ) {
			/* translators: %d: numero dell'uscita. */
			$nomi[ 'serate.giorno_' . $i ] = sprintf( __( 'Uscita %d', 'mia-core' ), $i );
		}
		return $nomi;
	}

	/**
	 * Sezioni e campi.
	 */
	public static function sezioni(): void {
		$sezioni = array(
			'serate'       => array( __( 'Uscite serali', 'mia-core' ), __( 'Compaiono nel cartello in home e nella frase delle Attività. Lascia vuote le uscite che non servono.', 'mia-core' ) ),
			'candidature'  => array( __( 'Candidature dei volontari', 'mia-core' ), __( 'Se togli la spunta, testi e pulsanti passano alla versione «chiuse» in tutto il sito.', 'mia-core' ) ),
			'associazione' => array( __( 'Contatti e social', 'mia-core' ), __( 'Compaiono nel piè di pagina. Un social lasciato vuoto non si mostra.', 'mia-core' ) ),
			'donazioni'    => array( __( 'Donazioni', 'mia-core' ), __( 'Controlla bene ogni cifra: chi dona copia questi dati dal sito.', 'mia-core' ) ),
			'colori'       => array( __( 'Colori', 'mia-core' ), __( 'Se ne cambi uno, le sue tonalità e le sfumature lo seguono. Controlla poi che i testi restino leggibili.', 'mia-core' ) ),
			'caratteri'    => array( __( 'Caratteri', 'mia-core' ), '' ),
			'animazioni'   => array( __( 'Animazioni', 'mia-core' ), __( 'Valgono per tutto il sito. L’ingresso dei titoli si può cambiare anche per una sola pagina o per un solo titolo.', 'mia-core' ) ),
		);
		$nomi    = self::nomi();
		foreach ( $sezioni as $gruppo => $dati ) {
			add_settings_section(
				'mia_' . $gruppo,
				$dati[0],
				static function () use ( $dati ): void {
					if ( $dati[1] ) {
						echo '<p>' . esc_html( $dati[1] ) . '</p>';
					}
				},
				self::PAGINA
			);
			foreach ( self::predefinite()[ $gruppo ] as $chiave => $base ) {
				if ( ! isset( $nomi[ "{$gruppo}.{$chiave}" ] ) ) {
					continue; // La zona sta sulla riga del suo giorno.
				}
				$id = "mia-{$gruppo}-{$chiave}";
				add_settings_field(
					$id,
					$nomi[ "{$gruppo}.{$chiave}" ],
					array( self::class, 'campo' ),
					self::PAGINA,
					'mia_' . $gruppo,
					array(
						'label_for' => $id,
						'gruppo'    => $gruppo,
						'chiave'    => $chiave,
						'base'      => $base,
					)
				);
			}
		}
	}

	/**
	 * Un campo della pagina.
	 *
	 * @param array $arg Dati del campo.
	 */
	public static function campo( array $arg ): void {
		$gruppo = $arg['gruppo'];
		$chiave = $arg['chiave'];
		$valore = self::valore( $gruppo, $chiave );
		$nome   = self::OPZIONE . "[{$gruppo}][{$chiave}]";
		if ( 'serate' === $gruppo ) {
			$zona = str_replace( 'giorno_', 'zona_', $chiave );
			self::scelta( $arg['label_for'], $nome, array( '' => __( 'Nessuna', 'mia-core' ) ) + self::giorni(), (string) $valore );
			printf( ' <input type="text" name="%s" value="%s" aria-label="%s" placeholder="%s">', esc_attr( self::OPZIONE . "[serate][{$zona}]" ), esc_attr( self::valore( 'serate', $zona ) ), esc_attr__( 'Zona', 'mia-core' ), esc_attr__( 'Zona', 'mia-core' ) );
		} elseif ( 'caratteri' === $gruppo ) {
			self::scelta( $arg['label_for'], $nome, self::caratteri(), $valore );
		} elseif ( 'animazioni' === $gruppo && is_string( $arg['base'] ) ) {
			self::scelta( $arg['label_for'], $nome, Animazioni::tipi(), $valore );
		} elseif ( is_bool( $arg['base'] ) ) {
			// Il campo nascosto distingue «spento» da «non inviato».
			printf( '<input type="hidden" name="%1$s" value="0"><input type="checkbox" id="%2$s" name="%1$s" value="1"%3$s>', esc_attr( $nome ), esc_attr( $arg['label_for'] ), checked( $valore, true, false ) );
		} elseif ( is_int( $arg['base'] ) ) {
			printf( '<input type="number" min="0" max="5000" step="1" id="%s" name="%s" value="%s" class="small-text">', esc_attr( $arg['label_for'] ), esc_attr( $nome ), esc_attr( (string) $valore ) );
		} elseif ( 'colori' === $gruppo ) {
			/* translators: %s: colore. */
			printf( '<input type="color" id="%s" name="%s" value="%s"> <code>%s</code> <span class="description">%s</span>', esc_attr( $arg['label_for'] ), esc_attr( $nome ), esc_attr( $valore ), esc_html( $valore ), esc_html( sprintf( __( 'Originale: %s', 'mia-core' ), $arg['base'] ) ) );
		} elseif ( 'descrizione' === $chiave ) {
			printf( '<textarea id="%s" name="%s" rows="3" class="large-text">%s</textarea>', esc_attr( $arg['label_for'] ), esc_attr( $nome ), esc_textarea( $valore ) );
		} else {
			// La pagina delle candidature chiuse può essere un percorso del sito, per questo non è un campo «url».
			$tipo = 'email' === $chiave ? 'email' : ( self::e_indirizzo( $gruppo, $chiave ) && 'chiuse' !== $chiave ? 'url' : 'text' );
			printf( '<input type="%s" id="%s" name="%s" value="%s" class="regular-text">', esc_attr( $tipo ), esc_attr( $arg['label_for'] ), esc_attr( $nome ), esc_attr( $valore ) );
		}
	}

	/**
	 * Un menu a tendina.
	 *
	 * @param string $id     Id.
	 * @param string $nome   Nome.
	 * @param array  $scelte Scelte.
	 * @param string $valore Valore attuale.
	 */
	private static function scelta( string $id, string $nome, array $scelte, string $valore ): void {
		printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $nome ) );
		foreach ( $scelte as $k => $v ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( (string) $k ), selected( $valore, (string) $k, false ), esc_html( $v ) );
		}
		echo '</select>';
	}

	/**
	 * La pagina.
	 */
	public static function pagina(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="wrap"><h1>' . esc_html( get_admin_page_title() ) . '</h1>';
		settings_errors();
		echo '<form action="options.php" method="post">';
		settings_fields( self::GRUPPO );
		do_settings_sections( self::PAGINA );
		submit_button();
		echo '</form>';
		Segnaposto::tabella();
		echo '</div>';
	}
}
