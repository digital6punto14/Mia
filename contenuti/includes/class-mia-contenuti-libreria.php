<?php
/**
 * File della Libreria media.
 *
 * @package MiaContenuti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ogni file si carica una volta sola. Se il sito ha già l'originale, si riusa quella voce:
 * l'originale resta dov'è e il sito mostra la versione ridotta, come fa WordPress con le foto troppo grandi.
 */
final class Mia_Contenuti_Libreria {

	public const CHIAVE = '_mia_chiave';
	private const LARGA = '_mia_ridotta';

	/**
	 * Cerca un contenuto dalla chiave dell'importatore.
	 *
	 * @param string $chiave Chiave.
	 * @param string $tipo   Post type.
	 */
	public static function trova( string $chiave, string $tipo ): int {
		$ids = get_posts(
			array(
				'post_type'        => $tipo,
				'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future', 'inherit', 'trash' ),
				'meta_key'         => self::CHIAVE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => $chiave, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'fields'           => 'ids',
				'numberposts'      => 1,
				'suppress_filters' => false,
			)
		);
		return (int) ( $ids[0] ?? 0 );
	}

	/**
	 * L'originale già presente sul sito, dal suo percorso.
	 *
	 * @param string $origine Percorso in uploads.
	 */
	private static function esistente( string $origine ): int {
		if ( ! str_contains( $origine, '/' ) ) {
			return 0;
		}
		$parti = pathinfo( $origine );
		foreach ( array( $origine, "{$parti['dirname']}/{$parti['filename']}-scaled.{$parti['extension']}" ) as $file ) {
			$ids = get_posts(
				array(
					'post_type'   => 'attachment',
					'post_status' => 'inherit',
					'meta_key'    => '_wp_attached_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'fields'      => 'ids',
					'numberposts' => 1,
				)
			);
			if ( $ids ) {
				return (int) $ids[0];
			}
		}
		return 0;
	}

	/**
	 * Porta un file nella Libreria e ne restituisce l'ID.
	 *
	 * @param array $m      File, origine e testo alternativo.
	 * @param array $avvisi Avvisi, per riferimento.
	 */
	public static function carica( array $m, array &$avvisi ): int {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		$chiave = 'media:' . $m['origine'];
		$id     = self::trova( $chiave, 'attachment' );
		if ( $id ) {
			return $id;
		}
		$file     = MIA_CONTENUTI_DIR . 'media/' . $m['file'];
		$immagine = str_ends_with( $file, '.webp' );
		$id       = self::esistente( $m['origine'] );
		if ( $id ) {
			if ( $immagine && is_readable( $file ) ) {
				self::riduci( $id, $file, $m['origine'], $avvisi );
			}
		} else {
			if ( ! is_readable( $file ) ) {
				/* translators: %s: nome del file. */
				$avvisi[] = sprintf( __( 'Al posto di %s c’è un’immagine provvisoria: il file non è in questo pacchetto.', 'mia-contenuti' ), basename( $m['origine'] ) );
				$file     = MIA_CONTENUTI_DIR . 'media/provvisoria.webp';
			}
			$nome = preg_replace( '#^\d{4}/\d\d/#', '', $m['origine'] );
			$temp = wp_tempnam( $m['file'] );
			copy( $file, $temp );
			$id = media_handle_sideload(
				array(
					'name'     => $immagine ? pathinfo( $nome, PATHINFO_FILENAME ) . '.webp' : $nome,
					'tmp_name' => $temp,
				),
				0
			);
			if ( is_wp_error( $id ) ) {
				wp_delete_file( $temp );
				$avvisi[] = basename( $m['origine'] ) . ': ' . $id->get_error_message();
				return 0;
			}
		}
		if ( '' !== $m['alt'] && '' === (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $m['alt'] ) );
		}
		update_post_meta( $id, self::CHIAVE, wp_slash( $chiave ) );
		return (int) $id;
	}

	/**
	 * Affianca la versione ridotta a un originale già presente.
	 *
	 * @param int    $id      Voce della Libreria.
	 * @param string $file    Versione ridotta.
	 * @param string $origine Percorso dell'originale.
	 * @param array  $avvisi  Avvisi, per riferimento.
	 */
	private static function riduci( int $id, string $file, string $origine, array &$avvisi ): void {
		$dati      = wp_get_attachment_metadata( $id );
		$originale = is_array( $dati ) && ! empty( $dati['original_image'] ) ? $dati['original_image'] : basename( $origine );
		$cartella  = trailingslashit( wp_get_upload_dir()['basedir'] ) . dirname( $origine );
		$nome      = wp_unique_filename( $cartella, pathinfo( $origine, PATHINFO_FILENAME ) . '-ridotta.webp' );
		if ( ! wp_mkdir_p( $cartella ) || ! copy( $file, "$cartella/$nome" ) ) {
			/* translators: %s: nome del file. */
			$avvisi[] = sprintf( __( 'Non riesco a scrivere la versione ridotta di %s: resta l’originale.', 'mia-contenuti' ), basename( $origine ) );
			return;
		}
		update_attached_file( $id, "$cartella/$nome" );
		wp_update_post(
			array(
				'ID'             => $id,
				'post_mime_type' => 'image/webp',
			)
		);
		$nuovi                   = wp_generate_attachment_metadata( $id, "$cartella/$nome" );
		$nuovi['original_image'] = $originale;
		wp_update_attachment_metadata( $id, $nuovi );
		update_post_meta( $id, self::LARGA, 1 );
	}
}
