<?php
/**
 * Panel «Boxex»: ajustes del sitio e Imágenes y heros.
 */
defined( 'ABSPATH' ) || exit;

/** Textos por defecto (a partir de los datos originales) para los campos de líneas. */
function bxc_default_text( $key ) {
	$h = bx_defaults( 'home' );
	$c = bx_defaults( 'contact' );
	$k = bx_defaults( 'condiciones' );
	switch ( $key ) {
		case 'phones':
			$rows = array();
			foreach ( $c['phoneChannels'] ?? array() as $p ) {
				$rows[] = implode( '|', array( $p['region'], $p['title'], $p['detail'], $p['tel'] ?? '', $p['telLabel'] ?? '', $p['whatsapp'] ?? '' ) );
			}
			return implode( "\n", $rows );
		case 'rates_libra':
			return implode( "\n", array_map( static fn( $r ) => $r['weight'] . '|' . $r['price'], $h['casilleroRates']['libraALibra'] ?? array() ) );
		case 'benefits':
			return implode( "\n", array_map( static fn( $r ) => $r['title'] . '|' . $r['text'], $h['casilleroBenefits'] ?? array() ) );
		case 'journey_steps':
			return implode( "\n", array_map( static fn( $r ) => $r['title'] . '|' . $r['text'], $h['journeySteps'] ?? array() ) );
		case 'quick_facts':
			return implode( "\n", array_map( static fn( $r ) => $r['value'] . '|' . $r['label'] . '|' . $r['hint'], $k['quickFacts'] ?? array() ) );
	}
	return '';
}

