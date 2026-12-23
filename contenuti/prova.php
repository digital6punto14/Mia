<?php
/**
 * Contenuti provvisori per vedere il tema. Si tolgono nella fase 4, quando arrivano quelli veri.
 *
 * @package MiaContenuti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Il tipo «Progetti» provvisorio: nella fase 3 lo registra il plugin MIA Core.
 */
function mia_prova_progetti(): void {
	if ( post_type_exists( 'portfolio' ) ) {
		return;
	}
	register_post_type(
		'portfolio',
		array(
			'label'        => __( 'Progetti', 'mia-contenuti' ),
			'public'       => true,
			'has_archive'  => 'project',
			'rewrite'      => array( 'slug' => 'project' ),
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'mia_prova_progetti', 20 );

/**
 * Porta un'immagine del tema nella Libreria.
 *
 * @param string $file Nome del file.
 */
function mia_prova_media( string $file ): int {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$temp = wp_tempnam( $file );
	if ( ! copy( get_theme_file_path( 'assets/img/' . $file ), $temp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $temp,
		),
		0
	);
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Crea le pagine di prova, solo su un sito appena installato.
 */
function mia_prova_crea(): void {
	if ( get_option( 'mia_prova' ) || wp_count_posts()->publish > 1 ) {
		return;
	}
	mia_prova_progetti();
	$pattern = static fn( string ...$s ): string => implode( "\n\n", array_map( static fn( $x ) => '<!-- wp:pattern {"slug":"mia-theme/' . $x . '"} /-->', $s ) );
	$nuovo   = static fn( array $d ): int => (int) wp_insert_post( wp_slash( $d + array( 'post_status' => 'publish' ) ) );
	$testo   = $pattern( 'attacco', 'locandina-testo', 'foto-larga', 'titolo-a-lato', 'mosaico' );

	set_theme_mod( 'custom_logo', mia_prova_media( 'logo.png' ) );
	$home = $nuovo( array( 'post_type' => 'page', 'post_title' => 'Home', 'post_content' => $pattern( 'apertura-foto', 'chi-siamo', 'attivita', 'progetti-appesi', 'come-aiutarci', 'notizie-recenti' ) ) );
	$news = $nuovo( array( 'post_type' => 'page', 'post_title' => 'Stampa & eventi', 'post_name' => 'notizie' ) );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $news );

	$foto = array();
	foreach ( array( 'volontari-notte.webp', 'rivestimi.webp', 'cucina.webp', 'unita-di-strada.webp', 'striscia-2.webp' ) as $file ) {
		$foto[ $file ] = mia_prova_media( $file );
	}
	$pagina = $nuovo( array( 'post_type' => 'page', 'post_title' => 'Organi e documenti', 'post_content' => $testo ) );
	set_post_thumbnail( $pagina, $foto['volontari-notte.webp'] );
	$nuovo( array( 'post_type' => 'page', 'post_title' => 'Sezioni di prova', 'post_content' => $pattern( 'dati-progetto', 'titolo-a-lato', 'domande-alba', 'domande-notte', 'striscia', 'fascia-dona' ) ) );

	$categoria = wp_insert_term( 'News', 'category', array( 'slug' => 'news' ) );
	$eventi    = wp_insert_term( 'Eventi', 'category', array( 'slug' => 'eventi' ) );
	foreach ( array(
		array( 'aperturacandidature_autunno2026', 'MIA ha bisogno di te!', '2026-11-06', 'È di nuovo possibile candidarsi a socio volontario di MIA. Candidarsi per diventare volontario è semplice, basta compilare il nostro Questionario conoscitivo e poi seguire le istruzioni che si riceveranno.' ),
		array( 'emergenzacoperte2025', 'Emergenza coperte!', '2025-11-17', 'Siamo purtroppo in carenza di coperte e nei prossimi giorni è previsto un forte abbassamento delle temperature, fino a 10 gradi: chiediamo quindi a tutti i nostri amici e sostenitori di aiutarci nel reperimento di questo bene.' ),
		array( 'lanotte24', 'Sta per tornare La Notte dei Senza Dimora!', '2024-10-10', 'Sabato 12 ottobre 2024 dalle 16 torna in Piazza Sant\'Eustorgio La Notte dei Senza Dimora, evento che unisce persone con e senza casa in una serata di festa e sensibilizzazione sul tema della povertà.' ),
		array( 'giornata_um_2024', 'Arriva la Giornata delle UM 2024', '2024-09-25', 'Sabato 28 settembre dalle 9 alle 17 saremo in Via Cenisio 4 alla Giornata delle Unità Mobili 2024, importante momento di confronto annuale tra Comune di Milano, operatori sociali e cittadinanza.' ),
		array( 'newsletter_2024', 'Ri-parte la newsletter di MIA!', '2024-09-24', 'Sarà un\'occasione per restare aggiornati sulle attività e le iniziative della nostra Associazione, ma anche per approfondire temi e riflessioni sulla povertà estrema e sulla grave emarginazione.' ),
		array( 'pianofreddo2019', 'Da oggi inizia il Piano Freddo del Comune di Milano', '2019-11-18', 'Oggi per tante realtà del Terzo Settore milanese è una data importante, quella in cui prende avvio il potenziamento dei servizi rivolti alle persone senza dimora per far fronte al periodo più freddo.' ),
	) as $i => $n ) {
		$id = $nuovo( array( 'post_name' => $n[0], 'post_title' => $n[1], 'post_date' => $n[2] . ' 10:00:00', 'post_excerpt' => $n[3], 'post_content' => $testo ) );
		if ( ! is_wp_error( $categoria ) && ! is_wp_error( $eventi ) ) {
			wp_set_post_terms( $id, array( $i % 3 ? $categoria['term_id'] : $eventi['term_id'] ), 'category' );
		}
		if ( $i % 2 ) {
			set_post_thumbnail( $id, $foto['striscia-2.webp'] );
		}
	}
	foreach ( array(
		array( 'rivestimi', 'Rivestimi: un guardaroba itinerante', 'rivestimi.webp' ),
		array( 'cucina-mia', 'Cucina MIA, la cucina solidale', 'cucina.webp' ),
		array( 'sostegnouds', 'Sostegno alle Unità di strada', 'unita-di-strada.webp' ),
		array( 'gruppoama', 'Gruppo AMA al lavoro', '' ),
	) as $i => $n ) {
		$id = $nuovo( array( 'post_type' => 'portfolio', 'post_name' => $n[0], 'post_title' => $n[1], 'menu_order' => $i, 'post_content' => $pattern( 'dati-progetto' ) . $testo ) );
		if ( $n[2] ) {
			set_post_thumbnail( $id, $foto[ $n[2] ] );
		}
	}
	wp_delete_post( 1, true );
	update_option( 'mia_prova', 1 );
}
add_action( 'mia_contenuti_importa', 'mia_prova_crea' );
