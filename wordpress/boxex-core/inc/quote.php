<?php
/**
 * Cotizador en línea (Casillero Virtual → Colombia).
 *
 * El navegador solo habla con WordPress (admin-ajax: bx_quote_cities y bx_quote). Este archivo
 * inicia sesión en la API de ControlBox, guarda el token y filtra la respuesta: los costos internos
 * de la API (valorboxexpress, valoragencia, observaciones) nunca salen del servidor.
 *
 * Credenciales: constantes en wp-config.php o variables de entorno del servidor
 * BXC_QUOTE_EMAIL y BXC_QUOTE_PASSWORD (y opcionalmente BXC_QUOTE_API). Nunca en el panel.
 *
 * @package BoxexCore
 */

defined( 'ABSPATH' ) || exit;

/* Fijos del Casillero Virtual: agencia Box Web y origen Estados Unidos. El visitante no los envía. */
const BXC_QUOTE_AGENCY  = 1;
const BXC_QUOTE_ORIGIN  = 17;
const BXC_QUOTE_COUNTRY = 'CO';

/* Límites publicados en «Condiciones y restricciones». */
const BXC_QUOTE_MAX_LB       = 110;
const BXC_QUOTE_MAX_SIDE_IN  = 59;
const BXC_QUOTE_MAX_SUM_IN   = 118;
const BXC_QUOTE_MAX_USD      = 2000;

/** Lee un valor de configuración: constante de wp-config.php o variable de entorno. */
function bxc_quote_env( $name, $default = '' ) {
	if ( defined( $name ) ) {
		return (string) constant( $name );
	}
	$v = getenv( $name );
	return false !== $v && '' !== $v ? (string) $v : $default;
}

function bxc_quote_api_base() {
	return rtrim( bxc_quote_env( 'BXC_QUOTE_API', 'https://controlboxexpress.com/api' ), '/' );
}

function bxc_quote_has_credentials() {
	return '' !== bxc_quote_env( 'BXC_QUOTE_EMAIL' ) && '' !== bxc_quote_env( 'BXC_QUOTE_PASSWORD' );
}

/** El cotizador se muestra solo si está activado en el panel y hay credenciales. */
function bxc_quote_ready() {
	return bx_opt( 'quote_enabled' ) && bxc_quote_has_credentials();
}

function bxc_quote_currency() {
	$c = strtoupper( trim( (string) bx_opt( 'quote_currency' ) ) );
	return preg_match( '/^[A-Z]{3}$/', $c ) ? $c : 'USD';
}

/* ------------------------------------------------------------------ */
/* Comunicación con la API                                              */
/* ------------------------------------------------------------------ */

/**
 * Petición HTTP cruda.
 *
 * @return array{0:int,1:mixed} Código HTTP (0 si no hubo respuesta) y JSON decodificado.
 */
function bxc_quote_http( $method, $path, $body = null, $token = '' ) {
	$args = array(
		'method'      => $method,
		'timeout'     => 10,
		'redirection' => 0,
		'headers'     => array( 'Accept' => 'application/json' ),
	);
	if ( $token ) {
		$args['headers']['Authorization'] = 'Bearer ' . $token;
	}
	if ( null !== $body ) {
		$args['headers']['Content-Type'] = 'application/json';
		$args['body']                    = wp_json_encode( $body );
	}
	$res = wp_remote_request( bxc_quote_api_base() . $path, $args );
	if ( is_wp_error( $res ) ) {
		return array( 0, null );
	}
	return array( (int) wp_remote_retrieve_response_code( $res ), json_decode( (string) wp_remote_retrieve_body( $res ), true ) );
}

/** Duración del token según su campo «exp»; 30 minutos si no se puede leer. */
function bxc_quote_token_ttl( $token ) {
	$parts = explode( '.', $token );
	if ( 3 === count( $parts ) ) {
		$payload = json_decode( (string) base64_decode( strtr( $parts[1], '-_', '+/' ) ), true );
		if ( ! empty( $payload['exp'] ) ) {
			return max( 60, min( HOUR_IN_SECONDS * 6, (int) $payload['exp'] - time() - 60 ) );
		}
	}
	return 30 * MINUTE_IN_SECONDS;
}

/**
 * Token vigente. Si el inicio de sesión falla, no se reintenta durante 5 minutos
 * para no bloquear la cuenta en ControlBox.
 *
 * @return string Vacío si no se pudo iniciar sesión.
 */
