<?php
/**
 * Formularios públicos (contacto, recogida, aliados, encuesta y PQR).
 *
 * Cada envío: valida y sanea en el servidor, se guarda en «Solicitudes
 * recibidas» y se notifica por correo al destinatario configurado.
 * Protecciones: honeypot, tiempo mínimo de llenado y límite por IP.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_bx_form', 'bxc_handle_form' );
add_action( 'wp_ajax_nopriv_bx_form', 'bxc_handle_form' );

/** Configuración de cada formulario. */
function bxc_forms_config() {
	return array(
		'contacto' => array(
			'label'    => 'Contacto web',
			'to'       => 'to_contacto',
			'required' => array( 'Nombre completo', 'email', 'Celular', 'Mensaje' ),
			'emails'   => array( 'email' ),
			'reply'    => 'email',
			'name'     => 'Nombre completo',
		),
		'recogida' => array(
			'label'    => 'Solicitud de recogida',
			'to'       => 'to_recogida',
			'required' => array( 'Nombre completo', 'Número celular', 'Correo electrónico', 'Ciudad o ZIP Code de recogida', 'País destino', 'Ciudad destino', 'Valor declarado' ),
			'emails'   => array( 'Correo electrónico' ),
			'reply'    => 'Correo electrónico',
			'name'     => 'Nombre completo',
		),
		'aliados'  => array(
			'label'    => 'Solicitud de agente autorizado',
			'to'       => 'to_aliados',
			'required' => array( 'Compañía', 'Nombre', 'Dirección', 'Departamento/Estado', 'Ciudad', 'Código postal', 'Teléfono', 'E-Mail', 'Compañía (referencia comercial)', 'Nombre (referencia comercial)', 'Teléfono (referencia comercial)' ),
			'emails'   => array( 'E-Mail' ),
			'reply'    => 'E-Mail',
			'name'     => 'Compañía',
		),
		'encuesta' => array(
			'label'    => 'Encuesta de satisfacción',
			'to'       => 'to_encuesta',
			'required' => array( 'Servicio utilizado', 'Ciudad o estado de origen', 'País de destino', 'Cómo se enteró', 'Diferencial de Boxex', 'Recomendaría el servicio', 'Calificación' ),
			'emails'   => array( 'Correo electrónico' ),
			'reply'    => 'Correo electrónico',
			'name'     => 'Nombre completo',
		),
		'pqr'      => array(
			'label'    => 'PQR',
			'to'       => 'to_pqr',
			'required' => array( 'Tipo de solicitud', 'Nombre completo', 'Documento de identidad', 'Correo electrónico', 'Teléfono de contacto', 'Cuéntanos tu caso' ),
			'emails'   => array( 'Correo electrónico' ),
			'reply'    => 'Correo electrónico',
			'name'     => 'Nombre completo',
		),
	);
}

function bxc_form_json( $success, $message, $code = 200 ) {
	// Mensajes al visitante en su idioma; los datos que llegan al equipo siguen en español.
	$lang = isset( $GLOBALS['bxc_form_lang'] ) ? $GLOBALS['bxc_form_lang'] : 'es';
	if ( 'es' !== $lang ) {
		if ( preg_match( '/^Falta completar: (.+?)\.?$/u', (string) $message, $mm ) ) {
			$message = bxi_t( 'Falta completar:', $lang ) . ' ' . bxi_t( $mm[1], $lang );
		} else {
			$message = bxi_t( (string) $message, $lang );
		}
	}
	wp_send_json( array( 'success' => (bool) $success, 'message' => $message ), $code );
}

function bxc_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return $ip ? $ip : 'unknown';
}

