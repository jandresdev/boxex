<?php
/**
 * Aspectos legales: documentos con búsqueda, filtros, vista previa y descarga.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
if ( function_exists( 'bxi_notice' ) ) {
	bxi_notice();
}

$cats = array(
	'postal'       => array( 'Normatividad postal', 'Leyes, resoluciones y reportes del servicio postal en Colombia.' ),
	'usuarios'     => array( 'Información para usuarios', 'Contrato, derechos, datos personales y normas de importación.' ),
	'cumplimiento' => array( 'Cumplimiento y ética', 'Manuales de prevención de riesgos y transparencia empresarial.' ),
);
$docs = get_posts( array( 'post_type' => 'bx_documento', 'posts_per_page' => 100, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$docs = array_values( array_filter( $docs, static fn( $d ) => bx_pdf_url( bx_meta( $d->ID, 'file' ) ) ) );
$count = static function ( $c ) use ( $docs ) {
	return 'all' === $c ? count( $docs ) : count( array_filter( $docs, static fn( $d ) => bx_meta( $d->ID, 'category' ) === $c ) );
};
?>
<section aria-label="Categorías" class="bg-[#04102e]">
	<ul class="mx-auto grid max-w-6xl gap-4 px-6 py-12 md:grid-cols-3">
		<?php $i = 0; foreach ( $cats as $c ) : ?>
			<?php bx_reveal( $i++ * 70, 'h-full', 'li' ); ?>
				<div class="h-full rounded-2xl border border-white/15 bg-white/5 p-6 text-white"><strong class="text-[18px]"><?php echo esc_html( $c[0] ); ?></strong><p class="mt-1.5 text-[14px] leading-[1.6] text-white/65"><?php echo esc_html( $c[1] ); ?></p></div>
			<?php bx_reveal_end( 'li' ); ?>
		<?php endforeach; ?>
	</ul>
</section>

<section id="documentos" class="mx-auto max-w-6xl scroll-mt-28 px-6 py-20 lg:py-28" data-bx-legal>
	<?php bx_reveal( 0, 'mb-10 max-w-2xl' ); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Documentos</span>
		<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[46px]">Todo en un solo lugar.</h2>
		<p class="text-[15px] leading-[1.75] text-brand-blue/70">Busca por tema, previsualiza el PDF sin salir de la página o descárgalo.</p>
	<?php bx_reveal_end(); ?>

	<div class="mb-10 grid gap-5 lg:grid-cols-[1fr_auto] lg:items-center">
		<div class="relative">
			<?php echo bx_icon( 'search', 'pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-brand-blue/45' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<input type="search" data-search placeholder="Buscar un documento: datos personales, contrato, SAGRILAFT…" aria-label="Buscar documentos legales" class="w-full rounded-full border border-brand-line bg-white py-3.5 pl-11 pr-11 text-[15px] text-brand-blue placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none">
			<button type="button" data-clear hidden aria-label="Borrar búsqueda" class="absolute right-3 top-1/2 grid size-7 -translate-y-1/2 cursor-pointer place-items-center rounded-full text-brand-blue/50 hover:bg-brand-pale"><?php echo bx_icon( 'x', 'size-4' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>
		<div role="group" aria-label="Filtrar por categoría" class="-mx-6 flex gap-2 overflow-x-auto px-6 pb-1 [scrollbar-width:none] lg:mx-0 lg:px-0 [&::-webkit-scrollbar]:hidden">
			<button type="button" data-cat="all" aria-pressed="true" class="shrink-0 cursor-pointer whitespace-nowrap rounded-full bg-brand-pale px-4 py-2.5 text-[13px] font-semibold text-brand-blue/75 transition-colors hover:bg-brand-soft-gold aria-pressed:bg-brand-blue aria-pressed:text-white">Todos <span class="opacity-60"><?php echo (int) $count( 'all' ); ?></span></button>
			<?php foreach ( $cats as $k => $c ) : ?>
				<button type="button" data-cat="<?php echo esc_attr( $k ); ?>" aria-pressed="false" class="shrink-0 cursor-pointer whitespace-nowrap rounded-full bg-brand-pale px-4 py-2.5 text-[13px] font-semibold text-brand-blue/75 transition-colors hover:bg-brand-soft-gold aria-pressed:bg-brand-blue aria-pressed:text-white"><?php echo esc_html( $c[0] ); ?> <span class="opacity-60"><?php echo (int) $count( $k ); ?></span></button>
			<?php endforeach; ?>
		</div>
	</div>

	<p role="status" data-status class="mb-6 text-sm text-brand-blue/65"><?php echo (int) count( $docs ); ?> documentos.</p>
	<ul class="grid gap-5 md:grid-cols-2" data-list>
		<?php foreach ( $docs as $d ) :
			$cat  = bx_meta( $d->ID, 'category' );
			$file = bx_pdf_url( bx_meta( $d->ID, 'file' ) );
			$text = bx_norm( $d->post_title . ' ' . $d->post_excerpt . ' ' . bx_meta( $d->ID, 'meta' ) . ' ' . bx_meta( $d->ID, 'keywords' ) );
			?>
			<li data-doc data-cat="<?php echo esc_attr( $cat ); ?>" data-text="<?php echo esc_attr( $text ); ?>" class="group flex flex-col rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_40px_rgba(1,22,137,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_55px_rgba(1,22,137,0.12)]">
				<div class="mb-4 flex items-start gap-4">
					<span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand-soft-gold text-brand-blue transition-transform duration-300 group-hover:-rotate-3 group-hover:scale-110"><?php echo bx_icon( 'file-text', 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<div><span class="text-[11px] font-bold uppercase tracking-[0.14em] text-brand-gold"><?php echo esc_html( $cats[ $cat ][0] ?? '' ); ?></span><h3 class="mt-1 text-[17px] font-semibold leading-snug text-brand-blue"><?php echo esc_html( get_the_title( $d ) ); ?></h3></div>
				</div>
				<p class="mb-3 text-sm leading-[1.7] text-brand-blue/70"><?php echo esc_html( $d->post_excerpt ); ?></p>
				<p class="mb-5 text-[12px] text-brand-blue/50"><?php echo esc_html( bx_meta( $d->ID, 'meta' ) ); ?> · PDF · <?php echo esc_html( bx_file_size( bx_meta( $d->ID, 'file' ) ) ); ?></p>
				<div class="mt-auto flex flex-wrap gap-2">
					<button type="button" data-preview="<?php echo esc_url( $file ); ?>" data-title="<?php echo esc_attr( get_the_title( $d ) ); ?>" class="hidden cursor-pointer items-center gap-2 rounded-full bg-brand-blue px-4 py-2 text-[13px] font-semibold text-white hover:bg-brand-blue/90 md:inline-flex"><?php echo bx_icon( 'eye' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Vista previa</button>
					<a href="<?php echo esc_url( $file ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-brand-blue px-4 py-2 text-[13px] font-semibold text-white hover:bg-brand-blue/90 md:hidden"><?php echo bx_icon( 'external-link' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Abrir</a>
					<a href="<?php echo esc_url( $file ); ?>" download class="inline-flex items-center gap-2 rounded-full border border-brand-line px-4 py-2 text-[13px] font-semibold text-brand-blue hover:bg-brand-pale"><?php echo bx_icon( 'download' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Descargar</a>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>

	<dialog data-dialog aria-label="Vista previa del documento" class="bx-dialog m-auto h-[88vh] w-[min(1000px,94vw)] overflow-hidden rounded-2xl border-0 bg-white p-0 shadow-[0_40px_100px_rgba(0,0,0,0.5)]">
		<div class="flex h-full flex-col">
			<div class="flex items-center justify-between gap-4 border-b border-brand-line px-5 py-3">
				<strong data-dialog-title class="truncate text-sm text-brand-blue"></strong>
				<div class="flex shrink-0 items-center gap-2">
					<a data-dialog-open href="#" target="_blank" rel="noopener noreferrer" class="hidden items-center gap-1.5 text-[13px] font-semibold text-brand-blue underline sm:inline-flex">Abrir en pestaña nueva <?php echo bx_icon( 'external-link', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<button type="button" data-dialog-close aria-label="Cerrar vista previa" class="grid size-9 cursor-pointer place-items-center rounded-full bg-brand-pale text-brand-blue hover:bg-brand-soft-gold"><?php echo bx_icon( 'x', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				</div>
			</div>
			<iframe data-dialog-frame title="Vista previa del documento" class="w-full flex-1 border-0"></iframe>
		</div>
	</dialog>
</section>
<?php
bx_final_cta();
get_footer();
