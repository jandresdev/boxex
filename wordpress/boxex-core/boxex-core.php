<?php
/**
 * Plugin Name:       Boxex Core
 * Description:       Contenido (en español, inglés y mandarín) y panel de edición del sitio Boxex: servicios, destinos, oficinas, preguntas frecuentes, carrusel del inicio, documentos legales, condiciones, formularios y administrador de imágenes y heros. Requiere el tema "Boxex".
 * Version:           1.2.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            j-developer.com
 * Author URI:        https://j-developer.com
 * Plugin URI:        https://j-developer.com
 * Text Domain:       boxex-core
 * License:           GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'BXC_VERSION', '1.2.0' );
define( 'BXC_FILE', __FILE__ );
define( 'BXC_DIR', plugin_dir_path( __FILE__ ) );
define( 'BXC_URL', plugin_dir_url( __FILE__ ) );

require_once BXC_DIR . 'inc/helpers.php';
require_once BXC_DIR . 'inc/i18n.php'; // detecta /en/ y /zh/ lo antes posible
require_once BXC_DIR . 'inc/fields.php';
require_once BXC_DIR . 'inc/post-types.php';
require_once BXC_DIR . 'inc/hero-meta.php';
require_once BXC_DIR . 'inc/options.php';
require_once BXC_DIR . 'inc/forms.php';
require_once BXC_DIR . 'inc/tracking.php';
require_once BXC_DIR . 'inc/quote.php';
require_once BXC_DIR . 'inc/seed.php';
require_once BXC_DIR . 'inc/admin.php';
require_once BXC_DIR . 'inc/login.php';

register_activation_hook(
	__FILE__,
	static function () {
		bxc_register_post_types();
		flush_rewrite_rules();
		if ( ! get_option( 'bxc_seeded' ) ) {
			bxc_seed_all();
		}
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
