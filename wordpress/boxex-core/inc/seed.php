<?php
/**
 * Contenido inicial: páginas, menús, servicios, destinos, oficinas, preguntas,
 * carrusel, pasos, documentos legales, condiciones e imágenes. Es idempotente:
 * no duplica ni sobrescribe lo que ya existe (usa la marca _bxc_seed).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'bxc_seed_menu_locations' );

/** Busca un contenido sembrado por su clave. */
function bxc_seed_find( $key, $post_type = null ) {
	$q = get_posts(
		array(
			'post_type'      => $post_type ?: 'any',
			'post_status'    => 'any',
			'meta_key'       => '_bxc_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $q ? (int) $q[0] : 0;
}

/** Importa un archivo de defaults/ a la biblioteca de medios (una sola vez). */
function bxc_import_file( $rel, $title = '' ) {
	$existing = bxc_seed_find( 'file:' . $rel, 'attachment' );
	if ( $existing ) {
		return $existing;
	}
	$m = bxc_media( $rel );
	if ( ! $m ) {
		return 0; // Paquete de medios no instalado: se importa luego con "Restaurar contenido faltante".
	}
	$src = $m['path'];
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$up   = wp_upload_dir();
	$name = wp_unique_filename( $up['path'], basename( $src ) );
	$dest = trailingslashit( $up['path'] ) . $name;
	if ( ! @copy( $src, $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return 0;
	}
	$type = wp_check_filetype( $name );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'] ?: 'application/octet-stream',
			'post_title'     => $title ?: preg_replace( '/\.[^.]+$/', '', $name ),
			'post_status'    => 'inherit',
		),
		$dest
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
	update_post_meta( $id, '_bxc_seed', 'file:' . $rel );
	return (int) $id;
}

/** Crea (si no existe) un contenido sembrado y devuelve su ID. */
function bxc_seed_post( $key, array $args, array $meta = array() ) {
	$id = bxc_seed_find( $key );
	if ( $id ) {
		return $id;
	}
	$id = wp_insert_post( array_merge( array( 'post_status' => 'publish' ), $args ), true );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_bxc_seed', $key );
	foreach ( $meta as $k => $v ) {
		if ( '' !== $v && null !== $v ) {
			update_post_meta( $id, '_bx_' . $k, $v );
		}
	}
	return (int) $id;
}

function bxc_seed_all() {
	set_time_limit( 300 );
	$d = bx_defaults();

	// Ajustes: imágenes de marca.
	$settings = get_option( 'bx_settings', array() );
	$settings = is_array( $settings ) ? $settings : array();
	$brand    = array(
		'logo'            => 'img/brand/logo.png',
		'logo_white'      => 'img/brand/logo-white.png',
		'ch_boxy'         => 'img/characters/boxy-halloween-cutout.webp',
		'ch_boxella'      => 'img/characters/boxella-halloween-cutout.webp',
		'ch_boxyta'       => 'img/characters/boxyta-halloween-cutout.webp',
		'ch_familia'      => 'img/characters/familia-halloween-cutout.webp',
		'ch_cursor'       => 'img/characters/boxy-cutout.webp',
		'journey_image'   => 'img/servicios/de-tus-manos-a-su-puerta.webp',
		'casillero_image' => 'img/casillero/casillero-virtual.webp',
		'home_poster'     => 'img/brand/boxex-characters-hero.webp',
		'home_video'      => 'video/hero-video.mp4',
	);
	foreach ( $brand as $key => $rel ) {
		if ( empty( $settings[ $key ] ) ) {
			$id = bxc_import_file( $rel );
			if ( $id ) {
				$settings[ $key ] = $id;
			}
		}
	}
	update_option( 'bx_settings', $settings );

	// PDF → biblioteca de medios.
	$pdf = array();
	$pdf_dirs = array_merge( array( BXC_DIR . 'defaults/pdf' ), glob( WP_PLUGIN_DIR . '/boxex-medios-pdf/defaults/pdf' ) ?: array() );
	foreach ( $pdf_dirs as $dir ) {
		foreach ( glob( $dir . '/*.pdf' ) ?: array() as $f ) {
			$pdf[ basename( $f ) ] = bxc_import_file( 'pdf/' . basename( $f ) );
		}
	}

	bxc_seed_pages();
	bxc_seed_servicios( $d );
	bxc_seed_destinos( $d );
	bxc_seed_oficinas( $d );
	bxc_seed_faqs( $d );
	bxc_seed_slides( $d );
	bxc_seed_pasos( $d );
	bxc_seed_documentos( $d, $pdf );
	bxc_seed_condiciones( $d, $pdf );
	bxc_seed_menus( $d );

	// Enlaces permanentes y página de inicio.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	update_option( 'blogdescription', 'Envíos de Estados Unidos a Latinoamérica' );
	flush_rewrite_rules();
	update_option( 'bxc_seeded', BXC_VERSION );
}

function bxc_seed_pages() {
	$front = bxc_seed_post(
		'page:inicio',
		array( 'post_type' => 'page', 'post_title' => 'Inicio', 'post_name' => 'inicio', 'post_content' => '' )
	);
	foreach ( bxc_page_defaults() as $slug => $p ) {
		$content = '';
		if ( 'nosotros' === $slug ) {
			$content = "<h2>Personas detrás de cada paquete.</h2>\n<p>Boxex facilita el envío de paquetes, documentos y mercancías entre Estados Unidos, Colombia y otros destinos de Latinoamérica.</p>\n<p>Casillero virtual, envíos internacionales, recogida en casa y acompañamiento en exportaciones forman parte de las soluciones de la compañía.</p>";
		}
		$id = bxc_seed_post( 'page:' . $slug, array( 'post_type' => 'page', 'post_title' => $p['title'], 'post_name' => $slug, 'post_content' => $content ) );
		if ( $id && ! get_post_meta( $id, '_bx_hero_image', true ) ) {
			$att = bxc_import_file( 'img/' . $p['img'] );
			if ( $att ) {
				update_post_meta( $id, '_bx_hero_image', $att );
			}
		}
	}
	if ( $front && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front );
	}
}

function bxc_seed_servicios( $d ) {
	$icons = array( 'Package' => 'package', 'Home' => 'house', 'ShoppingBag' => 'shopping-bag', 'Timer' => 'timer', 'Globe' => 'globe', 'PackageOpen' => 'package-open' );
	$bodies = array(
		'envios-internacionales' => array( "<p>Consulta las alternativas aéreas, marítimas, marítimo express o terrestres según tu destino. Las condiciones se confirman para tu paquete.</p>", 'Consultar mi ruta', '/destinos' ),
		'recogida-en-casa'       => array( "<p>Recogemos tu paquete en Estados Unidos y lo enviamos de forma segura.</p>", 'Solicitar mi recogida', '/recogida-en-casa' ),
		'casillero-virtual'      => array( "<ol><li><strong>Crea tu cuenta.</strong> Regístrate en el portal oficial y recibe tu IDBOX.</li><li><strong>Compra usando tu dirección.</strong> Incluye tu IDBOX, nombre y la dirección de Boxex en Doral.</li><li><strong>Notifica tu compra.</strong> Prealerta el tracking de la tienda desde tu cuenta.</li><li><strong>Coordina el despacho.</strong> Consulta la recepción, condiciones de envío y pago en tu casillero.</li></ol>", 'Crear casillero', 'https://clientes.boxexpress.com/' ),
		'next-day-second-day'    => array( "<p>Para envíos urgentes en Colombia. Entregamos en 24 horas a Bogotá y en 48 horas a las ciudades principales, en un rango total de 24 a 72 horas.</p><ul><li>Elige Next Day o Second Day según qué tan urgente sea.</li><li>Confirma peso, medidas y valor declarado de tu envío.</li><li>Consulta con el equipo la cobertura, los impuestos y los cargos adicionales antes de despachar.</li></ul>", 'Cotizar Next / Second Day', '/cotizar?servicio=next-day-second-day' ),
		'exportaciones'          => array( "<p>Para emprendedores y empresas que necesitan enviar mercancías desde Colombia. Comparte origen, destino y descripción del producto para recibir orientación.</p><ul><li>Consulta documentos necesarios.</li><li>Confirma el peso real y las dimensiones.</li><li>Revisa responsabilidades, impuestos y condiciones del destino con el asesor.</li></ul>", 'Consultar exportación', '/cotizar?servicio=exportaciones' ),
		'importaciones'          => array( "<p>Para emprendedores y empresas que necesitan traer mercancía desde Estados Unidos. Comparte qué vas a importar y el equipo de comercio exterior te orienta.</p><ul><li>Consulta los documentos necesarios para tu mercancía.</li><li>Confirma el valor declarado, el peso y las dimensiones.</li><li>Revisa impuestos y condiciones de importación del destino con el asesor.</li></ul>", 'Consultar importación', '/cotizar?servicio=importaciones' ),
	);
	foreach ( $d['home']['services'] as $i => $s ) {
		$b   = $bodies[ $s['slug'] ] ?? $bodies['envios-internacionales'];
		$own = $s['href'] ?? '';
		$id  = bxc_seed_post(
			'servicio:' . $s['slug'],
			array(
				'post_type'    => 'bx_servicio',
				'post_title'   => $s['name'],
				'post_name'    => $s['slug'],
				'post_excerpt' => $s['description'],
				'post_content' => $b[0],
				'menu_order'   => $i,
			),
			array(
				'tag'       => $s['tag'],
				'icon'      => $icons[ $s['icon'] ] ?? 'package',
				'url'       => 'casillero-virtual' === $s['slug'] ? '/mi-casillero' : $own,
				'cta_label' => $b[1],
				'cta_url'   => $b[2],
			)
		);
		if ( $id && ! has_post_thumbnail( $id ) ) {
			$att = bxc_import_file( 'img/servicios/' . $s['slug'] . '.webp' );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
			}
		}
	}
}