function bxc_quote_token( $force = false ) {
	$token = $force ? '' : (string) get_transient( 'bxq_token' );
	if ( $token ) {
		return $token;
	}
	if ( ! bxc_quote_has_credentials() || get_transient( 'bxq_login_fail' ) ) {
		return '';
	}
	list( $code, $body ) = bxc_quote_http(
		'POST',
		'/login',
		array(
			'email'    => bxc_quote_env( 'BXC_QUOTE_EMAIL' ),
			'password' => bxc_quote_env( 'BXC_QUOTE_PASSWORD' ),
			'ip'       => '0.0.0.0',
		)
	);
	if ( 200 === $code && ! empty( $body['token'] ) && is_string( $body['token'] ) ) {
		set_transient( 'bxq_token', $body['token'], bxc_quote_token_ttl( $body['token'] ) );
		update_option( 'bxq_last_login', time(), false );
		delete_option( 'bxq_last_error' );
		return $body['token'];
	}
	$why = is_array( $body ) ? (string) ( $body['message'] ?? $body['msj'] ?? $body['error'] ?? '' ) : '';
	bxc_quote_login_failed( $code, sanitize_text_field( $why ) );
	return '';
}

/** Registra el fallo (sin credenciales) y avisa por correo como máximo una vez al día. */
function bxc_quote_login_failed( $code, $why ) {
	set_transient( 'bxq_login_fail', 1, 5 * MINUTE_IN_SECONDS );
	$msg = sprintf( 'HTTP %d %s', $code, $why );
	update_option( 'bxq_last_error', array( 't' => time(), 'msg' => $msg ), false );
	if ( ! get_transient( 'bxq_alerted' ) ) {
		set_transient( 'bxq_alerted', 1, DAY_IN_SECONDS );
		wp_mail( get_option( 'admin_email' ), '[Boxex] El cotizador no puede iniciar sesión', "La API de ControlBox rechazó el inicio de sesión del cotizador ({$msg}).\nRevisa el usuario y la clave configurados en el servidor." );
	}
}

/** ¿La respuesta indica que el token ya no sirve? La API responde 400 {"error":"token_…"} o 401. */
function bxc_quote_token_rejected( $code, $body ) {
	$err = is_array( $body ) && isset( $body['error'] ) && is_string( $body['error'] ) ? $body['error'] : '';
	return 401 === $code || 0 === strpos( $err, 'token_' );
}

/** Petición autenticada con un reintento si el token venció. */
function bxc_quote_api( $method, $path, $body = null ) {
	$token = bxc_quote_token();
	if ( ! $token ) {
		return array( 0, null );
	}
	list( $code, $data ) = bxc_quote_http( $method, $path, $body, $token );
	if ( bxc_quote_token_rejected( $code, $data ) ) {
		delete_transient( 'bxq_token' );
		$token = bxc_quote_token( true );
		if ( ! $token ) {
			return array( 0, null );
		}
		list( $code, $data ) = bxc_quote_http( $method, $path, $body, $token );
	}
	return array( $code, $data );
}

/** Ciudades de destino (caché de 24 horas). Arreglo vacío si no se pudieron obtener. */
function bxc_quote_cities() {
	$cached = get_transient( 'bxq_cities' );
	if ( is_array( $cached ) && $cached ) {
		return $cached;
	}
	list( $code, $data ) = bxc_quote_api( 'GET', '/ciudades/pais/' . BXC_QUOTE_COUNTRY );
	if ( 200 !== $code || ! is_array( $data ) ) {
		return array();
	}
	$out = array();
	foreach ( $data as $c ) {
		if ( ! is_array( $c ) || empty( $c['id'] ) || empty( $c['nombre'] ) ) {
			continue;
		}
		$label                  = sanitize_text_field( (string) $c['nombre'] );
		$dep                    = sanitize_text_field( (string) ( $c['departamento'] ?? '' ) );
		$out[ (int) $c['id'] ] = $dep ? $label . ' - ' . $dep : $label;
	}
	asort( $out, SORT_NATURAL | SORT_FLAG_CASE );
	if ( $out ) {
		set_transient( 'bxq_cities', $out, DAY_IN_SECONDS );
	}
	return $out;
}

/* ------------------------------------------------------------------ */
/* Validación y armado de la cotización (funciones sin efectos)         */
/* ------------------------------------------------------------------ */

