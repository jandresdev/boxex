<?php
/**
 * Idiomas: español (por defecto), inglés y mandarín simplificado.
 *
 * - El idioma va en la ruta: / (es), /en/ y /zh/.
 * - El contenido se escribe en español; un diccionario (languages/*.json + ajustes del panel)
 *   traduce el HTML antes de enviarlo. Los textos sin traducción se registran como «pendientes».
 * - Los datos que llegan al equipo (formularios, correos) siguen en español.
 */
defined( 'ABSPATH' ) || exit;

/** Idiomas disponibles. */
function bxi_langs() {
	return array(
		'es' => array( 'label' => 'ES', 'name' => 'Español', 'html' => 'es-CO', 'locale' => 'es_CO', 'og' => 'es_CO' ),
		'en' => array( 'label' => 'EN', 'name' => 'English', 'html' => 'en', 'locale' => 'en_US', 'og' => 'en_US' ),
		'zh' => array( 'label' => '中文', 'name' => '中文（简体）', 'html' => 'zh-Hans', 'locale' => 'zh_CN', 'og' => 'zh_CN' ),
	);
}

/** Idioma de la petición actual. */
function bxi_lang() {
	return isset( $GLOBALS['bxi_lang'] ) ? $GLOBALS['bxi_lang'] : 'es';
}

/**
 * Detecta /en/ o /zh/ al principio de la ruta y la quita de REQUEST_URI, para que WordPress
 * resuelva la página como si fuera la versión en español. Se ejecuta al cargar el plugin.
 */
function bxi_detect() {
	$GLOBALS['bxi_lang'] = 'es';
	if ( defined( 'WP_ADMIN' ) || defined( 'WP_CLI' ) || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$uri  = (string) $_SERVER['REQUEST_URI']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$base = rtrim( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ), '/' );
	if ( ! preg_match( '#^' . preg_quote( $base, '#' ) . '/(en|zh)(?=/|\?|$)#', $uri, $m ) ) {
		return;
	}
	$rest = substr( $uri, strlen( $base ) + 3 );
	if ( '' === $rest || '?' === $rest[0] ) {
		$rest = '/' . $rest;
	}
	$GLOBALS['bxi_lang']     = $m[1];
	$_SERVER['REQUEST_URI'] = $base . $rest;
	// Algunos servidores (p. ej. el integrado de PHP) rellenan PATH_INFO: WordPress lo usa antes que REQUEST_URI.
	if ( ! empty( $_SERVER['PATH_INFO'] ) && preg_match( '#^/(en|zh)(?=/|$)#', (string) $_SERVER['PATH_INFO'] ) ) {
		$pi                     = (string) preg_replace( '#^/(en|zh)#', '', (string) $_SERVER['PATH_INFO'] );
		$_SERVER['PATH_INFO']   = '' === $pi ? '/' : $pi;
	}
}
bxi_detect();

/* ------------------------------------------------------------------ */
/* Diccionario                                                         */
/* ------------------------------------------------------------------ */

