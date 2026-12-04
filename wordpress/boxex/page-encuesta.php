<?php
/**
 * Encuesta de satisfacción: una pregunta a la vez, con progreso, mascota y gracias animado.
 */
defined( 'ABSPATH' ) || exit;
get_header();
bx_page_hero();

$d       = bx_defaults( 'encuesta' );
$steps   = $d['steps'];
$offices = $d['officesByOrigin'];
$wa      = preg_replace( '/\D/', '', bx_opt( 'whatsapp', '573176410982' ) );
$iso     = array();
foreach ( bx_destinos() as $c ) {
	$iso[ $c['name'] ] = $c['iso'];
}
$total   = count( $steps );
$rating  = $d['ratingLabels'];
$choice  = 'group flex w-full cursor-pointer items-center justify-between gap-3 rounded-xl border-2 border-brand-line bg-white px-4 py-3.5 text-left text-[15px] font-semibold text-brand-blue transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-blue/40 active:scale-[0.98] aria-checked:border-brand-blue aria-checked:bg-brand-blue aria-checked:text-white aria-checked:shadow-[0_10px_25px_rgba(1,22,137,0.25)]';
$dot     = 'grid size-5 shrink-0 place-items-center rounded-full border border-brand-line text-transparent group-aria-checked:border-transparent group-aria-checked:bg-brand-gold group-aria-checked:text-brand-blue';
$other   = 'mt-3 block w-full rounded-xl border border-brand-line bg-white px-4 py-3.5 text-[15px] text-brand-blue placeholder:text-brand-blue/40 focus:border-brand-blue focus:outline-none';
$check   = bx_icon( 'check', 'size-3.5' );
$btn     = static function ( $field, $value, $inner = '', $multi = false ) use ( $choice, $dot, $check ) {
	printf(
		'<button type="button" role="%1$s" aria-checked="false" data-field="%2$s" data-value="%3$s" class="%4$s"><span class="flex items-center gap-3">%5$s</span><span class="%6$s">%7$s</span></button>',
		$multi ? 'checkbox' : 'radio',
		esc_attr( $field ),
		esc_attr( $value ),
		esc_attr( $choice ),
		$inner ? $inner : esc_html( $value ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_attr( $dot . ( $multi ? ' rounded-md' : '' ) ),
		$check // phpcs:ignore WordPress.Security.EscapeOutput
	);
};
$perks = array(
	array( 'clock', 'Menos de 2 minutos', '8 preguntas cortas, una a la vez.' ),
	array( 'heart-handshake', 'Tu voz cuenta', 'Usamos tus respuestas para mejorar cada envío.' ),
	array( 'shield-check', 'Tus datos, protegidos', 'El contacto con un asesor es opcional.' ),
);
ob_start();
?>
<div aria-hidden="true" class="pointer-events-none absolute left-1/2 top-24" data-confetti></div>
<?php bx_brand_img( 'ch_familia', 'survey-hop mx-auto mb-6 h-auto w-full max-w-[420px]' ); ?>
<h2 class="mb-3 text-[30px] font-bold tracking-[-0.04em] text-brand-blue sm:text-[38px]">¡Gracias por tu opinión!</h2>
<p class="mx-auto mb-2 max-w-md text-[15px] leading-[1.75] text-brand-blue/75">Gracias por confiar en Boxex. Tu opinión nos ayuda a seguir entregando cada envío con más calidad, seguridad y compromiso.</p>
<div data-final-stars class="mt-6 flex flex-wrap justify-center gap-3"></div>
<div class="mt-8 flex flex-wrap justify-center gap-3"><?php bx_btn( 'Volver al inicio', home_url( '/' ), 'gold' ); bx_btn( 'Cotizar un envío', '/cotizar', 'outline' ); ?></div>
<?php
$ok_inner = ob_get_clean();
?>
<section id="encuesta" class="scroll-mt-28 bg-[#04102e]">
	<div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-[0.7fr_1.3fr] lg:gap-16 lg:py-28">
		<?php bx_reveal( 0, 'text-white lg:sticky lg:top-40 lg:self-start' ); ?>
			<span class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">Tu opinión nos ayuda</span>
			<h2 class="mb-4 mt-3 text-[32px] font-bold leading-[1.08] tracking-[-0.045em] lg:text-[44px]">Tu opinión nos ayuda a mejorar.</h2>
			<p class="mb-8 text-[15px] leading-[1.75] text-white/70">Cuéntanos cómo fue tu experiencia con nuestros servicios de envíos y recogidas desde Estados Unidos hacia Latinoamérica.</p>
			<ul class="grid gap-5">
				<?php foreach ( $perks as $p ) : ?>
					<li class="flex gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/10 text-brand-gold"><?php echo bx_icon( $p[0], 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span><strong class="block text-[15px]"><?php echo esc_html( $p[1] ); ?></strong><span class="text-[13px] text-white/65"><?php echo esc_html( $p[2] ); ?></span></span></li>
				<?php endforeach; ?>
			</ul>
		<?php bx_reveal_end(); ?>

		<div data-bx-survey data-total="<?php echo (int) $total; ?>">
		<?php bx_form_open( 'encuesta', $wa, 'Hola, Boxex. Quiero compartir mi opinión sobre el servicio.', 'relative rounded-3xl border border-white bg-white p-6 shadow-[0_30px_80px_rgba(0,0,0,0.35)] sm:p-10' ); ?>
			<div class="mb-8 flex items-end gap-4">
				<div class="min-w-0 flex-1">
					<div class="mb-2 flex items-center justify-between text-[12px] font-bold uppercase tracking-[0.14em] text-brand-gold"><span>Pregunta <span data-n>1</span> de <?php echo (int) $total; ?></span><span data-pct>0%</span></div>
					<div role="progressbar" aria-label="Progreso de la encuesta" aria-valuemin="0" aria-valuemax="<?php echo (int) $total; ?>" aria-valuenow="1" data-bar class="h-2.5 overflow-hidden rounded-full bg-brand-pale"><div data-fill class="h-full rounded-full bg-gradient-to-r from-brand-gold to-[#f0cf8f] transition-[width] duration-500 ease-out motion-reduce:transition-none" style="width:0%"></div></div>
				</div>
				<div data-mascot class="survey-hop relative shrink-0"><?php bx_brand_img( 'ch_boxy', 'h-16 w-auto sm:h-20' ); ?></div>
			</div>
			<p data-bubble class="-mt-3 mb-6 text-right text-[13px] font-medium italic text-brand-blue/55" aria-live="polite"></p>

			<?php foreach ( $steps as $i => $st ) :
				$id = $st['id'];
				?>
				<div data-step="<?php echo esc_attr( $id ); ?>" data-bubble-text="<?php echo esc_attr( $st['bubble'] ); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?> class="min-h-[330px] scroll-mt-40">
					<h2 class="mb-6 text-[22px] font-bold leading-[1.25] tracking-[-0.03em] text-brand-blue sm:text-[28px]"><?php echo esc_html( $st['question'] ); ?> <?php echo 'contact' === $id ? '<span class="ml-2 align-middle text-xs font-semibold uppercase tracking-[0.14em] text-brand-blue/45">Opcional</span>' : '<span class="text-brand-gold">*</span>'; // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>

					<?php if ( 'service' === $id ) : ?>
						<div role="radiogroup" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid gap-3 sm:grid-cols-2">
							<?php foreach ( $d['serviceOptions'] as $o ) { $btn( 'service', $o ); } ?>
							<input data-other="service" hidden maxlength="80" placeholder="Indícanos cuál" aria-label="Otro servicio" class="<?php echo esc_attr( $other . ' sm:col-span-2' ); ?>">
						</div>

					<?php elseif ( 'origin' === $id ) : ?>
						<div role="radiogroup" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid gap-3 sm:grid-cols-2"><?php foreach ( $d['originOptions'] as $o ) { $btn( 'origin', $o ); } ?></div>
						<?php foreach ( $offices as $city => $list ) : ?>
							<div data-offices="<?php echo esc_attr( $city ); ?>" hidden class="mt-5">
								<p class="mb-3 text-sm font-semibold text-brand-blue/70">¿En qué oficina?</p>
								<div role="radiogroup" aria-label="Oficina específica" class="grid gap-3 sm:grid-cols-2"><?php foreach ( $list as $o ) { $btn( 'office', $o ); } ?></div>
							</div>
						<?php endforeach; ?>
						<input data-other="origin" hidden maxlength="80" placeholder="Indícanos cuál" aria-label="Otra ciudad" class="<?php echo esc_attr( $other ); ?>">

					<?php elseif ( 'country' === $id ) : ?>
						<div role="radiogroup" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid grid-cols-2 gap-3 sm:grid-cols-3">
							<?php foreach ( $d['countryOptions'] as $o ) {
								$flag = bx_flag_url( $iso[ $o ] ?? '' );
								$btn( 'country', $o, ( $flag ? '<img src="' . esc_url( $flag ) . '" alt="" width="30" height="20" loading="lazy" class="h-5 w-[30px] rounded-[3px] object-cover shadow-sm">' : '' ) . '<span class="leading-tight">' . esc_html( $o ) . '</span>' );
							} ?>
						</div>

					<?php elseif ( 'source' === $id ) : ?>
						<div role="radiogroup" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid gap-3 sm:grid-cols-2"><?php foreach ( $d['sourceOptions'] as $o ) { $btn( 'source', $o ); } ?></div>
						<input data-other="source" hidden maxlength="80" placeholder="Indícanos cuál" aria-label="Otro canal" class="<?php echo esc_attr( $other ); ?>">

					<?php elseif ( 'difference' === $id ) : ?>
						<div role="group" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid gap-3 sm:grid-cols-2"><?php foreach ( $d['differenceOptions'] as $o ) { $btn( 'difference', $o, '', true ); } ?></div>
						<input data-other="difference" hidden maxlength="120" placeholder="Indícanos cuál" aria-label="Otro diferencial" class="<?php echo esc_attr( $other ); ?>">

					<?php elseif ( 'recommend' === $id ) : ?>
						<div role="radiogroup" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid gap-3 sm:grid-cols-2">
							<?php $btn( 'recommend', 'Sí', '<span class="text-2xl" aria-hidden="true">👍</span> Sí, claro' ); $btn( 'recommend', 'No', '<span class="text-2xl" aria-hidden="true">🤔</span> No' ); ?>
						</div>
						<textarea data-other="recommend" hidden rows="4" maxlength="600" placeholder="Cuéntanos por qué no recomendarías Boxex" aria-label="Por qué no recomendaría" class="<?php echo esc_attr( $other . ' min-h-28 resize-y' ); ?>"></textarea>

					<?php elseif ( 'rating' === $id ) : ?>
						<div class="text-center">
							<div role="radiogroup" aria-label="Calificación de 1 a 5 estrellas" class="flex justify-center gap-1.5 sm:gap-3">
								<?php for ( $n = 1; $n <= 5; $n++ ) : ?>
									<button type="button" role="radio" aria-checked="false" data-star="<?php echo (int) $n; ?>" aria-label="<?php echo esc_attr( $n . ' ' . ( 1 === $n ? 'estrella' : 'estrellas' ) . ': ' . $rating[ $n ] ); ?>" class="cursor-pointer rounded-full p-1.5 outline-none focus-visible:ring-2 focus-visible:ring-brand-blue"><?php echo bx_icon( 'star', 'size-11 fill-transparent text-brand-blue/25 transition-all duration-200 hover:scale-110 hover:text-brand-gold sm:size-14' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
								<?php endfor; ?>
							</div>
							<p data-rating-label aria-live="polite" class="mt-5 min-h-8 text-xl font-bold text-brand-blue"><span class="text-base font-medium text-brand-blue/50">1 = Muy mala · 5 = Excelente</span></p>
						</div>

					<?php elseif ( 'contact' === $id ) : ?>
						<div role="radiogroup" aria-label="<?php echo esc_attr( $st['question'] ); ?>" class="grid gap-3 sm:grid-cols-2">
							<?php $btn( 'contact', 'Sí', '<span class="text-2xl" aria-hidden="true">📞</span> Sí, contáctenme' ); $btn( 'contact', 'No', '<span class="text-2xl" aria-hidden="true">🙂</span> No, gracias' ); ?>
						</div>
						<div data-contact-fields hidden class="mt-5 grid gap-4 sm:grid-cols-2">
							<label class="text-sm font-semibold text-brand-blue sm:col-span-2">Nombre completo <span class="text-brand-gold">*</span><input data-c="fullName" maxlength="120" autocomplete="name" placeholder="Nombre completo" class="<?php echo esc_attr( $other ); ?>"></label>
							<label class="text-sm font-semibold text-brand-blue">Teléfono de contacto <span class="text-brand-gold">*</span><input data-c="phone" type="tel" inputmode="tel" maxlength="30" autocomplete="tel" placeholder="+57 300 000 0000" class="<?php echo esc_attr( $other ); ?>"></label>
							<label class="text-sm font-semibold text-brand-blue">Correo electrónico <span class="text-brand-gold">*</span><input data-c="email" type="email" maxlength="120" autocomplete="email" placeholder="correo@ejemplo.com" class="<?php echo esc_attr( $other ); ?>"></label>
							<label class="flex cursor-pointer items-start gap-3 text-[13px] leading-[1.6] text-brand-blue/75 sm:col-span-2"><input data-c="privacy" type="checkbox" class="mt-1 size-4 shrink-0 accent-[#011689]"><span>Acepto la política de tratamiento de datos. <a href="<?php echo esc_url( bx_policy_url() ); ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-blue underline">Ver política de datos</a>.</span></label>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<div data-hidden-fields></div>
			<p data-error role="alert" hidden class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"></p>
			<div class="mt-8 flex items-center justify-between gap-4">
				<button type="button" data-back-step class="<?php echo esc_attr( bx_btn_classes( 'outline' ) ); ?> disabled:opacity-50"><?php echo bx_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>Atrás</button>
				<button type="submit" data-submit data-label="Siguiente" class="<?php echo esc_attr( bx_btn_classes( 'gold', 'px-6 disabled:opacity-50' ) ); ?>"><span data-submit-text>Siguiente</span><span data-submit-icon><?php echo bx_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
			</div>
		<?php bx_form_close( '¡Gracias por tu opinión!', '', '', $ok_inner ); ?>
		</div>
	</div>
</section>
<?php
get_footer();
