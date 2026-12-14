<?php
/**
 * Cabeçalho: faixa superior, menu e menu do celular.
 */
$acm_wa      = acm_wa_url();
$acm_current = acm_nav_current();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="topbar">
	<div class="wrap">
		<span>Presencial em <b>Guarapari/ES</b> · Consulta online para <b>todo o Brasil</b></span>
		<span>Atendimento particular · Exclusivo para adultos</span>
	</div>
</div>

<header class="site">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Dra. Ana Carolina Mamede - Página inicial">
			<span class="n">Ana Carolina Mamede</span>
			<span class="s">Endocrinologia &amp; Metabologia</span>
		</a>

		<nav class="main" aria-label="Menu principal">
			<?php foreach ( acm_nav_items() as $item ) : ?>
				<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $acm_current === $item[2] ? ' class="on" aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<a class="btn js-wa-trigger" href="<?php echo esc_url( $acm_wa ); ?>" target="_blank" rel="noopener noreferrer" data-origin="header">Agendar consulta</a>

		<button class="menu-toggle" id="menuToggle" aria-label="Abrir menu de navegação" aria-expanded="false">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
		</button>
	</div>
</header>

<div class="mobile-nav" id="mobileNav" aria-hidden="true">
	<div class="mobile-nav-panel">
		<div class="mobile-nav-header">
			<div class="logo">
				<span class="n" style="font-size:18px;">Ana Carolina Mamede</span>
				<span class="s" style="font-size:9px;">Endocrinologia &amp; Metabologia</span>
			</div>
			<button class="mobile-nav-close" id="menuClose" aria-label="Fechar menu">&times;</button>
		</div>
		<nav class="mobile-nav-links" aria-label="Menu mobile">
			<?php foreach ( acm_nav_items() as $item ) : ?>
				<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $acm_current === $item[2] ? ' class="on"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div style="margin-top:auto; display:flex; flex-direction:column; gap:12px;">
			<a class="btn js-wa-trigger" style="width:100%; justify-content:center;" href="<?php echo esc_url( $acm_wa ); ?>" target="_blank" rel="noopener noreferrer" data-origin="mobile-menu">Agendar consulta</a>
			<p style="font-size:12px; color:var(--muted); text-align:center;">CRM-ES 22.237 · RQE 15.266</p>
		</div>
	</div>
</div>

<main id="main-content">
