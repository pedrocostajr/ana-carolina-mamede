<?php
/**
 * Páginas institucionais geradas a partir do site em Astro (pasta static/).
 * Uma página do WordPress com o mesmo endereço (ex.: "sobre") e sem conteúdo
 * exibe a versão pronta. Se a página tiver conteúdo próprio, ele é usado no lugar.
 */

function acm_static_file( $key ) {
	$key = sanitize_file_name( $key );
	$file = ACM_DIR . '/static/' . $key . '.html';
	return ( $key && file_exists( $file ) ) ? $file : '';
}

/** Chave da página estática para a requisição atual, ou ''. */
function acm_static_key() {
	if ( is_front_page() ) {
		return acm_static_file( 'home' ) ? 'home' : '';
	}
	if ( is_404() ) {
		return '404';
	}
	if ( is_page() ) {
		$post = get_queried_object();
		if ( $post && '' === trim( (string) $post->post_content ) && acm_static_file( $post->post_name ) ) {
			return $post->post_name;
		}
	}
	return '';
}

function acm_static_tokens() {
	$pdf = acm_opt( 'pdf_url' );
	return array(
		'{{acm:theme}}'         => esc_url( ACM_URI ),
		'{{acm:home}}'          => esc_url( untrailingslashit( home_url() ) ),
		'{{acm:address}}'       => nl2br( esc_html( acm_opt( 'address' ) ) ),
		'{{acm:hours}}'         => esc_html( acm_opt( 'hours' ) ),
		'{{acm:maps_url}}'      => esc_url( acm_opt( 'maps_url' ) ),
		'{{acm:pdf_url}}'       => $pdf ? esc_url( $pdf ) : '#',
		'{{acm:phone_display}}' => esc_html( acm_opt( 'phone_display' ) ),
		'{{acm:phone_raw}}'     => esc_attr( preg_replace( '/\D/', '', acm_opt( 'phone_raw' ) ) ),
		'{{acm:lead_url}}'      => esc_url( rest_url( 'acm/v1/lead' ) ),
	);
}

function acm_render_static( $key ) {
	$file = acm_static_file( $key );
	if ( ! $file ) {
		return;
	}
	$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$html = strtr( $html, acm_static_tokens() );

	if ( false !== strpos( $html, '<!--acm:ultimos-artigos-->' ) ) {
		ob_start();
		acm_latest_posts_cards( 3 );
		$html = str_replace( '<!--acm:ultimos-artigos-->', ob_get_clean(), $html );
	}
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML gerado pelo próprio tema.
}

/** Cartões dos artigos mais recentes (usado na página inicial). */
function acm_latest_posts_cards( $count = 3 ) {
	$query = new WP_Query(
		array(
			'posts_per_page'      => $count,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! $query->have_posts() ) {
		echo '<p class="muted">Em breve, novos artigos por aqui.</p>';
		return;
	}
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/card-post' );
	}
	wp_reset_postdata();
}

/**
 * A página inicial sempre usa o layout do tema, mesmo que a página escolhida
 * em Configurações → Leitura tenha sido feita no Elementor (modelo "Canvas").
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_front_page() && ! is_home() && acm_static_file( 'home' ) ) {
			return ACM_DIR . '/front-page.php';
		}
		return $template;
	},
	99
);
