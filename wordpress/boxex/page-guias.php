<?php
/**
 * Guías para comprar y enviar.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
$guides = array(
	array( 'Cómo preparar tu primer envío', 'Una guía antes de entregar tu paquete.' ),
	array( 'Cómo usar tu casillero en Estados Unidos', 'Del registro a la prealerta de tu compra.' ),
);
?>
<section class="mx-auto grid max-w-6xl gap-6 px-6 pb-20 sm:grid-cols-2">
	<?php foreach ( $guides as $g ) : ?>
		<article class="rounded-xl border border-white/60 bg-white/70 p-8 backdrop-blur-lg">
			<h2 class="mb-2 text-xl font-semibold text-brand-blue"><?php echo esc_html( $g[0] ); ?></h2>
			<p class="mb-5 text-sm text-brand-blue/70"><?php echo esc_html( $g[1] ); ?></p>
			<?php bx_btn( 'Leer guía', '/ayuda', 'outline' ); ?>
		</article>
	<?php endforeach; ?>
</section>
<?php
get_footer();