function bxc_seed_destinos( $d ) {
	$iso = array( 'Colombia' => 'co', 'Venezuela' => 've', 'Ecuador' => 'ec', 'Perú' => 'pe', 'México' => 'mx', 'Guatemala' => 'gt', 'El Salvador' => 'sv', 'Nicaragua' => 'ni', 'Honduras' => 'hn', 'República Dominicana' => 'do', 'Haití' => 'ht' );
	$i   = 0;
	foreach ( $d['home']['countries'] as $country => $modes ) {
		bxc_seed_post(
			'destino:' . bx_slugify( $country ),
			array( 'post_type' => 'bx_destino', 'post_title' => $country, 'post_name' => bx_slugify( $country ), 'post_content' => '', 'menu_order' => $i++ ),
			array( 'modes' => implode( ', ', $modes ), 'iso' => $iso[ $country ] ?? '' )
		);
	}
}

function bxc_seed_oficinas( $d ) {
	$extra = array(); // WhatsApp y correo ya vienen en los datos originales.
	foreach ( $d['pages']['offices'] as $i => $o ) {
		bxc_seed_post(
			'oficina:' . $o['id'],
			array( 'post_type' => 'bx_oficina', 'post_title' => $o['city'], 'post_name' => $o['id'], 'menu_order' => $i ),
			array(
				'country'   => $o['country'],
				'address'   => $o['address'],
				'tel'       => $o['tel'],
				'whatsapp'  => $o['whatsapp'] ?? '',
				'email'     => $o['email'] ?? '',
				'lat'       => (string) $o['lat'],
				'lng'       => (string) $o['lng'],
				'precision' => $o['precision'] ?? 'exacta',
			) + $extra
		);
	}
}

