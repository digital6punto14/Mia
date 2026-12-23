<?php
/**
 * Supporti ed enqueue del tema. Nessuna logica: sta nel plugin MIA Core.
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Supporti del tema.
 */
function mia_theme_setup(): void {
	load_theme_textdomain( 'mia-theme', get_template_directory() . '/languages' );
	add_theme_support( 'responsive-embeds' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'mia_theme_setup' );
