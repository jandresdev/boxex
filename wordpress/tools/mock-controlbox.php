<?php
/**
 * Simulador de la API de cotización de ControlBox (solo desarrollo y pruebas; no va en los zips).
 * Uso: php -S 127.0.0.1:8090 tools/mock-controlbox.php
 * Usuario: web@example.com · Clave: mock-pass. Los precios son inventados.
 */
header( 'Content-Type: application/json' );
$path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
$in   = json_decode( (string) file_get_contents( 'php://input' ), true ) ?: array();
$out  = static function ( $data, $code = 200 ) { http_response_code( $code ); echo json_encode( $data ); exit; };
$log  = getenv( 'MOCK_LOG' );
if ( $log ) { file_put_contents( $log, $_SERVER['REQUEST_METHOD'] . " $path " . json_encode( $in ) . "\n", FILE_APPEND ); }

if ( '/api/login' === $path ) {
	if ( 'web@example.com' !== ( $in['email'] ?? '' ) || 'mock-pass' !== ( $in['password'] ?? '' ) ) {
		$out( array( 'message' => 'INVALID_CREDENTIALS' ), 401 );
	}
	$b = static fn( $a ) => rtrim( strtr( base64_encode( json_encode( $a ) ), '+/', '-_' ), '=' );
	$out( array( 'token' => $b( array( 'alg' => 'none' ) ) . '.' . $b( array( 'exp' => time() + 3600 ) ) . '.mock', 'userId' => 1 ) );
}
if ( 0 !== strpos( $_SERVER['HTTP_AUTHORIZATION'] ?? '', 'Bearer ' ) ) { $out( array( 'error' => 'token_not_provided' ), 400 ); }
if ( '/api/ciudades/pais/CO' === $path ) {
	$out( array(
		array( 'id' => 20, 'nombre' => 'Bogotá', 'departamento' => 'Cundinamarca' ),
		array( 'id' => 21, 'nombre' => 'Cali', 'departamento' => 'Valle del Cauca' ),
		array( 'id' => 22, 'nombre' => 'Medellín', 'departamento' => 'Antioquia' ),
		array( 'id' => 99, 'nombre' => 'Leticia', 'departamento' => 'Amazonas' ),
	) );
}
if ( '/api/cotizarGuia' === $path ) {
	if ( 99 === ( $in['ciudad_id'] ?? 0 ) ) { $out( array( 'error' => array( 'NO_TAR_DATA' ) ), 400 ); }
	$w     = (float) $in['paquetes']['pesoFisico'];
	$flete = round( $w * 2.5, 2 );
	$out( array( 'productos' => array(
		array( 'id' => 5, 'nombre' => 'REGULAR', 'unidadpeso' => 'lb', 'pesoCobrar' => ceil( $w ), 'total' => $flete + 3, 'omitido' => false, 'conceptos' => array(
			array( 'concepto' => array( 'nombre' => 'Flete' ), 'valorboxexpress' => 777.77, 'valoragencia' => 888.88, 'total' => $flete, 'observacion' => 'SECRETO-INTERNO' ),
			array( 'concepto' => array( 'nombre' => 'Seguro' ), 'valorboxexpress' => 777.77, 'valoragencia' => 888.88, 'total' => 3, 'observacion' => '' ),
		) ),
		array( 'id' => 6, 'nombre' => 'ASEGURADO', 'total' => 0, 'omitido' => true, 'conceptos' => array() ),
	), 'errores' => array() ) );
}
$out( array( 'error' => array( 'NOT_FOUND' ) ), 404 );