function bxc_seed_faqs( $d ) {
	$home_q = array_column( $d['home']['homeFaqs'], 'q' );
	foreach ( $d['pages']['allFaqs'] as $i => $f ) {
		bxc_seed_post(
			'faq:ayuda:' . $i,
			array( 'post_type' => 'bx_faq', 'post_title' => $f['q'], 'post_content' => $f['a'], 'menu_order' => $i ),
			array( 'in_ayuda' => '1', 'in_home' => in_array( $f['q'], $home_q, true ) ? '1' : '' )
		);
	}
	foreach ( $d['home']['casilleroFaqs'] as $i => $f ) {
		bxc_seed_post(
			'faq:casillero:' . $i,
			array( 'post_type' => 'bx_faq', 'post_title' => $f['q'], 'post_content' => $f['a'], 'menu_order' => 100 + $i ),
			array( 'in_casillero' => '1' )
		);
	}
}

function bxc_seed_slides( $d ) {
	$i = 0;
	foreach ( $d['heroSlides']['heroSlides'] as $s ) {
		$steps = '';
		foreach ( $s['steps'] ?? array() as $st ) {
			$steps .= $st['title'] . '|' . $st['text'] . "\n";
		}
		$rates = '';
		foreach ( $s['rates']['rows'] ?? array() as $r ) {
			$rates .= $r['origin'] . '|' . $r['price'] . "\n";
		}
		$id = bxc_seed_post(
			'slide:' . $s['id'],
			array( 'post_type' => 'bx_slide', 'post_title' => trim( $s['title'] . ' ' . $s['accent'] ), 'menu_order' => $i++ ),
			array(
				'kind'        => 'campaign',
				'until'       => $s['until'] ?? '',
				'duration'    => (string) ( ( $s['duration'] ?? 7000 ) / 1000 ),
				'objectpos'   => $s['objectPosition'] ?? '85% center',
				'kicker'      => $s['kicker'] ?? '',
				'title'       => $s['title'] ?? '',
				'accent'      => $s['accent'] ?? '',
				'description' => $s['description'] ?? '',
				'steps'       => trim( $steps ),
				'rates'       => trim( $rates ),
				'rates_lead'  => $s['rates']['lead'] ?? '',
				'rates_note'  => $s['rates']['footnote'] ?? '',
				'rates_badge' => $s['rates']['badge'] ?? '',
				'rates_legal' => $s['rates']['legal'] ?? '',
				'cta1_label'  => $s['actions'][0]['label'] ?? '',
				'cta1_url'    => $s['actions'][0]['href'] ?? '',
				'cta2_label'  => $s['actions'][1]['label'] ?? '',
				'cta2_url'    => $s['actions'][1]['href'] ?? '',
			)
		);
		if ( $id && ! has_post_thumbnail( $id ) ) {
			$att = bxc_import_file( 'img' . $s['src'] );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
				update_post_meta( $att, '_wp_attachment_image_alt', $s['alt'] ?? '' );
			}
		}
	}
}

