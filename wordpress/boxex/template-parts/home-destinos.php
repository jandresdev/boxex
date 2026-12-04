<?php
/**
 * «La distancia cambia. El vínculo se queda.»
 */
defined( 'ABSPATH' ) || exit;
$dest = bx_destinos();
?>
<section class="mx-auto max-w-6xl px-6 py-[66px] sm:py-20 lg:py-[110px]">
	<?php bx_reveal( 0, 'mb-12 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between' ); ?>
		<div>
			<span class="mb-5 block text-[13px] font-medium text-brand-blue">Nuestros destinos</span>
			<h2 class="text-[35px] font-bold tracking-[-0.048em] text-brand-blue lg:text-[49px]">La distancia cambia.<br>El vínculo se queda.</h2>
		</div>
		<p class="max-w-[390px] text-[15px] text-brand-blue/70 lg:text-base"><?php echo (int) count( $dest ); ?> destinos desde Estados Unidos.<br>Consulta las modalidades para cada país.</p>
	<?php bx_reveal_end(); ?>
	<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
		<?php foreach ( $dest as $i => $d ) : ?>
			<?php bx_reveal( ( $i % 6 ) * 60 ); bx_destination_card( $d ); bx_reveal_end(); ?>
		<?php endforeach; ?>
	</div>
</section>
