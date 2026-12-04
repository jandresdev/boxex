<?php
/**
 * Ficha de un país (/destinos/{pais}/).
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id    = get_the_ID();
	$name  = get_the_title();
	$modes = array_values( array_filter( array_map( 'trim', explode( ',', (string) bx_meta( $id, 'modes' ) ) ) ) );
	$thumb = get_post_thumbnail_id( $id );
	$over  = array( 'kicker' => 'Destinos / ' . $name, 'title' => 'Estados Unidos → ' . $name, 'desc' => 'Tu siguiente conexión empieza aquí.', 'hl' => array(), 'flush' => false );
	if ( $thumb ) {
		$over['image'] = $thumb;
	}
	bx_hero( bx_hero_of( 'destinos', $over ) );
	?>
	<section class="mx-auto grid max-w-6xl gap-10 px-6 pb-20 lg:grid-cols-2">
		<div class="rounded-xl bg-brand-pale p-8">
			<h2 class="mb-5 text-2xl font-semibold text-brand-blue">Opciones para <?php echo esc_html( $name ); ?></h2>
			<div class="mb-6 flex flex-wrap gap-3">
				<?php foreach ( $modes as $m ) : ?>
					<div class="flex items-center gap-2 rounded-md bg-white px-3 py-3 text-sm text-brand-blue"><?php echo bx_icon( 'check', 'size-4 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $m ); ?></div>
				<?php endforeach; ?>
			</div>
			<?php if ( trim( get_the_content() ) ) : ?><div class="bx-prose mb-6"><?php the_content(); ?></div><?php else : ?>
				<p class="mb-6 text-sm text-brand-blue/70">Prepara la ciudad de entrega, el contenido, el peso y las dimensiones. El equipo de Boxex te orienta sobre la opción para tu paquete.</p>
			<?php endif; ?>
			<?php bx_btn( 'Cotizar a ' . $name, '/cotizar?destino=' . get_post_field( 'post_name', $id ), 'blue' ); ?>
		</div>
		<aside class="rounded-xl border border-brand-line p-8">
			<h2 class="mb-3 text-lg font-semibold text-brand-blue">Confirma antes de enviar</h2>
			<ul class="mb-5 list-disc space-y-2 pl-5 text-sm text-brand-blue/70"><li>Cobertura en la ciudad de destino</li><li>Tarifa y cargos aplicables</li><li>Documentos y restricciones</li><li>Tiempo estimado de entrega</li></ul>
			<a href="<?php echo esc_url( bx_url( '/condiciones' ) ); ?>" class="text-sm font-semibold text-brand-blue underline">Consultar condiciones</a>
		</aside>
	</section>
	<?php
	bx_final_cta();
endwhile;
get_footer();
