<?php
/**
 * Casillero virtual: beneficios, pasos, tarifas, seguimiento y preguntas.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$register = 'https://clientes.boxexpress.com/register';
$login    = 'https://clientes.boxexpress.com/app/';
$wa       = 'https://wa.me/573186609888?text=' . rawurlencode( 'Hola Boxex, quiero información sobre el casillero virtual' );
$benefits = bx_lines( bx_text( 'benefits' ), 2 );
$libra    = bx_lines( bx_text( 'rates_libra' ), 2 );
$steps    = get_posts( array( 'post_type' => 'bx_paso', 'posts_per_page' => 20, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$ext      = ' target="_blank" rel="noopener noreferrer"';
?>
<section class="mx-auto -mt-6 max-w-6xl px-6">
	<div class="grid divide-y divide-brand-line rounded-2xl border border-brand-line bg-white shadow-[0_12px_35px_rgba(1,22,137,0.08)] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
		<?php
		$quick = array(
			array( '¿Ya tienes un envío?', 'Consulta dónde está tu paquete', 'Rastrear guía', bx_url( '/rastreo' ) ),
			array( '¿Necesitas ayuda?', 'Habla con un asesor Boxex', 'Ir a WhatsApp', $wa ),
			array( '¿Ya tienes casillero?', 'Gestiona tus compras', 'Entrar', $login ),
		);
		foreach ( $quick as $q ) :
			?>
			<div class="flex items-center justify-between gap-4 p-6">
				<div><small class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-brand-blue/50"><?php echo esc_html( $q[0] ); ?></small><strong class="mt-1 block text-[15px] text-brand-blue"><?php echo esc_html( $q[1] ); ?></strong></div>
				<a href="<?php echo esc_url( $q[3] ); ?>"<?php echo bx_link_attrs( $q[3] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> class="inline-flex shrink-0 items-center gap-1 text-[13px] font-semibold text-brand-blue hover:underline"><?php echo esc_html( $q[2] ); ?><?php echo bx_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section id="beneficios" class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
	<div class="grid items-center gap-14 lg:grid-cols-[1.1fr_0.9fr]">
		<?php bx_reveal(); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Casillero virtual</span>
			<h2 class="mb-5 mt-3 text-[34px] font-bold leading-[1.05] tracking-[-0.045em] text-brand-blue lg:text-[48px]">Tu puerta de entrada a miles de tiendas.</h2>
			<p class="mb-10 max-w-[520px] text-[16px] leading-[1.75] text-brand-blue/70">Recibe una dirección física en Miami para comprar en tiendas de Estados Unidos. Cuando tus paquetes lleguen, Boxex los procesa y los lleva hasta Colombia.</p>
			<div class="grid gap-x-8 gap-y-7 border-t border-brand-line pt-8 sm:grid-cols-2">
				<?php foreach ( $benefits as $i => $b ) : ?>
					<article><span class="text-[11px] font-bold text-brand-gold">0<?php echo (int) $i + 1; ?></span><h3 class="mb-2 mt-2 text-[17px] font-semibold text-brand-blue"><?php echo esc_html( $b[0] ); ?></h3><p class="text-sm leading-[1.7] text-brand-blue/70"><?php echo esc_html( $b[1] ); ?></p></article>
				<?php endforeach; ?>
			</div>
		<?php bx_reveal_end(); ?>

		<?php bx_reveal( 120, 'relative mx-auto w-full max-w-md pt-8' ); ?>
			<div class="absolute -left-4 right-6 top-0 z-10 flex items-center justify-between rounded-xl bg-white px-5 py-4 shadow-[0_15px_40px_rgba(0,20,51,0.18)] sm:-left-8">
				<div><small class="block text-[10px] font-semibold uppercase tracking-[0.12em] text-brand-blue/50">Origen</small><b class="text-brand-blue">Miami, FL</b></div>
				<span class="flex items-center gap-2 text-brand-gold"><?php echo bx_icon( 'plane' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><i class="h-px w-16 bg-brand-gold/60"></i></span>
				<div class="text-right"><small class="block text-[10px] font-semibold uppercase tracking-[0.12em] text-brand-blue/50">Destino</small><b class="text-brand-blue">Colombia</b></div>
			</div>
			<?php bx_brand_img( 'casillero_image', 'h-auto w-full rounded-2xl shadow-[0_30px_70px_rgba(4,16,46,0.35)]', 'Casillero virtual Boxex: dirección gratuita en Miami, compras en miles de tiendas, seguimiento y consolidación', 'width="900" height="1125" loading="lazy" sizes="(min-width: 1024px) 28rem, 90vw"' ); ?>
		<?php bx_reveal_end(); ?>
	</div>
</section>

<section id="como" class="bg-[#04102e] text-white">
	<div class="mx-auto max-w-6xl px-6 py-20 lg:py-28">
		<?php bx_reveal( 0, 'mb-14 text-center' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Paso a paso</span>
			<h2 class="mb-3 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[46px]">Así funciona tu casillero.</h2>
			<p class="text-white/65">Ocho pasos claros. Cero enredos internacionales.</p>
		<?php bx_reveal_end(); ?>
		<ol class="grid gap-px overflow-hidden rounded-2xl bg-white/10 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $steps as $i => $s ) : ?>
				<li class="group bg-[#08245a] p-6 transition-colors hover:bg-[#0b2d6e]">
					<div class="relative mb-5 h-36 w-full">
						<?php
						$tid = get_post_thumbnail_id( $s );
						if ( $tid ) {
							echo wp_get_attachment_image( $tid, 'medium_large', false, array( 'class' => 'absolute inset-0 size-full object-contain transition-transform duration-500 group-hover:-translate-y-1 group-hover:scale-[1.03]', 'alt' => 'Paso ' . ( $i + 1 ) . ': ' . get_the_title( $s ), 'sizes' => '(min-width: 1024px) 18rem, (min-width: 640px) 45vw, 90vw', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
					<span class="text-[11px] font-bold text-brand-gold">0<?php echo (int) $i + 1; ?></span>
					<h3 class="mb-2 mt-4 text-[15px] font-bold uppercase tracking-wide"><?php echo esc_html( get_the_title( $s ) ); ?></h3>
					<p class="text-[13px] leading-[1.65] text-white/65"><?php echo esc_html( $s->post_excerpt ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<div class="mt-10 text-center"><?php bx_btn( 'Quiero empezar ahora', $register, 'gold', true ); ?></div>
	</div>
</section>

<section id="tarifas" class="bg-brand-pale/50">
	<div class="mx-auto grid max-w-6xl items-center gap-14 px-6 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:py-28">
		<?php bx_reveal(); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Tarifas web – Colombia</span>
			<h2 class="mb-4 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[44px]">Elige la modalidad que se ajusta a tu compra.</h2>
			<p class="text-[15px] leading-[1.75] text-brand-blue/70">Alternativas para paquetes pequeños, una Web Box de 5 libras y envíos regulares de hasta 110 libras.</p>
			<p class="my-6 border-l-[3px] border-brand-gold bg-white p-4 text-xs leading-[1.6] text-brand-blue/70"><b class="text-brand-blue">Importante:</b> las tarifas pueden cambiar sin previo aviso. Confirma el valor vigente con un asesor.</p>
			<a href="<?php echo esc_url( $wa ); ?>"<?php echo $ext; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="inline-flex items-center gap-1 text-[13px] font-bold text-brand-blue hover:underline">Consultar tarifa vigente <?php echo bx_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<?php bx_reveal_end(); ?>
		<?php bx_reveal( 100, 'grid gap-4 sm:grid-cols-3' ); ?>
			<article class="flex flex-col rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_35px_rgba(12,36,68,0.05)]">
				<small class="text-[10px] font-bold uppercase tracking-[0.1em] text-brand-blue/50">Paquetes de 1 a 4 libras</small>
				<h3 class="mb-4 mt-6 text-[22px] font-bold text-brand-blue">Box Libra a Libra</h3>
				<div class="grid gap-2">
					<?php foreach ( $libra as $r ) : ?>
						<div class="flex items-center justify-between rounded-lg bg-brand-pale px-3 py-2 text-[13px] font-semibold text-brand-blue"><span class="rounded-md bg-brand-blue px-2 py-1 text-white"><?php echo esc_html( $r[0] ); ?></span><?php echo esc_html( $r[1] ); ?></div>
					<?php endforeach; ?>
				</div>
			</article>
			<article class="flex flex-col rounded-2xl bg-brand-blue p-6 text-white shadow-[0_25px_50px_rgba(1,22,137,0.25)] sm:-translate-y-3">
				<small class="text-[10px] font-bold uppercase tracking-[0.1em] text-white/60">Opción destacada</small>
				<h3 class="mb-3 mt-6 text-[22px] font-bold">Web Box</h3>
				<p class="text-[13px] text-white/70">Tarifa para un paquete de</p>
				<b class="mb-2 mt-4 text-[30px] leading-none text-brand-gold"><?php echo esc_html( bx_text( 'webbox_weight' ) ); ?></b>
				<b class="mt-auto pt-6 text-lg"><?php echo esc_html( bx_text( 'webbox_price' ) ); ?></b>
			</article>
			<article class="flex flex-col rounded-2xl border border-brand-line bg-white p-6 shadow-[0_15px_35px_rgba(12,36,68,0.05)]">
				<small class="text-[10px] font-bold uppercase tracking-[0.1em] text-brand-blue/50">Paquetes de 6 a 110 libras</small>
				<h3 class="mb-3 mt-6 text-[22px] font-bold text-brand-blue">Regular</h3>
				<b class="mt-4 whitespace-nowrap text-[26px] leading-none text-brand-blue xl:text-[30px]"><?php echo esc_html( bx_text( 'regular_price' ) ); ?> <small class="text-sm font-semibold text-brand-blue/60">× lb</small></b>
				<ul class="mt-5 grid gap-2 text-xs leading-[1.55] text-brand-blue/70">
					<?php foreach ( array( bx_text( 'regular_min' ), 'Aplican otros costos asociados al envío' ) as $t ) : ?>
						<li class="flex gap-2"><?php echo bx_icon( 'check', 'size-4 shrink-0 text-brand-gold' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $t ); ?></li>
					<?php endforeach; ?>
				</ul>
			</article>
		<?php bx_reveal_end(); ?>
	</div>
</section>

<section class="bg-brand-pale/50 px-6 pb-20 lg:pb-28">
	<?php bx_reveal( 0, 'mx-auto flex max-w-6xl flex-col gap-8 rounded-2xl bg-gradient-to-r from-[#07245a] to-[#0a4ea7] p-10 text-white sm:flex-row sm:items-center sm:justify-between lg:p-14' ); ?>
		<div><span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Seguimiento</span><h2 class="mb-2 mt-3 text-[28px] font-bold tracking-[-0.04em] lg:text-[38px]">Tu envío siempre a la vista.</h2><p class="text-white/70">Consulta el estado de tu guía y sigue el recorrido de tu paquete.</p></div>
		<?php bx_btn( 'Rastrear mi envío', '/rastreo', 'gold', true ); ?>
	<?php bx_reveal_end(); ?>
</section>

<section id="preguntas" class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:gap-20 lg:py-28">
	<?php bx_reveal(); ?>
		<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Preguntas frecuentes</span>
		<h2 class="mb-4 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] text-brand-blue lg:text-[44px]">Todo claro antes de comprar.</h2>
		<p class="mb-5 text-[15px] leading-[1.75] text-brand-blue/70">Y si algo sigue dando vueltas, un asesor te ayuda por WhatsApp.</p>
		<a href="<?php echo esc_url( $wa ); ?>"<?php echo $ext; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="inline-flex items-center gap-1 text-[13px] font-bold text-brand-blue hover:underline">Hablar con un asesor <?php echo bx_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<?php bx_reveal_end(); ?>
	<div class="flex flex-col divide-y divide-brand-line border-y border-brand-line"><?php bx_faq_details( array( 'key' => 'in_casillero' ), 'py-[22px]' ); ?></div>
</section>

<section class="px-6 pb-20 lg:pb-28">
	<?php bx_reveal( 0, 'mx-auto grid max-w-6xl items-center gap-8 rounded-2xl bg-brand-gold p-10 text-brand-blue lg:grid-cols-[1.2fr_0.8fr] lg:p-14' ); ?>
		<div><span class="text-[11px] font-bold uppercase tracking-[0.2em]">Empieza hoy</span><h2 class="mb-3 mt-3 text-[30px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[42px]">Estados Unidos está a un casillero de distancia.</h2><p class="text-brand-blue/75">Crea tu cuenta gratis y recibe tu dirección personal en Miami.</p></div>
		<div class="lg:text-right"><?php bx_btn( 'Crear mi casillero gratis', $register, 'blue', true, 'h-10 px-8' ); ?><small class="mt-3 block text-[11px] text-brand-blue/70">Registro gratuito en la plataforma Boxex.</small></div>
	<?php bx_reveal_end(); ?>
</section>
<?php
get_footer();