/** Esquema de ajustes por pestaña. */
function bxc_settings_schema() {
	$img = static fn( $k, $l, $h = '' ) => array( 'key' => $k, 'label' => $l, 'type' => 'image', 'help' => $h );
	return array(
		'marca'       => array(
			'title'  => 'Marca e imágenes',
			'fields' => array(
				$img( 'logo', 'Logo principal', 'Encabezado, pie de página y menú móvil. SVG o PNG transparente (≥ 600 px de ancho).' ),
				$img( 'logo_white', 'Logo blanco', 'Cortina de transición entre páginas. Blanco sobre transparente (≥ 760 px de ancho).' ),
				$img( 'ch_boxy', 'Personaje: Boxy (cortina)', 'WebP/PNG transparente, 800 px de ancho.' ),
				$img( 'ch_boxella', 'Personaje: Boxella (cortina)', 'WebP/PNG transparente, 800 px de ancho.' ),
				$img( 'ch_boxyta', 'Personaje: Boxyta (cortina)', 'WebP/PNG transparente, 800 px de ancho.' ),
				$img( 'ch_familia', 'Personajes: familia (cortina y encuesta)', 'WebP/PNG transparente, 1680 × 738 px.' ),
				$img( 'ch_cursor', 'Personaje que sigue el cursor', 'WebP/PNG transparente, 224 × 199 px.' ),
				$img( 'journey_image', 'Ilustración «De tus manos. A su puerta.»', '1200 × 900 px (4:3).' ),
				$img( 'casillero_image', 'Casillero virtual: imagen principal', '900 × 1125 px (4:5).' ),
				$img( 'home_poster', 'Inicio: portada del video', '1920 × 1080 px. Se muestra mientras carga el video y cuando no hay campañas vigentes.' ),
				array( 'key' => 'home_video', 'label' => 'Inicio: video de marca (MP4)', 'type' => 'video', 'help' => 'Pulsa «Elegir o subir video», arrastra el MP4 y confirma. Recomendado: MP4 H.264, 1920 × 1080 px, ≈ 10 s, sin audio, menos de 8 MB (pesa poco = carga rápido).' ),
				array( 'key' => 'home_video_url', 'label' => 'Inicio: video por enlace (opcional)', 'type' => 'url', 'help' => 'Si el video es muy pesado para subirlo, pega aquí el enlace directo a un archivo .mp4 o .webm (por ejemplo, de tu CDN). Si lo llenas, se usa este enlace en lugar del video subido.' ),
			),
		),
		'acceso'      => array(
			'title'  => 'Acceso',
			'fields' => array(
				array( 'key' => 'login_style', 'label' => 'Estilo de la pantalla de acceso', 'type' => 'select', 'options' => bxc_login_styles(), 'default' => 'rutas', 'help' => 'Usa el logo de «Marca e imágenes». La dirección de acceso se cambia en Ajustes → Generales (plugin WPS Hide Login).' ),
			),
		),
		'contacto'    => array(
			'title'  => 'Contacto',
			'fields' => array(
				array( 'key' => 'email', 'label' => 'Correo de contacto', 'type' => 'email', 'default' => 'info@boxexpress.com' ),
				array( 'key' => 'whatsapp', 'label' => 'WhatsApp principal', 'type' => 'text', 'default' => '573176410982', 'help' => 'Solo dígitos, con indicativo de país. Ej.: 573176410982.' ),
				array( 'key' => 'phones', 'label' => 'Canales telefónicos', 'type' => 'textarea', 'rows' => 8, 'help' => 'Una línea por canal: País|Título|Detalle|Teléfono internacional|Teléfono visible|WhatsApp (solo dígitos, opcional).' ),
			),
		),
		'formularios' => array(
			'title'  => 'Formularios',
			'fields' => array(
				array( 'key' => 'to_contacto', 'label' => 'Contacto (Ayuda)', 'type' => 'email', 'default' => 'info@boxexpress.com', 'help' => 'Correo que recibe cada formulario. Todas las solicitudes además quedan guardadas en «Solicitudes recibidas».' ),
				array( 'key' => 'to_recogida', 'label' => 'Recogida en casa', 'type' => 'email', 'default' => 'recogidas@boxex.us' ),
				array( 'key' => 'to_aliados', 'label' => 'Aliados (agentes)', 'type' => 'email', 'default' => 'info@boxexpress.com' ),
				array( 'key' => 'to_encuesta', 'label' => 'Encuesta de satisfacción', 'type' => 'email', 'default' => 'mercadeo@boxex.us' ),
				array( 'key' => 'to_pqr', 'label' => 'PQRs', 'type' => 'email', 'default' => 'info@boxexpress.com' ),
			),
		),
		'inicio'      => array(
			'title'  => 'Inicio',
			'fields' => array(
				array( 'key' => 'home_kicker', 'label' => 'Etiqueta superior', 'type' => 'text', 'default' => 'Desde USA. Hasta los tuyos.' ),
				array( 'key' => 'home_title', 'label' => 'Título', 'type' => 'text', 'default' => 'Lo que envías, acerca.', 'help' => 'La última palabra va en dorado.' ),
				array( 'key' => 'home_desc', 'label' => 'Descripción', 'type' => 'textarea', 'rows' => 3, 'default' => "Tu familia. Tus compras. Tu próximo negocio.\nConectamos Estados Unidos con 11 destinos de Latinoamérica." ),
				array( 'key' => 'home_cta1_label', 'label' => 'Botón principal: texto', 'type' => 'text', 'default' => 'Cotizar mi envío' ),
				array( 'key' => 'home_cta1_url', 'label' => 'Botón principal: enlace', 'type' => 'text', 'default' => '/cotizar' ),
				array( 'key' => 'home_cta2_label', 'label' => 'Botón secundario: texto', 'type' => 'text', 'default' => 'Crear casillero' ),
				array( 'key' => 'home_cta2_url', 'label' => 'Botón secundario: enlace', 'type' => 'text', 'default' => 'https://clientes.boxexpress.com/' ),
				array( 'key' => 'home_cta3_label', 'label' => 'Tercer botón: texto', 'type' => 'text', 'default' => 'Rastrear mi envío', 'help' => 'Déjalo vacío para ocultar el botón.' ),
				array( 'key' => 'home_cta3_url', 'label' => 'Tercer botón: enlace', 'type' => 'text', 'default' => '/rastreo' ),
				array( 'key' => 'journey_steps', 'label' => 'Recorrido «De tus manos. A su puerta.»', 'type' => 'textarea', 'rows' => 6, 'help' => 'Una línea por paso: Título|Texto. La ilustración se cambia en «Marca e imágenes».' ),
				array( 'key' => 'home_stats', 'label' => 'Cifras', 'type' => 'textarea', 'rows' => 3, 'default' => "40+|años conectando lo que importa\n11|destinos en Latinoamérica", 'help' => 'Una línea por cifra: Valor|Texto.' ),
			),
		),
		'casillero'   => array(
			'title'  => 'Casillero',
			'fields' => array(
				array( 'key' => 'rates_libra', 'label' => 'Tarifas «Libra a libra»', 'type' => 'textarea', 'rows' => 5, 'help' => 'Una línea por tarifa: Peso|Precio.' ),
				array( 'key' => 'webbox_weight', 'label' => 'Web Box: peso', 'type' => 'text', 'default' => '5 libras' ),
				array( 'key' => 'webbox_price', 'label' => 'Web Box: precio', 'type' => 'text', 'default' => 'USD 22.79' ),
				array( 'key' => 'regular_price', 'label' => 'Regular: precio por libra', 'type' => 'text', 'default' => 'USD 1.15' ),
				array( 'key' => 'regular_min', 'label' => 'Regular: condición', 'type' => 'text', 'default' => 'Cobro mínimo de 10 lb' ),
				array( 'key' => 'benefits', 'label' => 'Beneficios', 'type' => 'textarea', 'rows' => 6, 'help' => 'Una línea por beneficio: Título|Texto.' ),
			),
		),
		'condiciones' => array(
			'title'  => 'Datos clave',
			'fields' => array(
				array( 'key' => 'quick_facts', 'label' => 'Límites del envío (página Condiciones)', 'type' => 'textarea', 'rows' => 6, 'help' => 'Una línea por dato: Valor|Descripción|Nota.' ),
			),
		),
		'cotizador'   => array(
			'title'  => 'Cotizador',
			'fields' => array(
				array( 'key' => 'quote_enabled', 'label' => 'Cotizador en línea', 'type' => 'checkbox', 'checkbox_label' => 'Mostrar el precio automático en la página Cotizar', 'help' => 'Actívalo solo después de comparar varias cotizaciones con el sistema oficial. El usuario y la clave se configuran en el servidor, no aquí.' ),
				array( 'key' => 'quote_currency', 'label' => 'Moneda', 'type' => 'text', 'default' => 'USD', 'help' => 'Código de 3 letras de los precios y del valor declarado. Confírmalo con ControlBox.' ),
				array( 'key' => 'quote_divisor', 'label' => 'Divisor de volumen', 'type' => 'number', 'help' => 'Se envía volumen = largo × ancho × alto ÷ este número. Déjalo vacío mientras ControlBox no confirme la fórmula (se envía 0).' ),
				array( 'key' => 'quote_discounts', 'label' => 'Descuentos', 'type' => 'checkbox', 'checkbox_label' => 'Aplicar descuentos generales (caldescuento)' ),
				array( 'key' => 'quote_promos', 'label' => 'Promociones', 'type' => 'checkbox', 'checkbox_label' => 'Aplicar promociones de la tarifa' ),
				array( 'key' => 'quote_note', 'label' => 'Aviso bajo el precio', 'type' => 'textarea', 'rows' => 3, 'default' => 'Precio estimado. El valor final se confirma al verificar el peso y las medidas en bodega. Impuestos y seguro pueden no estar incluidos.' ),
			),
		),
		'pie'         => array(
			'title'  => 'Pie de página',
			'fields' => array(
				array( 'key' => 'footer_tagline', 'label' => 'Frase del pie', 'type' => 'textarea', 'rows' => 2, 'default' => "Personas, familias y negocios.\nSiempre hay algo que nos une." ),
				array( 'key' => 'copyright', 'label' => 'Derechos', 'type' => 'text', 'default' => '© 2026 Boxex · Unlimited Courier' ),
			),
		),
	);
}