/** Normaliza una cadena para usarla como clave: sin entidades, espacios colapsados. */
function bxi_key( $s ) {
	$s = html_entity_decode( (string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$s = preg_replace( '/\s+/u', ' ', $s );
	return trim( (string) $s );
}

/** Traducciones que vienen con el plugin (languages/{idioma}.json). */
function bxi_shipped( $lang ) {
	static $cache = array();
	if ( ! isset( $cache[ $lang ] ) ) {
		$file           = BXC_DIR . 'languages/' . $lang . '.json';
		$data           = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		$cache[ $lang ] = is_array( $data ) ? $data : array();
	}
	return $cache[ $lang ];
}

/** Traducciones editadas en el panel. */
function bxi_overrides( $lang = null ) {
	static $all = null;
	if ( null === $all ) {
		$all = get_option( 'bx_i18n_ov', array() );
		$all = is_array( $all ) ? $all : array();
	}
	if ( null === $lang ) {
		return $all;
	}
	return isset( $all[ $lang ] ) && is_array( $all[ $lang ] ) ? $all[ $lang ] : array();
}

/** Diccionario efectivo: lo editado en el panel pesa más que lo que trae el plugin. */
function bxi_dict( $lang ) {
	static $cache = array();
	if ( ! isset( $cache[ $lang ] ) ) {
		$cache[ $lang ] = array_merge( bxi_shipped( $lang ), bxi_overrides( $lang ) );
	}
	return $cache[ $lang ];
}

/** Traduce una cadena suelta (mensajes del servidor). */
function bxi_t( $es, $lang = null ) {
	$lang = $lang ? $lang : bxi_lang();
	if ( 'es' === $lang ) {
		return $es;
	}
	$d = bxi_dict( $lang );
	$k = bxi_key( $es );
	return ( isset( $d[ $k ] ) && '' !== $d[ $k ] ) ? $d[ $k ] : $es;
}

/** Plantillas para textos con números (por ejemplo «14 oficinas»). */
/**
 * Palabras de un titular (hero) ya traducido como frase completa.
 * Los titulares se parten en palabras para animarlos; traducir palabra por palabra no es viable,
 * por eso se traduce la frase y luego se parte. En chino se parte por signos de puntuación.
 *
 * @param string $title Titular en español.
 * @return string[]
 */
function bxi_hero_words( $title ) {
	$title = trim( (string) $title );
	$lang  = bxi_lang();
	if ( 'es' === $lang ) {
		return preg_split( '/\s+/', $title );
	}
	$parts = preg_split( '/\s*→\s*/u', $title );
	$out   = array();
	foreach ( $parts as $p ) {
		$out[] = bxi_t( $p, $lang );
	}
	$t = implode( ' → ', $out );
	if ( $t === $title ) {
		return preg_split( '/\s+/', $title ); // sin traducción: el buffer traducirá palabra por palabra
	}
	$words = ( 'zh' === $lang ) ? preg_split( '/(?<=[，。？！、：；])|\s+/u', $t, -1, PREG_SPLIT_NO_EMPTY ) : preg_split( '/\s+/', $t, -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $words as $w ) {
		$GLOBALS['bxi_done'][ bxi_key( $w ) ] = 1;
	}
	return $words;
}

function bxi_patterns( $lang ) {
	$p = array(
		'en' => array(
			'/^(\d+) oficinas?$/u'                         => '$1 offices',
			'/^(\d+) destinos?$/u'                         => '$1 destinations',
			'/^(\d+) resultados?$/u'                       => '$1 results',
			'/^(\d+) documentos?$/u'                       => '$1 documents',
			'/^Pregunta (\d+) de (\d+)$/u'                 => 'Question $1 of $2',
			'/^Paso (\d+)$/u'                              => 'Step $1',
			'/^de (\d+)$/u'                                => 'of $1',
			'/^Ej: ([\w\s\/#.,$%-]+)$/u'                    => 'E.g.: $1',
			'/^© (\d{4}) Boxex · Unlimited Courier$/u'     => '© $1 Boxex · Unlimited Courier',
		),
		'zh' => array(
			'/^(\d+) oficinas?$/u'                         => '$1 个办事处',
			'/^(\d+) destinos?$/u'                         => '$1 个目的地',
			'/^(\d+) resultados?$/u'                       => '$1 条结果',
			'/^(\d+) documentos?$/u'                       => '$1 份文件',
			'/^Pregunta (\d+) de (\d+)$/u'                 => '第 $1 题，共 $2 题',
			'/^Paso (\d+)$/u'                              => '第 $1 步',
			'/^de (\d+)$/u'                                => '/ $1',
			'/^Ej: ([\w\s\/#.,$%-]+)$/u'                    => '例如：$1',
			'/^© (\d{4}) Boxex · Unlimited Courier$/u'     => '© $1 Boxex · Unlimited Courier',
		),
	);
	return isset( $p[ $lang ] ) ? $p[ $lang ] : array();
}

/** ¿Vale la pena registrar esta cadena como pendiente de traducir? */
function bxi_translatable( $k ) {
	return (bool) preg_match( '/\p{L}{2}/u', $k )
		&& ! preg_match( '#^(https?://|www\.|[\w.+-]+@[\w.-]+$)#i', $k )
		&& ! preg_match( '/^[\d\s+().\-]+$/', $k )
		&& strlen( $k ) < 600;
}

/** Busca la traducción de una cadena (con espacios ya normalizados). */
function bxi_lookup( $k, $lang, array $dict, array $patterns ) {
	if ( ! empty( $GLOBALS['bxi_done'][ $k ] ) ) {
		return null; // ya traducido en servidor (p. ej. titulares del hero)
	}
	if ( isset( $dict[ $k ] ) && '' !== $dict[ $k ] ) {
		return $dict[ $k ];
	}
	foreach ( $patterns as $re => $rep ) {
		if ( preg_match( $re, $k ) ) {
			return preg_replace( $re, $rep, $k );
		}
	}
	// Títulos de página «Sección | Sitio»: se traduce solo la sección.
	if ( false !== strpos( $k, ' | ' ) ) {
		list( $left, $right ) = explode( ' | ', $k, 2 );
		$hit = bxi_lookup( $left, $lang, $dict, $patterns );
		if ( null !== $hit ) {
			return $hit . ' | ' . $right;
		}
		return null;
	}
	if ( bxi_translatable( $k ) ) {
		$GLOBALS['bxi_missing'][ $k ] = 1;
	}
	return null;
}

/* ------------------------------------------------------------------ */
/* Traductor de salida                                                 */
/* ------------------------------------------------------------------ */

/** Antepone el prefijo de idioma a un enlace interno. */
function bxi_prefix_url( $url, $lang ) {
	if ( 'es' === $lang || '' === $url || '#' === $url[0] ) {
		return $url;
	}
	$home   = rtrim( (string) get_option( 'home' ), '/' );
	$origin = (string) preg_replace( '#^(https?://[^/]+).*$#i', '$1', $home );
	$base   = rtrim( (string) wp_parse_url( $home, PHP_URL_PATH ), '/' );
	$pre    = '';
	if ( preg_match( '#^https?://#i', $url ) ) {
		if ( 0 !== stripos( $url, $origin ) ) {
			return $url; // enlace externo
		}
		$pre = $origin;
		$url = (string) substr( $url, strlen( $origin ) );
		if ( '' === $url ) {
			$url = '/';
		}
	} elseif ( '/' !== $url[0] || ( isset( $url[1] ) && '/' === $url[1] ) ) {
		return $url; // relativo, mailto:, tel:, //externo
	}
	$rel = ( $base && 0 === strpos( $url, $base ) ) ? (string) substr( $url, strlen( $base ) ) : $url;
	if ( '' === $rel || '?' === $rel[0] || '#' === $rel[0] ) {
		$rel = '/' . $rel;
	}
	$path = (string) preg_replace( '/[?#].*$/', '', $rel );
	if ( preg_match( '#^/(en|zh)(/|$)#', $path )
		|| preg_match( '#^/(wp-|xmlrpc\.php|feed)#', $path )
		|| preg_match( '#\.(pdf|jpe?g|png|webp|svg|gif|zip|mp4|css|js|ico|txt|xml|json)$#i', $path ) ) {
		return $pre . $url;
	}
	return $pre . $base . '/' . $lang . $rel;
}

/** Procesa el HTML completo: traduce textos y atributos y añade el prefijo a los enlaces. */
/**
 * Todo enlace al casillero apunta a la raíz del portal de clientes, sin /register ni /app.
 * Cubre también las direcciones guardadas en la base de datos por versiones anteriores.
 */
function bxc_fix_casillero_html( $html ) {
	return preg_replace( '#https://clientes\.boxexpress\.com/(?:register|app)/?(?=["\'\s?\#<])#i', 'https://clientes.boxexpress.com/', $html );
}

add_action(
	'template_redirect',
	static function () {
		if ( is_feed() || is_robots() || wp_doing_ajax() ) {
			return;
		}
		ob_start( 'bxc_fix_casillero_html' );
	},
	-1
);

function bxi_buffer( $html ) {
	$lang = bxi_lang();
	if ( 'es' === $lang || '' === $html || false === stripos( $html, '<html' ) ) {
		return $html;
	}
	$dict     = bxi_dict( $lang );
	$patterns = bxi_patterns( $lang );

	$parts = preg_split(
		'#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>|<svg\b.*?</svg>|<!--.*?-->|<(?:[^>"\']++|"[^"]*+"|\'[^\']*+\')*+>)#is',
		$html,
		-1,
		PREG_SPLIT_DELIM_CAPTURE
	);

	if ( ! is_array( $parts ) ) {
		return $html;
	}
	$skip_depth = 0;
	$opt_idx    = null;
	$opt_orig   = '';
	foreach ( $parts as $i => $tok ) {
		if ( '' === $tok ) {
			continue;
		}
		if ( '<' !== $tok[0] ) { // texto
			if ( $skip_depth ) {
				continue;
			}
			if ( ! preg_match( '/^(\s*)(.*?)(\s*)$/su', $tok, $m ) || '' === $m[2] ) {
				continue;
			}
			$k  = bxi_key( $m[2] );
			$tr = bxi_lookup( $k, $lang, $dict, $patterns );
			if ( null !== $tr ) {
				$parts[ $i ] = $m[1] . htmlspecialchars( $tr, ENT_NOQUOTES, 'UTF-8' ) . $m[3];
				if ( null !== $opt_idx ) {
					$parts[ $opt_idx ] = preg_replace( '/^<option\b/i', '<option value="' . htmlspecialchars( $k, ENT_QUOTES, 'UTF-8' ) . '"', $parts[ $opt_idx ] );
				}
			}
			$opt_idx = null;
			continue;
		}
		if ( 0 === strncasecmp( $tok, '<script', 7 ) || 0 === strncasecmp( $tok, '<style', 6 ) || 0 === strncasecmp( $tok, '<svg', 4 ) || 0 === strncmp( $tok, '<!--', 4 ) ) {
			continue;
		}
		// Barra de administración de WordPress: no se traduce ni se registra.
		if ( $skip_depth || preg_match( '/\bid=["\']wpadminbar["\']/i', $tok ) ) {
			if ( preg_match( '/^<div\b/i', $tok ) ) {
				++$skip_depth;
			} elseif ( preg_match( '/^<\/div\b/i', $tok ) ) {
				--$skip_depth;
			}
			continue;
		}
		$opt_idx = null;
		if ( 0 === strncasecmp( $tok, '<option', 7 ) && ! preg_match( '/\svalue\s*=/i', $tok ) ) {
			$opt_idx = $i;
		}
		// Enlaces internos con prefijo de idioma (salvo el selector de idioma).
		if ( preg_match( '/^<(a|form|area)\b/i', $tok ) && ! preg_match( '/\shreflang\s*=/i', $tok ) ) {
			$tok = preg_replace_callback(
				'/(\s(?:href|action)=)(["\'])(.*?)\2/is',
				static function ( $m ) use ( $lang ) {
					return $m[1] . $m[2] . bxi_prefix_url( html_entity_decode( $m[3], ENT_QUOTES | ENT_HTML5, 'UTF-8' ), $lang ) . $m[2];
				},
				$tok
			);
		}
		// Atributos con texto visible o leído por lectores de pantalla.
		if ( 0 !== strncasecmp( $tok, '<link', 5 ) && preg_match( '/\s(alt|placeholder|aria-label|title|data-title|data-label|data-bubble-text)\s*=/i', $tok ) ) {
			$tok = preg_replace_callback(
				'/(\s(?:alt|placeholder|aria-label|title|data-title|data-label|data-bubble-text)=)(["\'])(.*?)\2/is',
				static function ( $m ) use ( $lang, $dict, $patterns ) {
					$k  = bxi_key( $m[3] );
					$tr = '' === $k ? null : bxi_lookup( $k, $lang, $dict, $patterns );
					return null === $tr ? $m[0] : $m[1] . $m[2] . htmlspecialchars( $tr, ENT_QUOTES, 'UTF-8' ) . $m[2];
				},
				$tok
			);
		}
		if ( 0 === strncasecmp( $tok, '<meta', 5 ) && preg_match( '/(name|property)=["\'](description|og:title|og:description|twitter:title|twitter:description)["\']/i', $tok ) ) {
			$tok = preg_replace_callback(
				'/(\scontent=)(["\'])(.*?)\2/is',
				static function ( $m ) use ( $lang, $dict, $patterns ) {
					$tr = bxi_lookup( bxi_key( $m[3] ), $lang, $dict, $patterns );
					return null === $tr ? $m[0] : $m[1] . $m[2] . htmlspecialchars( $tr, ENT_QUOTES, 'UTF-8' ) . $m[2];
				},
				$tok
			);
		}
		$parts[ $i ] = $tok;
	}
	return implode( '', $parts );
}

add_action(
	'template_redirect',
	static function () {
		if ( 'es' === bxi_lang() || is_feed() || is_robots() || wp_doing_ajax() ) {
			return;
		}
		ob_start( 'bxi_buffer' );
	},
	0
);

/** Guarda al final de la petición las cadenas nuevas sin traducción. */
add_action(
	'shutdown',
	static function () {
		if ( empty( $GLOBALS['bxi_missing'] ) || 'es' === bxi_lang() ) {
			return;
		}
		$lang = bxi_lang();
		$log  = get_option( 'bx_i18n_missing', array() );
		$log  = is_array( $log ) ? $log : array();
		$new  = 0;
		foreach ( array_keys( $GLOBALS['bxi_missing'] ) as $k ) {
			if ( ! isset( $log[ $k ] ) && count( $log ) < 400 ) {
				$log[ $k ] = $lang;
				++$new;
			}
		}
		if ( $new ) {
			update_option( 'bx_i18n_missing', $log, false );
		}
	}
);

/* ------------------------------------------------------------------ */
/* Cabecera: idioma del documento, canónica y alternativas             */
/* ------------------------------------------------------------------ */

add_filter(
	'language_attributes',
	static function ( $out ) {
		$l = bxi_langs()[ bxi_lang() ]['html'];
		return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $l ) . '"', $out );
	}
);

