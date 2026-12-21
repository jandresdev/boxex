<?php
/**
 * Tipos de contenido del sitio Boxex.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'bxc_register_post_types' );

function bxc_register_post_types() {
	$common = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'boxex',
		'show_in_rest'        => false,
		'has_archive'         => false,
		'exclude_from_search' => true,
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'hierarchical'        => false,
	);

	$types = array(
		'bx_servicio'  => array( 'Servicios', 'Servicio', 'dashicons-archive', array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ), array( 'slug' => 'servicios' ), true ),
		'bx_destino'   => array( 'Destinos', 'Destino', 'dashicons-location-alt', array( 'title', 'editor', 'thumbnail', 'page-attributes' ), array( 'slug' => 'destinos' ), true ),
		'bx_oficina'   => array( 'Oficinas', 'Oficina', 'dashicons-building', array( 'title', 'page-attributes' ), false, false ),
		'bx_faq'       => array( 'Preguntas frecuentes', 'Pregunta', 'dashicons-editor-help', array( 'title', 'editor', 'page-attributes' ), false, false ),
		'bx_slide'     => array( 'Carrusel del inicio', 'Diapositiva', 'dashicons-images-alt2', array( 'title', 'thumbnail', 'page-attributes' ), false, false ),
		'bx_paso'      => array( 'Pasos del casillero', 'Paso', 'dashicons-list-view', array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ), false, false ),
		'bx_documento' => array( 'Documentos legales', 'Documento', 'dashicons-media-document', array( 'title', 'excerpt', 'page-attributes' ), false, false ),
		'bx_condicion' => array( 'Condiciones y restricciones', 'Condición', 'dashicons-warning', array( 'title', 'editor', 'page-attributes' ), false, false ),
	);

	foreach ( $types as $slug => list( $plural, $singular, $icon, $supports, $rewrite, $public ) ) {
		$args = array_merge(
			$common,
			array(
				'labels'     => array(
					'name'          => $plural,
					'singular_name' => $singular,
					'add_new'       => 'Añadir nuevo',
					'add_new_item'  => 'Añadir ' . strtolower( $singular ),
					'edit_item'     => 'Editar ' . strtolower( $singular ),
					'all_items'     => $plural,
					'search_items'  => 'Buscar',
					'not_found'     => 'No hay elementos todavía.',
				),
				'menu_icon'  => $icon,
				'supports'   => $supports,
				'public'     => (bool) $public,
				'publicly_queryable' => (bool) $public,
				'rewrite'    => $rewrite ?: false,
				'show_in_menu' => 'boxex',
			)
		);
		register_post_type( $slug, $args );
	}

	// Categorías de las condiciones.
	register_taxonomy(
		'bx_cond_cat',
		'bx_condicion',
		array(
			'labels'            => array(
				'name'          => 'Categorías de condiciones',
				'singular_name' => 'Categoría',
				'add_new_item'  => 'Añadir categoría',
				'edit_item'     => 'Editar categoría',
				'menu_name'     => 'Categorías',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);

	// Bandeja de formularios (privada).
	register_post_type(
		'bx_solicitud',
		array(
			'labels'          => array(
				'name'          => 'Solicitudes recibidas',
				'singular_name' => 'Solicitud',
				'all_items'     => 'Solicitudes recibidas',
				'not_found'     => 'Aún no hay solicitudes.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'boxex',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

/* ------------------------------------------------------------------ */
/* Campos propios de cada tipo                                          */
/* ------------------------------------------------------------------ */

function bxc_icon_options() {
	return array(
		'package'       => 'Caja',
		'house'         => 'Casa',
		'shopping-bag'  => 'Bolsa de compras',
		'timer'         => 'Cronómetro',
		'globe'         => 'Globo',
		'package-open'  => 'Caja abierta',
		'truck'         => 'Camión',
		'plane'         => 'Avión',
	);
}

bxc_add_metabox(
	'servicio',
	'Datos del servicio',
	array( 'bx_servicio' ),
	array(
		array( 'key' => 'tag', 'label' => 'Frase corta', 'type' => 'text', 'help' => 'Aparece bajo el nombre. Ej.: «Tus compras en USA, más cerca».' ),
		array( 'key' => 'icon', 'label' => 'Ícono', 'type' => 'select', 'options' => bxc_icon_options() ),
		array( 'key' => 'url', 'label' => 'Enlace propio', 'type' => 'url', 'help' => 'Opcional. Si se deja vacío, el botón abre la página de detalle de este servicio.' ),
		array( 'key' => 'cta_label', 'label' => 'Texto del botón de la ficha', 'type' => 'text', 'help' => 'Texto del botón principal en la página de detalle.' ),
		array( 'key' => 'cta_url', 'label' => 'Enlace del botón de la ficha', 'type' => 'text' ),
	)
);
add_action(
	'add_meta_boxes',
	static function () {
		remove_meta_box( 'postexcerpt', 'bx_servicio', 'normal' );
		add_meta_box( 'postexcerpt', 'Descripción corta (tarjetas)', 'post_excerpt_meta_box', 'bx_servicio', 'normal', 'high' );
	}
);

