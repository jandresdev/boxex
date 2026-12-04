<?php
/**
 * Hero de cada página: imagen, textos y botones editables desde el editor.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Páginas del sitio con su hero por defecto (reproduce la versión Next.js).
 * flush: la sección siguiente es de ancho completo (sin separador blanco).
 */
function bxc_page_defaults() {
	$reg = bx_defaults( 'home' )['CASILLERO_REGISTER_URL'] ?? 'https://clientes.boxexpress.com/register';
	$log = bx_defaults( 'home' )['CASILLERO_LOGIN_URL'] ?? 'https://clientes.boxexpress.com/app/';
	return array(
		'servicios'        => array( 'title' => 'Servicios', 'img' => 'heroes/servicios.webp', 'kicker' => 'Servicios', 'h1' => '¿Qué quieres hacer llegar?', 'desc' => 'Elige la solución para tu paquete, tus compras o tu negocio.', 'a1' => array( 'Cotizar mi envío', '/cotizar' ), 'a2' => array( 'Rastrear envío', '/rastreo' ), 'hl' => '', 'flush' => 0 ),
		'mi-casillero'     => array( 'title' => 'Casillero virtual', 'img' => 'heroes/mi-casillero.webp', 'kicker' => 'Casillero virtual', 'h1' => 'Compra en Estados Unidos. Recibe en Colombia.', 'desc' => 'Tu casillero virtual Boxex conecta tus compras con Colombia de forma fácil, segura y acompañada de principio a fin.', 'a1' => array( 'Crear casillero gratis', $reg ), 'a2' => array( 'Entrar a mi casillero', $log ), 'hl' => "Registro gratuito\nIDBOX personal\nAsesoría directa", 'flush' => 0 ),
		'recogida-en-casa' => array( 'title' => 'Recogida en casa', 'img' => 'heroes/recogida.webp', 'kicker' => 'Recogida en casa', 'h1' => 'No salgas de casa. Nosotros recogemos.', 'desc' => 'Recogemos tu paquete en Estados Unidos y lo enviamos de forma segura a 11 países de Latinoamérica.', 'a1' => array( 'Solicitar mi recogida', '#formulario' ), 'a2' => array( 'Ver países de destino', '#paises' ), 'hl' => "Cobertura en 5 zonas\nUPS en otros estados\nAsesor personal", 'flush' => 1 ),
		'destinos'         => array( 'title' => 'Destinos', 'img' => 'heroes/destinos.webp', 'kicker' => 'Destinos', 'h1' => 'Más cerca, país por país.', 'desc' => 'Desde Estados Unidos hacia Latinoamérica. Elige tu destino para preparar el envío.', 'a1' => array( 'Cotizar mi envío', '/cotizar' ), 'a2' => array( 'Rastrear envío', '/rastreo' ), 'hl' => '', 'flush' => 0 ),
		'oficinas'         => array( 'title' => 'Oficinas', 'img' => 'heroes/oficinas.webp', 'kicker' => 'Oficinas', 'h1' => 'Siempre hay alguien cerca.', 'desc' => 'Explora el mapa y encuentra la dirección, el teléfono y el WhatsApp de cada oficina en Estados Unidos, Colombia y Guatemala.', 'a1' => array( 'Ver el mapa', '#mapa' ), 'a2' => array( 'Hablar con un asesor', '/ayuda#contacto' ), 'hl' => '', 'flush' => 0 ),
		'ayuda'            => array( 'title' => 'Ayuda y contacto', 'img' => 'heroes/ayuda.webp', 'kicker' => 'Ayuda y contacto', 'h1' => 'Pregunta lo que quieras. Te respondemos.', 'desc' => 'Escríbenos, llámanos o encuentra la respuesta al instante en las preguntas frecuentes.', 'a1' => array( 'Escribir a Boxex', '#contacto' ), 'a2' => array( 'Ver preguntas frecuentes', '#preguntas' ), 'hl' => "Formulario por tema\nLíneas en 3 países\nWhatsApp directo", 'flush' => 1 ),
		'pagos'            => array( 'title' => 'Pagos', 'img' => 'heroes/pagos.webp', 'kicker' => 'Pagos', 'h1' => 'Paga tu orden. Rápido y seguro.', 'desc' => 'Ten a mano el número de orden asignado a tu envío y elige el medio de pago que corresponde a tu país.', 'a1' => array( 'Pagar mi orden', '#pagar' ), 'a2' => array( 'Necesito ayuda', '#ayuda' ), 'hl' => "PayPal y tarjeta\nFormularios oficiales\nServicio prepago", 'flush' => 1 ),
		'pqr'              => array( 'title' => 'PQRs', 'img' => 'heroes/pqr.webp', 'kicker' => 'PQRs', 'h1' => 'Queremos conocer tu caso.', 'desc' => 'Radica tu petición, queja, reclamo o sugerencia. Ten a mano la guía y los datos del envío para facilitar la atención.', 'a1' => array( 'Radicar mi caso', '#radicar' ), 'a2' => array( 'Plazos de reclamación', '#reclamacion' ), 'hl' => "Petición, queja, reclamo o sugerencia\nSeguimiento con tu guía\nNormas CRC", 'flush' => 1 ),
		'aliados'          => array( 'title' => 'Aliados', 'img' => 'heroes/aliados.webp', 'kicker' => 'Aliados', 'h1' => 'Hágase nuestro agente.', 'desc' => 'Diligencie este formulario para formalizar su solicitud de aliarse a nuestra red de Agentes Autorizados de Boxex.', 'a1' => array( 'Diligenciar solicitud', '#formulario' ), 'a2' => array( '', '' ), 'hl' => "Red de agentes autorizados\nEvaluación por el equipo\nRespuesta de un asesor", 'flush' => 1 ),
		'condiciones'      => array( 'title' => 'Condiciones y restricciones', 'img' => 'heroes/condiciones.webp', 'kicker' => 'Condiciones y restricciones', 'h1' => 'Un buen envío empieza informado.', 'desc' => 'Revisa las condiciones de utilización de nuestros servicios antes de comprar, empacar o despachar.', 'a1' => array( 'Ver las condiciones', '#condiciones' ), 'a2' => array( 'Cotizar mi envío', '/cotizar' ), 'hl' => "Límites claros\nBúscalas por tema\nDocumentos en PDF", 'flush' => 1 ),
		'legal'            => array( 'title' => 'Aspectos legales', 'img' => 'heroes/legal.webp', 'kicker' => 'Aspectos legales', 'h1' => 'Información para una relación clara.', 'desc' => 'Encuentra aquí importante normatividad relacionada con los servicios y operaciones del correo postal en Colombia, y la información importante para nuestros usuarios.', 'a1' => array( 'Ver documentos', '#documentos' ), 'a2' => array( 'Condiciones y restricciones', '/condiciones' ), 'hl' => "9 documentos oficiales\nVista previa y descarga\nBúsqueda por tema", 'flush' => 1 ),
		'encuesta'         => array( 'title' => 'Encuesta de satisfacción', 'img' => 'heroes/encuesta.webp', 'kicker' => 'Encuesta de satisfacción', 'h1' => 'Cuéntanos cómo fue tu experiencia.', 'desc' => 'Su opinión es muy importante para nosotros: gracias por tomarse el tiempo para diligenciar esta encuesta.', 'a1' => array( 'Empezar la encuesta', '#encuesta' ), 'a2' => array( '', '' ), 'hl' => "Menos de 2 minutos\nUna pregunta a la vez\nContacto opcional", 'flush' => 1 ),
		'rastreo'          => array( 'title' => 'Rastreo', 'img' => 'heroes/rastreo.webp', 'kicker' => 'Rastreo', 'h1' => 'Tu paquete tiene un recorrido.', 'desc' => 'Consulta su estado con tu número de guía Boxex.', 'a1' => array( 'Cotizar mi envío', '/cotizar' ), 'a2' => array( 'Ver oficinas', '/oficinas' ), 'hl' => '', 'flush' => 0 ),
		'cotizar'          => array( 'title' => 'Cotizar', 'img' => 'heroes/cotizar.webp', 'kicker' => 'Cotizar', 'h1' => 'Empieza con tu próximo envío.', 'desc' => 'Prepara los datos y continúa con un asesor de Boxex para recibir una cotización.', 'a1' => array( 'Hablar con un asesor', '/ayuda#contacto' ), 'a2' => array( 'Ver destinos', '/destinos' ), 'hl' => '', 'flush' => 0 ),
		'guias'            => array( 'title' => 'Guías', 'img' => 'heroes/guias.webp', 'kicker' => 'Guías', 'h1' => 'Envía con más claridad.', 'desc' => 'Orientación práctica para tu primer envío y tus compras online.', 'a1' => array( 'Cotizar mi envío', '/cotizar' ), 'a2' => array( 'Rastrear envío', '/rastreo' ), 'hl' => '', 'flush' => 0 ),
		'nosotros'         => array( 'title' => 'Nosotros', 'img' => 'heroes/nosotros.webp', 'kicker' => 'Sobre Boxex', 'h1' => 'Conectar es lo que nos mueve.', 'desc' => 'Más de 35 años de experiencia en logística, courier y envíos internacionales.', 'a1' => array( 'Cotizar mi envío', '/cotizar' ), 'a2' => array( 'Rastrear envío', '/rastreo' ), 'hl' => '', 'flush' => 0 ),
	);
}

