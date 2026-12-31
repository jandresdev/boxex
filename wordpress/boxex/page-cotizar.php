<?php
/**
 * Cotizar: precio en línea (si el cotizador está activo) y solicitud por WhatsApp para lo demás.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
$services = array( 'Envío internacional', 'Recogida en casa', 'Casillero virtual', 'Next Day / Second Day', 'Exportación desde Colombia', 'Importación' );
$slugmap  = array( 'envios-internacionales' => 'Envío internacional', 'recogida-en-casa' => 'Recogida en casa', 'casillero-virtual' => 'Casillero virtual', 'next-day-second-day' => 'Next Day / Second Day', 'exportaciones' => 'Exportación desde Colombia', 'importaciones' => 'Importación' );
$sel      = isset( $_GET['servicio'] ) ? sanitize_title( wp_unslash( $_GET['servicio'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$sel_srv  = $slugmap[ $sel ] ?? $services[0];
$sel_dest = isset( $_GET['destino'] ) ? sanitize_title( wp_unslash( $_GET['destino'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$input    = 'mt-2 block w-full rounded-md border border-brand-line bg-white/80 px-3 py-3 text-[15px] text-brand-blue placeholder:text-brand-blue/40 backdrop-blur focus:border-brand-blue focus:outline-none';
$quoter   = function_exists( 'bxc_quote_ready' ) && bxc_quote_ready();
if ( $quoter ) :
	$qin = 'mt-2 block w-full rounded-md border border-brand-line bg-white px-3 py-3 text-[15px] text-brand-blue placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none';
	$cur = bxc_quote_currency();
	?>
<section class="mx-auto max-w-6xl px-6 pb-14">
	<form data-bx-cotizador novalidate class="rounded-2xl border border-brand-line bg-brand-pale p-7 sm:p-9">
		<h2 class="text-xl font-semibold text-brand-blue">Calcula tu envío a Colombia</h2>
		<p class="mb-6 mt-1 text-sm text-brand-blue/70">Casillero virtual: desde Estados Unidos hasta tu ciudad.</p>
		<div class="grid gap-5 sm:grid-cols-2">
			<label class="text-sm font-semibold text-brand-blue">Ciudad de destino
				<input name="city_name" list="bx-ciudades" autocomplete="off" required placeholder="Escribe y elige tu ciudad" class="<?php echo esc_attr( $qin ); ?>">
				<datalist id="bx-ciudades"></datalist>
			</label>
			<label class="text-sm font-semibold text-brand-blue">Peso (lb)
				<input name="weight" inputmode="decimal" required placeholder="Ej: 5" class="<?php echo esc_attr( $qin ); ?>">
			</label>
			<fieldset class="text-sm font-semibold text-brand-blue">
				<legend>Medidas en pulgadas (opcional)</legend>
				<div class="grid grid-cols-3 gap-3">
					<input name="dim_l" inputmode="decimal" aria-label="Largo en pulgadas" placeholder="Largo" class="<?php echo esc_attr( $qin ); ?>">
					<input name="dim_w" inputmode="decimal" aria-label="Ancho en pulgadas" placeholder="Ancho" class="<?php echo esc_attr( $qin ); ?>">
					<input name="dim_h" inputmode="decimal" aria-label="Alto en pulgadas" placeholder="Alto" class="<?php echo esc_attr( $qin ); ?>">
				</div>
			</fieldset>
			<label class="text-sm font-semibold text-brand-blue"><span>Valor declarado</span> <span>(<?php echo esc_html( $cur ); ?>)</span>
				<input name="value" inputmode="decimal" placeholder="Ej: 150" class="<?php echo esc_attr( $qin ); ?>">
			</label>
		</div>
		<input type="text" name="bx_website" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute -left-[9999px] h-0 w-0">
		<p data-q-error hidden role="alert" class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-700"></p>
		<button type="submit" data-q-btn class="<?php echo esc_attr( bx_btn_classes( 'blue', 'mt-6' ) ); ?>"><span data-q-label>Calcular precio</span></button>
	</form>
	<div data-q-result hidden aria-live="polite" class="mt-8">
		<div data-q-cards class="grid gap-5 md:grid-cols-2"></div>
		<p class="mt-4 text-xs text-brand-blue/60"><?php echo esc_html( bx_text( 'quote_note' ) ); ?></p>
		<div class="mt-5 flex flex-wrap gap-3">
			<a data-q-casillero href="https://clientes.boxexpress.com/" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr( bx_btn_classes( 'blue' ) ); ?>">Crear casillero</a>
			<a data-q-wa href="#" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr( bx_btn_classes( 'gold' ) ); ?>">Continuar por WhatsApp ↗</a>
		</div>
	</div>
</section>
<?php endif; ?>
<section class="mx-auto max-w-6xl px-6 pb-20">
	<?php if ( $quoter ) : ?><h2 class="mb-5 text-xl font-semibold text-brand-blue">¿Otro destino o servicio?</h2><?php endif; ?>
	<div class="grid gap-10 lg:grid-cols-[1.4fr_1fr] lg:gap-14">
		<form data-bx-quote class="rounded-2xl border border-white/60 bg-white/60 p-7 shadow-[0_20px_60px_rgba(1,22,137,0.08)] backdrop-blur-xl sm:p-9">
			<div class="grid gap-5 sm:grid-cols-2">
				<label class="text-sm font-semibold text-brand-blue">¿Qué necesitas?
					<select name="service" class="<?php echo esc_attr( $input ); ?>"><?php foreach ( $services as $s ) : ?><option<?php selected( $s, $sel_srv ); ?>><?php echo esc_html( $s ); ?></option><?php endforeach; ?></select>
				</label>
				<label class="text-sm font-semibold text-brand-blue">País de origen
					<select name="origin" class="<?php echo esc_attr( $input ); ?>"><option<?php selected( 'Exportación desde Colombia' !== $sel_srv ); ?>>Estados Unidos</option><option<?php selected( 'Exportación desde Colombia' === $sel_srv ); ?>>Colombia</option></select>
				</label>
				<label class="text-sm font-semibold text-brand-blue">Ciudad de origen
					<input name="city" required maxlength="80" placeholder="Ej. Miami" class="<?php echo esc_attr( $input ); ?>">
				</label>
				<label class="text-sm font-semibold text-brand-blue">País de destino
					<select name="destination" class="<?php echo esc_attr( $input ); ?>"><?php foreach ( bx_destinos() as $d ) : ?><option<?php selected( $d['slug'], $sel_dest ); ?>><?php echo esc_html( $d['name'] ); ?></option><?php endforeach; ?></select>
				</label>
				<label class="text-sm font-semibold text-brand-blue">Ciudad de destino
					<input name="toCity" required maxlength="80" placeholder="Ej. Cali" class="<?php echo esc_attr( $input ); ?>">
				</label>
				<label class="text-sm font-semibold text-brand-blue">¿Qué vas a enviar?
					<input name="content" required maxlength="160" placeholder="Describe los artículos" class="<?php echo esc_attr( $input ); ?>">
				</label>
				<label class="text-sm font-semibold text-brand-blue">Peso aproximado (lb)
					<input name="weight" type="number" min="0.1" step="0.1" placeholder="Opcional" class="<?php echo esc_attr( $input ); ?>">
				</label>
				<label class="text-sm font-semibold text-brand-blue">Medidas en cm (largo × ancho × alto)
					<input name="dimensions" maxlength="80" placeholder="Opcional" class="<?php echo esc_attr( $input ); ?>">
				</label>
			</div>
			<p class="mt-6 text-xs text-brand-blue/60">No se calcula un precio automático. El costo y las condiciones los confirma el equipo de Boxex.</p>
			<button type="submit" class="<?php echo esc_attr( bx_btn_classes( 'blue', 'mt-5' ) ); ?>">Preparar consulta <?php echo bx_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<div data-result hidden class="mt-8 border-t border-brand-line pt-8" aria-live="polite">
				<h2 class="mb-2 text-lg font-semibold text-brand-blue">Tu consulta está lista</h2>
				<p data-message class="mb-4 whitespace-pre-line text-sm text-brand-blue/80"></p>
				<a data-wa href="#" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr( bx_btn_classes( 'gold' ) ); ?>">Continuar por WhatsApp ↗</a>
				<p class="mt-3 text-xs text-brand-blue/50">Se abrirá un mensaje preparado. Tú decides cuándo enviarlo. Aún no se ha enviado una solicitud.</p>
			</div>
		</form>
		<aside class="rounded-2xl border border-brand-line p-7 sm:p-9">
			<h2 class="mb-4 text-xl font-semibold text-brand-blue">El precio completo importa.</h2>
			<p class="mb-3 text-sm text-brand-blue/70">Antes de confirmar, pide que la cotización detalle:</p>
			<ul class="mb-6 list-disc space-y-2 pl-5 text-sm text-brand-blue/70"><li>Flete y modalidad de transporte</li><li>Cargos adicionales, si aplican</li><li>Seguro y condiciones de cobertura</li><li>Tratamiento de impuestos y aduanas</li><li>Tiempo estimado y condiciones de entrega</li></ul>
			<p class="mb-2 text-sm text-brand-blue/70">¿Prefieres hablar directamente?</p>
			<a href="<?php echo esc_url( bx_wa() ); ?>" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-brand-blue underline">WhatsApp de atención ↗</a>
		</aside>
	</div>
</section>
<?php
get_footer();