bxc_add_metabox(
	'destino',
	'Datos del destino',
	array( 'bx_destino' ),
	array(
		array( 'key' => 'modes', 'label' => 'Modalidades', 'type' => 'text', 'help' => 'Separadas por coma. Ej.: Aéreo, Marítimo, Marítimo express.' ),
		array( 'key' => 'iso', 'label' => 'Código de país (ISO)', 'type' => 'text', 'help' => 'Dos letras para la bandera. Ej.: co, ve, ec.' ),
	)
);

bxc_add_metabox(
	'oficina',
	'Datos de la oficina',
	array( 'bx_oficina' ),
	array(
		array( 'key' => 'country', 'label' => 'País', 'type' => 'select', 'options' => array( 'Estados Unidos' => 'Estados Unidos', 'Colombia' => 'Colombia', 'Guatemala' => 'Guatemala' ) ),
		array( 'key' => 'address', 'label' => 'Dirección', 'type' => 'text' ),
		array( 'key' => 'tel', 'label' => 'Teléfono', 'type' => 'text', 'help' => 'Formato internacional. Ej.: +576024867979.' ),
		array( 'key' => 'whatsapp', 'label' => 'WhatsApp', 'type' => 'text', 'help' => 'Opcional. Si se llena, aparece el botón de WhatsApp en la oficina.' ),
		array( 'key' => 'email', 'label' => 'Correo', 'type' => 'email' ),
		array( 'key' => 'lat', 'label' => 'Latitud', 'type' => 'number' ),
		array( 'key' => 'lng', 'label' => 'Longitud', 'type' => 'number' ),
		array( 'key' => 'precision', 'label' => 'Precisión del punto', 'type' => 'select', 'options' => array( 'exacta' => 'Exacta', 'aproximada' => 'Aproximada' ) ),
	)
);

bxc_add_metabox(
	'faq',
	'Dónde se muestra',
	array( 'bx_faq' ),
	array(
		array( 'key' => 'in_home', 'label' => 'Inicio', 'type' => 'checkbox', 'checkbox_label' => 'Mostrar en el inicio' ),
		array( 'key' => 'in_ayuda', 'label' => 'Ayuda', 'type' => 'checkbox', 'checkbox_label' => 'Mostrar en Ayuda y contacto' ),
		array( 'key' => 'in_casillero', 'label' => 'Casillero', 'type' => 'checkbox', 'checkbox_label' => 'Mostrar en Casillero virtual' ),
	),
	'side'
);

