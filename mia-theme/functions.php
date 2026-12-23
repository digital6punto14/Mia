<?php
/**
 * Supporti ed enqueue del tema. Nessuna logica: sta nel plugin MIA Core.
 *
 * @package MiaTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Supporti del tema e stili dell'editor.
 */
function mia_theme_setup(): void {
	load_theme_textdomain( 'mia-theme', get_template_directory() . '/languages' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/base.css' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'mia_theme_setup' );

/**
 * Categoria dei pattern.
 */
function mia_theme_categorie(): void {
	register_block_pattern_category( 'mia-sezioni', array( 'label' => __( 'MIA: sezioni', 'mia-theme' ) ) );
}
add_action( 'init', 'mia_theme_categorie' );

/**
 * Un foglio di stile per blocco, caricato solo se il blocco è nella pagina.
 * Il nome del file è il nome del blocco: core-group.css.
 */
function mia_theme_stili_blocchi(): void {
	foreach ( (array) glob( get_theme_file_path( 'assets/css/blocks' ) . '/*.css' ) as $file ) {
		$nome = basename( $file, '.css' );
		wp_enqueue_block_style(
			preg_replace( '/^(core|mia|mailchimp-for-wp|yoast-seo)-/', '$1/', $nome ),
			array(
				'handle' => 'mia-theme-' . $nome,
				'src'    => get_theme_file_uri( 'assets/css/blocks/' . $nome . '.css' ),
				'path'   => $file,
				'ver'    => (string) filemtime( $file ),
			)
		);
	}
}
add_action( 'init', 'mia_theme_stili_blocchi' );

/**
 * Registra uno script del tema.
 *
 * @param string $nome Nome del file, senza estensione.
 */
function mia_theme_script( string $nome ): void {
	$js = 'assets/js/' . $nome . '.js';
	wp_enqueue_script(
		'mia-theme-' . $nome,
		get_theme_file_uri( $js ),
		array(),
		(string) filemtime( get_theme_file_path( $js ) ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}

/**
 * Stile di base e barra del menu.
 */
function mia_theme_enqueue(): void {
	$css = 'assets/css/base.css';
	wp_enqueue_style( 'mia-theme-base', get_theme_file_uri( $css ), array(), (string) filemtime( get_theme_file_path( $css ) ) );
	mia_theme_script( 'barra' );
}
add_action( 'wp_enqueue_scripts', 'mia_theme_enqueue' );

/**
 * Le parole che si accendono: lo script parte solo dove lo stile è usato.
 *
 * @param string $html   HTML del blocco.
 * @param array  $blocco Blocco.
 */
function mia_theme_parole( string $html, array $blocco ): string {
	if ( str_contains( $blocco['attrs']['className'] ?? '', 'is-style-si-accende' ) ) {
		mia_theme_script( 'parole' );
	}
	return $html;
}
add_filter( 'render_block_core/paragraph', 'mia_theme_parole', 10, 2 );

/**
 * Il font del testo si carica subito.
 *
 * @param array $risorse Risorse.
 */
function mia_theme_preload( array $risorse ): array {
	$risorse[] = array(
		'href'        => get_theme_file_uri( 'assets/fonts/ApfelGrotezk-Regular.woff2' ),
		'as'          => 'font',
		'type'        => 'font/woff2',
		'crossorigin' => 'anonymous',
	);
	return $risorse;
}
add_filter( 'wp_preload_resources', 'mia_theme_preload' );
