<?php
/**
 * Aliados: solicitud para ser agente autorizado.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$d     = bx_defaults( 'aliados' );
$steps = $d['agentSteps'] ?? array();
$icons = array( 'handshake', 'search-check', 'phone' );
$email = bx_opt( 'email', 'info@boxexpress.com' );
$wa    = preg_replace( '/\D/', '', bx_opt( 'whatsapp', '573176410982' ) );
?>
<section class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-12 max-w-2xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Así funciona la vinculación</span>
		<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">Tres pasos para unirte a la red.</h2>
		<p class="text-[15px] leading-[1.75] text-brand-blue/70">La solicitud es el primer paso: el equipo de Boxex te explica las condiciones de vinculación una vez revise tu información.</p>
	<?php bx_reveal_end(); ?>
	<ol class="grid gap-5 md:grid-cols-3">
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

<section id="formulario" class="scroll-mt-28 bg-[#04102e]">
	<div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16 lg:py-28">
		<?php bx_reveal( 0, 'text-white lg:sticky lg:top-40 lg:self-start' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Solicitud de agente</span>
			<h2 class="mb-4 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[44px]">Cuéntanos de tu empresa y te contactamos.</h2>
			<p class="mb-8 text-[15px] leading-[1.75] text-white/70">Todos los campos son obligatorios, salvo el FAX. Necesitamos una referencia comercial para evaluar tu solicitud.</p>
			<div class="grid gap-3">
				<?php
				bx_btn( 'WhatsApp: +' . $wa, 'https://wa.me/' . $wa, 'outline-dark', false, 'w-fit', 'message-circle' );
				bx_btn( 'Llama al 1 877 269 8646', 'tel:+18772698646', 'outline-dark', false, 'w-fit', 'phone' );
				bx_btn( $email, 'mailto:' . $email, 'outline-dark', false, 'w-fit', 'mail' );
				?>
			</div>
		<?php bx_reveal_end(); ?>

		<?php bx_form_open( 'aliados', $wa, 'Hola, Boxex. Quiero ser agente autorizado.', 'rounded-3xl border border-white bg-white p-6 shadow-[0_30px_80px_rgba(0,0,0,0.35)] sm:p-10' ); ?>
			<?php foreach ( $d['agentSections'] as $sec ) : ?>
				<fieldset class="mb-8">
					<legend class="mb-1 text-sm font-bold uppercase tracking-[0.14em] text-brand-gold"><?php echo esc_html( $sec['title'] ); ?></legend>
					<div class="grid gap-5 sm:grid-cols-2">
						<?php foreach ( $sec['fields'] as $f ) {
							bx_field( $f['name'], array(
								'label'       => $f['label'],
								'type'        => $f['type'] ?? 'text',
								'required'    => ! empty( $f['required'] ),
								'optional'    => empty( $f['required'] ),
								'max'         => $f['maxLength'] ?? 120,
								'placeholder' => $f['placeholder'] ?? '',
								'auto'        => $f['autoComplete'] ?? '',
							) );
						} ?>
					</div>
				</fieldset>
			<?php endforeach; ?>
			<?php bx_consent( 'Acepto que los datos suministrados en este formulario son correctos y autorizo su tratamiento por parte de BOXEX para evaluar mi solicitud.', 'confirmacion' ); ?>
			<?php bx_submit( 'Enviar solicitud', 'Un asesor revisará tu solicitud y se comunicará contigo.' ); ?>
		<?php bx_form_close( '¡Solicitud enviada!', 'Recibimos tu solicitud. El equipo de Boxex revisará la información y se comunicará contigo para explicarte las condiciones de vinculación.' ); ?>
	</div>
</section>
<?php
bx_final_cta();
get_footer();