bxc_add_metabox(
	'slide',
	'Diapositiva del carrusel',
	array( 'bx_slide' ),
	array(
		array( 'key' => 'kind', 'label' => 'Tipo', 'type' => 'select', 'options' => array( 'campaign' => 'Campaña (imagen + texto)' ), 'help' => 'La imagen de fondo es la «Imagen destacada». Medidas recomendadas: 2560 × 1440 px.' ),
		array( 'key' => 'video', 'label' => 'Video de fondo (opcional)', 'type' => 'video', 'help' => 'MP4 sin audio, 1920 × 1080 px, ≈ 10 s. Si lo eliges, se reproduce en bucle sobre la imagen de fondo (que queda como portada mientras carga).' ),
		array( 'key' => 'video_url', 'label' => 'Video por enlace (opcional)', 'type' => 'url', 'help' => 'Enlace directo a un .mp4 o .webm. Tiene prioridad sobre el video subido.' ),
		array( 'key' => 'until', 'label' => 'Vigente hasta', 'type' => 'date', 'help' => 'Pasada esta fecha la diapositiva se oculta sola. Si ya no queda ninguna vigente se muestra el video de marca.' ),
		array( 'key' => 'duration', 'label' => 'Duración (segundos)', 'type' => 'number', 'default' => '7' ),
		array( 'key' => 'objectpos', 'label' => 'Posición de la imagen en celular', 'type' => 'text', 'default' => '85% center', 'help' => 'Ej.: «85% center» mantiene visible el lado derecho.' ),
		array( 'key' => 'kicker', 'label' => 'Texto superior', 'type' => 'text' ),
		array( 'key' => 'title', 'label' => 'Título', 'type' => 'text' ),
		array( 'key' => 'accent', 'label' => 'Título resaltado (dorado)', 'type' => 'text' ),
		array( 'key' => 'description', 'label' => 'Descripción', 'type' => 'textarea', 'rows' => 3 ),
		array( 'key' => 'steps', 'label' => 'Pasos (opcional)', 'type' => 'textarea', 'rows' => 4, 'help' => 'Una línea por paso: Título|Texto.' ),
		array( 'key' => 'rates', 'label' => 'Tarifas (opcional)', 'type' => 'textarea', 'rows' => 4, 'help' => 'Una línea por tarifa: Origen|Precio.' ),
		array( 'key' => 'rates_lead', 'label' => 'Encabezado de tarifas', 'type' => 'text' ),
		array( 'key' => 'rates_note', 'label' => 'Destino de la tarifa', 'type' => 'text', 'help' => 'Aparece con la bandera de Colombia.' ),
		array( 'key' => 'rates_badge', 'label' => 'Sello', 'type' => 'text', 'help' => 'Ej.: «Más seguro».' ),
		array( 'key' => 'rates_legal', 'label' => 'Texto legal', 'type' => 'text' ),
		array( 'key' => 'cta1_label', 'label' => 'Botón 1: texto', 'type' => 'text' ),
		array( 'key' => 'cta1_url', 'label' => 'Botón 1: enlace', 'type' => 'text' ),
		array( 'key' => 'cta2_label', 'label' => 'Botón 2: texto', 'type' => 'text' ),
		array( 'key' => 'cta2_url', 'label' => 'Botón 2: enlace', 'type' => 'text' ),
	)
);
add_action(
	'add_meta_boxes',
	static function () {
		remove_meta_box( 'postimagediv', 'bx_slide', 'side' );
		add_meta_box( 'postimagediv', 'Imagen de fondo (2560 × 1440 px)', 'post_thumbnail_meta_box', 'bx_slide', 'side', 'high' );
	}
);

bxc_add_metabox(
	'paso',
	'Paso del casillero',
	array( 'bx_paso' ),
	array(
		array( 'key' => 'note', 'label' => 'Nota', 'type' => 'text', 'help' => 'Imagen destacada: 600 × 490 px, fondo transparente. El título es el nombre del paso y la descripción corta es su texto. El orden se define con «Orden».' ),
	),
	'normal'
);

bxc_add_metabox(
	'documento',
	'Datos del documento',
	array( 'bx_documento' ),
	array(
		array(
			'key'     => 'category',
			'label'   => 'Categoría',
			'type'    => 'select',
			'options' => array(
				'postal'       => 'Normatividad postal',
				'usuarios'     => 'Información para usuarios',
				'cumplimiento' => 'Cumplimiento y ética',
			),
		),
		array( 'key' => 'file', 'label' => 'Archivo PDF', 'type' => 'file', 'help' => 'Sube el PDF a la biblioteca de medios y elígelo aquí.' ),
		array( 'key' => 'meta', 'label' => 'Entidad / referencia', 'type' => 'text', 'help' => 'Línea pequeña bajo la descripción. Ej.: «Comisión de Regulación de Comunicaciones · Resolución 2959 de 2010».' ),
		array( 'key' => 'keywords', 'label' => 'Palabras clave de búsqueda', 'type' => 'text' ),
	)
);

/** Clasifica visualmente las listas de administración. */
add_filter(
	'manage_bx_oficina_posts_columns',
	static function ( $cols ) {
		return array( 'cb' => $cols['cb'], 'title' => 'Oficina', 'bx_country' => 'País', 'bx_tel' => 'Teléfono', 'bx_wa' => 'WhatsApp', 'menu_order' => 'Orden' );
	}
);
add_action(
	'manage_bx_oficina_posts_custom_column',
	static function ( $col, $id ) {
		if ( 'bx_country' === $col ) {
			echo esc_html( bx_meta( $id, 'country' ) );
		} elseif ( 'bx_tel' === $col ) {
			echo esc_html( bx_meta( $id, 'tel' ) );
		} elseif ( 'bx_wa' === $col ) {
			echo esc_html( bx_meta( $id, 'whatsapp', '—' ) );
		} elseif ( 'menu_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $id );
		}
	},
	10,
	2
);

// Ordena por «Orden» en todas las listas de administración de estos tipos.
add_action(
	'pre_get_posts',
	static function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || $q->get( 'orderby' ) ) {
			return;
		}
		$pt = $q->get( 'post_type' );
		if ( is_string( $pt ) && 0 === strpos( $pt, 'bx_' ) && 'bx_solicitud' !== $pt ) {
			$q->set( 'orderby', 'menu_order title' );
			$q->set( 'order', 'ASC' );
		}
	}
);
