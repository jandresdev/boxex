<?php
/**
 * Plantilla de respaldo (entradas y páginas sin plantilla propia).
 */
defined( 'ABSPATH' ) || exit;
get_header();

if ( is_page() && function_exists( 'bx_hero_data' ) ) {
	while ( have_posts() ) {
		the_post();
		bx_page_hero();
		echo '<section class="mx-auto max-w-3xl px-6 pb-20"><div class="bx-prose">';
		the_content();
		echo '</div></section>';
	}
} else {
	echo '<section class="mx-auto max-w-3xl px-6 py-20"><div class="bx-prose">';
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
			the_excerpt();
		}
	} else {
		echo '<h1 class="text-3xl font-bold text-brand-blue">No encontramos esa página</h1><p>Prueba desde el <a href="' . esc_url( home_url( '/' ) ) . '">inicio</a>.</p>';
	}
	echo '</div></section>';
}
get_footer();
