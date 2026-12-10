<?php
/**
 * Formulario de contacto dinámico: el cliente elige un tema y el formulario se adapta.
 */
defined( 'ABSPATH' ) || exit;

$d        = bx_defaults( 'contact' );
$topics   = $d['topics'] ?? array();
$methods  = $d['contactMethods'] ?? array( 'WhatsApp', 'Llamada', 'Correo' );
$channels = bx_phone_channels();
$faqs     = get_posts( array( 'post_type' => 'bx_faq', 'posts_per_page' => 50, 'orderby' => 'menu_order', 'order' => 'ASC', 'meta_query' => array( array( 'key' => '_bx_in_ayuda', 'value' => '1' ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
$icons    = array( 'cotizar' => 'file-text', 'casillero' => 'shopping-bag', 'rastreo' => 'package-check', 'pagos' => 'wallet', 'recogida' => 'house', 'comercio' => 'truck', 'oficinas' => 'map-pin', 'reclamo' => 'scale', 'otro' => 'circle-question-mark' );

/** FAQs relacionadas con las palabras clave del tema (la pregunta pesa más que la respuesta). */
$related = static function ( $topic ) use ( $faqs ) {
	$keys = array_map( 'bx_norm', $topic['faqKeywords'] ?? array() );
	if ( ! $keys ) {
		return array();
	}
	$scored = array();
	foreach ( $faqs as $f ) {
		$q = bx_norm( get_the_title( $f ) );
		$a = bx_norm( wp_strip_all_tags( $f->post_content ) );
		$s = 0;
		foreach ( $keys as $k ) {
			$s += ( false !== strpos( $q, $k ) ? 2 : 0 ) + ( false !== strpos( $a, $k ) ? 1 : 0 );
		}
		if ( $s > 0 ) {
			$scored[] = array( $s, $f );
		}
	}
	usort( $scored, static fn( $x, $y ) => $y[0] <=> $x[0] );
	return array_map( static fn( $x ) => $x[1], array_slice( $scored, 0, 2 ) );
};
$channel_of = static function ( $wa ) use ( $channels ) {
	foreach ( $channels as $c ) {
		if ( $c['wa'] === $wa ) {
			return $c;
		}
	}
	return null;
};
?>
<div data-bx-contact class="grid gap-8 lg:grid-cols-[0.72fr_1.28fr] lg:gap-12">
	<aside class="order-2 lg:order-1 lg:sticky lg:top-40 lg:self-start" aria-live="polite">
		<div class="rounded-3xl border border-brand-line bg-white p-6 shadow-[0_15px_40px_rgba(1,22,137,0.06)]">
			<div data-topic-intro>
				<h3 class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-brand-gold">¿Cómo funciona?</h3>
				<ol class="mt-3 grid gap-3 text-sm leading-[1.6] text-brand-blue/75">
					<li class="flex gap-3"><span class="font-bold text-brand-gold">1</span>Elige el tema de tu consulta.</li>
					<li class="flex gap-3"><span class="font-bold text-brand-gold">2</span>El formulario te pide solo lo necesario.</li>
					<li class="flex gap-3"><span class="font-bold text-brand-gold">3</span>Un asesor te responde por el medio que prefieras.</li>
				</ol>
			</div>
			<?php foreach ( $topics as $t ) :
				$ch = $channel_of( $t['whatsapp'] );
				?>
				<div data-topic-aside="<?php echo esc_attr( $t['id'] ); ?>" hidden>
					<h3 class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-brand-gold">Canal recomendado</h3>
					<p class="mb-4 text-base font-semibold text-brand-blue"><?php echo esc_html( $ch['title'] ?? 'Atención general' ); ?></p>
					<p class="mb-4 text-sm leading-[1.65] text-brand-blue/70"><?php echo esc_html( ( $ch['detail'] ?? 'Para consultas sobre este tema.' ) . ' Si prefieres escribir ya, usa el WhatsApp directo.' ); ?></p>
					<a href="<?php echo esc_url( 'https://wa.me/' . $t['whatsapp'] . '?text=' . rawurlencode( 'Hola, Boxex. Tengo una consulta sobre: ' . $t['label'] . '.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr( bx_btn_classes( 'whatsapp', 'w-full' ) ); ?>"><?php echo bx_icon( 'message-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>WhatsApp <?php echo esc_html( $ch['label'] ?? '' ); ?></a>
					<?php $rel = $related( $t ); if ( $rel ) : ?>
						<div class="mt-6 rounded-2xl border border-brand-line bg-[#f2f4fa] p-5">
							<h3 class="mb-3 text-[11px] font-bold uppercase tracking-[0.18em] text-brand-gold">Quizá esto te ayuda antes</h3>
							<ul class="grid gap-4">
								<?php foreach ( $rel as $f ) : ?><li><strong class="mb-1 block text-sm text-brand-blue"><?php echo esc_html( get_the_title( $f ) ); ?></strong><p class="text-[13px] leading-[1.6] text-brand-blue/70"><?php echo esc_html( wp_strip_all_tags( $f->post_content ) ); ?></p></li><?php endforeach; ?>
							</ul>
							<a href="#preguntas" class="mt-4 inline-block text-[13px] font-semibold text-brand-blue underline">Ver todas las preguntas frecuentes</a>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</aside>

	<div class="order-1 lg:order-2">
		<?php bx_form_open( 'contacto', preg_replace( '/\D/', '', bx_opt( 'whatsapp', '573176410982' ) ), 'Hola, Boxex. Tengo una consulta.', 'rounded-3xl border border-white bg-white p-6 shadow-[0_30px_80px_rgba(0,0,0,0.3)] sm:p-9' ); ?>
			<input type="hidden" name="Tema" value="">
			<fieldset class="mb-2">
				<legend class="mb-4 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">1 · ¿Sobre qué es tu consulta?</legend>
				<div role="radiogroup" aria-label="Tema de la consulta" class="grid grid-cols-2 gap-2.5 sm:grid-cols-3">
					<?php foreach ( $topics as $t ) : ?>
						<button type="button" role="radio" aria-checked="false" data-topic="<?php echo esc_attr( $t['id'] ); ?>" data-label="<?php echo esc_attr( $t['label'] ); ?>" data-value="<?php echo esc_attr( $t['label'] ); ?>" data-wa="<?php echo esc_attr( $t['whatsapp'] ); ?>" class="group flex cursor-pointer flex-col items-start gap-1.5 rounded-2xl border border-brand-line bg-white p-3.5 text-left text-brand-blue transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-blue/40">
							<?php echo bx_icon( $icons[ $t['id'] ] ?? 'circle-question-mark', 'size-5 text-brand-blue group-aria-checked:text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span class="text-[13px] font-semibold leading-[1.25]"><?php echo esc_html( $t['label'] ); ?></span>
							<span class="text-[11px] leading-[1.35] text-brand-blue/55 group-aria-checked:text-white/70"><?php echo esc_html( $t['hint'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<?php foreach ( $topics as $t ) : ?>
				<?php if ( ! empty( $t['redirect'] ) ) : ?>
					<div data-topic-body="<?php echo esc_attr( $t['id'] ); ?>" hidden class="mt-6 rounded-2xl border border-brand-gold/50 bg-brand-soft-gold p-6">
						<p class="mb-4 text-[15px] leading-[1.7] text-brand-blue/85"><?php echo esc_html( $t['redirect']['text'] ); ?></p>
						<div class="flex flex-wrap items-center gap-4">
							<?php bx_btn( $t['redirect']['label'], $t['redirect']['href'], 'blue', true ); ?>
							<button type="button" data-pick-topic="otro" class="cursor-pointer text-[13px] font-semibold text-brand-blue underline">Prefiero escribir un mensaje general</button>
						</div>
					</div>
				<?php else : ?>
					<div data-topic-body="<?php echo esc_attr( $t['id'] ); ?>" data-form-topic hidden class="pt-6">
						<?php if ( ! empty( $t['fields'] ) ) : ?>
							<fieldset data-fields disabled class="mb-8">
								<legend class="mb-4 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">2 · Detalles de <?php echo esc_html( mb_strtolower( $t['label'] ) ); ?></legend>
								<div class="grid gap-5 sm:grid-cols-2">
									<?php foreach ( $t['fields'] as $f ) {
										bx_field( $f['name'], array(
											'label'       => $f['label'],
											'type'        => 'select' === ( $f['type'] ?? '' ) ? 'select' : 'text',
											'required'    => ! empty( $f['required'] ),
											'max'         => $f['maxLength'] ?? 80,
											'placeholder' => $f['placeholder'] ?? '',
											'options'     => $f['options'] ?? array(),
										) );
									} ?>
								</div>
							</fieldset>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>

			<div data-form-parts hidden>
				<fieldset class="mb-8">
					<legend class="mb-4 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">Tus datos</legend>
					<div class="grid gap-5 sm:grid-cols-2">
						<?php
						bx_field( 'Nombre completo', array( 'required' => 1, 'span' => 1, 'auto' => 'name', 'placeholder' => 'Nombre y apellido' ) );
						bx_field( 'email', array( 'label' => 'Correo electrónico', 'required' => 1, 'type' => 'email', 'auto' => 'email', 'placeholder' => 'correo@ejemplo.com' ) );
						bx_field( 'Celular', array( 'label' => 'Celular o WhatsApp', 'required' => 1, 'type' => 'tel', 'max' => 30, 'auto' => 'tel', 'placeholder' => '+57 300 000 0000' ) );
						bx_field( 'Ciudad o país', array( 'label' => '¿Desde qué ciudad o país nos escribes?', 'span' => 1, 'max' => 80, 'placeholder' => 'Ej: Bogotá, Colombia / Miami, EE. UU.' ) );
						?>
					</div>
				</fieldset>
				<fieldset class="mb-8">
					<legend class="mb-4 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">Tu mensaje</legend>
					<label class="block text-sm font-semibold text-brand-blue">Cuéntanos qué necesitas <span class="text-brand-gold">*</span>
						<textarea name="Mensaje" required rows="5" minlength="10" maxlength="1000" placeholder="Escribe aquí tu pregunta con el mayor detalle posible." class="<?php echo esc_attr( BX_INPUT ); ?> resize-y"></textarea>
						<span class="mt-1.5 block text-right text-xs font-normal text-brand-blue/50"><span data-count>0</span>/1000</span>
					</label>
					<div role="radiogroup" aria-label="Medio de contacto preferido" class="mt-4">
						<span class="mb-2 block text-sm font-semibold text-brand-blue">¿Cómo prefieres que te respondamos?</span>
						<div class="flex flex-wrap gap-2">
							<?php foreach ( $methods as $i => $m ) : ?>
								<label class="cursor-pointer"><input type="radio" name="Prefiere respuesta por" value="<?php echo esc_attr( $m ); ?>"<?php checked( 0, $i ); ?> class="peer sr-only"><span class="inline-block rounded-full border border-brand-line px-4 py-2 text-[13px] font-medium text-brand-blue transition-colors peer-checked:border-brand-blue peer-checked:bg-brand-blue peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-blue"><?php echo esc_html( $m ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</div>
				</fieldset>
				<?php bx_consent( 'Acepto el tratamiento de mis datos personales por parte de BOXEX para atender esta consulta.' ); ?>
				<?php bx_submit( 'Enviar mensaje', 'Un asesor de BOXEX te responderá.' ); ?>
			</div>
			<p data-topic-hint class="mt-6 rounded-xl border border-dashed border-brand-line p-4 text-center text-sm text-brand-blue/55">Elige un tema para empezar: el formulario se adapta a tu consulta.</p>
		<?php bx_form_close( '¡Mensaje enviado!', 'Nuestro equipo revisará tu consulta y se comunicará contigo por el medio que elegiste.', 'Enviar otra consulta' ); ?>
	</div>
</div>
