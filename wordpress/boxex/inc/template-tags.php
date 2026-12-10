<?php
/**
 * Funciones de plantilla del tema Boxex.
 * Cada una reproduce un componente de la versión Next.js (mismas clases).
 */
defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ */
/* Utilidades                                                           */
/* ------------------------------------------------------------------ */

/** Normaliza un enlace del panel: «/ruta» → URL del sitio; «#ancla» y https:// quedan igual. */
function bx_url( $u ) {
	$u = trim( (string) $u );
	if ( '' === $u ) {
		return '';
	}
	if ( '#' === $u[0] || preg_match( '#^(https?:|mailto:|tel:)#i', $u ) ) {
		return $u;
	}
	if ( '/' === $u[0] ) {
		$hash  = '';
		$query = '';
		if ( false !== ( $p = strpos( $u, '#' ) ) ) {
			$hash = substr( $u, $p );
			$u    = substr( $u, 0, $p );
		}
		if ( false !== ( $p = strpos( $u, '?' ) ) ) {
			$query = substr( $u, $p );
			$u     = substr( $u, 0, $p );
		}
		return trailingslashit( home_url( $u ) ) . $query . $hash;
	}
	return $u;
}

function bx_is_external( $url ) {
	return (bool) preg_match( '#^https?://#i', $url ) && 0 !== strpos( $url, home_url() );
}

/** Atributos target/rel para enlaces externos. */
function bx_link_attrs( $url ) {
	return bx_is_external( $url ) ? ' target="_blank" rel="noopener noreferrer"' : '';
}

const BX_BTN_BASE = 'inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 h-9 px-4 py-2 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg]:size-4';

/** Clases de un botón según su variante. */
function bx_btn_classes( $variant = 'outline', $extra = '' ) {
	$map = array(
		'gold'          => 'bg-brand-gold text-brand-blue hover:bg-brand-gold/90',
		'blue'          => 'bg-brand-blue text-white hover:bg-brand-blue/90',
		'outline'       => 'border border-input bg-background hover:bg-accent hover:text-accent-foreground',
		'outline-light' => 'border border-white/40 bg-white/10 text-white backdrop-blur-sm hover:bg-white/20 hover:text-white',
		'outline-dark'  => 'border border-white/30 bg-white/10 text-white hover:bg-white/20 hover:text-white',
		'whatsapp'      => 'bg-[#1fb45b] text-white hover:bg-[#1fb45b]/90',
	);
	return BX_BTN_BASE . ' ' . ( $map[ $variant ] ?? $map['outline'] ) . ( $extra ? ' ' . $extra : '' );
}

