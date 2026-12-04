<?php
/**
 * Sobre Boxex: el texto principal se edita en el contenido de la página.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
?>
<section class="mx-auto grid max-w-6xl gap-10 px-6 pb-20 lg:grid-cols-2">
	<div class="bx-prose">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</div>
	<aside class="rounded-xl border border-brand-line p-8">
		<h2 class="mb-3 text-lg font-semibold text-brand-blue">Familias y negocios</h2>
		<p class="mb-5 text-sm text-brand-blue/70">Un regalo para alguien cercano. Una compra online. Productos para un emprendimiento. El equipo te orienta para preparar tu envío.</p>
		<?php bx_btn( 'Conoce nuestros servicios', '/servicios', 'outline' ); ?>
	</aside>
</section>
<?php
get_footer();
