<?php
/**
 * Strumenti → Contenuti MIA.
 *
 * @package MiaContenuti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pagina dell'importatore: lavora a passi, così non supera i limiti di tempo del server.
 */
final class Mia_Contenuti_Pagina {

	private const AZIONE = 'mia_contenuti_passo';

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'wp_ajax_' . self::AZIONE, array( self::class, 'passo' ) );
	}

	/**
	 * Voce di menu.
	 */
	public static function menu(): void {
		$pagina = add_management_page( __( 'Contenuti MIA', 'mia-contenuti' ), __( 'Contenuti MIA', 'mia-contenuti' ), 'manage_options', 'mia-contenuti', array( self::class, 'mostra' ) );
		add_action( 'load-' . $pagina, static fn() => add_action( 'admin_enqueue_scripts', array( self::class, 'carica' ) ) );
	}

	/**
	 * Script della pagina.
	 */
	public static function carica(): void {
		$file = 'assets/importa.js';
		wp_enqueue_script( 'mia-contenuti', plugins_url( $file, MIA_CONTENUTI_DIR . 'mia-contenuti.php' ), array(), (string) filemtime( MIA_CONTENUTI_DIR . $file ), true );
		wp_localize_script(
			'mia-contenuti',
			'miaContenuti',
			array(
				'url'      => admin_url( 'admin-ajax.php' ),
				'azione'   => self::AZIONE,
				'nonce'    => wp_create_nonce( self::AZIONE ),
				'conferma' => __( 'Vuoi davvero riscrivere le pagine, le notizie e i progetti già a blocchi? Le modifiche fatte nel sito vengono sostituite dai testi dell’importatore. La versione di ora resta tra le revisioni.', 'mia-contenuti' ),
				'errore'   => __( 'Il passo non è riuscito. Premi di nuovo «Importa»: riprende senza creare doppioni.', 'mia-contenuti' ),
				'fasi'     => array(
					'media'       => __( 'Carico le immagini', 'mia-contenuti' ),
					'sostenitori' => __( 'Carico i sostenitori', 'mia-contenuti' ),
					'contenuti'   => __( 'Preparo pagine, notizie e progetti', 'mia-contenuti' ),
					'testi'       => __( 'Scrivo i testi', 'mia-contenuti' ),
					'opzioni'     => __( 'Sistemo le impostazioni', 'mia-contenuti' ),
					'seo'         => __( 'Scrivo titoli e descrizioni per i motori di ricerca', 'mia-contenuti' ),
					'llms'        => __( 'Preparo l’elenco per gli assistenti AI', 'mia-contenuti' ),
					'fine'        => __( 'Importazione finita', 'mia-contenuti' ),
				),
				'voci'     => array(
					'creati'     => __( 'Creati', 'mia-contenuti' ),
					'convertiti' => __( 'Convertiti in blocchi', 'mia-contenuti' ),
					'riscritti'  => __( 'Riscritti', 'mia-contenuti' ),
					'lasciati'   => __( 'Lasciati com’erano', 'mia-contenuti' ),
					'a_blocchi'  => __( 'Erano già a blocchi, quindi non li ho toccati. Per dare anche a loro il nuovo aspetto scegli «Riscrivi tutto»:', 'mia-contenuti' ),
				),
			)
		);
	}

	/**
	 * Un passo dell'importazione.
	 */
	public static function passo(): void {
		check_ajax_referer( self::AZIONE );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		$importatore = new Mia_Contenuti_Importatore( '1' === sanitize_key( $_POST['riscrivi'] ?? '' ), '1' === sanitize_key( $_POST['nuova'] ?? '' ) );
		wp_send_json_success( $importatore->passo( 8 ) );
	}

	/**
	 * Contenuto della pagina.
	 */
	public static function mostra(): void {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Contenuti MIA', 'mia-contenuti' ); ?></h1>
			<p style="max-width:46em"><?php esc_html_e( 'Porta in WordPress pagine, notizie, progetti, sostenitori e immagini del nuovo sito. Prima di cominciare fai un backup. Le bozze, le pagine private e i contenuti che non riguardano il nuovo sito non vengono toccati.', 'mia-contenuti' ); ?></p>
			<?php if ( Mia_Contenuti_Importatore::gia_fatta() ) : ?>
				<div class="notice notice-success inline"><p><?php esc_html_e( 'L’importazione è già stata fatta. Se il sito è a posto puoi eliminare questo plugin: i contenuti restano.', 'mia-contenuti' ); ?></p></div>
			<?php endif; ?>
			<form id="mia-contenuti">
				<fieldset>
					<legend class="screen-reader-text"><?php esc_html_e( 'Che cosa importare', 'mia-contenuti' ); ?></legend>
					<p><label><input type="radio" name="riscrivi" value="0" checked> <strong><?php esc_html_e( 'Solo quello che manca', 'mia-contenuti' ); ?></strong><br><?php esc_html_e( 'Crea ciò che non c’è e converte in blocchi le notizie nel vecchio formato.', 'mia-contenuti' ); ?></label></p>
					<p><label><input type="radio" name="riscrivi" value="1"> <strong><?php esc_html_e( 'Riscrivi tutto', 'mia-contenuti' ); ?></strong><br><?php esc_html_e( 'Sostituisce anche i contenuti già a blocchi e le modifiche fatte nel sito. Chiede conferma.', 'mia-contenuti' ); ?></label></p>
				</fieldset>
				<p><button class="button button-primary button-hero"><?php esc_html_e( 'Importa', 'mia-contenuti' ); ?></button></p>
			</form>
			<p id="mia-contenuti-fase" role="status"></p>
			<progress id="mia-contenuti-barra" value="0" max="1" style="width:100%;max-width:46em" aria-label="<?php esc_attr_e( 'Avanzamento', 'mia-contenuti' ); ?>" hidden></progress>
			<div id="mia-contenuti-esito" style="max-width:46em"></div>
		</div>
		<?php
	}
}
