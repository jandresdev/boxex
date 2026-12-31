<?php
/**
 * Tema Boxex.
 */
defined( 'ABSPATH' ) || exit;

define( 'BX_THEME_VERSION', '1.2.0' );

require_once get_theme_file_path( 'inc/template-tags.php' );

/** El plugin Boxex Core aporta el contenido; avisa si falta. */
function bx_core_active() {
	return defined( 'BXC_VERSION' ) && function_exists( 'bx_opt' );
}

add_action(
	'admin_notices',
	static function () {
		if ( bx_core_active() || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p><strong>Tema Boxex:</strong> activa el plugin «Boxex Core» (Plugins) para mostrar el contenido y el panel de edición.</p></div>';
	}
);

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'boxex', get_theme_file_path( 'languages' ) );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-logo', array( 'height' => 241, 'width' => 736, 'flex-width' => true, 'flex-height' => true ) );
		register_nav_menus(
			array(
				'primary'  => 'Menú principal',
				'utility'  => 'Barra superior',
				'footer_1' => 'Pie: columna 1 (Tu envío)',
				'footer_2' => 'Pie: columna 2 (Estamos cerca)',
				'footer_3' => 'Pie: columna 3 (Boxex)',
				'legal'    => 'Pie: enlaces legales',
			)
		);
		// Tamaños responsivos para hero y tarjetas.
		add_image_size( 'bx-hero', 1920, 1080, false );
		add_image_size( 'bx-card', 1200, 900, false );
	}
);

add_filter( 'big_image_size_threshold', static fn() => 3000 );

add_action(
	'wp_enqueue_scripts',
	static function () {
		$dir = get_theme_file_path();
		$uri = get_theme_file_uri();
		$ver = static fn( $f ) => (string) ( file_exists( $dir . $f ) ? filemtime( $dir . $f ) : BX_THEME_VERSION );

		wp_enqueue_style( 'bx-main', $uri . '/assets/css/main.css', array(), $ver( '/assets/css/main.css' ) );
		wp_enqueue_script( 'bx-core', $uri . '/assets/js/core.js', array(), $ver( '/assets/js/core.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'bx-core',
			'BX',
			array(
				'ajax'  => admin_url( 'admin-ajax.php' ),
				'home'  => function_exists( 'bxi_url_for' ) ? bxi_url_for( bxi_lang(), '/' ) : home_url( '/' ),
				'wa'    => function_exists( 'bx_whatsapp_url' ) ? bx_whatsapp_url() : '',
				'lang'  => function_exists( 'bxi_lang' ) ? bxi_lang() : 'es',
				'i18n'  => function_exists( 'bxi_js_dict' ) ? (object) bxi_js_dict( bxi_lang() ) : (object) array(),
			)
		);

		$page = static fn( ...$slugs ) => is_page( $slugs );
		$add  = static function ( $handle, $file, $deps = array() ) use ( $uri, $ver ) {
			wp_enqueue_script( $handle, $uri . '/assets/js/' . $file, $deps, $ver( '/assets/js/' . $file ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		};
		if ( is_front_page() ) {
			$add( 'bx-home', 'home.js', array( 'bx-core' ) );
		}
		if ( $page( 'servicios' ) ) {
			$add( 'bx-stack', 'stack.js', array( 'bx-core' ) );
		}
		if ( $page( 'ayuda', 'recogida-en-casa', 'aliados', 'pqr', 'cotizar', 'encuesta' ) ) {
			$add( 'bx-forms', 'forms.js', array( 'bx-core' ) );
		}
		if ( $page( 'encuesta' ) ) {
			$add( 'bx-survey', 'survey.js', array( 'bx-forms' ) );
		}
		if ( $page( 'cotizar' ) && function_exists( 'bxc_quote_ready' ) && bxc_quote_ready() ) {
			$add( 'bx-quote', 'quote.js', array( 'bx-core' ) );
		}
		if ( $page( 'rastreo' ) ) {
			$add( 'bx-tracking', 'tracking.js', array( 'bx-core' ) );
		}
		if ( $page( 'condiciones', 'legal', 'destinos', 'pagos', 'pqr' ) ) {
			$add( 'bx-explorers', 'explorers.js', array( 'bx-core' ) );
		}
		if ( $page( 'oficinas' ) ) {
			wp_enqueue_style( 'bx-maplibre', $uri . '/assets/vendor/maplibre/maplibre-gl.css', array(), '6.21.0' );
			// El mapa es un módulo ES (MapLibre 6): se carga como módulo, sin dependencias de otros scripts.
			wp_enqueue_script_module( 'bx-offices', $uri . '/assets/js/offices.js', array(), $ver( '/assets/js/offices.js' ) );
		}
	}
);

/** Marca <html class="js"> antes de pintar (los estados ocultos solo existen con JS). */
add_action(
	'wp_head',
	static function () {
		echo "<script>document.documentElement.classList.add('js');</script>\n";
	},
	1
);

/** Quita estilos de bloques que el tema no usa. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	100
);
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/** El idioma del documento lo fija el plugin (es-CO, en o zh-Hans); sin plugin, español de Colombia. */
if ( ! function_exists( 'bxi_lang' ) ) {
	add_filter(
		'language_attributes',
		static function ( $out ) {
			return preg_replace( '/lang="[^"]*"/', 'lang="es-CO"', $out );
		}
	);
}

/** Título de pestaña por defecto: «Página | Boxex». */
add_filter(
	'document_title_parts',
	static function ( $parts ) {
		if ( is_front_page() ) {
			$parts['title'] = 'Boxex: envíos de Estados Unidos a Latinoamérica';
			unset( $parts['tagline'] );
		}
		return $parts;
	}
);
add_filter( 'document_title_separator', static fn() => '|' );

/** Descripción meta: extracto de la página o la descripción del sitio. */
add_action(
	'wp_head',
	static function () {
		$desc = get_bloginfo( 'description' );
		if ( is_singular() ) {
			$id = get_queried_object_id();
			if ( 'page' === get_post_type( $id ) && function_exists( 'bx_hero_data' ) ) {
				$h = bx_hero_data( $id );
				if ( ! empty( $h['desc'] ) ) {
					$desc = $h['desc'];
				}
			} elseif ( has_excerpt( $id ) ) {
				$desc = get_the_excerpt( $id );
			}
		}
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
		}
	},
	2
);
