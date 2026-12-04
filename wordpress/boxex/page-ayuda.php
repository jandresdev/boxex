<?php
/**
 * Ayuda y contacto: teléfonos, formulario dinámico y preguntas frecuentes.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$region = array( 'Estados Unidos' => 'bg-brand-blue text-white', 'Colombia' => 'bg-brand-gold text-brand-blue', 'Guatemala' => 'bg-[#04102e] text-white' );
$email  = bx_opt( 'email', 'info@boxexpress.com' );
$offices = (int) wp_count_posts( 'bx_oficina' )->publish;
?>
<section aria-labelledby="canales-titulo" class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-12 max-w-2xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Canales de atención</span>
		<h2 id="canales-titulo" class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">Elige cómo quieres hablar con nosotros.</h2>
		<p class="text-[15px] leading-[1.75] text-brand-blue/70">Llama o escribe a la línea que corresponda a tu consulta. Si no estás seguro de cuál, usa el formulario y lo dirigimos por ti.</p>
	<?php bx_reveal_end(); ?>
	<ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
		<?php foreach ( bx_phone_channels() as $i => $c ) : ?>
			<?php bx_reveal( ( $i % 3 ) * 70, 'contents', 'div' ); ?>
				<li class="flex h-full flex-col rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_40px_rgba(1,22,137,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_55px_rgba(1,22,137,0.12)]">
					<span class="mb-4 w-fit rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-[0.14em] <?php echo esc_attr( $region[ $c['region'] ] ?? 'bg-brand-blue text-white' ); ?>"><?php echo esc_html( $c['region'] ); ?></span>
					<h3 class="mb-1 text-lg font-semibold text-brand-blue"><?php echo esc_html( $c['title'] ); ?></h3>
					<p class="mb-5 text-sm leading-[1.6] text-brand-blue/65"><?php echo esc_html( $c['detail'] ); ?></p>
					<div class="mt-auto flex flex-wrap gap-2">
						<?php if ( $c['tel'] ) : ?><a href="tel:<?php echo esc_attr( $c['tel'] ); ?>" class="inline-flex items-center gap-2 rounded-full border border-brand-line px-4 py-2 text-[13px] font-semibold text-brand-blue transition-colors hover:border-brand-blue hover:bg-brand-pale"><?php echo bx_icon( 'phone', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $c['label'] ); ?></a><?php endif; ?>
						<?php if ( $c['wa'] ) : ?><a href="https://wa.me/<?php echo esc_attr( $c['wa'] ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#1fb45b] px-4 py-2 text-[13px] font-semibold text-white transition-opacity hover:opacity-90"><?php echo bx_icon( 'message-circle', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>WhatsApp</a><?php endif; ?>
					</div>
				</li>
			<?php bx_reveal_end(); ?>
		<?php endforeach; ?>
	</ul>
	<div class="mt-6 grid gap-5 md:grid-cols-2">
		<?php bx_reveal(); ?>
			<a href="mailto:<?php echo esc_attr( $email ); ?>" class="group flex items-center gap-4 rounded-2xl border border-brand-line bg-brand-pale/60 p-6 transition-colors hover:bg-brand-pale">
				<span class="grid size-12 shrink-0 place-items-center rounded-xl bg-white text-brand-blue"><?php echo bx_icon( 'mail', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><small class="block text-xs text-brand-blue/55">Correo electrónico</small><strong class="text-brand-blue underline-offset-2 group-hover:underline"><?php echo esc_html( $email ); ?></strong></span>
			</a>
		<?php bx_reveal_end(); ?>
		<?php bx_reveal( 70 ); ?>
			<a href="<?php echo esc_url( bx_url( '/oficinas' ) ); ?>" class="group flex items-center gap-4 rounded-2xl border border-brand-line bg-brand-pale/60 p-6 transition-colors hover:bg-brand-pale">
				<span class="grid size-12 shrink-0 place-items-center rounded-xl bg-white text-brand-blue"><?php echo bx_icon( 'map-pin', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><small class="block text-xs text-brand-blue/55">Teléfonos de cada oficina</small><strong class="text-brand-blue underline-offset-2 group-hover:underline">Ver las <?php echo (int) $offices; ?> oficinas en el mapa</strong></span>
			</a>
		<?php bx_reveal_end(); ?>
	</div>
</section>

<section id="contacto" aria-labelledby="contacto-titulo" class="scroll-mt-28 bg-[#04102e]">
	<div class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
		<?php bx_reveal( 0, 'mb-12 max-w-2xl text-white' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Escríbenos</span>
			<h2 id="contacto-titulo" class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[46px]">Cuéntanos qué necesitas.</h2>
			<p class="text-[15px] leading-[1.75] text-white/70">Elige el tema y el formulario se adapta: te pide solo lo necesario y te muestra el canal más rápido para ese caso.</p>
		<?php bx_reveal_end(); ?>
		<?php get_template_part( 'template-parts/contact-form' ); ?>
	</div>
</section>

<section id="preguntas" aria-labelledby="faq-titulo" class="mx-auto max-w-4xl scroll-mt-28 px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-10' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Preguntas frecuentes</span>
		<h2 id="faq-titulo" class="mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">En cada paso, una respuesta.</h2>
	<?php bx_reveal_end(); ?>
	<div class="flex flex-col divide-y divide-brand-line border-y border-brand-line"><?php bx_faq_details( array( 'key' => 'in_ayuda' ), 'py-[23px]' ); ?></div>
	<div class="mt-10 flex flex-wrap gap-4">
		<?php
		bx_btn( 'Condiciones y restricciones', '/condiciones', 'outline' );
		bx_btn( 'PQRs', '/pqr', 'outline' );
		bx_btn( '¿No encontraste tu respuesta? Escríbenos', '#contacto', 'blue' );
		?>
	</div>
</section>
<?php
get_footer();
