<?php
/**
 * Hero del inicio: carrusel de campañas + video de marca.
 */
defined( 'ABSPATH' ) || exit;

$today  = wp_date( 'Y-m-d' );
$slides = get_posts(
	array(
		'post_type'      => 'bx_slide',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
$slides = array_values(
	array_filter(
		$slides,
		static function ( $p ) use ( $today ) {
			$until = bx_meta( $p->ID, 'until' );
			return ! $until || $until >= $today;
		}
	)
);

$video   = trim( (string) bx_opt( 'home_video_url' ) );
if ( ! $video ) {
	$video = (string) wp_get_attachment_url( (int) bx_opt( 'home_video' ) );
}
if ( ! $video ) {
	$video = bxc_media_url( 'video/hero-video.mp4' );
}
$poster  = bx_brand_image_url( 'home_poster' );
$stats   = bx_lines( bx_text( 'home_stats' ), 2 );
$title   = trim( bx_text( 'home_title' ) );
$tw      = preg_split( '/\s+/', $title );
$gold    = array_pop( $tw );
$total   = count( $slides );
$brand_i = $total; // el video de marca va al final y solo entra en rotación si no hay campañas.
?>
<section class="relative isolate min-h-[max(78vh,720px)] overflow-hidden lg:min-h-[86vh]">
<div data-bx-hero data-today="<?php echo esc_attr( $today ); ?>">
	<div class="absolute inset-0" aria-roledescription="carrusel" aria-label="Destacados Boxex">
		<?php foreach ( $slides as $i => $p ) :
			$g     = static fn( $k, $d = '' ) => bx_meta( $p->ID, $k, $d );
			$steps = bx_lines( $g( 'steps' ), 2 );
			$rates = bx_lines( $g( 'rates' ), 2 );
			$img   = get_post_thumbnail_id( $p->ID );
			$alt   = $img ? (string) get_post_meta( $img, '_wp_attachment_image_alt', true ) : '';
			$act   = array();
			if ( $g( 'cta1_label' ) && $g( 'cta1_url' ) ) {
				$act[] = array( $g( 'cta1_label' ), $g( 'cta1_url' ) );
			}
			if ( $g( 'cta2_label' ) && $g( 'cta2_url' ) ) {
				$act[] = array( $g( 'cta2_label' ), $g( 'cta2_url' ) );
			}
			?>
			<div data-slide data-kind="campaign" data-until="<?php echo esc_attr( $g( 'until' ) ); ?>" data-duration="<?php echo esc_attr( (string) max( 3, (float) $g( 'duration', 7 ) ) * 1000 ); ?>" aria-roledescription="diapositiva" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' de ' . $total ); ?>" class="absolute inset-0 overflow-hidden bg-[#04102e] transition-opacity duration-700 ease-out <?php echo 0 === $i ? 'z-[1] opacity-100' : 'pointer-events-none opacity-0'; ?>"<?php echo 0 === $i ? '' : ' inert aria-hidden="true"'; ?>>
				<div aria-hidden="true" class="absolute inset-0 bg-[#0a0524]"></div>
				<div class="absolute inset-x-0 top-0 h-[56%] lg:inset-0 lg:h-full">
					<?php
					$vid = trim( (string) $g( 'video_url' ) );
					if ( ! $vid && $g( 'video' ) ) {
						$vid = (string) wp_get_attachment_url( (int) $g( 'video' ) );
					}
					if ( $img ) {
						echo wp_get_attachment_image( $img, 'full', false, array( 'alt' => $alt, 'sizes' => '100vw', 'class' => 'absolute inset-0 size-full object-cover lg:[object-position:center]', 'style' => 'object-position:' . esc_attr( $g( 'objectpos', '85% center' ) ), 'loading' => 0 === $i ? 'eager' : 'lazy', 'fetchpriority' => 0 === $i ? 'high' : 'low', 'data-op' => $g( 'objectpos', '85% center' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					if ( $vid ) {
						$vposter = $img ? (string) wp_get_attachment_image_url( $img, 'full' ) : '';
						printf(
							'<video muted loop playsinline preload="none" data-slide-video data-src="%1$s"%2$s aria-hidden="true" class="absolute inset-0 size-full object-cover lg:[object-position:center]" style="object-position:%3$s"></video>',
							esc_url( $vid ),
							$vposter ? ' poster="' . esc_url( $vposter ) . '"' : '', // phpcs:ignore WordPress.Security.EscapeOutput
							esc_attr( $g( 'objectpos', '85% center' ) )
						);
					}
					?>
				</div>
				<div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_top,rgba(10,5,36,0.97)_0%,rgba(10,5,36,0.88)_48%,rgba(10,5,36,0)_78%)] lg:hidden"></div>
				<div aria-hidden="true" class="pointer-events-none absolute inset-0 hidden bg-gradient-to-r from-[#0a0524]/85 via-[#0a0524]/45 to-transparent lg:block"></div>
				<div aria-hidden="true" class="pointer-events-none absolute inset-0 hidden bg-gradient-to-t from-[#0a0524]/65 via-transparent to-transparent lg:block"></div>

				<div data-active="<?php echo 0 === $i ? 'true' : 'false'; ?>" class="campaign-copy relative z-[3] mx-auto flex h-full max-w-6xl flex-col justify-end px-6 pb-20 pt-10 lg:justify-center lg:pt-12">
					<?php if ( $g( 'kicker' ) ) : ?>
						<span style="--i:0" class="mb-4 inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[12px] text-white/90 backdrop-blur-sm sm:text-[13px]"><span class="size-[7px] rounded-full bg-brand-gold"></span><?php echo esc_html( $g( 'kicker' ) ); ?></span>
					<?php endif; ?>
					<h2 style="--i:1" class="mb-4 max-w-[560px] text-[34px] font-bold leading-[1.04] tracking-[-0.06em] text-white sm:text-[48px] lg:text-[58px]"><?php echo esc_html( $g( 'title' ) ); ?> <span class="block text-brand-gold"><?php echo esc_html( $g( 'accent' ) ); ?></span></h2>
					<?php if ( $g( 'description' ) ) : ?>
						<p style="--i:2" class="mb-6 max-w-[480px] text-[16px] leading-[1.65] text-white/80"><?php echo esc_html( $g( 'description' ) ); ?></p>
					<?php endif; ?>
					<?php if ( $steps ) : ?>
						<ol style="--i:2" class="mb-7 grid max-w-[500px] grid-cols-3 gap-3 sm:gap-5">
							<?php foreach ( $steps as $n => $st ) : ?>
								<li class="flex flex-col gap-1.5"><span class="grid size-7 place-items-center rounded-full bg-brand-gold text-[13px] font-bold text-brand-blue"><?php echo (int) $n + 1; ?></span><strong class="text-[15px] text-white sm:text-base"><?php echo esc_html( $st[0] ); ?></strong><span class="text-[11px] leading-[1.45] text-white/70 sm:text-[13px]"><?php echo esc_html( $st[1] ); ?></span></li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
					<?php if ( $rates ) : ?>
						<div style="--i:2" class="mb-5 w-full max-w-[460px] rounded-2xl border border-white/15 bg-[#0a0524]/60 p-3.5 backdrop-blur-md sm:mb-6 sm:p-5">
							<?php if ( $g( 'rates_lead' ) ) : ?><p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60"><?php echo esc_html( $g( 'rates_lead' ) ); ?></p><?php endif; ?>
							<ul>
								<?php foreach ( $rates as $r ) : ?>
									<li class="flex items-baseline justify-between gap-4 border-b border-white/10 py-1.5 last:border-0 sm:py-2"><span class="text-[13px] font-medium text-white sm:text-[15px]"><?php echo esc_html( $r[0] ); ?></span><strong class="whitespace-nowrap text-[20px] tracking-[-0.03em] text-brand-gold sm:text-[26px]"><?php echo esc_html( $r[1] ); ?></strong></li>
								<?php endforeach; ?>
							</ul>
							<?php if ( $g( 'rates_note' ) ) : ?>
								<p class="mt-3 flex flex-wrap items-center gap-x-2.5 gap-y-1.5 rounded-xl bg-brand-gold px-3 py-2 text-[13px] font-bold text-brand-blue shadow-[0_8px_24px_rgba(0,0,0,0.35)] sm:text-[15px]">
									<span role="img" aria-label="Bandera de Colombia" class="inline-flex h-[18px] w-[27px] shrink-0 flex-col overflow-hidden rounded-[3px] ring-1 ring-brand-blue/30 sm:h-5 sm:w-[30px]"><span class="h-1/2 bg-[#fcd116]"></span><span class="h-1/4 bg-[#003893]"></span><span class="h-1/4 bg-[#ce1126]"></span></span>
									<span><?php echo esc_html( $g( 'rates_note' ) ); ?></span>
									<?php if ( $g( 'rates_badge' ) ) : ?><span class="rounded-full bg-brand-blue px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white sm:text-[11px]"><?php echo esc_html( $g( 'rates_badge' ) ); ?></span><?php endif; ?>
								</p>
							<?php endif; ?>
							<?php if ( $g( 'rates_legal' ) ) : ?><p class="mt-0.5 text-[11px] text-white/55"><?php echo esc_html( $g( 'rates_legal' ) ); ?></p><?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( $act ) : ?>
						<div style="--i:3" class="flex flex-wrap gap-3">
							<?php foreach ( $act as $n => $a ) {
								bx_btn( $a[0], $a[1], 0 === $n ? 'gold' : 'outline-light', 0 === $n );
							} ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>

		<?php /* Video de marca: solo entra en rotación si no hay campañas vigentes. */ ?>
		<div data-slide data-kind="brand" data-duration="9000" data-src="<?php echo esc_url( $video ); ?>" aria-roledescription="diapositiva" aria-label="<?php echo esc_attr( $brand_i + 1 ); ?>" class="absolute inset-0 overflow-hidden bg-[#04102e] transition-opacity duration-700 ease-out <?php echo 0 === $total ? 'z-[1] opacity-100' : 'pointer-events-none opacity-0'; ?>"<?php echo 0 === $total ? '' : ' inert aria-hidden="true"'; ?>>
			<video muted loop playsinline preload="none" poster="<?php echo esc_url( $poster ); ?>" aria-hidden="true" class="absolute inset-0 size-full object-cover"></video>
		</div>
	</div>

	<?php /* Cortinas y texto fijo: solo para la diapositiva de marca. */ ?>
	<div data-brand-copy class="transition-opacity duration-500 ease-out <?php echo 0 === $total ? 'opacity-100' : 'pointer-events-none opacity-0'; ?>"<?php echo 0 === $total ? '' : ' inert'; ?>>
		<div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[2] bg-gradient-to-r from-[#04102e]/85 via-[#04102e]/45 to-transparent"></div>
		<div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[2] bg-gradient-to-t from-[#04102e]/70 via-transparent to-transparent"></div>
		<div class="relative z-[3]">
			<div class="relative mx-auto flex min-h-[max(78vh,720px)] max-w-6xl flex-col justify-center px-6 py-16 lg:min-h-[86vh]">
				<div class="flex max-w-xl flex-col">
					<span class="hero-fade mb-7 inline-flex w-fit items-center gap-2 text-[13px] text-white/85"><span class="size-[7px] rounded-full bg-brand-gold"></span><?php echo esc_html( bx_text( 'home_kicker' ) ); ?></span>
					<h1 style="--d:0.1s" class="hero-fade mb-6 text-[46px] font-bold leading-[1.02] tracking-[-0.065em] text-white sm:text-[64px] lg:text-[72px]"><?php echo esc_html( implode( ' ', $tw ) ); ?><br><span class="text-brand-gold"><?php echo esc_html( $gold ); ?></span></h1>
					<p style="--d:0.3s" class="hero-fade mb-7 max-w-[480px] text-[17px] leading-[1.65] text-white/80"><?php echo bx_br( bx_text( 'home_desc' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<div style="--d:0.45s" class="hero-fade flex flex-wrap gap-3">
						<?php bx_btn( bx_text( 'home_cta1_label' ), bx_text( 'home_cta1_url' ), 'gold', true ); ?>
						<?php bx_btn( bx_text( 'home_cta2_label' ), bx_text( 'home_cta2_url' ), 'outline-light' ); ?>
						<?php if ( trim( bx_text( 'home_cta3_label' ) ) && trim( bx_text( 'home_cta3_url' ) ) ) { bx_btn( bx_text( 'home_cta3_label' ), bx_text( 'home_cta3_url' ), 'outline-light' ); } ?>
					</div>
					<div style="--d:0.6s" class="hero-fade mt-9 flex items-center gap-3">
						<?php foreach ( $stats as $n => $s ) : ?>
							<?php if ( $n > 0 ) : ?><i class="mx-4 h-8 w-px bg-white/25" aria-hidden="true"></i><?php endif; ?>
							<div><strong class="block text-[30px] tracking-[-0.05em] text-white"><?php echo esc_html( $s[0] ); ?></strong><span class="text-[11px] leading-[1.4] text-white/70"><?php echo esc_html( $s[1] ); ?></span></div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<a href="#enviar" class="absolute bottom-6 left-1/2 z-10 hidden w-fit -translate-x-1/2 items-center gap-3 text-[11px] text-white/70 transition-colors hover:text-white lg:left-16 lg:flex lg:translate-x-0">Descubre tu próximo envío <span class="text-base">↓</span></a>
		</div>
	</div>

	<div data-controls class="absolute bottom-5 left-1/2 z-10 flex -translate-x-1/2 items-center gap-3 rounded-full bg-[#04102e]/45 px-3 py-2 backdrop-blur-sm">
		<button type="button" data-prev aria-label="Diapositiva anterior" class="grid size-7 cursor-pointer place-items-center rounded-full text-white/80 hover:bg-white/15 hover:text-white"><?php echo bx_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<span data-dots class="flex items-center gap-3"></span>
		<button type="button" data-next aria-label="Diapositiva siguiente" class="grid size-7 cursor-pointer place-items-center rounded-full text-white/80 hover:bg-white/15 hover:text-white"><?php echo bx_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
	</div>
</div>
</section>

<section id="enviar" class="mx-auto grid max-w-6xl grid-cols-1 border-b border-brand-line px-6 sm:grid-cols-3 sm:px-0">
	<?php
	$quick = array(
		array( '/rastreo', 'search', '¿Dónde está mi envío?', 'Rastrea con tu número de guía' ),
		array( '/cotizar?servicio=recogida-en-casa', 'house', 'Recógelo en mi casa', 'Consulta disponibilidad de recogida' ),
		array( '/oficinas', 'map-pin', 'Encuentra tu oficina', 'Direcciones y atención cercana' ),
	);
	foreach ( $quick as $i => $q ) :
		$cls = array( 'group flex min-w-0 cursor-pointer items-center gap-4 py-6 transition-colors hover:bg-brand-pale', $i > 0 ? 'sm:border-l sm:border-brand-line sm:pl-6' : '', 0 === $i ? 'sm:pr-6' : 'sm:px-6', 'border-t border-brand-line first:border-t-0 sm:border-t-0' );
		?>
		<a href="<?php echo esc_url( bx_url( $q[0] ) ); ?>" class="<?php echo esc_attr( implode( ' ', array_filter( $cls ) ) ); ?>">
			<?php echo bx_icon( $q[1], 'size-5 shrink-0 text-brand-blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="min-w-0"><strong class="block text-[15px] text-brand-blue"><?php echo esc_html( $q[2] ); ?></strong><small class="block text-xs text-brand-blue/60"><?php echo esc_html( $q[3] ); ?></small></span>
			<?php echo bx_icon( 'arrow-right', 'ml-auto size-[18px] shrink-0 text-brand-blue transition-transform group-hover:translate-x-1' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	<?php endforeach; ?>
</section>
