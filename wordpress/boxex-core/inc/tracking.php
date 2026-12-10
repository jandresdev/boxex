<?php
/**
 * Rastreo de guías dentro del sitio.
 *
 * El navegador pregunta a WordPress (admin-ajax, acción bx_track) y WordPress consulta la API pública
 * de Boxex. Así la respuesta se muestra en la página de Boxex, no depende de CORS del tercero,
 * se limita por IP y se guarda en caché un minuto.
 *
 * @package BoxexCore
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'BXC_TRACK_API' ) ) {
	define( 'BXC_TRACK_API', 'https://controlboxexpress.com/api/publicguia/' );
}

add_action( 'wp_ajax_bx_track', 'bxc_handle_track' );
add_action( 'wp_ajax_nopriv_bx_track', 'bxc_handle_track' );

/** Responde en JSON y termina. */
function bxc_track_json( array $data, $status = 200 ) {
	wp_send_json( $data, $status );
}

function bxc_handle_track() {
	$guia = isset( $_POST['guia'] ) ? trim( (string) wp_unslash( $_POST['guia'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification,WordPress.Security.ValidatedSanitizedInput
	if ( ! preg_match( '/^[A-Za-z0-9\-]{3,40}$/', $guia ) ) {
		bxc_track_json( array( 'ok' => false, 'code' => 'invalid' ), 400 );
	}
	$guia = strtoupper( $guia );

	// Límite por IP: 30 consultas cada 10 minutos.
	$rl_key = 'bxtk_' . md5( bxc_client_ip() );
	$hits   = (int) get_transient( $rl_key );
	if ( $hits >= 30 ) {
		bxc_track_json( array( 'ok' => false, 'code' => 'rate' ), 429 );
	}
	set_transient( $rl_key, $hits + 1, 10 * MINUTE_IN_SECONDS );

	$cache_key = 'bxtc_' . md5( $guia );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		bxc_track_json( $cached );
	}

	$res = wp_remote_get(
		BXC_TRACK_API . rawurlencode( $guia ),
		array(
			'timeout'    => 10,
			'redirection' => 0,
			'headers'    => array( 'Accept' => 'application/json' ),
		)
	);
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		bxc_track_json( array( 'ok' => false, 'code' => 'upstream' ), 502 );
	}
	$body = json_decode( (string) wp_remote_retrieve_body( $res ), true );
	if ( ! is_array( $body ) ) {
		bxc_track_json( array( 'ok' => false, 'code' => 'upstream' ), 502 );
	}

	$events = array();
	if ( ! empty( $body['Estatus'] ) && is_array( $body['Estatus'] ) ) {
		foreach ( $body['Estatus'] as $e ) {
			if ( ! is_array( $e ) || empty( $e['nombre'] ) ) {
				continue;
			}
			$events[] = array(
				'fecha'  => isset( $e['fecha'] ) ? sanitize_text_field( (string) $e['fecha'] ) : '',
				'nombre' => sanitize_text_field( (string) $e['nombre'] ),
			);
		}
	}
	if ( ! $events ) {
		// La API responde 200 con {"errores":…} cuando la guía no existe o no tiene movimientos.
		$out = array( 'ok' => false, 'code' => 'notfound' );
		set_transient( $cache_key, $out, 30 );
		bxc_track_json( $out );
	}

	// La API entrega lo más reciente primero; la línea de tiempo se muestra de la primera a la última.
	$events = array_reverse( $events );
	$out    = array( 'ok' => true, 'guia' => $guia, 'estatus' => $events );
	set_transient( $cache_key, $out, MINUTE_IN_SECONDS );
	bxc_track_json( $out );
}
