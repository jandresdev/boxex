<?php
/**
 * Oficinas: lista, filtros y mapa interactivo (MapLibre + OpenFreeMap).
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$posts = get_posts( array( 'post_type' => 'bx_oficina', 'posts_per_page' => 100, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$data  = array();
foreach ( $posts as $p ) {
	$lat = (float) bx_meta( $p->ID, 'lat' );
	$lng = (float) bx_meta( $p->ID, 'lng' );
	if ( ! $lat && ! $lng ) {
		continue;
	}
	$data[] = array(
		'id'        => (string) $p->ID,
		'city'      => get_the_title( $p ),
		'country'   => bx_meta( $p->ID, 'country' ),
		'address'   => bx_meta( $p->ID, 'address' ),
		'tel'       => bx_meta( $p->ID, 'tel' ),
		'whatsapp'  => bx_meta( $p->ID, 'whatsapp' ),
		'email'     => bx_meta( $p->ID, 'email' ),
		'lat'       => $lat,
		'lng'       => $lng,
		'precision' => bx_meta( $p->ID, 'precision', 'exacta' ),
	);
}
$countries = array( 'Estados Unidos', 'Colombia', 'Guatemala' );
$counts    = array( 'all' => count( $data ) );
foreach ( $data as $o ) {
	$counts[ $o['country'] ] = ( $counts[ $o['country'] ] ?? 0 ) + 1;
}
/** Formato legible de un teléfono E.164. */
$fmt = static function ( $e164 ) {
	$d = preg_replace( '/\D/', '', $e164 );
	if ( 0 === strpos( $d, '1' ) && 11 === strlen( $d ) ) {
		return '+1 (' . substr( $d, 1, 3 ) . ') ' . substr( $d, 4, 3 ) . ' ' . substr( $d, 7 );
	}
	if ( 0 === strpos( $d, '57' ) && 12 === strlen( $d ) ) {
		return '+57 (' . substr( $d, 2, 3 ) . ') ' . substr( $d, 5, 3 ) . ' ' . substr( $d, 8 );
	}
	if ( 0 === strpos( $d, '502' ) && 11 === strlen( $d ) ) {
		return '+502 ' . substr( $d, 3, 4 ) . ' ' . substr( $d, 7 );
	}
	return $e164;
};
$chip = 'cursor-pointer rounded-full border border-brand-line bg-white px-4 py-2 text-[13px] font-medium text-brand-blue transition-colors hover:border-brand-blue/50 aria-pressed:border-brand-blue aria-pressed:bg-brand-blue aria-pressed:text-white';
?>
<section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
	<div data-bx-offices>
		<script type="application/json" id="bx-offices-data"><?php echo wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>

		<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
			<label class="block w-full max-w-md"><span class="mb-2 block text-sm font-semibold text-brand-blue">Busca por ciudad o dirección</span>
				<input type="search" data-q placeholder="Miami, Cali, New York…" class="w-full rounded-md border border-brand-line bg-white/80 px-4 py-3 text-[15px] text-brand-blue backdrop-blur placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none">
			</label>
			<div class="flex flex-col gap-3 sm:flex-row sm:items-center">
				<div role="group" aria-label="Filtrar por país" class="flex flex-wrap gap-2">
					<button type="button" data-country="all" aria-pressed="true" class="<?php echo esc_attr( $chip ); ?>">Todas <span class="opacity-60"><?php echo (int) $counts['all']; ?></span></button>
					<?php foreach ( $countries as $c ) : ?>
						<button type="button" data-country="<?php echo esc_attr( $c ); ?>" aria-pressed="false" class="<?php echo esc_attr( $chip ); ?>"><?php echo esc_html( $c ); ?> <span class="opacity-60"><?php echo (int) ( $counts[ $c ] ?? 0 ); ?></span></button>
					<?php endforeach; ?>
				</div>
				<button type="button" data-locate class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-brand-gold px-4 py-2 text-[13px] font-semibold text-brand-blue transition-colors hover:bg-brand-gold/90 disabled:opacity-60"><?php echo bx_icon( 'locate-fixed' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span data-locate-text>Oficina más cercana</span></button>
			</div>
		</div>

		<p data-count class="mb-4 text-[13px] text-brand-blue/60" aria-live="polite"><?php echo (int) count( $data ); ?> oficinas</p>

		<div class="grid gap-5 lg:grid-cols-[380px_1fr]">
			<ul aria-label="Lista de oficinas" data-list class="order-2 flex max-h-[640px] flex-col gap-3 overflow-y-auto pr-1 lg:order-1">
				<?php foreach ( $data as $o ) : ?>
					<li data-office="<?php echo esc_attr( $o['id'] ); ?>" data-text="<?php echo esc_attr( bx_norm( $o['country'] . ' ' . $o['city'] . ' ' . $o['address'] ) ); ?>" data-country="<?php echo esc_attr( $o['country'] ); ?>" data-active="false" class="rounded-xl border border-white/60 bg-white/70 p-4 backdrop-blur-lg transition-all hover:shadow-[0_10px_30px_rgba(1,22,137,0.08)] data-[active=true]:border-brand-blue data-[active=true]:shadow-[0_15px_40px_rgba(1,22,137,0.12)]">
						<button type="button" data-select aria-pressed="false" class="block w-full cursor-pointer text-left">
							<span class="mb-0.5 block text-xs font-medium text-brand-gold"><?php echo esc_html( $o['country'] ); ?></span>
							<h3 class="mb-1.5 text-base font-semibold text-brand-blue"><?php echo esc_html( $o['city'] ); ?></h3>
							<span class="flex items-start gap-2 text-sm text-brand-blue/70"><?php echo bx_icon( 'map-pin', 'mt-0.5 size-4 shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $o['address'] ); ?></span>
						</button>
						<div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-sm">
							<a href="tel:<?php echo esc_attr( $o['tel'] ); ?>" class="inline-flex items-center gap-1.5 font-medium text-brand-blue hover:underline"><?php echo bx_icon( 'phone', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $fmt( $o['tel'] ) ); ?></a>
							<a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo rawurlencode( $o['address'] . ', ' . $o['country'] ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-brand-blue underline">Cómo llegar <?php echo bx_icon( 'arrow-up-right', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
							<?php if ( $o['whatsapp'] ) : ?><a href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', $o['whatsapp'] ) ); ?>?text=<?php echo rawurlencode( 'Hola, Boxex ' . $o['city'] . '. Quisiera más información.' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'WhatsApp de la oficina ' . $o['city'] ); ?>" class="inline-flex items-center gap-1.5 rounded-full bg-[#1fb45b] px-3 py-1 text-[13px] font-semibold text-white hover:opacity-90"><?php echo bx_icon( 'message-circle', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>WhatsApp</a><?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
				<li data-none hidden class="py-8 text-sm text-brand-blue/60">No encontramos esa ciudad. <a href="<?php echo esc_url( bx_url( '/ayuda#contacto' ) ); ?>" class="underline">Consulta con el equipo</a>.</li>
			</ul>

			<div id="mapa" data-mapbox class="relative order-1 h-[460px] scroll-mt-32 overflow-hidden rounded-3xl border border-brand-line bg-[#eef1f8] shadow-[0_25px_60px_rgba(1,22,137,0.12)] sm:h-[540px] lg:order-2 lg:h-[640px]">
				<div data-placeholder class="absolute inset-0 grid place-items-center bg-[radial-gradient(circle_at_30%_20%,rgba(1,22,137,0.12),transparent_60%),#eef1f8]"><span class="flex items-center gap-2 text-sm text-brand-blue/60"><?php echo bx_icon( 'map-pin', 'size-4 animate-pulse' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span data-placeholder-text>Cargando mapa…</span></span></div>
				<div class="absolute inset-0"><div data-map role="region" aria-label="Mapa interactivo de oficinas de Boxex" class="size-full"></div></div>

				<div class="absolute left-3 top-3 z-10 flex gap-2">
					<button type="button" data-reset class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-brand-blue shadow-[0_6px_20px_rgba(1,22,137,0.18)] transition-transform hover:-translate-y-0.5"><?php echo bx_icon( 'navigation', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Ver todas</button>
					<button type="button" data-tilt-toggle aria-pressed="false" class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-brand-blue shadow-[0_6px_20px_rgba(1,22,137,0.18)] transition-transform hover:-translate-y-0.5 aria-pressed:bg-brand-blue aria-pressed:text-white"><?php echo bx_icon( 'package', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Vista 3D</button>
				</div>

				<section data-card hidden aria-label="Oficina seleccionada" class="office-card absolute inset-x-3 bottom-3 z-10 rounded-2xl border border-white/70 bg-white/95 p-4 shadow-[0_20px_50px_rgba(1,22,137,0.25)] backdrop-blur sm:right-auto sm:max-w-[380px] sm:p-5">
					<button type="button" data-card-close aria-label="Cerrar detalle de la oficina" class="absolute right-3 top-3 grid size-7 cursor-pointer place-items-center rounded-full text-brand-blue/60 hover:bg-brand-pale hover:text-brand-blue"><?php echo bx_icon( 'x', 'size-4' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					<span data-f="country" class="mb-0.5 block text-xs font-medium text-brand-gold"></span>
					<h3 data-f="city" class="mb-1 pr-8 text-lg font-semibold text-brand-blue"></h3>
					<p data-f="address" class="mb-2 text-sm text-brand-blue/75"></p>
					<div class="mb-3 flex flex-wrap items-center gap-2">
						<span data-f="precision" class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium"></span>
						<span data-f="near" hidden class="rounded-full bg-brand-pale px-2 py-0.5 text-[11px] font-medium text-brand-blue"></span>
					</div>
					<div class="flex flex-wrap gap-2 text-[13px]">
						<a data-f="tel" href="#" class="inline-flex items-center gap-1.5 rounded-full bg-brand-blue px-3.5 py-2 font-semibold text-white hover:bg-brand-blue/90"><?php echo bx_icon( 'phone', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span></span></a>
						<a data-f="wa" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-[#1fb45b] px-3.5 py-2 font-semibold text-white hover:opacity-90"><?php echo bx_icon( 'message-circle', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>WhatsApp</a>
						<a data-f="mail" href="#" class="inline-flex items-center gap-1.5 rounded-full border border-brand-line px-3.5 py-2 font-medium text-brand-blue hover:bg-brand-pale"><?php echo bx_icon( 'mail', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Correo</a>
					</div>
					<div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-[13px]">
						<a data-f="dir" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-medium text-brand-blue underline">Cómo llegar <?php echo bx_icon( 'arrow-up-right', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<a data-f="osm" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-brand-blue/70 underline">Ver en OpenStreetMap <?php echo bx_icon( 'arrow-up-right', 'size-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					</div>
				</section>
			</div>
		</div>

		<p class="mt-8 max-w-3xl text-xs leading-[1.7] text-brand-blue/55">Direcciones, teléfonos, WhatsApp y correos según boxexpress.com (consultado el 13 de octubre de 2026). Coordenadas: geocodificador del Censo de EE. UU. (Estados Unidos) y OpenStreetMap (Colombia y Guatemala; algunas aproximadas). Mapa © OpenStreetMap contributors, OpenFreeMap. Confirma el horario y la disponibilidad del servicio antes de visitar la oficina.</p>
	</div>
</section>
<?php
get_footer();
