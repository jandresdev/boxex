<?php
/**
 * Recursos del panel de administración (selector de medios y estilos).
 */
defined( 'ABSPATH' ) || exit;

add_action(
	'admin_enqueue_scripts',
	static function () {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}
		$is_bx = 0 === strpos( (string) $screen->id, 'toplevel_page_boxex' ) || false !== strpos( (string) $screen->id, 'boxex' ) || 0 === strpos( (string) $screen->post_type, 'bx_' ) || 'page' === $screen->post_type;
		if ( ! $is_bx ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'bxc-admin', BXC_URL . 'assets/admin.css', array(), BXC_VERSION );
		wp_enqueue_script( 'bxc-admin', BXC_URL . 'assets/admin.js', array( 'jquery' ), BXC_VERSION, true );
	}
);

/** Aviso si el tema Boxex no está activo. */
add_action(
	'admin_notices',
	static function () {
		if ( 'boxex' === get_template() || ! current_user_can( 'switch_themes' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>Boxex Core:</strong> activa el tema «Boxex» en Apariencia → Temas para ver el sitio con su diseño.</p></div>';
	}
);