/** Páginas donde se edita el hero. */
function bxc_is_hero_page( $post ) {
	return $post && 'page' === $post->post_type && 'inicio' !== $post->post_name;
}

add_action(
	'add_meta_boxes_page',
	static function ( $post ) {
		if ( ! bxc_is_hero_page( $post ) ) {
			return;
		}
		add_meta_box(
			'bxc_hero',
			'Hero de la página (imagen, título y botones)',
			static function ( $post ) {
				wp_nonce_field( 'bxc_save_hero', 'bxc_nonce_hero' );
				$d = bxc_page_defaults()[ $post->post_name ] ?? array();
				$f = array(
					array( 'key' => 'hero_image', 'label' => 'Imagen de fondo', 'type' => 'image', 'help' => 'Tamaño recomendado: <strong>2560 × 1440 px</strong> (mínimo 1920 × 1080). Deja libre el 55 % izquierdo (ahí va el texto) y pon los personajes en el tercio derecho.' ),
					array( 'key' => 'hero_kicker', 'label' => 'Etiqueta superior', 'type' => 'text', 'default' => $d['kicker'] ?? $post->post_title ),
					array( 'key' => 'hero_title', 'label' => 'Título', 'type' => 'text', 'default' => $d['h1'] ?? '', 'help' => 'La última palabra se muestra en dorado.' ),
					array( 'key' => 'hero_desc', 'label' => 'Descripción', 'type' => 'textarea', 'rows' => 3, 'default' => $d['desc'] ?? '' ),
					array( 'key' => 'hero_cta1_label', 'label' => 'Botón principal: texto', 'type' => 'text', 'default' => $d['a1'][0] ?? '' ),
					array( 'key' => 'hero_cta1_url', 'label' => 'Botón principal: enlace', 'type' => 'text', 'default' => $d['a1'][1] ?? '' ),
					array( 'key' => 'hero_cta2_label', 'label' => 'Botón secundario: texto', 'type' => 'text', 'default' => $d['a2'][0] ?? '' ),
					array( 'key' => 'hero_cta2_url', 'label' => 'Botón secundario: enlace', 'type' => 'text', 'default' => $d['a2'][1] ?? '' ),
					array( 'key' => 'hero_hl', 'label' => 'Puntos destacados', 'type' => 'textarea', 'rows' => 3, 'default' => $d['hl'] ?? '', 'help' => 'Uno por línea (opcional).' ),
				);
				echo '<table class="form-table bxc-fields" role="presentation"><tbody>';
				foreach ( $f as $field ) {
					$v = get_post_meta( $post->ID, '_bx_' . $field['key'], true );
					if ( '' === $v && isset( $field['default'] ) ) {
						$v = $field['default'];
					}
					printf( '<tr><th scope="row">%s</th><td>', esc_html( $field['label'] ) );
					bxc_render_field( $field, $v, 'bxhero[' . $field['key'] . ']' );
					echo '</td></tr>';
				}
				echo '</tbody></table><p class="description">Las páginas de contenido (formularios, listas) se editan en sus propios menús dentro de «Boxex».</p>';
			},
			'page',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! isset( $_POST['bxc_nonce_hero'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bxc_nonce_hero'] ) ), 'bxc_save_hero' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		$types = array(
			'hero_image'      => 'image',
			'hero_kicker'     => 'text',
			'hero_title'      => 'text',
			'hero_desc'       => 'textarea',
			'hero_cta1_label' => 'text',
			'hero_cta1_url'   => 'text',
			'hero_cta2_label' => 'text',
			'hero_cta2_url'   => 'text',
			'hero_hl'         => 'textarea',
		);
		$posted = isset( $_POST['bxhero'] ) && is_array( $_POST['bxhero'] ) ? wp_unslash( $_POST['bxhero'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( $types as $key => $type ) {
			$val = bxc_sanitize_field( array( 'type' => $type ), $posted[ $key ] ?? '' );
			if ( '' === $val ) {
				delete_post_meta( $post_id, '_bx_' . $key );
			} else {
				update_post_meta( $post_id, '_bx_' . $key, $val );
			}
		}
	}
);

/**
 * Datos del hero de una página (meta + valores por defecto).
 *
 * @return array{image:int,kicker:string,title:string,desc:string,a1:array,a2:array,hl:string[],flush:bool}
 */
function bx_hero_data( $post_id ) {
	$post = get_post( $post_id );
	$d    = $post ? ( bxc_page_defaults()[ $post->post_name ] ?? array() ) : array();
	$g    = static fn( $k, $def = '' ) => bx_meta( $post_id, $k, $def );
	$hl   = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $g( 'hero_hl', $d['hl'] ?? '' ) ) ) ) );
	return array(
		'image'  => (int) $g( 'hero_image', 0 ),
		'kicker' => $g( 'hero_kicker', $d['kicker'] ?? ( $post ? $post->post_title : '' ) ),
		'title'  => $g( 'hero_title', $d['h1'] ?? ( $post ? $post->post_title : '' ) ),
		'desc'   => $g( 'hero_desc', $d['desc'] ?? '' ),
		'a1'     => array( $g( 'hero_cta1_label', $d['a1'][0] ?? '' ), $g( 'hero_cta1_url', $d['a1'][1] ?? '' ) ),
		'a2'     => array( $g( 'hero_cta2_label', $d['a2'][0] ?? '' ), $g( 'hero_cta2_url', $d['a2'][1] ?? '' ) ),
		'hl'     => $hl,
		'flush'  => (bool) ( $d['flush'] ?? 0 ),
		'img_default' => isset( $d['img'] ) ? BXC_URL . 'defaults/img/' . $d['img'] : '',
	);
}
