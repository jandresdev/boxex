<?php
/**
 * Recogida en casa: cobertura, pasos, modalidades, países y formulario.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$d       = bx_defaults( 'pickup' );
$zones   = $d['pickupZones'] ?? array();
$modes   = $d['pickupModes'] ?? array();
$steps   = $d['pickupSteps'] ?? array();
$phone   = $d['PICKUP_PHONE'] ?? '+19292154027';
$plabel  = $d['PICKUP_PHONE_LABEL'] ?? '+1 929 215 4027';
$wanum   = '19292154027';
$icons   = array( 'package-check', 'circle-check', 'truck', 'map-pin' );
$dest    = bx_destinos();
?>
<section aria-label="Zonas de recogida" class="bg-[#04102e]">
	<div class="mx-auto flex max-w-6xl flex-col gap-4 px-6 py-6 lg:flex-row lg:items-center lg:justify-between">
		<p class="flex items-center gap-2 text-sm font-semibold text-white"><?php echo bx_icon( 'map-pin', 'size-4 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Recogidas disponibles en</p>
		<ul class="flex flex-wrap gap-2">
			<?php foreach ( $zones as $z ) : ?><li class="rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-[13px] font-medium text-white"><?php echo esc_html( $z ); ?></li><?php endforeach; ?>
			<li class="rounded-full border border-brand-gold/50 bg-brand-gold/15 px-4 py-1.5 text-[13px] font-medium text-brand-gold">Otros estados: por UPS</li>
		</ul>
	</div>
</section>

<section class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-12 max-w-2xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Así de simple</span>
		<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">Del timbre de tu puerta a la puerta de tu familia.</h2>
		<p class="text-[15px] leading-[1.75] text-brand-blue/70">Cuatro pasos para que tu paquete salga de tu casa sin que tengas que moverte.</p>
	<?php bx_reveal_end(); ?>
	<ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
		<?php foreach ( $steps as $i => $s ) : ?>
			<?php bx_reveal( $i * 80, '', 'li' ); ?>
				<div class="group h-full rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_40px_rgba(1,22,137,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_55px_rgba(1,22,137,0.12)]">
					<div class="mb-5 flex items-center justify-between"><span class="grid size-12 place-items-center rounded-xl bg-brand-soft-gold text-brand-blue"><?php echo bx_icon( $icons[ $i ] ?? 'check', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span class="text-[44px] font-bold leading-none tracking-[-0.05em] text-brand-blue/10">0<?php echo (int) $i + 1; ?></span></div>
					<h3 class="mb-2 text-lg font-semibold text-brand-blue"><?php echo esc_html( $s['title'] ); ?></h3>
					<p class="text-sm leading-[1.7] text-brand-blue/70"><?php echo esc_html( $s['text'] ); ?></p>
				</div>
			<?php bx_reveal_end( 'li' ); ?>
		<?php endforeach; ?>
	</ol>
</section>

<section class="bg-brand-pale/60">
	<div class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
		<?php bx_reveal( 0, 'mb-12 max-w-2xl' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Dos formas de recoger</span>
			<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">Llegamos hasta donde estés.</h2>
		<?php bx_reveal_end(); ?>
		<div class="grid gap-6 md:grid-cols-2">
			<?php foreach ( $modes as $i => $m ) :
				$dark = 0 === $i;
				bx_reveal( $i * 100 );
				?>
				<article class="h-full rounded-3xl p-8 sm:p-10 <?php echo $dark ? 'bg-brand-blue text-white' : 'border border-brand-line bg-white text-brand-blue'; ?>">
					<span class="mb-4 inline-block rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-[0.14em] <?php echo $dark ? 'bg-brand-gold text-brand-blue' : 'bg-brand-soft-gold text-brand-blue'; ?>"><?php echo esc_html( $m['badge'] ); ?></span>
					<h3 class="mb-3 text-[28px] font-bold tracking-[-0.04em]"><?php echo esc_html( $m['name'] ); ?></h3>
					<p class="mb-6 text-[15px] leading-[1.7] <?php echo $dark ? 'text-white/75' : 'text-brand-blue/70'; ?>"><?php echo esc_html( $m['text'] ); ?></p>
					<ul class="grid gap-3">
						<?php foreach ( $m['points'] as $p ) : ?>
							<li class="flex gap-3 text-sm leading-[1.6]"><?php echo bx_icon( 'circle-check', 'mt-0.5 size-4 shrink-0 ' . ( $dark ? 'text-brand-gold' : 'text-brand-blue' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="<?php echo $dark ? 'text-white/90' : 'text-brand-blue/80'; ?>"><?php echo esc_html( $p ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</article>
				<?php bx_reveal_end(); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="paises" class="mx-auto max-w-6xl scroll-mt-32 px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-12 max-w-2xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Enviamos a <?php echo (int) count( $dest ); ?> países de Latinoamérica</span>
		<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">BOXEX conecta tus paquetes con tu familia.</h2>
	<?php bx_reveal_end(); ?>
	<ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
		<?php foreach ( $dest as $i => $c ) : ?>
			<?php bx_reveal( ( $i % 4 ) * 60, '', 'li' ); ?>
				<a href="<?php echo esc_url( $c['url'] ); ?>" class="group flex items-center gap-3 rounded-2xl border border-brand-line bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-blue/40 hover:shadow-[0_15px_35px_rgba(1,22,137,0.1)]">
					<?php if ( $c['iso'] ) : ?><img src="<?php echo esc_url( bx_flag_url( $c['iso'] ) ); ?>" alt="" width="44" height="30" loading="lazy" class="h-[30px] w-11 rounded-md object-cover shadow-sm"><?php endif; ?>
					<span class="text-sm font-semibold text-brand-blue"><?php echo esc_html( $c['name'] ); ?></span>
					<?php echo bx_icon( 'arrow-right', 'ml-auto size-4 text-brand-blue/40 transition-transform group-hover:translate-x-1 group-hover:text-brand-blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
			<?php bx_reveal_end( 'li' ); ?>
		<?php endforeach; ?>
	</ul>
</section>

<section id="formulario" class="scroll-mt-28 bg-[#04102e]">
	<div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16 lg:py-28">
		<?php bx_reveal( 0, 'text-white lg:sticky lg:top-40 lg:self-start' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Solicita tu recogida</span>
			<h2 class="mb-4 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[44px]">Déjanos tus datos y un asesor te contacta.</h2>
			<p class="mb-8 text-[15px] leading-[1.75] text-white/70">Un asesor de BOXEX se comunicará contigo para confirmar cobertura, condiciones y ayudarte a agendar la recogida.</p>
			<div class="grid gap-3">
				<?php bx_btn( 'WhatsApp: cotiza tu recogida', 'https://wa.me/' . $wanum, 'outline-dark', false, 'w-fit', 'message-circle' ); ?>
				<?php bx_btn( 'Llama al ' . $plabel, 'tel:' . $phone, 'outline-dark', false, 'w-fit', 'phone' ); ?>
			</div>
		<?php bx_reveal_end(); ?>

		<?php bx_form_open( 'recogida', $wanum, 'Hola, Boxex. Quiero solicitar una recogida.', 'rounded-3xl border border-white bg-white p-6 shadow-[0_30px_80px_rgba(0,0,0,0.35)] sm:p-10' ); ?>
			<fieldset class="mb-8"><legend class="mb-1 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">1 · Datos de contacto</legend>
				<div class="grid gap-5 sm:grid-cols-2">
					<?php
					bx_field( 'Nombre completo', array( 'required' => 1, 'span' => 1, 'auto' => 'name', 'placeholder' => 'Nombre y apellido' ) );
					bx_field( 'Número celular', array( 'required' => 1, 'type' => 'tel', 'max' => 30, 'auto' => 'tel', 'placeholder' => '+1 305 555 0123' ) );
					bx_field( 'Correo electrónico', array( 'required' => 1, 'type' => 'email', 'auto' => 'email', 'placeholder' => 'correo@ejemplo.com' ) );
					?>
				</div>
			</fieldset>
			<fieldset class="mb-8"><legend class="mb-1 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">2 · Datos de la recogida</legend>
				<div class="grid gap-5"><?php bx_field( 'Ciudad o ZIP Code de recogida', array( 'required' => 1, 'max' => 80, 'placeholder' => 'Ej: Miami, FL / 33172 / Queens, NY' ) ); ?></div>
			</fieldset>
			<fieldset class="mb-8"><legend class="mb-1 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">3 · Datos del envío</legend>
				<div class="grid gap-5 sm:grid-cols-2">
					<?php
					bx_field( 'País destino', array( 'label' => 'País de destino', 'required' => 1, 'type' => 'select', 'prompt' => 'Selecciona el país', 'options' => array_column( $dest, 'name' ) ) );
					bx_field( 'Ciudad destino', array( 'label' => 'Ciudad de destino', 'required' => 1, 'max' => 80, 'placeholder' => 'Ej: Cali, Medellín, Quito, Lima' ) );
					bx_field( 'Cantidad de cajas', array( 'type' => 'number', 'optional' => 1, 'max' => 3, 'placeholder' => 'Ej: 2' ) );
					bx_field( 'Peso de la caja', array( 'optional' => 1, 'max' => 60, 'placeholder' => 'Ej: 40 lb', 'help' => 'Peso mínimo: 20 libras para servicio UPS y 30 libras para servicio con driver BOXEX.' ) );
					bx_field( 'Medidas de la caja en pulgadas', array( 'label' => 'Medidas en pulgadas', 'optional' => 1, 'max' => 60, 'placeholder' => 'Ej: 20 x 20 x 18' ) );
					bx_field( 'Valor declarado', array( 'required' => 1, 'max' => 60, 'placeholder' => 'Ej: USD 150' ) );
					?>
				</div>
			</fieldset>
			<p class="mb-6 flex gap-3 rounded-xl border border-brand-gold/40 bg-brand-soft-gold p-4 text-[13px] leading-[1.6] text-brand-blue/80"><?php echo bx_icon( 'shield-check', 'mt-0.5 size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><strong class="text-brand-blue">Importante:</strong> si tu ubicación está fuera de nuestras zonas de recogida directa o por distancia no podemos realizar la ruta, revisaremos la opción de recogida por medio de UPS.</span></p>
			<?php bx_consent( 'Acepto el tratamiento de mis datos personales por parte de BOXEX para gestionar mi solicitud de recogida, confirmar cobertura, condiciones del servicio y continuar el proceso de envío.' ); ?>
			<?php bx_submit( 'Enviar solicitud de recogida', 'Un asesor revisará tu solicitud y se comunicará contigo.' ); ?>
		<?php bx_form_close( '¡Solicitud enviada!', 'Nuestro equipo revisará tu información y se comunicará contigo para ayudarte a agendar la recogida.' ); ?>
	</div>
</section>
<?php
bx_final_cta();
get_footer();
