<?php
/**
 * Utilidades compartidas por el plugin y el tema.
 */
defined( 'ABSPATH' ) || exit;

/** Datos iniciales del sitio (exportados de la versión Next.js). */
function bx_defaults( $section = null ) {
	static $data = null;
	if ( null === $data ) {
		$file = BXC_DIR . 'defaults/data.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		if ( ! is_array( $data ) ) {
			$data = array();
		}
	}
	return null === $section ? $data : ( $data[ $section ] ?? array() );
}

/**
 * Ubica un archivo de contenido inicial (img/, pdf/, video/). Puede estar en el propio
 * plugin o en los paquetes opcionales boxex-medios-img, boxex-medios-pdf y boxex-medios-video
 * (separados para que cada zip sea liviano y suba sin problema en hostings con límites bajos).
 *
 * @return array{path:string,url:string}|null
 */
function bxc_media( $rel ) {
	$rel   = ltrim( $rel, '/' );
	$roots = array( BXC_DIR . 'defaults/' => BXC_URL . 'defaults/' );
	foreach ( array( 'img', 'pdf', 'video' ) as $k ) {
		$roots[ WP_PLUGIN_DIR . "/boxex-medios-$k/defaults/" ] = plugins_url( "boxex-medios-$k/defaults/" );
	}
	foreach ( $roots as $dir => $url ) {
		if ( is_readable( $dir . $rel ) ) {
			return array( 'path' => $dir . $rel, 'url' => $url . $rel );
		}
	}
	return null;
}

/** URL de un archivo de contenido inicial; vacía si el paquete de medios no está instalado. */
function bxc_media_url( $rel ) {
	$m = bxc_media( $rel );
	return $m ? $m['url'] : '';
}

/** Ajuste del panel "Boxex → Ajustes del sitio". */
function bx_opt( $key, $default = '' ) {
	static $all = null;
	if ( null === $all ) {
		$all = get_option( 'bx_settings', array() );
		if ( ! is_array( $all ) ) {
			$all = array();
		}
	}
	$value = $all[ $key ] ?? '';
	return ( '' === $value || null === $value ) ? $default : $value;
}

/** Ícono SVG (Lucide) en línea. */
function bx_icon( $name, $class = 'size-4' ) {
	static $icons = null;
	if ( null === $icons ) {
		$icons = require BXC_DIR . 'inc/icons.php';
	}
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Slug sin tildes, como `slugify` del sitio Next.js. */
function bx_slugify( $text ) {
	return sanitize_title( $text );
}

/**
 * URL de una imagen guardada como ID de adjunto, con respaldo en los archivos
 * por defecto del plugin (defaults/img).
 */
function bx_image_url( $id, $size = 'full', $fallback = '' ) {
	$id = (int) $id;
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return $fallback ? bxc_media_url( 'img/' . ltrim( $fallback, '/' ) ) : '';
}

/** <img> responsivo (srcset) de un adjunto; vacío si no existe. */
function bx_image_tag( $id, $size = 'full', $attrs = array() ) {
	$id = (int) $id;
	return $id ? wp_get_attachment_image( $id, $size, false, $attrs ) : '';
}

/** Imagen de ajuste de marca (logo, personajes…) con respaldo por defecto. */
function bx_brand_image_url( $key ) {
	$map = bx_brand_image_defaults();
	return bx_image_url( bx_opt( $key ), 'full', $map[ $key ] ?? '' );
}

function bx_brand_image_defaults() {
	return array(
		'logo'            => 'brand/logo.png',
		'logo_white'      => 'brand/logo-white.png',
		'ch_boxy'         => 'characters/boxy-halloween-cutout.webp',
		'ch_boxella'      => 'characters/boxella-halloween-cutout.webp',
		'ch_boxyta'       => 'characters/boxyta-halloween-cutout.webp',
		'ch_familia'      => 'characters/familia-halloween-cutout.webp',
		'ch_cursor'       => 'characters/boxy-cutout.webp',
		'journey_image'   => 'servicios/de-tus-manos-a-su-puerta.webp',
		'casillero_image' => 'casillero/casillero-virtual.webp',
		'home_poster'     => 'brand/boxex-characters-hero.webp',
	);
}

/** Convierte un textarea "a|b|c" por línea en filas. */
function bx_lines( $text, $min = 1 ) {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) >= $min ) {
			$rows[] = $parts;
		}
	}
	return $rows;
}

/** WhatsApp wa.me del sitio. */
function bx_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D/', '', (string) bx_opt( 'whatsapp', '573176410982' ) );
	return 'https://wa.me/' . $number . ( $message ? '?text=' . rawurlencode( $message ) : '' );
}
