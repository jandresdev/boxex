<?php
/**
 * Destinos con filtro por modalidad.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
$dest  = bx_destinos();
$modes = array( 'Aéreo', 'Marítimo', 'Marítimo express', 'Terrestre' );
?>
<section class="mx-auto max-w-6xl px-6 pb-20" data-bx-destinos>
	<div class="mb-8 flex flex-wrap gap-3" role="group" aria-label="Filtrar por modalidad">
		<?php foreach ( array_merge( array( 'Todos' ), $modes ) as $i => $m ) : ?>
			<button type="button" data-mode="<?php echo esc_attr( $m ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" class="min-h-[44px] cursor-pointer rounded-full border border-brand-line bg-white/70 px-5 text-sm font-medium text-brand-blue backdrop-blur transition-colors hover:bg-brand-pale aria-pressed:border-brand-blue aria-pressed:bg-brand-blue aria-pressed:text-white"><?php echo esc_html( $m ); ?></button>
		<?php endforeach; ?>
	</div>
	<div data-list class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
		<?php foreach ( $dest as $d ) {
			bx_destination_card( $d );
		} ?>
	</div>
	<p data-empty hidden class="py-10 text-sm text-brand-blue/60">No hay destinos con esa modalidad todavía.</p>
	<p class="mt-8 text-xs text-brand-blue/50">La modalidad disponible no implica un plazo ni una tarifa fija. Confirma las condiciones de tu envío antes de despacharlo.</p>
</section>
<?php
bx_final_cta();
get_footer();
