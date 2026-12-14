<?php
/**
 * Configuração do tema, estilos e scripts.
 */

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'acm-card', 800, 500, true );
		add_image_size( 'acm-destaque', 1200, 750, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'acm-site', ACM_URI . '/assets/css/site.css', array(), ACM_VERSION );
		wp_enqueue_script( 'acm-site', ACM_URI . '/assets/js/site.js', array(), ACM_VERSION, true );
		wp_add_inline_script(
			'acm-site',
			'window.ACM=' . wp_json_encode(
				array(
					'leadUrl' => esc_url_raw( rest_url( 'acm/v1/lead' ) ),
					'gaId'    => acm_opt( 'ga_id' ),
				)
			) . ';',
			'before'
		);
		// Estilos globais de temas de blocos não se aplicam a este tema.
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	20
);

/** Pré-carrega as fontes principais. */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'cinzel-latin-400-normal', 'roboto-latin-400-normal', 'roboto-latin-500-normal' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ACM_URI . '/assets/fonts/' . $font . '.woff2' ) );
		}
		printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( ACM_URI . '/assets/favicon.svg' ) );
	},
	2
);

/** Itens do menu principal. */
function acm_nav_items() {
	return array(
		array( 'Início', home_url( '/' ), 'front' ),
		array( 'A Dra.', home_url( '/sobre/' ), 'sobre' ),
		array( 'Áreas de atuação', home_url( '/areas/' ), 'areas' ),
		array( 'Consulta online', home_url( '/consulta-online/' ), 'consulta-online' ),
		array( 'Blog', acm_blog_url(), 'blog' ),
		array( 'Material gratuito', home_url( '/material-gratuito/' ), 'material-gratuito' ),
		array( 'Contato', home_url( '/contato/' ), 'contato' ),
	);
}

/** Qual item do menu fica marcado. */
function acm_nav_current() {
	if ( is_front_page() ) {
		return 'front';
	}
	if ( is_home() || is_singular( 'post' ) || is_category() || is_search() ) {
		return 'blog';
	}
	if ( is_page() ) {
		$slug  = get_post_field( 'post_name', get_queried_object_id() );
		$areas = array( 'obesidade', 'diabetes', 'tireoide', 'menopausa', 'colesterol' );
		return in_array( $slug, $areas, true ) ? 'areas' : $slug;
	}
	return '';
}
