<?php
/**
 * Plugin Name:       MIA Core
 * Plugin URI:        https://www.milanoinazione.org
 * Description:       Contenuti, campi, blocchi, impostazioni, SEO e funzioni per gli agenti AI del sito MIA.
 * Version:           0.3.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            6.14
 * Author URI:        https://6punto14.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mia-core
 * Domain Path:       /languages
 *
 * @package MiaCore
 */

defined( 'ABSPATH' ) || exit;

define( 'MIA_CORE_VERSION', '0.3.0' );
define( 'MIA_CORE_FILE', __FILE__ );
define( 'MIA_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MIA_CORE_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( string $classe ): void {
		if ( ! str_starts_with( $classe, 'Mia\\Core\\' ) ) {
			return;
		}
		$nome = strtolower( str_replace( array( '\\', '_' ), '-', substr( $classe, 9 ) ) );
		$file = MIA_CORE_DIR . 'includes/class-' . $nome . '.php';
		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

Mia\Core\Plugin::avvia();

register_activation_hook( __FILE__, array( Mia\Core\Plugin::class, 'attiva' ) );
register_deactivation_hook( __FILE__, array( Mia\Core\Plugin::class, 'disattiva' ) );