/** Número decimal no negativo (acepta coma). null si está vacío, false si no es válido. */
function bxc_quote_num( $raw ) {
	$s = str_replace( ',', '.', trim( (string) $raw ) );
	if ( '' === $s ) {
		return null;
	}
	return preg_match( '/^\d{1,7}(\.\d{1,3})?$/', $s ) ? (float) $s : false;
}

/**
 * Valida los datos del visitante.
 *
 * @return array{0:string,1:array} Código de error ('' si es válido) y datos normalizados.
 */
function bxc_quote_validate( array $in, array $cities, $currency ) {
	$city = isset( $in['city'] ) ? (int) $in['city'] : 0;
	if ( ! isset( $cities[ $city ] ) ) {
		return array( 'bad_city', array() );
	}
	$weight = bxc_quote_num( $in['weight'] ?? '' );
	if ( ! $weight ) {
		return array( 'bad_weight', array() );
	}
	if ( $weight > BXC_QUOTE_MAX_LB ) {
		return array( 'max_weight', array() );
	}
	$dims = array();
	foreach ( array( 'length', 'width', 'height' ) as $k ) {
		$v = bxc_quote_num( $in[ $k ] ?? '' );
		if ( false === $v ) {
			return array( 'bad_dims', array() );
		}
		if ( $v ) {
			$dims[ $k ] = $v;
		}
	}
	if ( $dims && 3 !== count( $dims ) ) {
		return array( 'bad_dims', array() );
	}
	if ( $dims && ( max( $dims ) > BXC_QUOTE_MAX_SIDE_IN || array_sum( $dims ) > BXC_QUOTE_MAX_SUM_IN ) ) {
		return array( 'max_dims', array() );
	}
	$value = bxc_quote_num( $in['value'] ?? '' );
	if ( false === $value ) {
		return array( 'bad_value', array() );
	}
	if ( 'USD' === $currency && $value > BXC_QUOTE_MAX_USD ) {
		return array( 'max_value', array() );
	}
	return array( '', array( 'city' => $city, 'weight' => $weight, 'dims' => $dims, 'value' => (float) $value ) );
}

/** Cuerpo de POST /cotizarGuia. Sin idbox ni cupón: un formulario público no debe usar tarifas de un cliente. */
function bxc_quote_payload( array $q, $divisor, $discounts, $promos ) {
	$piece  = array( 'peso' => $q['weight'] );
	$volume = 0;
	if ( $q['dims'] ) {
		$piece['largo'] = $q['dims']['length'];
		$piece['alto']  = $q['dims']['height'];
		$piece['ancho'] = $q['dims']['width'];
		// La unidad del campo «volumen» está por confirmar con ControlBox: solo se envía si se configura un divisor.
		if ( $divisor > 0 ) {
			$volume = round( $q['dims']['length'] * $q['dims']['width'] * $q['dims']['height'] / $divisor, 4 );
		}
	}
	return array(
		'geagencia_id'       => BXC_QUOTE_AGENCY,
		'pOrigen'            => BXC_QUOTE_ORIGIN,
		'ciudad_id'          => $q['city'],
		'paquetes'           => array(
			'pesoFisico' => $q['weight'],
			'volumen'    => $volume,
			'piezas'     => array( $piece ),
		),
		'valorDeclarado'     => $q['value'],
		'valorAsegurado'     => 0,
		'in_producto_fisico' => false,
		'nopcalpro'          => ! $promos,
		'caldescuento'       => (bool) $discounts,
	);
}

/** Lista blanca de la respuesta: solo lo que puede ver el visitante. */
function bxc_quote_public_products( $body ) {
	$out = array();
	foreach ( (array) ( $body['productos'] ?? array() ) as $p ) {
		if ( ! is_array( $p ) || ! empty( $p['omitido'] ) || empty( $p['total'] ) || (float) $p['total'] <= 0 ) {
			continue;
		}
		$lines = array();
		foreach ( (array) ( $p['conceptos'] ?? array() ) as $c ) {
			$name = is_array( $c ) ? sanitize_text_field( (string) ( $c['concepto']['nombre'] ?? '' ) ) : '';
			if ( $name && isset( $c['total'] ) ) {
				$lines[] = array( 'nombre' => $name, 'total' => round( (float) $c['total'], 2 ) );
			}
		}
		$out[] = array(
			'nombre'    => sanitize_text_field( (string) ( $p['nombre'] ?? '' ) ),
			'peso'      => round( (float) ( $p['pesoCobrar'] ?? 0 ), 2 ),
			'unidad'    => sanitize_text_field( (string) ( $p['unidadpeso'] ?? 'lb' ) ),
			'total'     => round( (float) $p['total'], 2 ),
			'conceptos' => $lines,
		);
	}
	return $out;
}

