<?php
/**
 * Condiciones y restricciones: límites clave y condiciones por categoría (buscables).
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();
if ( function_exists( 'bxi_notice' ) ) {
	bxi_notice();
}

$facts = bx_lines( bx_text( 'quick_facts' ), 2 );
$terms = get_terms( array( 'taxonomy' => 'bx_cond_cat', 'hide_empty' => true ) );
usort( $terms, static fn( $a, $b ) => (int) get_term_meta( $a->term_id, 'bx_order', true ) <=> (int) get_term_meta( $b->term_id, 'bx_order', true ) );
$contract = bxc_seed_find( 'documento:contrato', 'bx_documento' );
$contract_url = $contract ? bx_pdf_url( bx_meta( $contract, 'file' ) ) : '';
?>
<?php if ( $facts ) : ?>
<section aria-label="Límites del envío courier a Colombia" class="bg-[#04102e]">
	<div class="mx-auto max-w-6xl px-6 py-14 lg:py-16">
		<?php bx_reveal( 0, 'mb-8 max-w-2xl text-white' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Lo esencial en 10 segundos</span>
			<h2 class="mt-2 text-[28px] font-bold leading-[1.1] tracking-[-0.04em] lg:text-[36px]">Límites del envío courier a Colombia.</h2>
		<?php bx_reveal_end(); ?>
		<ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $facts as $i => $f ) : ?>
				<?php bx_reveal( $i * 70, 'h-full', 'li' ); ?>
					<div class="h-full rounded-2xl border border-white/15 bg-white/5 p-6 text-white"><strong class="block text-[34px] font-bold leading-none tracking-[-0.04em] text-brand-gold"><?php echo esc_html( $f[0] ); ?></strong><span class="mt-3 block text-[15px] font-semibold leading-snug"><?php echo esc_html( $f[1] ); ?></span><?php if ( ! empty( $f[2] ) ) : ?><span class="mt-1 block text-[13px] text-white/60"><?php echo esc_html( $f[2] ); ?></span><?php endif; ?></div>
				<?php bx_reveal_end( 'li' ); ?>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<section id="condiciones" class="mx-auto max-w-6xl scroll-mt-28 px-6 py-20 lg:py-28">
	<div data-bx-conditions class="grid grid-cols-[minmax(0,1fr)] gap-8 lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-12">
		<aside class="min-w-0 lg:sticky lg:top-36 lg:self-start">
			<div class="relative mb-4">
				<?php echo bx_icon( 'search', 'pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-brand-blue/45' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<input type="search" data-search placeholder="Buscar: seguro, peso, impuestos…" aria-label="Buscar en las condiciones" class="w-full rounded-full border border-brand-line bg-white py-3 pl-10 pr-10 text-sm text-brand-blue placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none">
				<button type="button" data-clear hidden aria-label="Borrar búsqueda" class="absolute right-3 top-1/2 grid size-6 -translate-y-1/2 cursor-pointer place-items-center rounded-full text-brand-blue/50 hover:bg-brand-pale"><?php echo bx_icon( 'x', 'size-4' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</div>
			<nav aria-label="Categorías" class="-mx-6 flex gap-2 overflow-x-auto px-6 pb-2 [scrollbar-width:none] lg:mx-0 lg:flex-col lg:gap-1 lg:overflow-visible lg:px-0 [&::-webkit-scrollbar]:hidden">
				<?php foreach ( $terms as $i => $t ) : ?>
					<a href="#cat-<?php echo esc_attr( $t->slug ); ?>" data-cat-link="<?php echo esc_attr( $t->slug ); ?>" class="shrink-0 whitespace-nowrap rounded-full bg-brand-pale px-4 py-2 text-[13px] font-semibold text-brand-blue/75 transition-colors hover:bg-brand-soft-gold aria-[current=true]:bg-brand-blue aria-[current=true]:text-white lg:rounded-xl lg:py-2.5"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</nav>
			<button type="button" data-toggle-all class="mt-4 hidden cursor-pointer text-[13px] font-semibold text-brand-blue underline underline-offset-2 lg:block">Expandir todo</button>
		</aside>

		<div class="grid gap-14">
			<p data-status role="status" hidden class="text-sm text-brand-blue/70"></p>
			<?php foreach ( $terms as $t ) :
				$items = get_posts( array( 'post_type' => 'bx_condicion', 'posts_per_page' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC', 'tax_query' => array( array( 'taxonomy' => 'bx_cond_cat', 'terms' => $t->term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
				?>
				<section id="cat-<?php echo esc_attr( $t->slug ); ?>" data-cat="<?php echo esc_attr( $t->slug ); ?>" aria-labelledby="h-<?php echo esc_attr( $t->slug ); ?>" class="scroll-mt-40">
					<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold"><?php echo esc_html( $t->description ); ?></span>
					<h2 id="h-<?php echo esc_attr( $t->slug ); ?>" class="mb-6 mt-2 text-[28px] font-bold leading-[1.1] tracking-[-0.04em] text-brand-blue lg:text-[36px]"><?php echo esc_html( $t->name ); ?></h2>
					<div class="grid gap-3">
						<?php foreach ( $items as $n => $it ) :
							$open = 'condiciones-courier' === $it->post_name;
							$body = apply_filters( 'the_content', $it->post_content );
							?>
							<article data-item data-text="<?php echo esc_attr( bx_norm( $it->post_title . ' ' . wp_strip_all_tags( $it->post_content ) ) ); ?>" class="overflow-hidden rounded-2xl border border-brand-line bg-white shadow-[0_15px_40px_rgba(1,22,137,0.05)] transition-shadow hover:shadow-[0_20px_50px_rgba(1,22,137,0.1)]">
								<h3><button type="button" data-acc aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="cond-<?php echo (int) $it->ID; ?>" class="flex w-full cursor-pointer items-center justify-between gap-4 p-5 text-left sm:p-6"><span class="text-[16px] font-semibold leading-snug text-brand-blue sm:text-[18px]"><?php echo esc_html( get_the_title( $it ) ); ?></span><?php echo bx_icon( 'chevron-down', 'size-5 shrink-0 text-brand-gold transition-transform duration-300 group-aria-expanded:rotate-180 [[aria-expanded=true]_&]:rotate-180' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button></h3>
								<div id="cond-<?php echo (int) $it->ID; ?>" data-panel class="grid transition-[grid-template-rows] duration-300 ease-out motion-reduce:transition-none <?php echo $open ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'; ?>">
									<div class="overflow-hidden"><div class="bx-prose px-5 pb-6 sm:px-6"<?php echo $open ? '' : ' inert'; ?>><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput ?></div></div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="bg-brand-pale/60">
	<div class="mx-auto flex max-w-6xl flex-col gap-6 px-6 py-14 lg:flex-row lg:items-center lg:justify-between lg:py-16">
		<div class="max-w-xl">
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Documentos oficiales</span>
			<h2 class="mt-2 text-[26px] font-bold leading-[1.15] tracking-[-0.04em] text-brand-blue lg:text-[32px]">El contrato y las normas, a un clic.</h2>
			<p class="mt-2 text-[15px] leading-[1.7] text-brand-blue/70">Consulta el contrato de prestación de servicios postales y el resto de la documentación legal de Boxex.</p>
		</div>
		<div class="flex flex-wrap gap-3">
			<?php
			if ( $contract_url ) {
				bx_btn( 'Contrato de servicios (PDF)', $contract_url, 'blue', false, '', 'file-down' );
			}
			bx_btn( 'Aspectos legales', '/legal', 'outline' );
			bx_btn( '¿Dudas? Escríbenos', '/ayuda#contacto', 'outline', false, '', 'message-circle' );
			?>
		</div>
	</div>
</section>
<?php
bx_final_cta();
get_footer();
