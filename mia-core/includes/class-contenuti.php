<?php
/**
 * Tipi di contenuto e tassonomie.
 *
 * @package MiaCore
 */

namespace Mia\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Progetti (stesso nome e indirizzi del sito precedente) e Sostenitori.
 */
final class Contenuti {

	public const PROGETTO    = 'portfolio';
	public const SOSTENITORE = 'mia_sostenitore';
	public const TIPO        = 'mia_tipo_sostenitore';

	/**
	 * In italiano i mesi vanno in minuscolo: «12 ottobre 2024».
	 *
	 * @param string $data Data già scritta.
	 */
	public static function mesi( string $data ): string {
		global $wp_locale;
		if ( is_admin() || ! str_starts_with( get_locale(), 'it' ) || ! $wp_locale instanceof \WP_Locale ) {
			return $data;
		}
		$mesi = array_values( $wp_locale->month );
		return str_replace( $mesi, array_map( 'mb_strtolower', $mesi ), $data );
	}

	/**
	 * Aggancia gli hook.
	 */
	public static function avvia(): void {
		add_action( 'init', array( self::class, 'registra' ), 5 );
		add_filter( 'default_template_types', array( self::class, 'nome_template' ) );
		add_action( 'pre_get_posts', array( self::class, 'elenchi_completi' ) );
		add_filter( 'wp_date', array( self::class, 'mesi' ) );
		add_filter( 'enter_title_here', array( self::class, 'segnaposto_titolo' ), 10, 2 );
	}

	/**
	 * Registra tipi e tassonomia.
	 */
	public static function registra(): void {
		register_post_type(
			self::PROGETTO,
			array(
				'labels'        => self::etichette( __( 'Progetti', 'mia-core' ), __( 'Progetto', 'mia-core' ), __( 'Aggiungi progetto', 'mia-core' ), __( 'Modifica progetto', 'mia-core' ) ),
				'public'        => true,
				'has_archive'   => 'project',
				'show_in_rest'  => true,
				'rest_base'     => 'progetti',
				'menu_icon'     => 'dashicons-admin-home',
				'menu_position' => 21,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'page-attributes', 'revisions', 'custom-fields' ),
				'rewrite'       => array(
					'slug'       => 'project',
					'with_front' => false,
				),
				/**
				 * Struttura iniziale di un nuovo progetto.
				 *
				 * @param array $modello Blocchi.
				 */
				'template'      => apply_filters(
					'mia_core_modello_progetto',
					array(
						array( 'core/pattern', array( 'slug' => 'mia-theme/attacco' ) ),
						array( 'core/pattern', array( 'slug' => 'mia-theme/titolo-a-lato' ) ),
					)
				),
			)
		);

