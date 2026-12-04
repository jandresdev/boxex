<?php
/**
 * Ficha de un servicio (/servicios/{slug}/).
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id  = get_the_ID();
	$tag = bx_meta( $id, 'tag' );
	bx_hero( bx_hero_of( 'servicios', array(
		'kicker' => 'Servicios / ' . get_the_title(),
		'title'  => $tag ? $tag : get_the_title(),
		'desc'   => get_the_excerpt(),
		'hl'     => array(),
		'flush'  => false,
		'a1'     => array( 'Cotizar mi envío', '/cotizar' ),
		'a2'     => array( 'Rastrear envío', '/rastreo' ),
	) ) );
	$cta_label = bx_meta( $id, 'cta_label', 'Cotizar mi envío' );
	$cta_url   = bx_meta( $id, 'cta_url', '/cotizar' );
	?>
	<section class="mx-auto grid max-w-6xl gap-10 px-6 pb-20 lg:grid-cols-2">
		<div class="rounded-xl bg-brand-pale p-8">
			<div class="mb-5 flex size-12 items-center justify-center rounded-xl bg-brand-soft-gold text-brand-blue"><?php echo bx_icon( bx_meta( $id, 'icon', 'package' ), 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<h2 class="mb-4 text-2xl font-semibold text-brand-blue"><?php the_title(); ?></h2>
			<div class="bx-prose mb-8"><?php the_content(); ?></div>
			<?php bx_btn( $cta_label, $cta_url, 'blue', true ); ?>
		</div>
		<aside class="rounded-xl border border-brand-line p-8">
			<h2 class="mb-3 text-lg font-semibold text-brand-blue">Antes de cotizar</h2>
			<p class="mb-3 text-sm text-brand-blue/70">Ten a mano estos datos:</p>
			<ul class="mb-5 list-disc space-y-2 pl-5 text-sm text-brand-blue/70"><li>Ciudad de origen y destino</li><li>Contenido del envío</li><li>Peso y medidas</li><li>Cantidad de cajas o paquetes</li></ul>
			<p class="mb-5 text-sm text-brand-blue/70">El equipo confirma el costo y el tiempo estimado según tu caso.</p>
			<?php bx_btn( 'Preparar cotización', '/cotizar', 'outline' ); ?>
		</aside>
	</section>
	<?php
	bx_final_cta();
endwhile;
get_footer();