/* ------------------------------------------------------------------ */
/* AJAX                                                                 */
/* ------------------------------------------------------------------ */

/** Contador diario de resultados (30 días), sin datos personales. */
function bxc_quote_count( $code ) {
	$stats = get_option( 'bxq_stats', array() );
	$stats = is_array( $stats ) ? $stats : array();
	$day   = current_time( 'Y-m-d' );
	$stats[ $day ][ $code ] = (int) ( $stats[ $day ][ $code ] ?? 0 ) + 1;
	krsort( $stats );
	update_option( 'bxq_stats', array_slice( $stats, 0, 30, true ), false );
}

function bxc_quote_fail( $code, $status = 200 ) {
	bxc_quote_count( $code );
	wp_send_json( array( 'ok' => false, 'code' => $code ), $status );
}

/** true si se superó el límite de la ventana de 10 minutos. */
function bxc_quote_limited( $key, $max ) {
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) {
		return true;
	}
	set_transient( $key, $hits + 1, 10 * MINUTE_IN_SECONDS );
	return false;
}

add_action( 'wp_ajax_bx_quote_cities', 'bxc_handle_quote_cities' );
add_action( 'wp_ajax_nopriv_bx_quote_cities', 'bxc_handle_quote_cities' );
add_action( 'wp_ajax_bx_quote', 'bxc_handle_quote' );
add_action( 'wp_ajax_nopriv_bx_quote', 'bxc_handle_quote' );

function bxc_handle_quote_cities() {
	if ( ! bxc_quote_ready() ) {
		wp_send_json( array( 'ok' => false, 'code' => 'off' ), 403 );
	}
	$cities = bxc_quote_cities();
	if ( ! $cities ) {
		wp_send_json( array( 'ok' => false, 'code' => 'upstream' ), 502 );
	}
	$list = array();
	foreach ( $cities as $id => $label ) {
		$list[] = array( $id, $label );
	}
	wp_send_json( array( 'ok' => true, 'cities' => $list ) );
}

function bxc_handle_quote() {
	if ( ! bxc_quote_ready() ) {
		wp_send_json( array( 'ok' => false, 'code' => 'off' ), 403 );
	}
	$in = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification,WordPress.Security.ValidatedSanitizedInput
	if ( ! empty( $in['bx_website'] ) ) {
		wp_send_json( array( 'ok' => false, 'code' => 'upstream' ) ); // campo trampa: solo lo llenan robots.
	}
	// Por visitante: 20 cada 10 minutos. Para todo el sitio: 300 cada 10 minutos.
	if ( bxc_quote_limited( 'bxqr_' . md5( bxc_client_ip() ), 20 ) || bxc_quote_limited( 'bxqr_all', 300 ) ) {
		bxc_quote_fail( 'rate', 429 );
	}
	$cities = bxc_quote_cities();
	if ( ! $cities ) {
		bxc_quote_fail( 'upstream', 502 );
	}
	list( $error, $q ) = bxc_quote_validate( array_map( static fn( $v ) => is_scalar( $v ) ? (string) $v : '', $in ), $cities, bxc_quote_currency() );
	if ( $error ) {
		bxc_quote_fail( $error, 400 );
	}

	$payload = bxc_quote_payload( $q, (float) bx_opt( 'quote_divisor' ), bx_opt( 'quote_discounts' ), bx_opt( 'quote_promos' ) );
	$key     = 'bxqc_' . md5( (string) wp_json_encode( $payload ) );
	$cached  = get_transient( $key );
	if ( is_array( $cached ) ) {
		bxc_quote_count( 'ok' );
		wp_send_json( $cached );
	}

	list( $code, $body ) = bxc_quote_api( 'POST', '/cotizarGuia', $payload );
	if ( 200 !== $code || ! is_array( $body ) ) {
		$errors = is_array( $body ) ? (array) ( $body['error'] ?? array() ) : array();
		if ( in_array( 'NO_TAR_DATA', $errors, true ) ) {
			bxc_quote_fail( 'no_rate' );
		}
		if ( in_array( 'DESTINO_NO_ENCONTRADO', $errors, true ) ) {
			delete_transient( 'bxq_cities' );
			bxc_quote_fail( 'bad_city', 400 );
		}
		bxc_quote_fail( 'upstream', 502 );
	}
	$products = bxc_quote_public_products( $body );
	if ( ! $products ) {
		bxc_quote_fail( 'no_rate' );
	}
	$out = array( 'ok' => true, 'moneda' => bxc_quote_currency(), 'ciudad' => $cities[ $q['city'] ], 'productos' => $products );
	set_transient( $key, $out, 5 * MINUTE_IN_SECONDS );
	bxc_quote_count( 'ok' );
	wp_send_json( $out );
}

