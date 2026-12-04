<?php
/**
 * «Menos dudas. Más tranquilidad.»
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="mx-auto grid max-w-6xl gap-14 px-6 py-[66px] sm:py-20 lg:grid-cols-2 lg:gap-[100px] lg:py-[110px]">
	<?php bx_reveal( 0, 'flex flex-col gap-3' ); ?>
		<span class="text-[13px] font-medium text-brand-blue">Antes de enviar</span>
		<h2 class="text-[35px] font-bold tracking-[-0.048em] text-brand-blue lg:text-[49px]">Menos dudas.<br>Más tranquilidad.</h2>
		<p class="max-w-md text-[15px] text-brand-blue/70">Respuestas para dar el primer paso.</p>
		<?php bx_btn( 'Ir al centro de ayuda', '/ayuda', 'outline', false, 'mt-2 w-fit' ); ?>
	<?php bx_reveal_end(); ?>
	<?php bx_reveal( 120, 'flex flex-col divide-y divide-brand-line border-y border-brand-line' ); ?>
		<?php bx_faq_details( array( 'key' => 'in_home' ), 'py-[23px]' ); ?>
	<?php bx_reveal_end(); ?>
</section>