/** Imprime un botón-enlace. $arrow: agrega la flecha →. */
function bx_btn( $label, $url, $variant = 'outline', $arrow = false, $extra = '', $icon = '' ) {
	$url = bx_url( $url );
	printf(
		'<a href="%1$s" class="%2$s"%3$s>%4$s%5$s%6$s</a>',
		esc_url( $url ),
		esc_attr( bx_btn_classes( $variant, $extra ) ),
		bx_link_attrs( $url ), // phpcs:ignore WordPress.Security.EscapeOutput
		$icon ? bx_icon( $icon ) : '', // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( $label ),
		$arrow ? bx_icon( 'arrow-right' ) : '' // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/** Abre un bloque con revelado al hacer scroll. */
function bx_reveal( $delay = 0, $class = '', $tag = 'div', $attrs = '' ) {
	printf( '<%1$s class="bx-reveal %2$s" style="--d:%3$dms"%4$s>', esc_attr( $tag ), esc_attr( $class ), (int) $delay, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput
}
function bx_reveal_end( $tag = 'div' ) {
	echo '</' . esc_html( $tag ) . '>';
}

/** Encabezado de sección (etiqueta dorada + título + texto). */
function bx_section_head( $kicker, $title, $desc = '', $id = '', $title_class = 'text-[32px] lg:text-[46px]', $kicker_class = 'text-brand-gold' ) {
	echo '<span class="text-[11px] font-bold uppercase tracking-[0.2em] ' . esc_attr( $kicker_class ) . '">' . esc_html( $kicker ) . '</span>';
	printf( '<h2%1$s class="mb-3 mt-3 font-bold leading-[1.08] tracking-[-0.045em] %2$s">%3$s</h2>', $id ? ' id="' . esc_attr( $id ) . '"' : '', esc_attr( $title_class ), esc_html( $title ) );
	if ( $desc ) {
		echo '<p class="text-[15px] leading-[1.75]">' . esc_html( $desc ) . '</p>';
	}
}

/* ------------------------------------------------------------------ */
/* Menús                                                                */
/* ------------------------------------------------------------------ */

function bx_menu_fallback( $location ) {
	$d = array(
		'primary' => array( array( 'Inicio', '/' ), array( 'Servicios', '/servicios' ), array( 'Casillero virtual', '/mi-casillero' ), array( 'Destinos', '/destinos' ), array( 'Oficinas', '/oficinas' ), array( 'Ayuda y contacto', '/ayuda' ) ),
		'utility' => array( array( 'Condiciones y restricciones', '/condiciones' ), array( 'PQRs', '/pqr' ), array( '¿Quieres ser nuestro aliado?', '/aliados' ), array( 'Rastrea tu envío', '/rastreo' ), array( 'Pagos', '/pagos' ) ),
		'legal'   => array( array( 'Condiciones y restricciones', '/condiciones' ), array( 'Protección de datos', '/legal' ) ),
	);
	return $d[ $location ] ?? array();
}

/** Elementos de un menú como [titulo, url, activo]. */
function bx_menu_items( $location ) {
	$items = array();
	$locs  = get_nav_menu_locations();
	if ( ! empty( $locs[ $location ] ) ) {
		$cur = untrailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
		foreach ( (array) wp_get_nav_menu_items( $locs[ $location ] ) as $it ) {
			$path    = untrailingslashit( (string) wp_parse_url( $it->url, PHP_URL_PATH ) );
			$items[] = array( $it->title, $it->url, ( $path === $cur ) || ( '' === $path && '' === $cur ) );
		}
	}
	if ( ! $items ) {
		$cur = untrailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
		foreach ( bx_menu_fallback( $location ) as $r ) {
			$u       = bx_url( $r[1] );
			$items[] = array( $r[0], $u, untrailingslashit( (string) wp_parse_url( $u, PHP_URL_PATH ) ) === $cur );
		}
	}
	return $items;
}

/* ------------------------------------------------------------------ */
/* Imágenes de marca                                                    */
/* ------------------------------------------------------------------ */

/** <img> de una imagen de marca (con respaldo por defecto). */
function bx_brand_img( $key, $class = '', $alt = '', $extra = '' ) {
	$id = (int) bx_opt( $key );
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image( $id, 'full', false, array_filter( array( 'class' => $class, 'alt' => $alt, 'decoding' => 'async' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	printf( '<img src="%1$s" alt="%2$s" class="%3$s" %4$s>', esc_url( bx_brand_image_url( $key ) ), esc_attr( $alt ), esc_attr( $class ), $extra ); // phpcs:ignore WordPress.Security.EscapeOutput
}

function bx_logo( $class = 'h-11 w-auto lg:h-12' ) {
	if ( has_custom_logo() && ! bx_opt( 'logo' ) ) {
		$id = get_theme_mod( 'custom_logo' );
		echo wp_get_attachment_image( $id, 'full', false, array( 'class' => $class, 'alt' => 'Boxex' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	bx_brand_img( 'logo', $class, 'Boxex', 'width="736" height="241"' );
}

/* ------------------------------------------------------------------ */
/* Hero de página (componente PageIntro)                                */
/* ------------------------------------------------------------------ */

/**
 * Hero a ancho completo con la imagen, título palabra por palabra, botones y puntos.
 *
 * @param array $h Datos de bx_hero_data() (se pueden sobrescribir).
 */
function bx_hero( array $h ) {
	$words = function_exists( 'bxi_hero_words' ) ? bxi_hero_words( $h['title'] ) : preg_split( '/\s+/', trim( (string) $h['title'] ) );
	$n     = count( $words );
	$cls   = 'absolute inset-0 size-full object-cover object-[72%_center] lg:object-center';
	echo '<section class="relative isolate overflow-hidden bg-[#04102e]"><div aria-hidden="true" class="hero-bg absolute inset-0 -z-10">';
	if ( ! empty( $h['image'] ) && wp_attachment_is_image( (int) $h['image'] ) ) {
		echo wp_get_attachment_image( (int) $h['image'], 'full', false, array( 'class' => $cls, 'alt' => '', 'sizes' => '100vw', 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( ! empty( $h['img_default'] ) ) {
		printf( '<img src="%s" alt="" class="%s" fetchpriority="high" decoding="async">', esc_url( $h['img_default'] ), esc_attr( $cls ) );
	}
	echo '</div>';
	echo '<div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-r from-[#04102e]/90 via-[#04102e]/55 to-[#04102e]/5"></div>';
	echo '<div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-t from-[#04102e]/75 via-transparent to-[#04102e]/20"></div>';
	echo '<div class="mx-auto flex min-h-[68vh] max-w-6xl flex-col justify-center px-6 pb-20 pt-14 lg:min-h-[76vh]">';
	printf(
		'<nav aria-label="Ruta de navegación" class="hero-fade mb-8 text-xs text-white/60"><a href="%s" class="hover:text-white hover:underline">Inicio</a><span class="mx-2">/</span><span class="text-white/85">%s</span></nav>',
		esc_url( home_url( '/' ) ),
		esc_html( $h['kicker'] )
	);
	echo '<div class="flex max-w-2xl flex-col">';
	printf( '<span class="hero-fade mb-6 inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[13px] text-white/90 backdrop-blur-sm" style="--d:0.05s"><span class="size-[7px] rounded-full bg-brand-gold"></span>%s</span>', esc_html( $h['kicker'] ) );
	echo '<h1 class="mb-6 text-[40px] font-bold leading-[1.04] tracking-[-0.06em] text-white sm:text-[56px] lg:text-[66px]">';
	foreach ( $words as $i => $w ) {
		printf(
			'<span class="inline-block overflow-hidden pb-[0.08em] align-bottom"><span class="hero-word inline-block%1$s" style="--i:%2$d">%3$s</span></span>%4$s',
			$i === $n - 1 ? ' text-brand-gold' : '',
			(int) $i,
			esc_html( $w ),
			$i < $n - 1 ? ' ' : ''
		);
	}
	echo '</h1>';
	if ( ! empty( $h['desc'] ) ) {
		printf( '<p class="hero-fade mb-8 max-w-[520px] text-[17px] leading-[1.65] text-white/80" style="--d:0.35s">%s</p>', esc_html( $h['desc'] ) );
	}
	if ( ! empty( $h['a1'][0] ) && ! empty( $h['a1'][1] ) ) {
		echo '<div class="hero-fade flex flex-wrap gap-3" style="--d:0.5s">';
		bx_btn( $h['a1'][0], $h['a1'][1], 'gold', true );
		if ( ! empty( $h['a2'][0] ) && ! empty( $h['a2'][1] ) ) {
			bx_btn( $h['a2'][0], $h['a2'][1], 'outline-light' );
		}
		echo '</div>';
	}
	if ( ! empty( $h['hl'] ) ) {
		echo '<ul class="hero-fade mt-7 flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-white/75" style="--d:0.6s">';
		foreach ( $h['hl'] as $item ) {
			echo '<li class="flex items-center gap-1.5">' . bx_icon( 'check', 'size-4 text-brand-gold' ) . esc_html( $item ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
	}
	echo '</div></div>';
	echo '<a href="#contenido" class="hero-fade absolute bottom-6 left-1/2 flex w-fit -translate-x-1/2 items-center gap-3 text-[11px] text-white/70 transition-colors hover:text-white lg:left-16 lg:translate-x-0" style="--d:0.7s">Sigue explorando <span class="hero-float inline-block text-base">↓</span></a>';
	echo '</section>';
	printf( '<div id="contenido" class="%s"></div>', ! empty( $h['flush'] ) ? 'scroll-mt-28' : 'scroll-mt-28 pt-14 lg:pt-16' );
}

/** Hero de la página actual (usa bx_hero_data). */
function bx_page_hero( $overrides = array() ) {
	if ( ! function_exists( 'bx_hero_data' ) ) {
		return;
	}
	bx_hero( array_merge( bx_hero_data( get_queried_object_id() ), $overrides ) );
}

/* ------------------------------------------------------------------ */
/* Bloques repetidos                                                    */
/* ------------------------------------------------------------------ */

/** Franja azul «Lo que importa, hazlo llegar.» */
function bx_final_cta() {
	echo '<section class="bg-brand-blue text-white">';
	bx_reveal( 0, 'mx-auto flex max-w-6xl flex-col items-start gap-6 px-6 py-12 sm:flex-row sm:items-center sm:justify-between lg:py-[65px]' );
	echo '<div><h2 class="mb-3 text-[32px] font-bold text-white lg:text-[42px]">Lo que importa, hazlo llegar.</h2><p class="max-w-[590px] text-[15px] text-white/80">Cuéntanos qué quieres enviar. Te ayudamos a elegir la opción para tu destino.</p></div>';
	bx_btn( 'Preparar mi envío', '/cotizar', 'gold', true, 'shrink-0' );
	bx_reveal_end();
	echo '</section>';
}

/** Lista de preguntas con <details>. $query: args de WP_Query. */
function bx_faq_details( array $meta_filter, $class_item = 'py-[23px]' ) {
	$faqs = get_posts(
		array(
			'post_type'      => 'bx_faq',
			'posts_per_page' => 50,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'meta_query'     => array( array( 'key' => '_bx_' . $meta_filter['key'], 'value' => '1' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $faqs as $f ) {
		printf(
			'<details class="group cursor-pointer %1$s"><summary class="flex cursor-pointer list-none items-center justify-between gap-5 text-[16px] font-semibold leading-[1.5] text-brand-blue marker:content-none">%2$s<span class="shrink-0 text-[23px] font-normal text-brand-gold transition-transform duration-200 group-open:rotate-45">+</span></summary><p class="mt-2 pr-8 text-[15px] leading-[1.7] text-brand-blue/70">%3$s</p></details>',
			esc_attr( $class_item ),
			esc_html( get_the_title( $f ) ),
			esc_html( wp_strip_all_tags( $f->post_content ) )
		);
	}
}

/** Sección de «pregunta frecuente» con el formato estándar. */
function bx_pdf_url( $attachment_id ) {
	return $attachment_id ? (string) wp_get_attachment_url( (int) $attachment_id ) : '';
}

function bx_file_size( $attachment_id ) {
	$f = get_attached_file( (int) $attachment_id );
	if ( ! $f || ! file_exists( $f ) ) {
		return '';
	}
	$b = filesize( $f );
	return $b >= 1048576 ? number_format_i18n( $b / 1048576, 1 ) . ' MB' : (string) round( $b / 1024 ) . ' KB';
}

/** Bandera de un país (flagcdn). */
function bx_flag_url( $iso, $w = 320 ) {
	return $iso ? 'https://flagcdn.com/w' . (int) $w . '/' . strtolower( $iso ) . '.png' : '';
}

/** Texto con saltos de línea → HTML escapado con <br>. */
function bx_br( $text ) {
	return nl2br( esc_html( (string) $text ) );
}

/** Sustituye wa.me con el número configurado. */
function bx_wa( $message = '' ) {
	return function_exists( 'bx_whatsapp_url' ) ? bx_whatsapp_url( $message ) : '#';
}

/* ------------------------------------------------------------------ */
/* Cortina de transición                                                */
/* ------------------------------------------------------------------ */

function bx_curtain_scene() {
	global $wp;
	$seg    = explode( '/', trim( (string) $wp->request, '/' ) )[0];
	$scenes = array(
		''                 => array( 'Desde USA. Hasta los tuyos.', 'familia' ),
		'servicios'        => array( 'Servicios', 'boxy' ),
		'recogida-en-casa' => array( 'Recogida en casa', 'boxy' ),
		'mi-casillero'     => array( 'Casillero virtual', 'boxyta' ),
		'destinos'         => array( 'Destinos', 'boxyta' ),
		'cotizar'          => array( 'Cotizar', 'boxyta' ),
		'rastreo'          => array( 'Rastreo', 'boxy' ),
		'oficinas'         => array( 'Oficinas', 'boxy' ),
		'nosotros'         => array( 'Nosotros', 'familia' ),
		'ayuda'            => array( 'Ayuda y contacto', 'boxella' ),
		'pqr'              => array( 'PQRs', 'boxy' ),
		'aliados'          => array( 'Aliados', 'boxy' ),
		'pagos'            => array( 'Pagos', 'boxella' ),
		'guias'            => array( 'Guías', 'boxyta' ),
		'condiciones'      => array( 'Condiciones', 'boxella' ),
		'legal'            => array( 'Aspectos legales', 'boxy' ),
		'encuesta'         => array( 'Encuesta', 'boxella' ),
	);
	return $scenes[ $seg ] ?? array( 'Unlimited Courier', 'boxy' );
}

function bx_curtain() {
	list( $label, $who ) = bx_curtain_scene();
	$keys = array( 'boxy' => 'ch_boxy', 'boxella' => 'ch_boxella', 'boxyta' => 'ch_boxyta', 'familia' => 'ch_familia' );
	$size = 'familia' === $who ? 'h-28 sm:h-36' : 'h-32 sm:h-40';
	echo '<div aria-hidden="true" class="page-curtain pointer-events-none fixed inset-0 z-[100] flex items-center justify-center overflow-hidden bg-[#04102e] motion-reduce:hidden">';
	echo '<div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(1,22,137,0.55),transparent_70%)]"></div>';
	echo '<div class="relative flex flex-col items-center px-6">';
	bx_brand_img( $keys[ $who ], 'curtain-mascot mb-6 w-auto drop-shadow-[0_18px_30px_rgba(0,0,0,0.45)] ' . $size, '', 'fetchpriority="high"' );
	echo '<div class="overflow-hidden pb-1">';
	bx_brand_img( 'logo_white', 'curtain-letter h-auto w-[240px] sm:w-[380px]', '', 'style="animation-delay:0.1s"' );
	echo '</div>';
	echo '<p class="curtain-meta mt-4 text-[11px] font-medium uppercase tracking-[0.32em] text-white/70 sm:text-xs"><span class="text-brand-gold">—</span> ' . esc_html( $label ) . ' <span class="text-brand-gold">—</span></p>';
	echo '<div class="mt-6 h-px w-40 overflow-hidden bg-white/15 sm:w-56"><div class="curtain-bar h-full w-full origin-left bg-brand-gold"></div></div>';
	echo '</div></div>';
}

/* ------------------------------------------------------------------ */
/* Servicios y destinos                                                 */
/* ------------------------------------------------------------------ */

/** Enlace de un servicio: URL propia o su página de detalle. */
function bx_service_url( $post ) {
	$own = bx_meta( $post->ID, 'url' );
	return $own ? bx_url( $own ) : get_permalink( $post );
}

/** Destinos como arreglos (nombre, modalidades, bandera, URL). */
function bx_destinos() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'bx_destino', 'posts_per_page' => 60, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $p ) {
		$out[] = array(
			'id'    => $p->ID,
			'name'  => get_the_title( $p ),
			'slug'  => $p->post_name,
			'modes' => array_values( array_filter( array_map( 'trim', explode( ',', (string) bx_meta( $p->ID, 'modes' ) ) ) ) ),
			'iso'   => bx_meta( $p->ID, 'iso' ),
			'url'   => get_permalink( $p ),
		);
	}
	return $out;
}

/** Tarjeta de destino con bandera (también en móvil). */
function bx_destination_card( array $d ) {
	$flag = bx_flag_url( $d['iso'] );
	echo '<div data-tilt data-rest="0" class="h-full" data-modes="' . esc_attr( implode( '|', $d['modes'] ) ) . '" data-destino>';
	echo '<a href="' . esc_url( $d['url'] ) . '" class="group relative flex h-full cursor-pointer items-center gap-4 rounded-2xl border border-white/60 bg-white/75 p-5 shadow-[0_15px_35px_rgba(1,22,137,0.1)] backdrop-blur-xl transition-shadow hover:border-white/80 hover:shadow-[0_20px_45px_rgba(1,22,137,0.2)] sm:p-6">';
	echo '<div class="flex min-w-0 flex-1 flex-col"><div class="mb-5 flex items-center justify-between"><span class="flex size-10 items-center justify-center rounded-xl bg-brand-soft-gold text-brand-blue">' . bx_icon( 'map-pin', 'size-5' ) . '</span>' . bx_icon( 'arrow-right', 'size-[18px] shrink-0 text-brand-blue transition-transform group-hover:translate-x-1' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<strong class="mb-3 text-lg font-semibold text-brand-blue">' . esc_html( $d['name'] ) . '</strong><div class="mt-auto flex flex-wrap gap-1.5 pt-1">';
	foreach ( $d['modes'] as $m ) {
		echo '<span class="rounded-full bg-brand-pale px-2.5 py-1 text-[11px] text-brand-blue/70">' . esc_html( $m ) . '</span>';
	}
	echo '</div></div>';
	if ( $flag ) {
		echo '<div class="shrink-0 overflow-hidden rounded-xl border border-white/70 shadow-[0_8px_20px_rgba(1,22,137,0.18)]"><img src="' . esc_url( $flag ) . '" alt="' . esc_attr( 'Bandera de ' . $d['name'] ) . '" width="160" height="107" loading="lazy" class="h-12 w-[72px] object-cover sm:h-16 sm:w-24 lg:h-20 lg:w-28"></div>';
	}
	echo '</a></div>';
}

/** Datos de hero de otra página (para reutilizar su imagen en fichas). */
function bx_hero_of( $slug, array $overrides = array() ) {
	$page = get_page_by_path( $slug );
	$base = $page && function_exists( 'bx_hero_data' ) ? bx_hero_data( $page->ID ) : array( 'image' => 0, 'img_default' => '', 'a1' => array( 'Cotizar mi envío', '/cotizar' ), 'a2' => array( 'Rastrear envío', '/rastreo' ), 'hl' => array(), 'flush' => false, 'kicker' => '', 'title' => '', 'desc' => '' );
	return array_merge( $base, $overrides );
}

/* ------------------------------------------------------------------ */
/* Formularios                                                          */
/* ------------------------------------------------------------------ */

const BX_INPUT = 'mt-2 block w-full rounded-md border border-brand-line bg-white/80 px-3 py-3 text-[15px] text-brand-blue backdrop-blur placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none';

/**
 * Abre el contenedor de un formulario público (se envía por AJAX a WordPress).
 *
 * @param string $form  Clave del formulario en bxc_forms_config().
 * @param string $wa    Número de WhatsApp (dígitos) para el respaldo.
 * @param string $intro Primera línea del mensaje de respaldo.
 */
function bx_form_open( $form, $wa, $intro, $form_class = '' ) {
	printf( '<div data-bx-formwrap data-wa="%1$s" data-intro="%2$s"><form data-bx-form="%3$s" method="post" novalidate class="%4$s">', esc_attr( preg_replace( '/\D/', '', $wa ) ), esc_attr( $intro ), esc_attr( $form ), esc_attr( $form_class ) );
	// Honeypot: invisible para personas y lectores de pantalla.
	echo '<div aria-hidden="true" class="absolute -left-[9999px] h-0 w-0 overflow-hidden"><label>No llenar este campo<input type="text" name="bx_website" tabindex="-1" autocomplete="off"></label></div>';
	echo '<input type="hidden" name="bx_t" value="' . esc_attr( (string) time() ) . '">';
}

/** Cierra el formulario e imprime los paneles de éxito y de respaldo. */
function bx_form_close( $ok_title, $ok_text, $reset_label = '', $ok_inner = '' ) {
	echo '</form>';
	if ( $ok_inner ) {
		echo '<div data-success hidden role="status" class="relative overflow-hidden rounded-3xl border border-white bg-white p-8 text-center shadow-[0_30px_80px_rgba(0,0,0,0.35)] sm:p-14">' . $ok_inner . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<div data-success hidden role="status" class="rounded-3xl border border-emerald-200 bg-emerald-50 p-8 text-center sm:p-12"><div class="mx-auto mb-4 grid size-12 place-items-center text-emerald-600">' . bx_icon( 'circle-check', 'size-12' ) . '</div><h3 class="mb-2 text-2xl font-bold text-brand-blue">' . esc_html( $ok_title ) . '</h3><p class="mx-auto max-w-md text-[15px] leading-[1.7] text-brand-blue/75">' . esc_html( $ok_text ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $reset_label ) {
			echo '<button type="button" data-reset class="' . esc_attr( bx_btn_classes( 'outline', 'mt-6' ) ) . '">' . esc_html( $reset_label ) . '</button>';
		}
		echo '</div>';
	}
	echo '<div data-fallback hidden role="status" class="rounded-3xl border border-brand-line bg-white p-8 sm:p-10"><h3 class="mb-2 text-xl font-bold text-brand-blue">No pudimos enviar el formulario. Tu solicitud está lista.</h3><p class="mb-4 text-sm text-brand-blue/70">Envíala por WhatsApp; no se envía nada hasta que tú lo decidas.</p><pre data-message class="mb-5 max-h-72 overflow-auto whitespace-pre-wrap rounded-xl bg-brand-pale p-4 font-sans text-[13px] leading-[1.6] text-brand-blue/85"></pre><div class="flex flex-wrap gap-3"><a data-wa-link href="#" target="_blank" rel="noopener noreferrer" class="' . esc_attr( bx_btn_classes( 'whatsapp' ) ) . '">Continuar por WhatsApp ↗</a><button type="button" data-back class="' . esc_attr( bx_btn_classes( 'outline' ) ) . '">Volver al formulario</button></div></div>';
	echo '</div>';
}

/** Casilla de consentimiento con enlace a la política de datos. */
function bx_consent( $text, $name = 'consentimiento' ) {
	$policy = function_exists( 'bx_policy_url' ) ? bx_policy_url() : '#';
	printf(
		'<label class="mb-6 flex cursor-pointer items-start gap-3 text-[13px] leading-[1.6] text-brand-blue/75"><input type="checkbox" name="%1$s" required class="mt-1 size-4 shrink-0 accent-[#011689]"><span>%2$s <a href="%3$s" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-blue underline">Ver política de tratamiento de datos</a>.</span></label>',
		esc_attr( $name ),
		esc_html( $text ),
		esc_url( $policy )
	);
}

/** URL de la política de tratamiento de datos (PDF cargado en Aspectos legales). */
function bx_policy_url() {
	static $url = null;
	if ( null === $url ) {
		$doc = bxc_seed_find( 'documento:datos', 'bx_documento' );
		$url = $doc ? bx_pdf_url( bx_meta( $doc, 'file' ) ) : '';
		$url = $url ? $url : bx_url( '/legal' );
	}
	return $url;
}

/**
 * Campo de formulario.
 *
 * @param string $label Etiqueta (y name del campo, tal como llega al correo).
 * @param array  $o     name,type,required,max,placeholder,auto,span,options,optional,rows,help.
 */
function bx_field( $label, array $o = array() ) {
	$name = $o['name'] ?? $label;
	$type = $o['type'] ?? 'text';
	$req  = ! empty( $o['required'] );
	$span = ! empty( $o['span'] ) ? ' sm:col-span-2' : '';
	$attr = sprintf( ' name="%s"%s', esc_attr( $name ), $req ? ' required' : '' );
	echo '<label class="text-sm font-semibold text-brand-blue' . esc_attr( $span ) . '">' . esc_html( $o['label'] ?? $label );
	if ( $req ) {
		echo ' <span class="text-brand-gold">*</span>';
	} elseif ( ! empty( $o['optional'] ) ) {
		echo ' <span class="font-normal text-brand-blue/50">(opcional)</span>';
	}
	if ( 'select' === $type ) {
		echo '<select' . $attr . ' class="' . esc_attr( BX_INPUT ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $req ) {
			echo '<option value="" disabled selected>' . esc_html( $o['prompt'] ?? 'Selecciona una opción' ) . '</option>';
		}
		foreach ( (array) ( $o['options'] ?? array() ) as $opt ) {
			echo '<option>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
	} elseif ( 'textarea' === $type ) {
		printf( '<textarea%1$s rows="%2$d" maxlength="%3$d" placeholder="%4$s" class="%5$s resize-y"></textarea>', $attr, (int) ( $o['rows'] ?? 5 ), (int) ( $o['max'] ?? 1000 ), esc_attr( $o['placeholder'] ?? '' ), esc_attr( BX_INPUT ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		printf(
			'<input type="%1$s"%2$s maxlength="%3$d" placeholder="%4$s"%5$s%6$s class="%7$s">',
			esc_attr( $type ),
			$attr, // phpcs:ignore WordPress.Security.EscapeOutput
			(int) ( $o['max'] ?? 120 ),
			esc_attr( $o['placeholder'] ?? '' ),
			! empty( $o['auto'] ) ? ' autocomplete="' . esc_attr( $o['auto'] ) . '"' : '',
			'tel' === $type ? ' inputmode="tel"' : '', // phpcs:ignore WordPress.Security.EscapeOutput
			esc_attr( BX_INPUT )
		);
	}
	if ( ! empty( $o['help'] ) ) {
		echo '<span class="mt-1.5 block text-xs font-normal text-brand-blue/55">' . esc_html( $o['help'] ) . '</span>';
	}
	echo '</label>';
}

/** Botón de envío estándar de los formularios. */
function bx_submit( $label, $note = '' ) {
	echo '<div class="flex flex-wrap items-center gap-4"><button type="submit" data-submit data-label="' . esc_attr( $label ) . '" class="' . esc_attr( bx_btn_classes( 'gold', 'px-6 disabled:opacity-70' ) ) . '"><span data-submit-text>' . esc_html( $label ) . '</span>' . bx_icon( 'arrow-right' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( $note ) {
		echo '<span class="text-xs text-brand-blue/55">' . esc_html( $note ) . '</span>';
	}
	echo '</div>';
}

/** Canales telefónicos editables: filas [region, titulo, detalle, tel, telLabel, whatsapp]. */
function bx_phone_channels() {
	$rows = array();
	foreach ( bx_lines( bx_text( 'phones' ), 5 ) as $r ) {
		$r      = array_pad( $r, 6, '' );
		$rows[] = array( 'region' => $r[0], 'title' => $r[1], 'detail' => $r[2], 'tel' => $r[3], 'label' => $r[4], 'wa' => preg_replace( '/\D/', '', $r[5] ) );
	}
	return $rows;
}

/** Normaliza texto para búsquedas (sin tildes, en minúsculas). */
function bx_norm( $s ) {
	return strtolower( remove_accents( (string) $s ) );
}
