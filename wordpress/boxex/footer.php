<?php
/**
 * Pie de página, botón de WhatsApp, personaje del cursor y cortina.
 */
defined( 'ABSPATH' ) || exit;
$cols = array(
	array( 'Tu envío', 'footer_1' ),
	array( 'Estamos cerca', 'footer_2' ),
	array( 'Boxex', 'footer_3' ),
);
?>
</main>

<footer class="bg-white pb-6 pt-14 lg:pt-[75px]">
	<div class="mx-auto grid max-w-6xl gap-10 border-b border-brand-line px-6 pb-10 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr] lg:pb-[60px]">
		<div>
			<?php bx_logo( 'h-[47px] w-auto' ); ?>
			<p class="mt-6 text-[13px] leading-[1.7] text-brand-blue/70"><?php echo bx_br( function_exists( 'bx_text' ) ? bx_text( 'footer_tagline' ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</div>
		<?php foreach ( $cols as $col ) : ?>
			<div>
				<h3 class="mb-6 text-sm text-brand-blue"><?php echo esc_html( $col[0] ); ?></h3>
				<ul class="flex flex-col gap-3">
					<?php foreach ( bx_menu_items( $col[1] ) as $it ) : ?>
						<li><a href="<?php echo esc_url( $it[1] ); ?>" class="text-xs text-brand-blue/70 hover:text-brand-blue hover:underline"<?php echo bx_link_attrs( $it[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $it[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="mx-auto flex max-w-6xl flex-col gap-3 px-6 pt-6 text-[10px] text-brand-blue/60 sm:flex-row sm:items-center sm:justify-between">
		<span><?php echo esc_html( function_exists( 'bx_text' ) ? bx_text( 'copyright' ) : '' ); ?></span>
		<div class="flex gap-5">
			<?php foreach ( bx_menu_items( 'legal' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it[1] ); ?>" class="hover:text-brand-blue hover:underline"><?php echo esc_html( $it[0] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</footer>

<a href="<?php echo esc_url( bx_wa() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Hablar con Boxex por WhatsApp" class="fixed bottom-5 right-6 z-40 flex min-h-[45px] cursor-pointer items-center gap-5 rounded-full border border-brand-line bg-white px-[18px] py-[13px] text-xs text-brand-blue shadow-[0_5px_25px_rgba(1,22,137,0.09)] transition-transform hover:-translate-y-0.5">¿Te ayudamos? <span class="text-lg">↗</span></a>

<div aria-hidden="true" data-bx-buddy data-state="idle" data-visible="false" class="cursor-buddy pointer-events-none fixed left-0 top-0 z-[90]">
	<div data-bx-buddy-tilt class="origin-bottom">
		<?php bx_brand_img( 'ch_cursor', 'cursor-buddy-sprite h-auto w-14 origin-bottom drop-shadow-[0_6px_10px_rgba(4,16,46,0.3)]', '', 'width="800" height="709"' ); ?>
	</div>
</div>

<?php bx_curtain(); ?>
<?php wp_footer(); ?>
</body>
</html>
