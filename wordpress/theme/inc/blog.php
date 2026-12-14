<?php
/**
 * Blog: índice automático dos artigos e ajustes de listagem.
 */

/** Adiciona id aos subtítulos H2 do artigo, para o índice "Neste artigo". */
function acm_add_heading_ids( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$used = array();
	return preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$used ) {
			if ( preg_match( '/\sid=/i', $m[1] ) ) {
				return $m[0];
			}
			$id   = sanitize_title( wp_strip_all_tags( $m[2] ) );
			$base = $id;
			$n    = 2;
			while ( isset( $used[ $id ] ) ) {
				$id = $base . '-' . $n++;
			}
			$used[ $id ] = true;
			return '<h2' . $m[1] . ' id="' . esc_attr( $id ) . '">' . $m[2] . '</h2>';
		},
		$content
	);
}
add_filter( 'the_content', 'acm_add_heading_ids', 20 );

/** Lista de H2 do artigo: array de [id, texto]. */
function acm_post_headings( $post_id = null ) {
	$content = apply_filters( 'the_content', get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) );
	preg_match_all( '/<h2[^>]*\sid="([^"]+)"[^>]*>(.*?)<\/h2>/is', $content, $m, PREG_SET_ORDER );
	$out = array();
	foreach ( $m as $h ) {
		$out[] = array( $h[1], wp_strip_all_tags( $h[2] ) );
	}
	return $out;
}

/** 9 artigos por página no blog e nas categorias. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && ( $q->is_home() || $q->is_category() || $q->is_search() ) ) {
			$q->set( 'posts_per_page', 9 );
		}
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
			$q->set( 'post_type', 'post' );
		}
	}
);

add_filter(
	'excerpt_length',
	function () {
		return 26;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/** Paginação no padrão do site. */
function acm_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'prev_text' => '← Anteriores',
			'next_text' => 'Próximos →',
		)
	);
	if ( $links ) {
		echo '<nav class="filters" style="justify-content:center;margin-top:48px" aria-label="Paginação">';
		foreach ( $links as $link ) {
			echo str_replace( array( 'page-numbers', 'current' ), array( 'filter page-numbers', 'on' ), $link ); // phpcs:ignore
		}
		echo '</nav>';
	}
}

/** Filtros de categoria do blog. */
function acm_blog_filters( $active = '' ) {
	echo '<div class="filters">';
	printf( '<a href="%s" class="filter %s">Todos</a>', esc_url( acm_blog_url() ), '' === $active ? 'on' : '' );
	foreach ( acm_blog_categories() as $slug => $label ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term ) {
			continue;
		}
		printf( '<a href="%s" class="filter %s">%s</a>', esc_url( get_category_link( $term ) ), $active === $slug ? 'on' : '', esc_html( $label ) );
	}
	echo '</div>';
}
