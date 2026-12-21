<?php
/**
 * Mini-biblioteca de campos para metaboxes y la página de ajustes.
 * Tipos: text, textarea, url, email, number, date, select, checkbox, image, file.
 */
defined( 'ABSPATH' ) || exit;

/** Imprime el control de un campo. $name es el atributo name del input. */
function bxc_render_field( array $f, $value, $name ) {
	$type = $f['type'] ?? 'text';
	$id   = 'bxf-' . sanitize_key( str_replace( array( '[', ']' ), '-', $name ) );
	$help = ! empty( $f['help'] ) ? '<p class="description">' . wp_kses_post( $f['help'] ) . '</p>' : '';

	switch ( $type ) {
		case 'textarea':
			printf( '<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text">%4$s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) ( $f['rows'] ?? 4 ), esc_textarea( (string) $value ) );
			break;
		case 'select':
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( (array) ( $f['options'] ?? array() ) as $k => $label ) {
				printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;
		case 'checkbox':
			printf( '<label><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>', esc_attr( $id ), esc_attr( $name ), checked( ! empty( $value ), true, false ), esc_html( $f['checkbox_label'] ?? '' ) );
			break;
		case 'image':
		case 'video':
		case 'file':
			$att_id = (int) $value;
			$is_img = 'image' === $type;
			$thumb  = ( $att_id && $is_img ) ? wp_get_attachment_image( $att_id, 'medium', false, array( 'class' => 'bxc-thumb' ) ) : '';
			$fname  = ( $att_id && ! $is_img ) ? basename( (string) get_attached_file( $att_id ) ) : '';
			printf(
				'<div class="bxc-media" data-type="%1$s"><input type="hidden" id="%2$s" name="%3$s" value="%4$d"><div class="bxc-preview">%5$s</div><p><button type="button" class="button bxc-pick">%6$s</button> <button type="button" class="button-link-delete bxc-clear"%7$s>%8$s</button></p></div>',
				esc_attr( $type ),
				esc_attr( $id ),
				esc_attr( $name ),
				$att_id, // phpcs:ignore
				$is_img ? $thumb : ( $fname ? '<code>' . esc_html( $fname ) . '</code>' : '' ), // phpcs:ignore
				esc_html( $is_img ? __( 'Elegir imagen', 'boxex-core' ) : ( 'video' === $type ? __( 'Elegir o subir video', 'boxex-core' ) : __( 'Elegir archivo', 'boxex-core' ) ) ),
				$att_id ? '' : ' style="display:none"',
				esc_html__( 'Quitar', 'boxex-core' )
			);
			break;
		default:
			$html_type = in_array( $type, array( 'url', 'email', 'number', 'date' ), true ) ? $type : 'text';
			printf( '<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text"%5$s>', esc_attr( $html_type ), esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), 'number' === $type ? ' step="any"' : '' );
	}
	echo $help; // phpcs:ignore WordPress.Security.EscapeOutput -- ya escapado arriba.
}

/** Sanea el valor recibido según el tipo del campo. */
function bxc_sanitize_field( array $f, $raw ) {
	$type = $f['type'] ?? 'text';
	switch ( $type ) {
		case 'textarea':
			return sanitize_textarea_field( (string) $raw );
		case 'url':
			return esc_url_raw( (string) $raw );
		case 'email':
			return sanitize_email( (string) $raw );
		case 'number':
			return '' === $raw ? '' : (string) (float) $raw;
		case 'date':
			$d = sanitize_text_field( (string) $raw );
			return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? $d : '';
		case 'select':
			$key = sanitize_text_field( (string) $raw );
			return array_key_exists( $key, (array) ( $f['options'] ?? array() ) ) ? $key : '';
		case 'checkbox':
			return $raw ? '1' : '';
		case 'image':
		case 'video':
		case 'file':
			$id = absint( $raw );
			return ( $id && 'attachment' === get_post_type( $id ) ) ? $id : '';
		default:
			return sanitize_text_field( (string) $raw );
	}
}

/**
 * Registra un metabox con campos que se guardan como post meta (_bx_{key}).
 *
 * @param string   $id         Id del metabox.
 * @param string   $title      Título.
 * @param string[] $post_types Tipos de contenido.
 * @param array    $fields     Definiciones: key,label,type,help,options...
 * @param string   $context    normal|side.
 */
function bxc_add_metabox( $id, $title, array $post_types, array $fields, $context = 'normal' ) {
	add_action(
		'add_meta_boxes',
		static function () use ( $id, $title, $post_types, $fields, $context ) {
			foreach ( $post_types as $pt ) {
				add_meta_box(
					'bxc_' . $id,
					$title,
					static function ( $post ) use ( $id, $fields ) {
						wp_nonce_field( 'bxc_save_' . $id, 'bxc_nonce_' . $id );
						echo '<table class="form-table bxc-fields" role="presentation"><tbody>';
						foreach ( $fields as $f ) {
							$value = get_post_meta( $post->ID, '_bx_' . $f['key'], true );
							if ( '' === $value && isset( $f['default'] ) ) {
								$value = $f['default'];
							}
							printf( '<tr><th scope="row"><label for="bxf-bxm-%1$s-%2$s">%3$s</label></th><td>', esc_attr( $id ), esc_attr( $f['key'] ), esc_html( $f['label'] ) );
							bxc_render_field( $f, $value, 'bxm[' . $id . '][' . $f['key'] . ']' );
							echo '</td></tr>';
						}
						echo '</tbody></table>';
					},
					$pt,
					$context,
					'high'
				);
			}
		}
	);

	add_action(
		'save_post',
		static function ( $post_id ) use ( $id, $post_types, $fields ) {
			if ( ! isset( $_POST[ 'bxc_nonce_' . $id ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ 'bxc_nonce_' . $id ] ) ), 'bxc_save_' . $id ) ) {
				return;
			}
			if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return;
			}
			if ( ! in_array( get_post_type( $post_id ), $post_types, true ) || ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}
			$posted = isset( $_POST['bxm'][ $id ] ) && is_array( $_POST['bxm'][ $id ] ) ? wp_unslash( $_POST['bxm'][ $id ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			foreach ( $fields as $f ) {
				$raw = $posted[ $f['key'] ] ?? '';
				$val = bxc_sanitize_field( $f, $raw );
				if ( '' === $val ) {
					delete_post_meta( $post_id, '_bx_' . $f['key'] );
				} else {
					update_post_meta( $post_id, '_bx_' . $f['key'], $val );
				}
			}
		}
	);
}

/** Lectura de un meta propio. */
function bx_meta( $post_id, $key, $default = '' ) {
	$v = get_post_meta( $post_id, '_bx_' . $key, true );
	return ( '' === $v || false === $v ) ? $default : $v;
}
