<?php
/**
 * Servicios: tarjetas apiladas con ilustración.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$themes = array(
	array( 'card' => 'bg-[#04102e] text-white', 'title' => 'text-white', 'body' => 'text-white/70', 'kicker' => 'text-brand-gold', 'icon' => 'bg-white/10 text-brand-gold', 'primary' => 'gold', 'secondary' => 'outline-dark' ),
	array( 'card' => 'bg-[#f2f4fa] text-brand-blue', 'title' => 'text-brand-blue', 'body' => 'text-brand-blue/70', 'kicker' => 'text-brand-blue/60', 'icon' => 'bg-white text-brand-blue', 'primary' => 'blue', 'secondary' => 'outline-white' ),
	array( 'card' => 'bg-brand-blue text-white', 'title' => 'text-white', 'body' => 'text-white/75', 'kicker' => 'text-brand-gold', 'icon' => 'bg-white/10 text-brand-gold', 'primary' => 'gold', 'secondary' => 'outline-dark' ),
	array( 'card' => 'bg-brand-gold text-brand-blue', 'title' => 'text-brand-blue', 'body' => 'text-brand-blue/75', 'kicker' => 'text-brand-blue/70', 'icon' => 'bg-white/50 text-brand-blue', 'primary' => 'blue', 'secondary' => 'outline-glass' ),
);
$secondary = array(
	'outline-dark'  => 'border border-white/30 bg-white/5 text-white hover:bg-white/15 hover:text-white',
	'outline-white' => 'border border-brand-blue/25 bg-white text-brand-blue hover:bg-white/70',
	'outline-glass' => 'border border-brand-blue/30 bg-white/40 text-brand-blue hover:bg-white/60',
);
$services = get_posts( array( 'post_type' => 'bx_servicio', 'posts_per_page' => 20, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$count    = count( $services );
?>
<ol data-bx-stack class="mx-auto flex max-w-6xl flex-col gap-[12vh] px-4 pb-[14vh] sm:px-6">
	<?php foreach ( $services as $i => $s ) :
		$t = $themes[ $i % 4 ];
		?>
		<li data-stack-item class="sticky" style="top:calc(var(--stack-top) + <?php echo (int) ( $i * 16 ); ?>px)">
			<article data-stack-card class="relative grid origin-top overflow-hidden rounded-[28px] shadow-[0_-12px_40px_rgba(4,16,46,0.18)] will-change-transform lg:min-h-[min(68vh,560px)] lg:grid-cols-[1fr_1.05fr] <?php echo esc_attr( $t['card'] ); ?>">
				<div class="relative z-[1] flex flex-col justify-center gap-4 p-6 sm:gap-5 sm:p-10 lg:p-14">
					<div class="flex items-center gap-4">
						<span class="grid size-12 place-items-center rounded-2xl <?php echo esc_attr( $t['icon'] ); ?>"><?php echo bx_icon( bx_meta( $s->ID, 'icon', 'package' ), 'size-6' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="text-xs font-semibold uppercase tracking-[0.2em] <?php echo esc_attr( $t['kicker'] ); ?>"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) . ' / ' . str_pad( (string) $count, 2, '0', STR_PAD_LEFT ) ); ?></span>
					</div>
					<h2 class="text-[32px] font-bold leading-[1.05] tracking-[-0.045em] sm:text-[44px] lg:text-[52px] <?php echo esc_attr( $t['title'] ); ?>"><?php echo esc_html( get_the_title( $s ) ); ?></h2>
					<p class="text-base font-semibold sm:text-lg <?php echo esc_attr( $t['kicker'] ); ?>"><?php echo esc_html( bx_meta( $s->ID, 'tag' ) ); ?></p>
					<p class="max-w-[460px] text-sm leading-[1.7] sm:text-[15px] sm:leading-[1.75] <?php echo esc_attr( $t['body'] ); ?>"><?php echo esc_html( $s->post_excerpt ); ?></p>
					<div class="mt-2 flex flex-wrap gap-3">
						<?php
						$u = bx_service_url( $s );
						printf( '<a href="%s" class="%s"%s>Consultar%s</a>', esc_url( $u ), esc_attr( bx_btn_classes( $t['primary'] ) ), bx_link_attrs( $u ), bx_icon( 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						printf( '<a href="%s" class="%s">Cotizar envío</a>', esc_url( bx_url( '/cotizar' ) ), esc_attr( BX_BTN_BASE . ' ' . $secondary[ $t['secondary'] ] ) );
						?>
					</div>
				</div>
				<div class="relative order-first aspect-[16/9] overflow-hidden sm:aspect-[4/3] lg:order-none lg:aspect-auto">
					<div data-stack-art class="absolute inset-0 will-change-transform">
						<?php
						$thumb = get_post_thumbnail_id( $s );
						if ( $thumb ) {
							echo wp_get_attachment_image( $thumb, 'full', false, array( 'class' => 'absolute inset-0 size-full object-cover', 'alt' => '', 'sizes' => '(min-width: 1024px) 560px, 100vw', 'loading' => $i < 1 ? 'eager' : 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
				</div>
				<div data-stack-shade aria-hidden="true" class="pointer-events-none absolute inset-0 z-[2] bg-[#04102e] opacity-0"></div>
			</article>
		</li>
	<?php endforeach; ?>
</ol>
<?php
bx_final_cta();
get_footer();
