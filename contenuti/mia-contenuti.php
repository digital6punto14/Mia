<?php
/**
 * Plugin Name:       MIA Contenuti
 * Plugin URI:        https://www.milanoinazione.org
 * Description:       Importatore dei contenuti di MIA: si usa da Strumenti → Contenuti MIA, poi si elimina.
 * Version:           0.5.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            6.14
 * Author URI:        https://6punto14.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mia-contenuti
 *
 * @package MiaContenuti
 */

defined( 'ABSPATH' ) || exit;

define( 'MIA_CONTENUTI_DIR', plugin_dir_path( __FILE__ ) );

require_once MIA_CONTENUTI_DIR . 'includes/class-mia-contenuti-libreria.php';
require_once MIA_CONTENUTI_DIR . 'includes/class-mia-contenuti-seo.php';
require_once MIA_CONTENUTI_DIR . 'includes/class-mia-contenuti-importatore.php';
if ( is_admin() ) {
	require_once MIA_CONTENUTI_DIR . 'includes/class-mia-contenuti-pagina.php';
	Mia_Contenuti_Pagina::avvia();
}

/**
 * Importa tutto in una volta: lo usa il blueprint dell'anteprima.
 *
 * @param string[] $misure Misure delle foto da creare oltre all'originale.
 */
function mia_contenuti_importa( array $misure = array() ): array {
	// Nell'anteprima le foto hanno solo le misure chieste: così si apre prima. Sul sito vero ci sono tutte.
	add_filter( 'intermediate_image_sizes', static fn() => $misure );
	$importatore = new Mia_Contenuti_Importatore( false );
	do {
		$stato = $importatore->passo( 0 );
	} while ( ! $stato['finito'] );
	return $stato;
}