add_filter(
	'redirect_canonical',
	static function ( $redirect ) {
		return 'es' === bxi_lang() ? $redirect : false;
	}
);

/** Ruta de la página actual sin prefijo de idioma, con su consulta. */
function bxi_current_path() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security
	$uri = preg_replace( '/[^\x21-\x7e]/', '', $uri );
	return '' === $uri ? '/' : $uri;
}

/** Dirección de la página actual en otro idioma. */
function bxi_url_for( $lang, $path = null ) {
	$path   = null === $path ? bxi_current_path() : $path;
	$home   = rtrim( (string) get_option( 'home' ), '/' );
	$prefix = 'es' === $lang ? '' : '/' . $lang;
	return $home . $prefix . ( '/' === $path[0] ? $path : '/' . $path );
}

remove_action( 'wp_head', 'rel_canonical' );
add_action(
	'wp_head',
	static function () {
		if ( is_404() ) {
			return;
		}
		$path = strtok( bxi_current_path(), '?' );
		$cur  = bxi_lang();
		echo '<link rel="canonical" href="' . esc_url( bxi_url_for( $cur, $path ) ) . '">' . "\n";
		foreach ( bxi_langs() as $code => $info ) {
			echo '<link rel="alternate" hreflang="' . esc_attr( $info['html'] ) . '" href="' . esc_url( bxi_url_for( $code, $path ) ) . '">' . "\n";
		}
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( bxi_url_for( 'es', $path ) ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( bxi_langs()[ $cur ]['og'] ) . '">' . "\n";
	},
	1
);

/* ------------------------------------------------------------------ */
/* Selector de idioma                                                  */
/* ------------------------------------------------------------------ */

/** Selector de idioma (ES · EN · 中文). $variant: 'bar' (barra superior) o 'menu' (menú móvil). */
function bxi_switcher( $variant = 'bar' ) {
	$cur  = bxi_lang();
	$path = bxi_current_path();
	$cls  = array(
		'bar'  => array( 'wrap' => 'ml-3 flex h-5 shrink-0 items-center gap-1.5 border-l border-white/30 pl-6', 'a' => 'rounded-md px-3 py-1 font-medium hover:underline', 'on' => 'bg-white/15 text-white', 'off' => 'text-white/80' ),
		'menu' => array( 'wrap' => 'mb-4 flex items-center gap-2', 'a' => 'rounded-full border border-brand-line px-3.5 py-1.5 text-sm font-medium', 'on' => 'border-brand-blue bg-brand-blue text-white', 'off' => 'text-brand-blue hover:bg-brand-pale' ),
	);
	$c    = $cls[ 'menu' === $variant ? 'menu' : 'bar' ];
	$html = '<div class="' . esc_attr( $c['wrap'] ) . '" role="group" aria-label="Idioma">';
	foreach ( bxi_langs() as $code => $info ) {
		$on    = $code === $cur;
		$GLOBALS['bxi_done'][ bxi_key( $info['label'] ) ] = 1; // el nombre del idioma no se traduce
		$html .= sprintf(
			'<a href="%1$s" lang="%2$s" hreflang="%2$s" data-bx-lang="%3$s" class="%4$s"%5$s aria-label="%6$s">%7$s</a>',
			esc_url( bxi_url_for( $code, $path ) ),
			esc_attr( $info['html'] ),
			esc_attr( $code ),
			esc_attr( $c['a'] . ' ' . ( $on ? $c['on'] : $c['off'] ) ),
			$on ? ' aria-current="true"' : '',
			esc_attr( $info['name'] ),
			esc_html( $info['label'] )
		);
	}
	return $html . '</div>';
}

/** Aviso de traducción de cortesía en páginas legales (solo en inglés y mandarín). El texto sale en español y el traductor lo convierte. */
function bxi_notice() {
	if ( 'es' === bxi_lang() ) {
		return;
	}
	echo '<div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6"><p class="rounded-xl border border-brand-line bg-brand-pale px-4 py-3 text-[13px] leading-[1.6] text-brand-blue/80">Esta página se ofrece con una traducción de cortesía. Los documentos oficiales están disponibles únicamente en español y, si hay alguna diferencia, prevalece la versión en español.</p></div>';
}

/** Traducciones que necesita el JavaScript (textos que se dibujan en el navegador). */
function bxi_js_dict( $lang ) {
	if ( 'es' === $lang ) {
		return array();
	}
	$file = BXC_DIR . 'languages/js-keys.json';
	$keys = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
	$dict = bxi_dict( $lang );
	$out  = array();
	foreach ( (array) $keys as $k ) {
		if ( isset( $dict[ $k ] ) && '' !== $dict[ $k ] ) {
			$out[ $k ] = $dict[ $k ];
		}
	}
	return $out;
}

/* ------------------------------------------------------------------ */
/* Pantalla de administración: Boxex › Idiomas                         */
/* ------------------------------------------------------------------ */

add_action(
	'admin_menu',
	static function () {
		add_submenu_page( 'boxex', 'Idiomas y traducciones', 'Idiomas', 'edit_pages', 'boxex-idiomas', 'bxi_render_admin' );
	},
	30
);

add_action( 'admin_post_bxi_save', 'bxi_handle_save' );

/** Todas las cadenas conocidas con su estado. */
function bxi_rows() {
	$en  = bxi_dict( 'en' );
	$zh  = bxi_dict( 'zh' );
	$log = get_option( 'bx_i18n_missing', array() );
	$log = is_array( $log ) ? $log : array();
	$keys = array_unique( array_merge( array_keys( bxi_shipped( 'en' ) ), array_keys( bxi_shipped( 'zh' ) ), array_keys( bxi_overrides( 'en' ) ), array_keys( bxi_overrides( 'zh' ) ), array_keys( $log ) ) );
	$rows = array();
	foreach ( $keys as $k ) {
		$rows[] = array(
			'es'      => (string) $k,
			'en'      => (string) ( $en[ $k ] ?? '' ),
			'zh'      => (string) ( $zh[ $k ] ?? '' ),
			'pending' => empty( $en[ $k ] ) || empty( $zh[ $k ] ),
			'edited'  => isset( bxi_overrides( 'en' )[ $k ] ) || isset( bxi_overrides( 'zh' )[ $k ] ),
		);
	}
	return $rows;
}

function bxi_render_admin() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'No tienes permiso para ver esta pantalla.' );
	}
	$view  = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification
	$s     = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged = max( 1, isset( $_GET['paged'] ) ? (int) $_GET['paged'] : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$all   = bxi_rows();
	$total = count( $all );
	$pend  = count( array_filter( $all, static fn( $r ) => $r['pending'] ) );
	$edit  = count( array_filter( $all, static fn( $r ) => $r['edited'] ) );
	$rows  = array_values(
		array_filter(
			$all,
			static function ( $r ) use ( $view, $s ) {
				if ( 'pending' === $view && ! $r['pending'] ) {
					return false;
				}
				if ( 'edited' === $view && ! $r['edited'] ) {
					return false;
				}
				return '' === $s || false !== mb_stripos( $r['es'] . ' ' . $r['en'] . ' ' . $r['zh'], $s );
			}
		)
	);
	usort( $rows, static fn( $a, $b ) => ( $b['pending'] <=> $a['pending'] ) ?: strcasecmp( $a['es'], $b['es'] ) );
	$per   = 40;
	$pages = max( 1, (int) ceil( count( $rows ) / $per ) );
	$paged = min( $paged, $pages );
	$slice = array_slice( $rows, ( $paged - 1 ) * $per, $per );
	$base  = admin_url( 'admin.php?page=boxex-idiomas' );
	?>
	<div class="wrap">
		<h1>Boxex · Idiomas y traducciones</h1>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p>Traducciones guardadas.</p></div>
		<?php endif; ?>
		<p>El sitio se escribe en <strong>español</strong> y se muestra también en <strong>inglés</strong> (<code>/en/</code>) y <strong>mandarín simplificado</strong> (<code>/zh/</code>). Cada texto en español tiene aquí su traducción. Si cambias un texto en español, su traducción deja de aplicarse y aparece como <strong>pendiente</strong>: escríbela en esta pantalla.</p>
		<p><strong><?php echo (int) $total; ?></strong> textos · <strong><?php echo (int) $pend; ?></strong> pendientes · <strong><?php echo (int) $edit; ?></strong> editados por ti.</p>
		<ul class="subsubsub">
			<li><a href="<?php echo esc_url( $base ); ?>" class="<?php echo 'all' === $view ? 'current' : ''; ?>">Todos</a> |</li>
			<li><a href="<?php echo esc_url( add_query_arg( 'view', 'pending', $base ) ); ?>" class="<?php echo 'pending' === $view ? 'current' : ''; ?>">Pendientes (<?php echo (int) $pend; ?>)</a> |</li>
			<li><a href="<?php echo esc_url( add_query_arg( 'view', 'edited', $base ) ); ?>" class="<?php echo 'edited' === $view ? 'current' : ''; ?>">Editados (<?php echo (int) $edit; ?>)</a></li>
		</ul>
		<form method="get" class="search-box" style="margin:0 0 10px">
			<input type="hidden" name="page" value="boxex-idiomas"><input type="hidden" name="view" value="<?php echo esc_attr( $view ); ?>">
			<input type="search" name="s" value="<?php echo esc_attr( $s ); ?>" placeholder="Buscar en cualquier idioma">
			<button class="button">Buscar</button>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'bxi_save' ); ?>
			<input type="hidden" name="action" value="bxi_save">
			<input type="hidden" name="back" value="<?php echo esc_attr( add_query_arg( array( 'view' => $view, 's' => $s, 'paged' => $paged ), $base ) ); ?>">
			<table class="widefat striped" style="table-layout:fixed">
				<thead><tr><th style="width:30%">Español (original)</th><th style="width:35%">English</th><th>中文（简体）</th></tr></thead>
				<tbody>
				<?php foreach ( $slice as $r ) : $id = md5( $r['es'] ); $long = mb_strlen( $r['es'] ) > 70; ?>
					<tr>
						<td><?php echo esc_html( $r['es'] ); ?><input type="hidden" name="es[<?php echo esc_attr( $id ); ?>]" value="<?php echo esc_attr( $r['es'] ); ?>"></td>
						<?php foreach ( array( 'en', 'zh' ) as $l ) : ?>
							<td>
								<?php if ( $long ) : ?>
									<textarea class="widefat" rows="3" name="tr[<?php echo esc_attr( $id ); ?>][<?php echo esc_attr( $l ); ?>]" maxlength="2000"><?php echo esc_textarea( $r[ $l ] ); ?></textarea>
								<?php else : ?>
									<input type="text" class="widefat" name="tr[<?php echo esc_attr( $id ); ?>][<?php echo esc_attr( $l ); ?>]" value="<?php echo esc_attr( $r[ $l ] ); ?>" maxlength="2000"<?php echo '' === $r[ $l ] ? ' style="border-color:#d63638"' : ''; ?>>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<?php if ( ! $slice ) : ?><tr><td colspan="3">No hay textos con ese filtro.</td></tr><?php endif; ?>
				</tbody>
			</table>
			<p class="submit"><button type="submit" class="button button-primary">Guardar traducciones</button></p>
		</form>
		<?php
		echo wp_kses_post(
			paginate_links(
				array(
					'base'      => add_query_arg( 'paged', '%#%', add_query_arg( array( 'view' => $view, 's' => $s ), $base ) ),
					'format'    => '',
					'current'   => $paged,
					'total'     => $pages,
					'prev_text' => '‹',
					'next_text' => '›',
				)
			)
		);
		?>
		<p class="description">Un campo en rojo está sin traducir. Para volver a la traducción original del plugin, deja el campo igual que el original o bórralo. Los formularios siguen enviando sus datos al equipo en español.</p>
	</div>
	<?php
}