/** Valor efectivo (guardado o por defecto) de un ajuste. */
function bxc_setting_value( array $f ) {
	$saved = bx_opt( $f['key'], '' );
	if ( '' !== $saved ) {
		return $saved;
	}
	if ( isset( $f['default'] ) ) {
		return $f['default'];
	}
	return bxc_default_text( $f['key'] );
}

/** Texto efectivo de un ajuste para el tema (guardado o por defecto). */
function bx_text( $key ) {
	foreach ( bxc_settings_schema() as $tab ) {
		foreach ( $tab['fields'] as $f ) {
			if ( $f['key'] === $key ) {
				return bxc_setting_value( $f );
			}
		}
	}
	return '';
}

add_action(
	'admin_menu',
	static function () {
		add_menu_page( 'Boxex', 'Boxex', 'edit_pages', 'boxex', 'bxc_render_settings_page', 'dashicons-admin-site-alt3', 3 );
		add_submenu_page( 'boxex', 'Ajustes del sitio', 'Ajustes del sitio', 'manage_options', 'boxex', 'bxc_render_settings_page' );
		add_submenu_page( 'boxex', 'Imágenes y heros', 'Imágenes y heros', 'edit_pages', 'boxex-imagenes', 'bxc_render_images_page' );
	}
);

add_action( 'admin_post_bxc_save_settings', 'bxc_handle_save_settings' );
add_action( 'admin_post_bxc_save_images', 'bxc_handle_save_images' );
add_action( 'admin_post_bxc_reseed', 'bxc_handle_reseed' );

