<?php
/**
 * Plugin Name:       MIA Contenuti
 * Plugin URI:        https://www.milanoinazione.org
 * Description:       Importatore dei contenuti di MIA. Si usa una volta e si elimina.
 * Version:           0.1.0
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

require_once __DIR__ . '/prova.php';

/**
 * Importa i contenuti. Per ora solo quelli di prova: i veri arrivano nella fase 4.
 */
function mia_contenuti_importa(): void {
	do_action( 'mia_contenuti_importa' );
}
