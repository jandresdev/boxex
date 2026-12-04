<?php
/**
 * Carrusel 3D de servicios (inicio).
 */
defined( 'ABSPATH' ) || exit;
$services = get_posts( array( 'post_type' => 'bx_servicio', 'posts_per_page' => 20, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
if ( ! $services ) {
	return;
}
?>
<section class="mx-auto max-w-6xl overflow-x-hidden px-6 py-[66px] sm:py-20 lg:py-[110px]">
	<?php bx_reveal( 0, 'mb-12 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between' ); ?>
		<div>
			<span class="mb-5 block text-[13px] font-medium text-brand-blue">Encuentra tu forma de enviar</span>
			<h2 class="text-[35px] font-bold tracking-[-0.048em] text-brand-blue lg:text-[49px]">Para cada conexión,<br>una solución.</h2>
		</div>
		<p class="max-w-[390px] text-[15px] text-brand-blue/70 lg:text-base">De una compra online a una caja para tu familia.<br>Arrastra o usa las flechas para ver cada una.</p>
	<?php bx_reveal_end(); ?>
	<?php bx_reveal( 100 ); ?>
		<div data-bx-coverflow role="region" aria-roledescription="carrusel" aria-label="Servicios de Boxex" class="relative w-full" tabindex="-1">
			<div data-stage tabindex="0" class="relative flex h-[370px] w-full cursor-grab touch-pan-y items-center justify-center outline-none [perspective:1800px] active:cursor-grabbing sm:h-[410px]">
				<?php foreach ( $services as $i => $s ) : ?>
					<div data-card class="absolute left-1/2 top-1/2" <?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>>
						<a href="<?php echo esc_url( bx_service_url( $s ) ); ?>" draggable="false" aria-label="<?php echo esc_attr( get_the_title( $s ) . ': conoce el servicio' ); ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>" class="group flex h-full cursor-pointer select-none flex-col items-start rounded-2xl border border-white/60 bg-white/85 p-7 shadow-[0_15px_30px_rgba(1,22,137,0.12)] backdrop-blur-xl transition-shadow data-[center=true]:shadow-[0_30px_60px_-10px_rgba(1,22,137,0.28)] data-[center=true]:hover:shadow-[0_35px_70px_-10px_rgba(1,22,137,0.35)]">
							<div class="mb-5 flex size-12 items-center justify-center rounded-xl bg-brand-soft-gold text-brand-blue"><?php echo bx_icon( bx_meta( $s->ID, 'icon', 'package' ), 'size-[22px]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<h3 class="mb-2 min-h-[58px] text-xl font-semibold text-brand-blue"><?php echo esc_html( get_the_title( $s ) ); ?></h3>
							<p class="mb-5 text-sm leading-[1.6] text-brand-blue/70"><?php echo esc_html( $s->post_excerpt ); ?></p>
							<span class="mt-auto flex items-center gap-4 text-xs font-semibold text-brand-blue transition-[gap] duration-200 group-hover:gap-6">Conoce el servicio <?php echo bx_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="mt-6 flex items-center justify-center gap-6">
				<button type="button" data-prev aria-label="Servicio anterior" class="flex size-11 cursor-pointer items-center justify-center rounded-full border border-brand-line bg-white/80 text-brand-blue backdrop-blur transition-colors hover:bg-brand-pale"><?php echo bx_icon( 'chevron-left', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				<div class="flex gap-2">
					<?php foreach ( $services as $i => $s ) : ?>
						<button type="button" data-dot aria-label="<?php echo esc_attr( 'Ir a ' . get_the_title( $s ) ); ?>" class="size-2.5 cursor-pointer rounded-full bg-brand-blue/25 transition-all hover:bg-brand-blue/50 aria-[current=true]:w-6 aria-[current=true]:bg-brand-blue"></button>
					<?php endforeach; ?>
				</div>
				<button type="button" data-next aria-label="Servicio siguiente" class="flex size-11 cursor-pointer items-center justify-center rounded-full border border-brand-line bg-white/80 text-brand-blue backdrop-blur transition-colors hover:bg-brand-pale"><?php echo bx_icon( 'chevron-right', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</div>
		</div>
	<?php bx_reveal_end(); ?>
</section>
