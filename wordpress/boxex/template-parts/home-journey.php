<?php
/**
 * «De tus manos. A su puerta.»
 */
defined( 'ABSPATH' ) || exit;
$steps = bx_lines( bx_text( 'journey_steps' ), 2 );
?>
<section class="bg-brand-blue text-white">
	<div class="mx-auto grid max-w-6xl gap-12 px-6 py-[60px] lg:grid-cols-2 lg:gap-[90px] lg:py-[90px]">
		<div class="flex flex-col lg:sticky lg:top-[135px] lg:self-start">
			<span class="mb-5 block text-[13px] font-medium text-brand-gold">Así de cerca</span>
			<h2 class="mb-3 text-[40px] font-bold tracking-[-0.048em] text-white lg:text-[52px]">De tus manos.<br>A su puerta.</h2>
			<p class="mb-2 max-w-[390px] text-[16px] text-white/85">Un recorrido claro, desde la primera pregunta hasta la entrega. Nosotros te acompañamos en cada paso.</p>
			<figure class="relative my-6 aspect-[4/3] w-full max-w-[520px] overflow-hidden rounded-[28px] shadow-[0_30px_60px_-20px_rgba(0,0,0,0.55)] ring-1 ring-white/10">
				<?php bx_brand_img( 'journey_image', 'absolute inset-0 size-full object-cover', 'Boxy entrega un paquete a Boxella en la puerta de su casa, siguiendo una ruta dorada', 'loading="lazy"' ); ?>
			</figure>
			<?php bx_btn( 'Ver servicios', '/servicios', 'outline', false, 'mt-4 w-fit border-white/40 bg-transparent text-white hover:bg-white/10 hover:text-white' ); ?>
		</div>
		<div class="pt-4 lg:pt-[60px]">
			<?php foreach ( $steps as $i => $s ) : ?>
				<article class="flex gap-6 border-t border-white/20 py-6 first:border-t-0 lg:py-6">
					<span class="pt-1 text-sm text-brand-gold">0<?php echo (int) $i + 1; ?></span>
					<div><h3 class="mb-2 text-[22px] font-semibold text-white lg:text-[26px]"><?php echo esc_html( $s[0] ); ?></h3><p class="text-[15px] text-white/80"><?php echo esc_html( $s[1] ); ?></p></div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
