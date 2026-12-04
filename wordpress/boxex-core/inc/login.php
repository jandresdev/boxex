<?php
/**
 * Pantalla de acceso con marca Boxex (wp-login). Tres estilos corporativos neutros,
 * seleccionables en Boxex → Ajustes → Acceso.
 */
defined( 'ABSPATH' ) || exit;

/** Estilos válidos: clave => etiqueta. */
function bxc_login_styles() {
	return array(
		'azul'  => 'Azul corporativo (degradado con malla de puntos)',
		'rutas' => 'Rutas globales (líneas de conexión sobre azul profundo)',
		'claro' => 'Claro minimalista (fondo gris perla, panel blanco)',
	);
}

function bxc_login_style() {
	$s = (string) bx_opt( 'login_style', 'rutas' );
	return isset( bxc_login_styles()[ $s ] ) ? $s : 'azul';
}

/** Líneas de ruta decorativas (SVG) para el estilo «rutas». */
function bxc_login_routes_svg() {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice"><g fill="none" stroke="#d6b36a" stroke-opacity=".28" stroke-width="1.4"><path d="M120 640C380 420 620 330 860 380S1260 560 1500 260"/><path d="M60 300C320 160 560 200 760 330S1180 600 1540 520"/><path d="M200 820C500 640 700 700 980 560S1300 300 1480 120"/></g><g fill="#d6b36a" fill-opacity=".55"><circle cx="120" cy="640" r="5"/><circle cx="860" cy="380" r="5"/><circle cx="1500" cy="260" r="5"/><circle cx="60" cy="300" r="4"/><circle cx="760" cy="330" r="4"/><circle cx="1540" cy="520" r="4"/><circle cx="980" cy="560" r="4"/><circle cx="1480" cy="120" r="4"/></g><g fill="#fff" fill-opacity=".07"><circle cx="400" cy="200" r="2"/><circle cx="520" cy="620" r="2"/><circle cx="1100" cy="180" r="2"/><circle cx="1260" cy="740" r="2"/><circle cx="300" cy="500" r="2"/><circle cx="1380" cy="420" r="2"/></g></svg>';
	return 'url("data:image/svg+xml,' . rawurlencode( $svg ) . '")';
}

add_action(
	'login_enqueue_scripts',
	static function () {
		$style = bxc_login_style();
		$dark  = 'claro' !== $style; // Colores de enlaces: sobre fondo oscuro o claro.
		$logo  = bxc_media_url( 'img/brand/logo-white.png' ); // El logo siempre va sobre azul.
		$custom = (int) bx_opt( 'logo_white' );
		if ( $custom ) {
			$u = wp_get_attachment_image_url( $custom, 'full' );
			$logo = $u ? $u : $logo;
		}
		$bg = array(
			'azul'  => 'radial-gradient(rgba(255,255,255,.07) 1px,transparent 1.5px) 0 0/24px 24px,linear-gradient(135deg,#011689 0%,#010f5e 58%,#010a40 100%)',
			'rutas' => bxc_login_routes_svg() . ' center/cover no-repeat,radial-gradient(circle at 20% 15%,#0a2aa8 0%,#020b3a 62%)',
			'claro' => 'linear-gradient(180deg,#011689 0,#011689 34vh,#eef1f8 34vh,#eef1f8 100%)',
		)[ $style ];
		$css = '
body.login{background:' . $bg . ';background-attachment:fixed;font-family:Arial,Helvetica,sans-serif;min-height:100vh;margin:0}
body.login #login{width:min(400px,92vw);padding:11vh 0 4vh;margin:0 auto}
body.login #login h1{margin:0 0 22px}
body.login #login h1 a{background-image:url("' . esc_url_raw( $logo ) . '");background-size:contain;background-position:center;background-repeat:no-repeat;width:100%;height:64px;margin:0 auto;display:block;text-indent:-9999px;overflow:hidden}
body.login form{background:#fff;border:0;border-radius:16px;padding:30px 28px;box-shadow:0 25px 60px rgba(1,10,64,.35);margin-top:0}
body.login label{color:#011689;font-size:13px;font-weight:600}
body.login input[type=text],body.login input[type=password],body.login input[type=email]{border:1px solid rgba(1,22,137,.18);border-radius:8px;padding:10px 12px;font-size:15px;color:#011689;box-shadow:none}
body.login input[type=text]:focus,body.login input[type=password]:focus,body.login input[type=email]:focus{border-color:#011689;box-shadow:0 0 0 1px #011689}
body.login .button-primary{background:#011689;border:0;border-radius:999px;padding:6px 22px;height:auto;min-height:40px;font-weight:700;text-shadow:none;box-shadow:none;transition:background .2s}
body.login .button-primary:hover,body.login .button-primary:focus{background:#010f5e}
body.login .forgetmenot{margin-top:6px}
body.login .wp-pwd .button.wp-hide-pw{color:#011689}
body.login #nav,body.login #backtoblog{text-align:center;padding:0;margin:16px 0 0}
body.login #nav a,body.login #backtoblog a,body.login .privacy-policy-page-link a{color:' . ( $dark ? 'rgba(255,255,255,.82)' : '#011689' ) . ';font-size:13px}
body.login #nav a:hover,body.login #backtoblog a:hover{color:' . ( $dark ? '#d6b36a' : '#010f5e' ) . '}
body.login .message,body.login .success,body.login #login_error{border-radius:10px;border-left-color:#d6b36a;box-shadow:0 8px 24px rgba(1,10,64,.18)}
body.login #login_error{border-left-color:#b32d2e}
body.login .language-switcher{display:none}
.bxc-login-note{text-align:center;margin:22px 0 0;font-size:12px;letter-spacing:.02em;color:' . ( $dark ? 'rgba(255,255,255,.6)' : 'rgba(1,22,137,.6)' ) . '}
' . ( 'claro' === $style ? '
body.login form{box-shadow:0 20px 50px rgba(1,22,137,.14)}
' : '' );
		wp_register_style( 'bxc-login', false, array(), BXC_VERSION );
		wp_enqueue_style( 'bxc-login' );
		wp_add_inline_style( 'bxc-login', $css );
	}
);

add_filter( 'login_headerurl', static fn() => home_url( '/' ) );
add_filter( 'login_headertext', static fn() => get_bloginfo( 'name' ) ?: 'Boxex' );
add_filter( 'login_title', static fn( $t ) => 'Acceso · ' . ( get_bloginfo( 'name' ) ?: 'Boxex' ) );

/** Mensaje de error genérico: no revela si el usuario existe. */
add_filter(
	'login_errors',
	static function ( $err ) {
		global $errors;
		$codes = ( $errors instanceof WP_Error ) ? $errors->get_error_codes() : array();
		if ( array_intersect( $codes, array( 'invalid_username', 'incorrect_password', 'invalid_email', 'authentication_failed' ) ) ) {
			return 'Los datos de acceso no son correctos. Verifica e inténtalo de nuevo.';
		}
		return $err;
	}
);

add_action(
	'login_footer',
	static function () {
		echo '<p class="bxc-login-note">Acceso exclusivo para personal autorizado.</p>';
	}
);