function bxc_handle_form() {
	$config = bxc_forms_config();
	$form   = isset( $_POST['form'] ) ? sanitize_key( wp_unslash( $_POST['form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$lang   = isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : 'es'; // phpcs:ignore WordPress.Security.NonceVerification
	$lang   = isset( bxi_langs()[ $lang ] ) ? $lang : 'es';
	$GLOBALS['bxc_form_lang'] = $lang; // formulario público: la verificación es por honeypot, tiempo y límite por IP.
	if ( ! isset( $config[ $form ] ) ) {
		bxc_form_json( false, 'Formulario no válido.', 400 );
	}
	$cfg = $config[ $form ];

	// 1. Honeypot y tiempo mínimo.
	if ( ! empty( $_POST['bx_website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		bxc_form_json( true, 'Recibido.' ); // Los bots creen que funcionó.
	}
	$t = isset( $_POST['bx_t'] ) ? (int) $_POST['bx_t'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $t && ( time() - $t ) < 3 ) {
		bxc_form_json( false, 'Envío demasiado rápido. Inténtalo de nuevo.', 429 );
	}

	// 2. Límite por IP: 8 envíos cada 10 minutos.
	$key   = 'bxrl_' . md5( bxc_client_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= 8 ) {
		bxc_form_json( false, 'Has enviado muchas solicitudes. Intenta de nuevo en unos minutos.', 429 );
	}
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

	// 3. Campos: todo lo que no es interno, saneado.
	$skip = array( 'action', 'form', 'lang', 'bx_website', 'bx_t', 'consentimiento', 'autorizacion', 'confirmacion' );
	$data = array();
	// Los campos llegan como f[Etiqueta] (se conservan espacios y puntos). Si llega un envío antiguo
	// con nombres planos, PHP ya cambió espacios y puntos por «_»: se restauran con las etiquetas conocidas.
	$src = ( isset( $_POST['f'] ) && is_array( $_POST['f'] ) ) ? $_POST['f'] : null; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	if ( null === $src ) {
		$src    = array();
		$mangle = array();
		foreach ( (array) $cfg['required'] as $label ) {
			$mangle[ preg_replace( '/[ .]/', '_', $label ) ] = $label;
		}
		foreach ( $_POST as $pk => $pv ) { // phpcs:ignore WordPress.Security.NonceVerification
			$src[ $mangle[ $pk ] ?? ( in_array( $pk, $skip, true ) ? $pk : str_replace( '_', ' ', (string) $pk ) ) ] = $pv;
		}
	}
	foreach ( $src as $k => $v ) {
		$k = sanitize_text_field( wp_unslash( (string) $k ) );
		if ( in_array( $k, $skip, true ) || strlen( $k ) > 80 ) {
			continue;
		}
		if ( is_array( $v ) ) {
			$v = implode( ', ', array_map( static fn( $x ) => sanitize_text_field( wp_unslash( (string) $x ) ), $v ) );
		} else {
			$v = 'Mensaje' === $k || 'Cuéntanos tu caso' === $k || 'Por qué no recomendaría' === $k
				? sanitize_textarea_field( wp_unslash( (string) $v ) )
				: sanitize_text_field( wp_unslash( (string) $v ) );
		}
		$v = mb_substr( trim( $v ), 0, 2000 );
		if ( '' !== $v ) {
			$data[ $k ] = $v;
		}
	}

	if ( 'es' !== $lang ) {
		$data['Idioma del visitante'] = bxi_langs()[ $lang ]['name']; // el resto de los datos llega siempre en español
	}

	// El consentimiento es obligatorio donde el formulario lo pide.
	$consent_key = isset( $_POST['consentimiento'] ) ? 'consentimiento' : ( isset( $_POST['autorizacion'] ) ? 'autorizacion' : ( isset( $_POST['confirmacion'] ) ? 'confirmacion' : '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'encuesta' !== $form && '' === $consent_key ) {
		bxc_form_json( false, 'Falta completar: la autorización de tratamiento de datos.', 422 );
	}
	if ( '' !== $consent_key ) {
		$data['Acepta tratamiento de datos'] = 'Sí';
	}

	// 4. Obligatorios y correos.
	foreach ( $cfg['required'] as $req ) {
		if ( empty( $data[ $req ] ) ) {
			bxc_form_json( false, 'Falta completar: ' . $req . '.', 422 );
		}
	}
	foreach ( $cfg['emails'] as $mk ) {
		if ( ! empty( $data[ $mk ] ) && ! is_email( $data[ $mk ] ) ) {
			bxc_form_json( false, 'El correo electrónico no es válido.', 422 );
		}
	}

	// 5. Guardar en «Solicitudes recibidas».
	$who   = $data[ $cfg['name'] ] ?? '';
	$title = $cfg['label'] . ( 'contacto' === $form && ! empty( $data['Tema'] ) ? ': ' . $data['Tema'] : '' ) . ( $who ? ' · ' . $who : '' );
	$post  = wp_insert_post(
		array(
			'post_type'   => 'bx_solicitud',
			'post_status' => 'publish',
			'post_title'  => mb_substr( $title, 0, 180 ),
		),
		true
	);
	if ( is_wp_error( $post ) ) {
		bxc_form_json( false, 'No pudimos registrar tu solicitud. Inténtalo de nuevo.', 500 );
	}
	update_post_meta( $post, '_bx_form', $form );
	update_post_meta( $post, '_bx_data', wp_json_encode( $data, JSON_UNESCAPED_UNICODE ) );

	// 6. Correo.
	$to = bx_opt( $cfg['to'], '' );
	if ( ! is_email( $to ) ) {
		foreach ( bxc_settings_schema()['formularios']['fields'] as $f ) {
			if ( $f['key'] === $cfg['to'] ) {
				$to = $f['default'];
			}
		}
	}
	$rows = '';
	foreach ( $data as $k => $v ) {
		$rows .= '<tr><th align="left" style="padding:6px 10px;border:1px solid #e3e6f0;background:#f6f7fb">' . esc_html( $k ) . '</th><td style="padding:6px 10px;border:1px solid #e3e6f0">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	$body    = '<p><strong>' . esc_html( $title ) . '</strong></p><table cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px">' . $rows . '</table><p style="color:#777;font-size:12px">Enviado desde ' . esc_html( home_url() ) . '</p>';
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( ! empty( $data[ $cfg['reply'] ] ) && is_email( $data[ $cfg['reply'] ] ) ) {
		$headers[] = 'Reply-To: ' . $data[ $cfg['reply'] ];
	}
	$sent = $to ? wp_mail( $to, '[Boxex] ' . $title, $body, $headers ) : false;
	update_post_meta( $post, '_bx_mail_ok', $sent ? '1' : '0' );

	bxc_form_json( true, 'Recibido.' );
}

/* ------------------------------------------------------------------ */
/* Bandeja de solicitudes en el administrador                           */
/* ------------------------------------------------------------------ */

add_action(
	'add_meta_boxes_bx_solicitud',
	static function () {
		add_meta_box(
			'bxc_solicitud',
			'Datos recibidos',
			static function ( $post ) {
				$data = json_decode( (string) get_post_meta( $post->ID, '_bx_data', true ), true );
				echo '<table class="widefat striped"><tbody>';
				foreach ( (array) $data as $k => $v ) {
					printf( '<tr><th style="width:240px">%s</th><td>%s</td></tr>', esc_html( $k ), nl2br( esc_html( (string) $v ) ) );
				}
				echo '</tbody></table>';
				$ok = get_post_meta( $post->ID, '_bx_mail_ok', true );
				printf( '<p>Aviso por correo: <strong>%s</strong></p>', '1' === $ok ? 'enviado' : 'no se pudo enviar (la solicitud quedó guardada aquí)' );
			},
			'bx_solicitud',
			'normal',
			'high'
		);
	}
);

add_filter(
	'manage_bx_solicitud_posts_columns',
	static function () {
		return array( 'cb' => '<input type="checkbox">', 'title' => 'Solicitud', 'bx_form' => 'Formulario', 'bx_mail' => 'Correo', 'date' => 'Fecha' );
	}
);
add_action(
	'manage_bx_solicitud_posts_custom_column',
	static function ( $col, $id ) {
		if ( 'bx_form' === $col ) {
			$cfg = bxc_forms_config();
			$f   = get_post_meta( $id, '_bx_form', true );
			echo esc_html( $cfg[ $f ]['label'] ?? $f );
		} elseif ( 'bx_mail' === $col ) {
			echo '1' === get_post_meta( $id, '_bx_mail_ok', true ) ? 'Enviado' : 'Fallido';
		}
	},
	10,
	2
);