function bxi_handle_save() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'No tienes permiso.' );
	}
	check_admin_referer( 'bxi_save' );
	$es = isset( $_POST['es'] ) && is_array( $_POST['es'] ) ? wp_unslash( $_POST['es'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$tr = isset( $_POST['tr'] ) && is_array( $_POST['tr'] ) ? wp_unslash( $_POST['tr'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$ov = bxi_overrides();
	foreach ( $es as $id => $src ) {
		$src = bxi_key( sanitize_text_field( (string) $src ) );
		if ( '' === $src || ! isset( $tr[ $id ] ) || ! is_array( $tr[ $id ] ) ) {
			continue;
		}
		foreach ( array( 'en', 'zh' ) as $l ) {
			$val = isset( $tr[ $id ][ $l ] ) ? trim( wp_strip_all_tags( (string) $tr[ $id ][ $l ] ) ) : '';
			$val = mb_substr( $val, 0, 2000 );
			$orig = bxi_shipped( $l )[ $src ] ?? '';
			if ( '' === $val || $val === $orig ) {
				unset( $ov[ $l ][ $src ] );
			} else {
				$ov[ $l ][ $src ] = $val;
			}
		}
	}
	update_option( 'bx_i18n_ov', $ov, false );
	// Lo que ya tiene traducción sale de la lista de pendientes.
	$log = get_option( 'bx_i18n_missing', array() );
	if ( is_array( $log ) && $log ) {
		foreach ( array_keys( $log ) as $k ) {
			if ( ! empty( ( $ov['en'][ $k ] ?? bxi_shipped( 'en' )[ $k ] ?? '' ) ) && ! empty( ( $ov['zh'][ $k ] ?? bxi_shipped( 'zh' )[ $k ] ?? '' ) ) ) {
				unset( $log[ $k ] );
			}
		}
		update_option( 'bx_i18n_missing', $log, false );
	}
	$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : admin_url( 'admin.php?page=boxex-idiomas' );
	wp_safe_redirect( add_query_arg( 'saved', '1', $back ) );
	exit;
}