/* ------------------------------------------------------------------ */
/* Panel: estado y prueba de conexión (pestaña «Cotizador»)             */
/* ------------------------------------------------------------------ */

add_action(
	'bxc_settings_after_cotizador',
	static function () {
		$err   = get_option( 'bxq_last_error' );
		$login = (int) get_option( 'bxq_last_login' );
		echo '<hr><h2>Estado de la conexión</h2><table class="widefat striped" style="max-width:720px"><tbody>';
		printf( '<tr><td>Servidor de la API</td><td><code>%s</code></td></tr>', esc_html( bxc_quote_api_base() ) );
		printf( '<tr><td>Usuario y clave en el servidor</td><td>%s</td></tr>', bxc_quote_has_credentials() ? 'Configurados' : '<strong>Faltan</strong> (BXC_QUOTE_EMAIL y BXC_QUOTE_PASSWORD)' );
		printf( '<tr><td>Visible para los visitantes</td><td>%s</td></tr>', bxc_quote_ready() ? 'Sí' : 'No: la página Cotizar muestra solo el formulario por WhatsApp' );
		printf( '<tr><td>Último inicio de sesión correcto</td><td>%s</td></tr>', $login ? esc_html( wp_date( 'Y-m-d H:i', $login ) ) : '—' );
		if ( is_array( $err ) ) {
			printf( '<tr><td>Último error</td><td>%s · %s</td></tr>', esc_html( wp_date( 'Y-m-d H:i', (int) $err['t'] ) ), esc_html( $err['msg'] ) );
		}
		echo '</tbody></table>';
		if ( isset( $_GET['tested'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$n = (int) $_GET['tested']; // phpcs:ignore WordPress.Security.NonceVerification
			printf( '<div class="notice notice-%1$s inline"><p>%2$s</p></div>', $n > 0 ? 'success' : 'error', $n > 0 ? esc_html( "Conexión correcta: {$n} ciudades de destino." ) : 'No se pudo conectar. Revisa las credenciales y el último error.' );
		}
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'bxc_quote_test' );
		echo '<input type="hidden" name="action" value="bxc_quote_test">';
		submit_button( 'Probar conexión', 'secondary' );
		echo '</form>';

		$stats = get_option( 'bxq_stats', array() );
		if ( is_array( $stats ) && $stats ) {
			echo '<h2>Últimos 30 días</h2><table class="widefat striped" style="max-width:720px"><thead><tr><th>Día</th><th>Con precio</th><th>Sin precio (motivo)</th></tr></thead><tbody>';
			foreach ( $stats as $day => $row ) {
				$ok = (int) ( $row['ok'] ?? 0 );
				unset( $row['ok'] );
				$rest = array();
				foreach ( $row as $k => $v ) {
					$rest[] = "{$k}: {$v}";
				}
				printf( '<tr><td>%s</td><td>%d</td><td>%s</td></tr>', esc_html( $day ), (int) $ok, esc_html( implode( ', ', $rest ) ) );
			}
			echo '</tbody></table>';
		}
	}
);

add_action(
	'admin_post_bxc_quote_test',
	static function () {
		check_admin_referer( 'bxc_quote_test' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permiso.', 'boxex-core' ) );
		}
		foreach ( array( 'bxq_token', 'bxq_login_fail', 'bxq_cities' ) as $k ) {
			delete_transient( $k );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=boxex&tab=cotizador&tested=' . count( bxc_quote_cities() ) ) );
		exit;
	}
);
