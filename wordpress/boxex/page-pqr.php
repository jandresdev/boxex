<?php
/**
 * PQRs: formulario, plazos de reclamación e indemnización, PDF e indicadores.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
if ( function_exists( 'bxi_notice' ) ) {
	bxi_notice();
}

$email = bx_opt( 'email', 'info@boxexpress.com' );
$wa    = preg_replace( '/\D/', '', bx_opt( 'whatsapp', '573176410982' ) );
$doc   = bxc_seed_find( 'documento:res-3038', 'bx_documento' );
$pdf   = $doc ? bx_pdf_url( bx_meta( $doc, 'file' ) ) : '';
$plazos = array(
	array( 'package-x', '10 días', "calendario · servicios nacionales\n6 meses · servicios internacionales", 'Pérdida, expoliación o avería: el remitente', 'Las solicitudes de indemnización por la pérdida, expoliación o avería deberán ser presentadas por el remitente dentro de los diez (10) días calendario siguientes a la recepción del objeto postal cuando se trate de servicios nacionales y seis (6) meses cuando se trate de servicios internacionales.' ),
	array( 'hourglass', '5 días', 'hábiles siguientes al recibo', 'Expoliación o avería: el destinatario', 'Las solicitudes de indemnización por expoliación o avería deberán ser presentadas por el usuario destinatario, dentro de los cinco (5) días hábiles siguientes al recibo del objeto postal.' ),
	array( 'gavel', '15 días', 'hábiles para responder', 'Respuesta de BoxExpress', 'BoxExpress tendrá 15 días hábiles para dar respuesta después de presentada la reclamación, de conformidad con el Código Contencioso Administrativo y la Resolución 3038 de 2011 de la CRC, modificada por la Resolución CRC 3985 de 2012 y 3986 DE 2011, para las cuales proceden los recursos de reposición y apelación.' ),
	array( 'scale', '30 días', 'hábiles para el pago', 'Pago si la reclamación procede', 'En caso de que la reclamación sea procedente BoxExpress se compromete a realizar el pago en un término no mayor de treinta (30) días hábiles.' ),
);
$vigilados = array(
	array( 'Ministerio de Telecomunicaciones (MinTIC)', array( 'Edificio Murillo Toro, Cra. 8a entre calles 12 y 13, Bogotá, Colombia', 'Código postal: 111711', 'Teléfono conmutador: +57 (1) 344 3460', 'Línea gratuita: 01-800-0914014' ), 'www.mintic.gov.co', 'https://www.mintic.gov.co' ),
	array( 'Superintendencia de Industria y Comercio (SIC)', array( 'Carrera 13 No. 27 – 00, pisos 3, 4, 5 y 10, Bogotá', 'Código postal: 110311', 'Teléfono: 018000910165' ), 'www.sic.gov.co', 'https://www.sic.gov.co' ),
);
?>
<section id="radicar" class="scroll-mt-28 bg-[#04102e]">
	<div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16 lg:py-28">
		<?php bx_reveal( 0, 'text-white lg:sticky lg:top-40 lg:self-start' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Radica tu PQR</span>
			<h2 class="mb-4 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[44px]">Cuéntanos qué pasó y lo resolvemos.</h2>
			<p class="mb-8 text-[15px] leading-[1.75] text-white/70">Una vez radicada la reclamación podrás hacer seguimiento con el número de reclamo asignado y tu número de guía.</p>
			<ul class="grid gap-3 text-[14px]">
				<li class="flex items-start gap-3"><?php echo bx_icon( 'phone', 'mt-0.5 size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><strong class="block text-white">Línea gratuita en EE. UU.</strong><a href="tel:+18772698646" class="text-white/75 hover:underline">1 877 269 8646</a> · <a href="tel:+13059385658" class="text-white/75 hover:underline">305 938 5658</a></span></li>
				<li class="flex items-start gap-3"><?php echo bx_icon( 'phone', 'mt-0.5 size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><strong class="block text-white">Línea gratuita en Colombia</strong><a href="tel:018000914043" class="text-white/75 hover:underline">01 8000 914 043</a> · <a href="tel:+576024867979" class="text-white/75 hover:underline">(2) 486 7979 Ext. 432</a></span></li>
				<li class="flex items-start gap-3"><?php echo bx_icon( 'message-circle', 'mt-0.5 size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="https://wa.me/<?php echo esc_attr( $wa ); ?>" target="_blank" rel="noopener noreferrer" class="text-white/75 hover:underline">WhatsApp +<?php echo esc_html( $wa ); ?></a></li>
				<li class="flex items-start gap-3"><?php echo bx_icon( 'mail', 'mt-0.5 size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="mailto:<?php echo esc_attr( $email ); ?>" class="text-white/75 hover:underline"><?php echo esc_html( $email ); ?></a></li>
			</ul>
		<?php bx_reveal_end(); ?>

		<?php bx_form_open( 'pqr', $wa, 'Hola, Boxex. Quiero radicar una PQR.', 'rounded-3xl border border-white bg-white p-6 shadow-[0_30px_80px_rgba(0,0,0,0.35)] sm:p-10' ); ?>
			<div class="grid gap-5 sm:grid-cols-2">
				<?php
				bx_field( 'Tipo de solicitud', array( 'required' => 1, 'span' => 1, 'type' => 'select', 'options' => array( 'Petición', 'Queja', 'Reclamo', 'Sugerencia' ) ) );
				bx_field( 'Nombre completo', array( 'required' => 1, 'auto' => 'name' ) );
				bx_field( 'Documento de identidad', array( 'required' => 1, 'max' => 30 ) );
				bx_field( 'Correo electrónico', array( 'required' => 1, 'type' => 'email', 'auto' => 'email' ) );
				bx_field( 'Teléfono de contacto', array( 'required' => 1, 'type' => 'tel', 'max' => 30, 'auto' => 'tel' ) );
				bx_field( 'Número de guía', array( 'optional' => 1, 'span' => 1, 'max' => 40, 'placeholder' => 'Si tu caso está relacionado con un envío' ) );
				bx_field( 'Cuéntanos tu caso', array( 'required' => 1, 'span' => 1, 'type' => 'textarea', 'rows' => 5, 'max' => 2000 ) );
				?>
			</div>
			<div class="mt-6"><?php bx_consent( 'Autorizo el tratamiento de mis datos personales conforme a la Política de Tratamiento de Datos Personales de Boxex.', 'autorizacion' ); ?></div>
			<?php bx_submit( 'Enviar solicitud' ); ?>
		<?php bx_form_close( 'Tu solicitud fue registrada.', 'El equipo de Boxex la revisará y te contactará por los datos que nos compartiste.' ); ?>
	</div>
</section>

<section id="reclamacion" aria-labelledby="reclamacion-titulo" class="mx-auto max-w-6xl scroll-mt-28 px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-12 max-w-3xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Servicio postal · Resolución 3038 del 2011 / Resolución 3985 de 2012 / Resolución 3986 de 2012</span>
		<h2 id="reclamacion-titulo" class="mb-3 mt-3 text-[30px] font-bold leading-[1.1] tracking-[-0.04em] text-brand-blue lg:text-[42px]">Reclamación y solicitudes de indemnización</h2>
		<p class="text-[15px] leading-[1.75] text-brand-blue/70">Estos son los plazos que aplican a las reclamaciones por pérdida, expoliación o avería de un objeto postal.</p>
	<?php bx_reveal_end(); ?>
	<ol class="grid gap-5 md:grid-cols-2">
		<?php foreach ( $plazos as $i => $p ) : ?>
			<?php bx_reveal( ( $i % 2 ) * 80, '', 'li' ); ?>
				<div class="group h-full rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_40px_rgba(1,22,137,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_55px_rgba(1,22,137,0.12)] sm:p-8">
					<div class="mb-5 flex items-center gap-4">
						<span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand-soft-gold text-brand-blue transition-transform duration-300 group-hover:-rotate-3 group-hover:scale-110"><?php echo bx_icon( $p[0], 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<div><strong class="block text-[32px] font-bold leading-none tracking-[-0.04em] text-brand-blue"><?php echo esc_html( $p[1] ); ?></strong><span class="mt-1 block whitespace-pre-line text-[12px] font-semibold uppercase tracking-[0.08em] text-brand-gold"><?php echo esc_html( $p[2] ); ?></span></div>
					</div>
					<h3 class="mb-2 text-lg font-semibold text-brand-blue"><?php echo esc_html( $p[3] ); ?></h3>
					<p class="text-sm leading-[1.75] text-brand-blue/70"><?php echo esc_html( $p[4] ); ?></p>
				</div>
			<?php bx_reveal_end( 'li' ); ?>
		<?php endforeach; ?>
	</ol>
	<div class="mt-6 grid gap-5 md:grid-cols-2">
		<?php bx_reveal( 0, 'h-full' ); ?><p class="h-full rounded-2xl border border-brand-line bg-brand-pale/60 p-6 text-sm leading-[1.75] text-brand-blue/80">Una vez radicada la reclamación el cliente podrá realizar seguimiento con el número de reclamo asignado, con su número de guía, comunicándose al departamento de servicio al cliente: línea gratuita en USA 1 877 2698646 / 305 938 5658 – línea gratuita en Colombia 01 8000 914 043 / (2) 4867979 Ext. 432.</p><?php bx_reveal_end(); ?>
		<?php bx_reveal( 80, 'h-full' ); ?><p class="h-full rounded-2xl border border-brand-gold/40 bg-brand-soft-gold p-6 text-sm leading-[1.75] text-brand-blue/85">BoxExpress no está obligado a cancelar indemnizaciones por reclamaciones que hayan sido radicadas fuera de los términos establecidos.</p><?php bx_reveal_end(); ?>
	</div>
</section>

<section aria-labelledby="vigilado-titulo" class="bg-[#04102e]">
	<div class="mx-auto max-w-6xl px-6 py-20 lg:py-24">
		<?php bx_reveal( 0, 'mb-8 max-w-2xl text-white' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Documento e indicadores</span>
			<h2 class="mb-3 mt-3 text-[28px] font-bold leading-[1.1] tracking-[-0.04em] lg:text-[38px]">Consulta la resolución completa.</h2>
			<p class="text-[15px] leading-[1.75] text-white/70">Descarga el régimen de protección al usuario postal y revisa los indicadores cuando estén disponibles.</p>
		<?php bx_reveal_end(); ?>
		<div data-bx-indicators>
			<div class="flex flex-wrap gap-3">
				<?php if ( $pdf ) : ?><a href="<?php echo esc_url( $pdf ); ?>" download class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-brand-gold px-6 py-3 text-sm font-semibold text-brand-blue transition-colors hover:bg-brand-gold/90"><?php echo bx_icon( 'file-down' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Descargar PDF · Resolución CRC 3038 de 2011</a><?php endif; ?>
				<button type="button" data-toggle aria-expanded="false" aria-controls="indicadores-panel" class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-white/20"><?php echo bx_icon( 'chart-column' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Indicadores</button>
			</div>
			<div id="indicadores-panel" role="region" aria-label="Indicadores" hidden class="mt-4"><p class="rounded-2xl border border-white/20 bg-white/5 p-5 text-[14px] leading-[1.7] text-white/80"><strong class="text-white">Aún no hay indicadores publicados.</strong> Esta sección se actualizará cuando Boxex publique la información.</p></div>
		</div>
		<div class="mt-14 border-t border-white/15 pt-10">
			<h3 id="vigilado-titulo" class="mb-6 text-[13px] font-bold uppercase tracking-[0.2em] text-brand-gold">Vigilado</h3>
			<div class="grid gap-5 md:grid-cols-2">
				<?php foreach ( $vigilados as $v ) : ?>
					<div class="rounded-2xl border border-white/15 bg-white/5 p-6 text-white">
						<strong class="mb-3 block text-[17px]"><?php echo esc_html( $v[0] ); ?></strong>
						<ul class="mb-4 grid gap-1.5 text-[14px] leading-[1.6] text-white/70"><?php foreach ( $v[1] as $l ) : ?><li><?php echo esc_html( $l ); ?></li><?php endforeach; ?></ul>
						<a href="<?php echo esc_url( $v[3] ); ?>" target="_blank" rel="noopener noreferrer" class="text-[14px] font-semibold text-brand-gold underline underline-offset-2"><?php echo esc_html( $v[2] ); ?> ↗</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<?php
bx_final_cta();
get_footer();