function bxc_seed_pasos( $d ) {
	foreach ( $d['home']['casilleroSteps'] as $i => $s ) {
		$id = bxc_seed_post(
			'paso:' . $i,
			array( 'post_type' => 'bx_paso', 'post_title' => $s['title'], 'post_excerpt' => $s['text'], 'menu_order' => $i )
		);
		if ( $id && ! has_post_thumbnail( $id ) ) {
			$att = bxc_import_file( 'img' . $s['image'] );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
			}
		}
	}
}

function bxc_seed_documentos( $d, $pdf ) {
	$map = array(
		'ley-1369'        => 'ley-1369-de-2009-regimen-servicios-postales.pdf',
		'res-2959'        => 'resolucion-2959-de-2010-reportes-informacion.pdf',
		'res-3038'        => 'resolucion-crc-3038-2011.pdf',
		'contrato'        => 'contrato-prestacion-servicios-postales.pdf',
		'deberes-derechos' => 'resolucion-crc-3038-2011.pdf',
		'decreto-2142'    => 'decreto-2142-de-2016.pdf',
		'datos'           => 'politica-tratamiento-datos-personales.pdf',
		'ptee'            => 'manual-ptee.pdf',
		'sagrilaft'       => 'manual-sagrilaft-corporativo.pdf',
	);
	foreach ( $d['legal']['legalDocuments'] as $i => $doc ) {
		bxc_seed_post(
			'documento:' . $doc['id'],
			array( 'post_type' => 'bx_documento', 'post_title' => $doc['title'], 'post_excerpt' => $doc['description'], 'menu_order' => $i ),
			array(
				'category' => $doc['category'],
				'file'     => $pdf[ $map[ $doc['id'] ] ?? '' ] ?? '',
				'meta'     => $doc['meta'],
				'keywords' => $doc['keywords'] ?? '',
			)
		);
	}
}

/** Convierte un ítem de condiciones en HTML simple para el editor. */
function bxc_condition_html( array $item, array $pdf ) {
	$html = '';
	foreach ( $item['paragraphs'] ?? array() as $p ) {
		$html .= '<p>' . esc_html( $p ) . "</p>\n";
	}
	foreach ( $item['lists'] ?? array() as $list ) {
		$html .= "<ul>\n";
		foreach ( $list as $li ) {
			$html .= '<li>' . esc_html( $li ) . "</li>\n";
		}
		$html .= "</ul>\n";
	}
	if ( ! empty( $item['note'] ) ) {
		$html .= '<blockquote><p>' . esc_html( $item['note'] ) . "</p></blockquote>\n";
	}
	foreach ( $item['docs'] ?? array() as $doc ) {
		$name = basename( $doc['href'] );
		$aid  = $pdf[ $name ] ?? 0;
		$url  = $aid ? wp_get_attachment_url( $aid ) : $doc['href'];
		$html .= '<p><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $doc['label'] ) . "</a></p>\n";
	}
	if ( ! empty( $item['link'] ) ) {
		$html .= '<p><a href="' . esc_url( $item['link']['href'] ) . '">' . esc_html( $item['link']['label'] ) . "</a></p>\n";
	}
	return $html;
}

