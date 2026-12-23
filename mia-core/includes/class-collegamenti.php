<?php
/**
 * Sorgenti Block Bindings.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Dati del sito e campi dei progetti nei blocchi di WordPress.
 */
final class Collegamenti {

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'init', array( self::class, 'registra' ) );
		add_filter( 'block_bindings_supported_attributes_core/social-link', array( self::class, 'social' ) );
		add_filter( 'render_block_core/paragraph', array( self::class, 'vuoto' ), 10, 2 );
		add_filter( 'render_block_core/group', array( self::class, 'dati_progetto' ), 10, 2 );
	}

	/**
	 * Registra le sorgenti.
	 */
	public static function registra(): void {
		register_block_bindings_source(
			'mia/sito',
			array(
				'label'              => __( 'Impostazioni sito', 'mia-core' ),
				'get_value_callback' => array( self::class, 'sito' ),
			)
		);
		register_block_bindings_source(
			'mia/campo',
			array(
				'label'              => __( 'Campi del progetto', 'mia-core' ),
				'get_value_callback' => array( self::class, 'campo' ),
				'uses_context'       => array( 'postId', 'postType' ),
			)
		);
	}

	/**
	 * L'indirizzo delle icone social si può collegare alle impostazioni.
	 *
	 * @param array $attributi Attributi collegabili.
	 */
	public static function social( array $attributi ): array {
		return array_values( array_unique( array_merge( $attributi, array( 'url' ) ) ) );
	}

	/**
	 * Valore di un dato del sito.
	 *
	 * @param array     $arg       Argomenti: campo.
	 * @param \WP_Block $blocco    Blocco.
	 * @param string    $attributo Attributo collegato.
	 */
	public static function sito( array $arg, \WP_Block $blocco, string $attributo ): ?string {
		$voce = self::dati_sito()[ $arg['campo'] ?? '' ] ?? null;
		if ( null === $voce ) {
			return null;
		}
		if ( 'url' === $attributo ) {
			return esc_url( $voce['url'] );
		}
		return 'content' === $attributo && '' !== $voce['url'] && 'core/paragraph' === $blocco->name
			? sprintf( '<a href="%s">%s</a>', esc_url( $voce['url'] ), $voce['html'] )
			: $voce['html'];
	}

	/**
	 * Tutti i dati del sito, con il loro indirizzo.
	 *
	 * @return array<string,array{etichetta:string,html:string,url:string}>
	 */
	public static function dati_sito(): array {
		$imp  = Impostazioni::tutte();
		$a    = $imp['associazione'];
		$d    = $imp['donazioni'];
		$e    = array_map( 'esc_html', $a );
		$tel  = self::telefono( $a['telefono'] );
		$voce = static fn( string $etichetta, string $html, string $url = '' ): array => array(
			'etichetta' => $etichetta,
			'html'      => $html,
			'url'       => $url,
		);
		return array(
			'serate'      => $voce( __( 'Frase sulle uscite serali', 'mia-core' ), esc_html( Impostazioni::frase_serate() ) ),
			'candidature' => $voce( __( 'Candidature dei volontari', 'mia-core' ), esc_html__( 'Diventa volontario', 'mia-core' ), Impostazioni::indirizzo_candidature() ),
			'nome'        => $voce( __( 'Nome dell’associazione', 'mia-core' ), $e['nome'] ),
			'email'       => $voce( __( 'Email', 'mia-core' ), $e['email'], $a['email'] ? 'mailto:' . $a['email'] : '' ),
			'telefono'    => $voce( __( 'Telefono', 'mia-core' ), $e['telefono'], $tel ? 'tel:' . $tel : '' ),
			/* translators: 1: via, 2: CAP, 3: città, 4: provincia. */
			'indirizzo'   => $voce( __( 'Sede operativa', 'mia-core' ), sprintf( __( 'Sede operativa: %1$s - %2$s %3$s (%4$s)', 'mia-core' ), $e['indirizzo'], $e['cap'], $e['citta'], $e['provincia'] ) ),
			'copyright'   => $voce( __( 'Riga in fondo al sito', 'mia-core' ), '© ' . wp_date( 'Y' ) . ' ' . $e['nome'] . '. ' . $e['descrizione'] ),
			/* translators: 1: intestatario, 2: banca. */
			'bonifico'    => $voce( __( 'Intestatario e banca', 'mia-core' ), sprintf( __( 'Oppure con un bonifico intestato a %1$s<br>%2$s, IBAN', 'mia-core' ), esc_html( $d['intestato'] ), esc_html( $d['banca'] ) ) ),
			'facebook'    => $voce( 'Facebook', 'Facebook', $a['facebook'] ),
			'x'           => $voce( 'X', 'X', $a['x'] ),
			'youtube'     => $voce( 'YouTube', 'YouTube', $a['youtube'] ),
			'linkedin'    => $voce( 'LinkedIn', 'LinkedIn', $a['linkedin'] ),
		);
	}

	/**
	 * Numero di telefono per il link, con il prefisso italiano.
	 *
	 * @param string $numero Numero scritto nelle impostazioni.
	 */
	public static function telefono( string $numero ): string {
		$tel = (string) preg_replace( '/[^0-9+]/', '', $numero );
		return $tel && ! str_starts_with( $tel, '+' ) ? '+39' . $tel : $tel;
	}

	/**
	 * Campi collegabili.
	 *
	 * @return array<string,string>
	 */
	public static function campi(): array {
		return array(
			'gt_project_date' => __( 'Periodo del progetto', 'mia-core' ),
			'gt_client_name'  => __( 'Partner o referenti', 'mia-core' ),
		);
	}

	/**
	 * Valore di un campo del progetto.
	 *
	 * @param array     $arg    Argomenti: campo.
	 * @param \WP_Block $blocco Blocco.
	 */
	public static function campo( array $arg, \WP_Block $blocco ): ?string {
		$nome = $arg['campo'] ?? '';
		$id   = (int) ( $blocco->context['postId'] ?? get_the_ID() );
		if ( ! $id || ! isset( self::campi()[ $nome ] ) || ( ! is_post_publicly_viewable( $id ) && ! current_user_can( 'read_post', $id ) ) ) {
			return null;
		}
		return esc_html( Campi::testo( $nome, $id ) );
	}

	/**
	 * Un paragrafo collegato a un dato vuoto non lascia spazi nella pagina.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function vuoto( string $html, array $blocco ): string {
		$sorgente = $blocco['attrs']['metadata']['bindings']['content']['source'] ?? '';
		return str_starts_with( $sorgente, 'mia/' ) && '' === trim( wp_strip_all_tags( $html ) ) ? '' : $html;
	}

	/**
	 * La fascia con periodo e partner non si mostra se la scheda non li ha.
	 *
	 * @param string $html   HTML.
	 * @param array  $blocco Blocco.
	 */
	public static function dati_progetto( string $html, array $blocco ): string {
		return str_contains( $blocco['attrs']['className'] ?? '', 'mia-dati-progetto' ) && '' === trim( wp_strip_all_tags( $html ) ) ? '' : $html;
	}
}
