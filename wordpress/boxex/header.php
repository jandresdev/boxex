<?php
/**
 * Encabezado: barra superior, cabecera con menú y menú móvil.
 */
defined( 'ABSPATH' ) || exit;
$quote_url = bx_url( '/cotizar' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#011689">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'antialiased' ); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="screen-reader-text focus:not-sr-only focus:fixed focus:left-2 focus:top-2 focus:z-[200] focus:rounded focus:bg-white focus:p-3">Saltar al contenido</a>

<div class="bx-topbar sticky top-0 z-50 flex h-10 items-center bg-brand-blue px-3 text-xs text-white md:px-4">
	<nav aria-label="Enlaces de utilidad" class="ml-auto flex items-center gap-4 overflow-x-auto whitespace-nowrap [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
		<?php foreach ( bx_menu_items( 'utility' ) as $it ) : ?>
			<a href="<?php echo esc_url( $it[1] ); ?>" class="shrink-0 hover:underline"<?php echo bx_link_attrs( $it[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $it[0] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php if ( function_exists( 'bxi_switcher' ) ) { echo bxi_switcher( 'bar' ); /* phpcs:ignore WordPress.Security.EscapeOutput */ } ?>
</div>

<header class="bx-header sticky top-10 z-40 border-b border-brand-line bg-white shadow-[0_8px_30px_rgba(1,22,137,0.08)]">
	<div class="flex h-20 w-full items-center justify-between gap-6 px-4 sm:px-8 lg:px-12">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Boxex, inicio" class="flex shrink-0 items-center">
			<?php bx_logo(); ?>
		</a>

		<nav aria-label="Navegación principal" class="hidden flex-1 items-center justify-center gap-1 lg:flex">
			<?php foreach ( bx_menu_items( 'primary' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it[1] ); ?>"<?php echo $it[2] ? ' aria-current="page"' : ''; ?> class="rounded-full px-3 py-2 text-sm font-medium transition-colors xl:px-4 <?php echo $it[2] ? 'bg-brand-pale text-brand-blue' : 'text-brand-blue/70 hover:bg-brand-pale hover:text-brand-blue'; ?>"><?php echo esc_html( $it[0] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<a href="<?php echo esc_url( $quote_url ); ?>" class="hidden shrink-0 items-center rounded-full bg-brand-gold px-5 py-2.5 text-sm font-semibold text-brand-blue shadow-[0_10px_25px_rgba(214,179,106,0.35)] transition-transform duration-200 hover:-translate-y-0.5 hover:bg-brand-gold/90 lg:inline-flex">Cotizar envío</a>

		<button type="button" data-bx-menu-open aria-controls="bx-menu" aria-expanded="false" aria-label="Abrir menú de navegación" class="flex size-10 shrink-0 items-center justify-center rounded-lg text-brand-blue hover:bg-brand-pale lg:hidden">
			<?php echo bx_icon( 'menu', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</button>
	</div>
</header>

<div id="bx-menu" hidden class="fixed inset-0 z-[60]" role="dialog" aria-modal="true" aria-label="Menú de navegación">
	<div data-bx-menu-close class="absolute inset-0 bg-black/50"></div>
	<div class="absolute right-0 top-0 flex h-full w-4/5 max-w-xs flex-col border-l border-brand-line bg-white p-6 shadow-xl">
		<div class="mb-8 flex items-center justify-between">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Boxex, inicio" class="flex items-center"><?php bx_logo( 'h-11 w-auto' ); ?></a>
			<button type="button" data-bx-menu-close aria-label="Cerrar menú" class="grid size-9 place-items-center rounded-full text-brand-blue hover:bg-brand-pale"><?php echo bx_icon( 'x', 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>
		<nav aria-label="Navegación principal" class="flex flex-col gap-1">
			<?php foreach ( bx_menu_items( 'primary' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it[1] ); ?>"<?php echo $it[2] ? ' aria-current="page"' : ''; ?> class="rounded-lg px-4 py-3 text-[15px] font-medium <?php echo $it[2] ? 'bg-brand-pale text-brand-blue' : 'text-brand-blue/80 hover:bg-brand-pale'; ?>"><?php echo esc_html( $it[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="mt-auto pt-6"><?php if ( function_exists( 'bxi_switcher' ) ) { echo bxi_switcher( 'menu' ); /* phpcs:ignore WordPress.Security.EscapeOutput */ } ?></div>
		<a href="<?php echo esc_url( $quote_url ); ?>" class="flex items-center justify-center rounded-full bg-brand-gold px-5 py-3 text-sm font-semibold text-brand-blue shadow-[0_10px_25px_rgba(214,179,106,0.35)]">Cotizar envío</a>
	</div>
</div>

<main id="main">
