<?php
/**
 * Avvio del plugin.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Accende le aree del plugin. Le classi arrivano nella fase 3.
 */
final class Plugin {

	/**
	 * Collega le aree a WordPress.
	 */
	public static function avvia(): void {
		add_action( 'init', array( self::class, 'traduzioni' ) );
	}

	/**
	 * Testi traducibili.
	 */
	public static function traduzioni(): void {
		load_plugin_textdomain( 'mia-core', false, dirname( plugin_basename( MIA_CORE_FILE ) ) . '/languages' );
	}
}
