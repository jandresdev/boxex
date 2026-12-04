<?php
/**
 * Rastreo: formulario que continúa al sistema oficial de seguimiento.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
?>
<section class="mx-auto grid max-w-6xl gap-10 px-6 pb-20 lg:grid-cols-2">
	<form action="https://boxexpress.com/rastreo" method="get" class="rounded-xl border border-white/60 bg-white/70 p-8 backdrop-blur-lg">
		<label class="block text-sm font-semibold text-brand-blue" for="nrogui">Número de guía Boxex
			<input id="nrogui" name="nrogui" required pattern="[A-Za-z0-9\-]{3,40}" minlength="3" maxlength="40" placeholder="Escribe tu guía" aria-describedby="tracking-help" class="mt-2 block w-full rounded-md border border-brand-line bg-white/80 px-4 py-3 text-[15px] text-brand-blue placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none">
		</label>
		<p id="tracking-help" class="mb-6 mt-2 text-xs text-brand-blue/60">Encontrarás la guía en la información de tu envío. No es necesariamente el tracking de la tienda.</p>
		<button type="submit" class="<?php echo esc_attr( bx_btn_classes( 'blue' ) ); ?>">Consultar en Boxex →</button>
		<p class="mt-3 text-xs text-brand-blue/50">Continuarás al sistema oficial de seguimiento de Boxex.</p>
	</form>
	<aside class="rounded-xl border border-brand-line p-8">
		<h2 class="mb-3 text-lg font-semibold text-brand-blue">¿No encuentras tu guía?</h2>
		<p class="mb-5 text-sm text-brand-blue/70">Revisa la confirmación de tu envío o accede a tu casillero. El equipo puede orientarte si necesitas ayuda.</p>
		<?php bx_btn( 'Entrar a mi casillero', 'https://clientes.boxexpress.com/app/', 'outline', false, 'mb-4' ); ?>
		<a href="<?php echo esc_url( bx_url( '/ayuda#contacto' ) ); ?>" class="block text-sm font-semibold text-brand-blue underline">Contactar al equipo</a>
	</aside>
</section>
<?php
get_footer();
