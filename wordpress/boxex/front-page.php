<?php
/**
 * Inicio: carrusel, accesos rápidos, servicios, recorrido, destinos, casillero y preguntas.
 */
defined( 'ABSPATH' ) || exit;
get_header();

if ( ! bx_core_active() ) {
	echo '<section class="mx-auto max-w-3xl px-6 py-20"><p>Activa el plugin «Boxex Core» para mostrar el contenido.</p></section>';
	get_footer();
	return;
}

get_template_part( 'template-parts/home-hero' );
get_template_part( 'template-parts/home-services' );
get_template_part( 'template-parts/home-journey' );
get_template_part( 'template-parts/home-destinos' );
get_template_part( 'template-parts/home-casillero' );
get_template_part( 'template-parts/home-faq' );
bx_final_cta();

get_footer();