function bxc_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tienes permiso para ver esta página.', 'boxex-core' ) );
	}
	$schema = bxc_settings_schema();
	$tab    = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'marca'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $schema[ $tab ] ) && 'avanzado' !== $tab ) {
		$tab = 'marca';
	}
	echo '<div class="wrap bxc-wrap"><h1>Boxex · Ajustes del sitio</h1>';
	if ( isset( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Cambios guardados.</p></div>';
	}
	if ( isset( $_GET['reseeded'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Contenido inicial restaurado. Lo que ya existía no se sobrescribió.</p></div>';
	}
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $schema as $key => $t ) {
		printf( '<a href="%s" class="nav-tab%s">%s</a>', esc_url( admin_url( 'admin.php?page=boxex&tab=' . $key ) ), $key === $tab ? ' nav-tab-active' : '', esc_html( $t['title'] ) );
	}
	printf( '<a href="%s" class="nav-tab%s">Avanzado</a>', esc_url( admin_url( 'admin.php?page=boxex&tab=avanzado' ) ), 'avanzado' === $tab ? ' nav-tab-active' : '' );
	echo '</nav>';

	if ( 'avanzado' === $tab ) {
		echo '<h2>Restaurar contenido inicial</h2><p>Vuelve a crear las páginas, el menú y el contenido de ejemplo que falten (servicios, destinos, oficinas, preguntas, documentos legales…). <strong>No sobrescribe</strong> lo que ya existe.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'bxc_reseed' );
		echo '<input type="hidden" name="action" value="bxc_reseed">';
		submit_button( 'Restaurar contenido faltante', 'secondary' );
		echo '</form></div>';
		return;
	}

	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'bxc_save_settings_' . $tab );
	echo '<input type="hidden" name="action" value="bxc_save_settings"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
	echo '<table class="form-table bxc-fields" role="presentation"><tbody>';
	foreach ( $schema[ $tab ]['fields'] as $f ) {
		printf( '<tr><th scope="row"><label for="bxf-bxs-%1$s">%2$s</label></th><td>', esc_attr( $f['key'] ), esc_html( $f['label'] ) );
		bxc_render_field( $f, bxc_setting_value( $f ), 'bxs[' . $f['key'] . ']' );
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	submit_button( 'Guardar cambios' );
	echo '</form>';
	do_action( 'bxc_settings_after_' . $tab );
	echo '</div>';
}

function bxc_handle_save_settings() {
	$tab = isset( $_POST['tab'] ) ? sanitize_key( wp_unslash( $_POST['tab'] ) ) : '';
	check_admin_referer( 'bxc_save_settings_' . $tab );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sin permiso.', 'boxex-core' ) );
	}
	$schema = bxc_settings_schema();
	if ( ! isset( $schema[ $tab ] ) ) {
		wp_die( esc_html__( 'Pestaña no válida.', 'boxex-core' ) );
	}
	$all    = get_option( 'bx_settings', array() );
	$all    = is_array( $all ) ? $all : array();
	$posted = isset( $_POST['bxs'] ) && is_array( $_POST['bxs'] ) ? wp_unslash( $_POST['bxs'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	foreach ( $schema[ $tab ]['fields'] as $f ) {
		$val = bxc_sanitize_field( $f, $posted[ $f['key'] ] ?? '' );
		if ( '' === $val ) {
			unset( $all[ $f['key'] ] );
		} else {
			$all[ $f['key'] ] = $val;
		}
	}
	update_option( 'bx_settings', $all );
	wp_safe_redirect( admin_url( 'admin.php?page=boxex&tab=' . $tab . '&saved=1' ) );
	exit;
}

function bxc_handle_reseed() {
	check_admin_referer( 'bxc_reseed' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sin permiso.', 'boxex-core' ) );
	}
	bxc_seed_all();
	wp_safe_redirect( admin_url( 'admin.php?page=boxex&tab=avanzado&reseeded=1' ) );
	exit;
}

/* ------------------------------------------------------------------ */
/* Imágenes y heros                                                     */
/* ------------------------------------------------------------------ */

function bxc_render_images_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Sin permiso.', 'boxex-core' ) );
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => 100,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	echo '<div class="wrap bxc-wrap"><h1>Boxex · Imágenes y heros</h1>';
	if ( isset( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Imágenes guardadas.</p></div>';
	}
	echo '<p>Cambia aquí la foto de fondo (hero) de cada página y las imágenes de marca. <strong>Tamaño recomendado de los heros: 2560 × 1440 px</strong> (16:9, WebP, ≤ 250 KB). Para cambiar títulos y botones del hero, usa «Editar página».</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'bxc_save_images' );
	echo '<input type="hidden" name="action" value="bxc_save_images">';

	echo '<h2>Heros de las páginas</h2><div class="bxc-grid">';
	foreach ( $pages as $p ) {
		if ( ! bxc_is_hero_page( $p ) ) {
			continue;
		}
		$id = (int) get_post_meta( $p->ID, '_bx_hero_image', true );
		echo '<div class="bxc-card"><h3>' . esc_html( $p->post_title ) . '</h3>';
		bxc_render_field( array( 'type' => 'image' ), $id, 'bx_hero_img[' . $p->ID . ']' );
		printf( '<p><a href="%s">Editar página y textos del hero</a> · <a href="%s" target="_blank" rel="noopener">Ver</a></p></div>', esc_url( get_edit_post_link( $p->ID ) ), esc_url( get_permalink( $p->ID ) ) );
	}
	echo '</div>';

	echo '<h2>Imágenes de marca y personajes</h2><div class="bxc-grid">';
	foreach ( bxc_settings_schema()['marca']['fields'] as $f ) {
		if ( 'image' !== $f['type'] ) {
			continue;
		}
		echo '<div class="bxc-card"><h3>' . esc_html( $f['label'] ) . '</h3>';
		bxc_render_field( $f, bx_opt( $f['key'] ), 'bx_brand[' . $f['key'] . ']' );
		echo '</div>';
	}
	echo '</div>';

	echo '<h2>Otras imágenes editables</h2><ul class="ul-disc">';
	printf( '<li><a href="%s">Carrusel del inicio</a>: imagen de fondo de cada campaña (2560 × 1440 px).</li>', esc_url( admin_url( 'edit.php?post_type=bx_slide' ) ) );
	printf( '<li><a href="%s">Servicios</a>: ilustración de cada servicio (1600 × 1200 px).</li>', esc_url( admin_url( 'edit.php?post_type=bx_servicio' ) ) );
	printf( '<li><a href="%s">Pasos del casillero</a>: ilustraciones de los 8 pasos (600 × 490 px, fondo transparente).</li>', esc_url( admin_url( 'edit.php?post_type=bx_paso' ) ) );
	echo '</ul>';
	submit_button( 'Guardar imágenes' );
	echo '</form></div>';
}

function bxc_handle_save_images() {
	check_admin_referer( 'bxc_save_images' );
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Sin permiso.', 'boxex-core' ) );
	}
	$heroes = isset( $_POST['bx_hero_img'] ) && is_array( $_POST['bx_hero_img'] ) ? wp_unslash( $_POST['bx_hero_img'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	foreach ( $heroes as $page_id => $att ) {
		$page_id = absint( $page_id );
		if ( ! $page_id || ! current_user_can( 'edit_page', $page_id ) ) {
			continue;
		}
		$val = bxc_sanitize_field( array( 'type' => 'image' ), $att );
		if ( '' === $val ) {
			delete_post_meta( $page_id, '_bx_hero_image' );
		} else {
			update_post_meta( $page_id, '_bx_hero_image', $val );
		}
	}
	if ( current_user_can( 'manage_options' ) ) {
		$all   = get_option( 'bx_settings', array() );
		$all   = is_array( $all ) ? $all : array();
		$brand = isset( $_POST['bx_brand'] ) && is_array( $_POST['bx_brand'] ) ? wp_unslash( $_POST['bx_brand'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( bxc_settings_schema()['marca']['fields'] as $f ) {
			if ( 'image' !== $f['type'] || ! array_key_exists( $f['key'], $brand ) ) {
				continue;
			}
			$val = bxc_sanitize_field( $f, $brand[ $f['key'] ] );
			if ( '' === $val ) {
				unset( $all[ $f['key'] ] );
			} else {
				$all[ $f['key'] ] = $val;
			}
		}
		update_option( 'bx_settings', $all );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=boxex-imagenes&saved=1' ) );
	exit;
}