		register_taxonomy(
			self::TIPO,
			self::SOSTENITORE,
			array(
				'labels'             => array(
					'name'          => __( 'Tipi', 'mia-core' ),
					'singular_name' => __( 'Tipo', 'mia-core' ),
					'menu_name'     => __( 'Tipi', 'mia-core' ),
				),
				'public'             => false,
				'publicly_queryable' => false,
				'hierarchical'       => true,
				'show_ui'            => true,
				'show_admin_column'  => true,
				'show_in_rest'       => true,
				'rest_base'          => 'tipi-sostenitore',
			)
		);
		register_post_type(
			self::SOSTENITORE,
			array(
				'labels'              => array(
					'featured_image'     => __( 'Logo', 'mia-core' ),
					'set_featured_image' => __( 'Scegli il logo', 'mia-core' ),
				) + self::etichette( __( 'Sostenitori', 'mia-core' ), __( 'Sostenitore', 'mia-core' ), __( 'Aggiungi sostenitore', 'mia-core' ), __( 'Modifica sostenitore', 'mia-core' ) ),
				'public'              => false,
				'show_ui'             => true,
				'show_in_rest'        => true,
				'exclude_from_search' => true,
				'rest_base'           => 'sostenitori',
				'menu_icon'           => 'dashicons-heart',
				'menu_position'       => 22,
				'supports'            => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
				'taxonomies'          => array( self::TIPO ),
			)
		);
	}

	/**
	 * Notizie e categorie in una pagina sola, raggruppate per anno.
	 *
	 * @param \WP_Query $query Query.
	 */
	public static function elenchi_completi( \WP_Query $query ): void {
		if ( ! is_admin() && $query->is_main_query() && ! $query->is_feed() && ( $query->is_home() || $query->is_category() || $query->is_post_type_archive( self::PROGETTO ) ) ) {
			$query->set( 'posts_per_page', 200 );
			if ( $query->is_post_type_archive( self::PROGETTO ) ) {
				$query->set( 'orderby', 'menu_order date' );
				$query->set( 'order', 'ASC' );
			}
		}
	}

	/**
	 * Etichette di un tipo.
	 *
	 * @param string $plurale   Plurale.
	 * @param string $singolare Singolare.
	 * @param string $aggiungi  Voce «aggiungi».
	 * @param string $modifica  Voce «modifica».
	 */
	private static function etichette( string $plurale, string $singolare, string $aggiungi, string $modifica ): array {
		return array(
			'name'          => $plurale,
			'singular_name' => $singolare,
			'menu_name'     => $plurale,
			'add_new'       => $aggiungi,
			'add_new_item'  => $aggiungi,
			'edit_item'     => $modifica,
			'all_items'     => $plurale,
		);
	}

	/**
	 * Nomi dei template nel Site Editor.
	 *
	 * @param array $tipi Tipi di template.
	 */
	public static function nome_template( array $tipi ): array {
		$tipi[ 'single-' . self::PROGETTO ]  = array(
			'title'       => __( 'Progetto', 'mia-core' ),
			'description' => __( 'Pagina di un progetto.', 'mia-core' ),
		);
		$tipi[ 'archive-' . self::PROGETTO ] = array(
			'title'       => __( 'Elenco dei progetti', 'mia-core' ),
			'description' => __( 'Pagina «Idee & progetti».', 'mia-core' ),
		);
		return $tipi;
	}

	/**
	 * Suggerimento nel campo del titolo.
	 *
	 * @param string   $testo Testo.
	 * @param \WP_Post $post  Contenuto.
	 */
	public static function segnaposto_titolo( string $testo, \WP_Post $post ): string {
		return match ( $post->post_type ) {
			self::PROGETTO    => __( 'Nome del progetto', 'mia-core' ),
			self::SOSTENITORE => __( 'Nome del sostenitore', 'mia-core' ),
			default           => $testo,
		};
	}

	/**
	 * Progetti pubblicati, nell'ordine scelto.
	 *
	 * @param array $scelti  ID scelti a mano.
	 * @param array $escludi ID da togliere.
	 * @param int   $quanti  Quanti, 0 per tutti.
	 * @return \WP_Post[]
	 */
	public static function progetti( array $scelti = array(), array $escludi = array(), int $quanti = 0 ): array {
		$query = array(
			'post_type'   => self::PROGETTO,
			'post_status' => 'publish',
			'numberposts' => $quanti > 0 ? $quanti : -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		);
		if ( $scelti ) {
			$query['post__in']    = array_map( 'intval', $scelti );
			$query['orderby']     = 'post__in';
			$query['numberposts'] = -1;
		} elseif ( $escludi ) {
			$query['post__not_in'] = array_map( 'intval', $escludi ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in
		}
		return get_posts( $query );
	}

	/**
	 * Sostenitori con un logo.
	 *
	 * @param int  $tipo      Tipo, 0 per tutti.
	 * @param bool $solo_home Solo quelli da mostrare in home.
	 * @return \WP_Post[]
	 */
	public static function sostenitori( int $tipo = 0, bool $solo_home = false ): array {
		$query = array(
			'post_type'   => self::SOSTENITORE,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
		);
		if ( $tipo ) {
			$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => self::TIPO,
					'terms'    => $tipo,
				),
			);
		}
		return array_values( array_filter( get_posts( $query ), static fn( \WP_Post $p ): bool => has_post_thumbnail( $p ) && ( ! $solo_home || (bool) Campi::leggi( 'in_home', $p->ID ) ) ) );
	}
}