function bxc_seed_condiciones( $d, $pdf ) {
	$i = 0;
	foreach ( $d['condiciones']['conditionCategories'] as $ci => $cat ) {
		$term = get_term_by( 'slug', $cat['id'], 'bx_cond_cat' );
		if ( ! $term ) {
			$r = wp_insert_term( $cat['title'], 'bx_cond_cat', array( 'slug' => $cat['id'], 'description' => $cat['summary'] ) );
			if ( is_wp_error( $r ) ) {
				continue;
			}
			update_term_meta( $r['term_id'], 'bx_order', $ci );
			$term_id = (int) $r['term_id'];
		} else {
			$term_id = (int) $term->term_id;
		}
		foreach ( $cat['items'] as $item ) {
			$id = bxc_seed_post(
				'condicion:' . $item['id'],
				array( 'post_type' => 'bx_condicion', 'post_title' => $item['title'], 'post_name' => $item['id'], 'post_content' => bxc_condition_html( $item, $pdf ), 'menu_order' => $i++ )
			);
			if ( $id && ! has_term( '', 'bx_cond_cat', $id ) ) {
				wp_set_object_terms( $id, array( $term_id ), 'bx_cond_cat' );
			}
		}
	}
}

/* ------------------------------------------------------------------ */
/* Menús                                                                */
/* ------------------------------------------------------------------ */

function bxc_menu_create( $name, array $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return (int) $menu->term_id;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return 0;
	}
	foreach ( $items as $pos => $it ) {
		$args = array(
			'menu-item-title'    => $it[0],
			'menu-item-status'   => 'publish',
			'menu-item-position' => $pos + 1,
		);
		$url = $it[1];
		if ( preg_match( '#^/([a-z0-9-]*)/?$#', $url, $m ) && ( '' === $m[1] || get_page_by_path( $m[1] ) ) ) {
			$page = '' === $m[1] ? get_option( 'page_on_front' ) : get_page_by_path( $m[1] )->ID;
			$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => (int) $page );
		} else {
			$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => 0 === strpos( $url, 'http' ) ? $url : home_url( $url ) );
		}
		wp_update_nav_menu_item( $menu_id, 0, $args );
	}
	return (int) $menu_id;
}

function bxc_seed_menus( $d ) {
	bxc_menu_create(
		'Menú principal',
		array(
			array( 'Inicio', '/' ),
			array( 'Servicios', '/servicios' ),
			array( 'Casillero virtual', '/mi-casillero' ),
			array( 'Destinos', '/destinos' ),
			array( 'Oficinas', '/oficinas' ),
			array( 'Ayuda y contacto', '/ayuda' ),
		)
	);
	bxc_menu_create(
		'Barra superior',
		array(
			array( 'Condiciones y restricciones', '/condiciones' ),
			array( 'PQRs', '/pqr' ),
			array( '¿Quieres ser nuestro aliado?', '/aliados' ),
			array( 'Rastrea tu envío', '/rastreo' ),
			array( 'Pagos', '/pagos' ),
		)
	);
	$labels = array( 'envio' => 'Pie: Tu envío', 'cerca' => 'Pie: Estamos cerca', 'boxex' => 'Pie: Boxex' );
	foreach ( $labels as $k => $name ) {
		$rows = array();
		foreach ( $d['home']['footerLinks'][ $k ] as $l ) {
			$rows[] = array( $l['label'], $l['href'] );
		}
		bxc_menu_create( $name, $rows );
	}
	bxc_menu_create(
		'Pie: legal',
		array(
			array( 'Condiciones y restricciones', '/condiciones' ),
			array( 'Protección de datos', '/legal' ),
		)
	);
	bxc_seed_menu_locations();
}

function bxc_seed_menu_locations() {
	$names = array(
		'primary'  => 'Menú principal',
		'utility'  => 'Barra superior',
		'footer_1' => 'Pie: Tu envío',
		'footer_2' => 'Pie: Estamos cerca',
		'footer_3' => 'Pie: Boxex',
		'legal'    => 'Pie: legal',
	);
	$locs = get_theme_mod( 'nav_menu_locations', array() );
	$locs = is_array( $locs ) ? $locs : array();
	foreach ( $names as $loc => $name ) {
		if ( ! empty( $locs[ $loc ] ) ) {
			continue;
		}
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			$locs[ $loc ] = (int) $menu->term_id;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locs );
}
