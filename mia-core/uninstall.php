<?php
/**
 * Disinstallazione: si tolgono le impostazioni, i contenuti restano.
 *
 * @package MiaCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'mia_impostazioni' );
delete_post_meta_by_key( 'mia_animazione' );
