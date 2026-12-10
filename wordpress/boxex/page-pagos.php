<?php
/**
 * Pagos: formularios oficiales de PayPal y tarjeta, medios en Colombia y ayuda.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$d       = bx_defaults( 'pagos' );
$methods = $d['payMethods'] ?? array();
$colombia = array(
	array( 'Banco de Occidente', 'occidente.webp', 1155, 243 ),
	array( 'PSE', 'pse.webp', 240, 240 ),
	array( 'Baloto', 'baloto.webp', 877, 311 ),
);
$icons   = array( 'paypal' => 'wallet', 'tarjeta' => 'credit-card' );
$email   = bx_opt( 'email', 'info@boxexpress.com' );
$usa     = array( '+18772698646', '1 877 269 8646' );
$wa      = preg_replace( '/\D/', '', bx_opt( 'whatsapp', '573176410982' ) );
?>
<section id="pagar" class="scroll-mt-28 bg-[#04102e]">
	<div class="mx-auto max-w-6xl px-6 py-20 lg:py-28" data-bx-paytabs>
		<?php bx_reveal( 0, 'mb-10 max-w-2xl text-white' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Formas de pago</span>
			<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[46px]">Elige cómo quieres pagar.</h2>
			<p class="text-[15px] leading-[1.75] text-white/70">Digita el número de orden que se te asignó y sigue los pasos. Estos son los mismos formularios oficiales de Boxex.</p>
		<?php bx_reveal_end(); ?>

		<div role="tablist" aria-label="Medio de pago" class="mb-8 grid gap-3 sm:grid-cols-2">
			<?php foreach ( $methods as $i => $m ) : ?>
				<button type="button" role="tab" id="paytab-<?php echo esc_attr( $m['id'] ); ?>" aria-controls="paypanel-<?php echo esc_attr( $m['id'] ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>" data-pay="<?php echo esc_attr( $m['id'] ); ?>" class="group flex cursor-pointer items-center gap-4 rounded-2xl border border-white/20 bg-white/5 p-5 text-left text-white transition-all hover:bg-white/10 aria-selected:border-brand-gold aria-selected:bg-brand-gold aria-selected:text-brand-blue aria-selected:shadow-[0_15px_40px_rgba(0,0,0,0.35)]">
					<span class="grid size-12 shrink-0 place-items-center rounded-xl bg-white/10 text-brand-gold group-aria-selected:bg-white/60 group-aria-selected:text-brand-blue"><?php echo bx_icon( $icons[ $m['id'] ] ?? 'wallet', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><strong class="block text-lg"><?php echo esc_html( $m['label'] ); ?></strong><span class="text-[13px] text-white/65 group-aria-selected:text-brand-blue/75"><?php echo esc_html( $m['coverage'] ); ?></span></span>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $methods as $i => $m ) : ?>
			<div role="tabpanel" id="paypanel-<?php echo esc_attr( $m['id'] ); ?>" aria-labelledby="paytab-<?php echo esc_attr( $m['id'] ); ?>" data-panel="<?php echo esc_attr( $m['id'] ); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?> class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:items-center">
				<div class="rounded-3xl border border-white/15 bg-white/5 p-6 text-white sm:p-8">
					<h3 class="mb-1 text-xl font-bold">¿Cómo funciona?</h3>
					<p class="mb-5 text-[13px] text-brand-gold">Pago con <?php echo esc_html( $m['label'] ); ?> · <?php echo esc_html( $m['coverage'] ); ?></p>
					<ol class="grid gap-4">
						<?php foreach ( $m['steps'] as $n => $s ) : ?>
							<li class="flex gap-3 text-[15px] leading-[1.6] text-white/85"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-gold text-[13px] font-bold text-brand-blue"><?php echo (int) $n + 1; ?></span><?php echo esc_html( $s ); ?></li>
						<?php endforeach; ?>
					</ol>
					<p class="mt-6 flex gap-3 rounded-xl border border-brand-gold/40 bg-brand-gold/10 p-4 text-[13px] leading-[1.6] text-white/85"><?php echo bx_icon( 'shield-check', 'mt-0.5 size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Al ser un servicio prepago, los despachos solo se harán efectivos una vez sea confirmada la transacción.</p>
				</div>
				<div class="rounded-3xl border border-white bg-white p-4 shadow-[0_30px_80px_rgba(0,0,0,0.35)] sm:p-6">
					<div class="mb-3 flex flex-wrap items-center justify-between gap-2">
						<span class="text-sm font-bold uppercase tracking-[0.14em] text-brand-gold">Formulario de pago oficial</span>
						<a href="<?php echo esc_url( $m['src'] ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand-blue underline">Abrir en una pestaña nueva <?php echo bx_icon( 'external-link', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					</div>
					<div class="relative mx-auto w-full max-w-[640px]" style="height:<?php echo (int) $m['height']; ?>px">
						<div data-loader aria-hidden="true" class="absolute inset-0 grid place-items-center rounded-xl bg-brand-pale/50"><span class="size-8 animate-spin rounded-full border-[3px] border-brand-blue/20 border-t-brand-blue motion-reduce:animate-none"></span></div>
						<iframe data-src="<?php echo esc_url( $m['src'] ); ?>" <?php echo 0 === $i ? 'src="' . esc_url( $m['src'] ) . '"' : ''; ?> title="<?php echo esc_attr( 'Formulario de pago con ' . $m['label'] ); ?>" referrerpolicy="strict-origin-when-cross-origin" class="absolute inset-0 size-full rounded-xl border-0 opacity-0 transition-opacity duration-300"></iframe>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section aria-labelledby="co-titulo" class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
	<?php bx_reveal( 0, 'mb-10 max-w-2xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Pagos en Colombia</span>
		<h2 id="co-titulo" class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">También puedes pagar con estos medios.</h2>
		<p class="text-[15px] leading-[1.75] text-brand-blue/70">Consulta con el equipo cómo pagar tu orden por estos medios en Colombia.</p>
	<?php bx_reveal_end(); ?>
	<ul class="grid gap-5 sm:grid-cols-3">
		<?php foreach ( $colombia as $i => $c ) : ?>
			<?php bx_reveal( $i * 80, '', 'li' ); ?>
				<div class="flex h-40 items-center justify-center rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_40px_rgba(1,22,137,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_55px_rgba(1,22,137,0.12)]"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/pagos/' . $c[1] ) ); ?>" alt="<?php echo esc_attr( $c[0] ); ?>" width="<?php echo (int) $c[2]; ?>" height="<?php echo (int) $c[3]; ?>" loading="lazy" class="max-h-24 w-auto max-w-[80%] object-contain"></div>
			<?php bx_reveal_end( 'li' ); ?>
		<?php endforeach; ?>
	</ul>
</section>

<section id="ayuda" class="scroll-mt-28 bg-brand-pale/60">
	<div class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
		<?php bx_reveal( 0, 'mb-10 max-w-2xl' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">¿Algún inconveniente?</span>
			<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">Tu satisfacción es nuestro objetivo.</h2>
			<p class="text-[15px] leading-[1.75] text-brand-blue/70">Si tienes algún inconveniente con una transacción, infórmanos y trabajaremos contigo para resolverlo. Ten a mano tu número de orden y tu comprobante.</p>
		<?php bx_reveal_end(); ?>
		<div class="flex flex-wrap gap-3">
			<?php
			bx_btn( 'Línea gratuita EE. UU. ' . $usa[1], 'tel:' . $usa[0], 'blue', false, '', 'phone' );
			bx_btn( 'PBX Colombia (2) 486 79 79', 'tel:+576024867979', 'outline', false, '', 'phone' );
			bx_btn( 'WhatsApp +' . $wa, 'https://wa.me/' . $wa, 'whatsapp', false, '', 'message-circle' );
			bx_btn( $email, 'mailto:' . $email, 'outline', false, '', 'mail' );
			?>
		</div>
	</div>
</section>
<?php
bx_final_cta();
get_footer();
