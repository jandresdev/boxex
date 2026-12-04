<?php
/**
 * Banda del casillero virtual.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="bg-brand-soft-gold py-14 lg:py-20">
	<div class="mx-auto grid max-w-6xl items-center gap-10 px-6 lg:grid-cols-2 lg:gap-20">
		<?php bx_reveal(); ?>
			<div data-tilt data-rest="-3" class="max-w-[450px] rounded-xl border border-white/60 bg-white/80 p-9 shadow-[0_25px_60px_rgba(1,22,137,0.12)] backdrop-blur-xl">
				<div class="mb-6 flex items-center gap-2.5 border-b border-dashed border-brand-line pb-6 text-xs text-brand-blue"><?php echo bx_icon( 'shopping-bag', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Tu dirección en Estados Unidos</div>
				<?php bx_logo( 'mb-7 h-8 w-auto' ); ?>
				<p class="mb-4 text-[13px] text-brand-blue/70">Tu IDBOX + nombre y apellido</p>
				<strong class="mb-5 block text-[25px] leading-[1.4] tracking-[-0.03em] text-brand-blue">2025 NW 102 Ave.<br>Suite 109, Doral FL 33172</strong>
				<span class="block text-[11px] leading-[1.5] text-brand-blue/60">Confirma tu IDBOX en tu cuenta antes de comprar.</span>
			</div>
		<?php bx_reveal_end(); ?>
		<?php bx_reveal( 120, 'flex flex-col gap-3' ); ?>
			<span class="text-[13px] font-medium text-brand-blue">Casillero virtual</span>
			<h2 class="text-[35px] font-bold tracking-[-0.048em] text-brand-blue lg:text-[44px]">Tus tiendas favoritas.<br>Tu dirección en USA.</h2>
			<p class="max-w-md text-[15px] text-brand-blue/70">Crea tu casillero, recibe tu IDBOX y úsalo para identificar tus compras. Te acompañamos en el siguiente paso.</p>
			<?php bx_btn( 'Crear mi casillero gratis', 'https://clientes.boxexpress.com/', 'blue', true, 'mt-2 w-fit' ); ?>
			<small class="mt-1 text-[11px] text-brand-blue/60">Registro sin costo. El envío se cotiza por separado.</small>
		<?php bx_reveal_end(); ?>
	</div>
</section>
