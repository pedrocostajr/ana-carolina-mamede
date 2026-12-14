<?php
/**
 * Título, descrição, Open Graph, dados estruturados e Google Analytics.
 * Se um plugin de SEO (Yoast, Rank Math, SEOPress, AIOSEO) estiver ativo,
 * as metatags ficam por conta dele e o tema só cuida do Analytics.
 */

function acm_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function acm_static_meta( $key ) {
	static $meta = null;
	if ( null === $meta ) {
		$file = ACM_DIR . '/static/meta.json';
		$meta = file_exists( $file ) ? json_decode( file_get_contents( $file ), true ) : array(); // phpcs:ignore
	}
	return ( $key && isset( $meta[ $key ] ) ) ? $meta[ $key ] : null;
}

/** Dados de SEO da página atual. */
function acm_current_seo() {
	$site = 'Dra. Ana Carolina Mamede';
	$meta = acm_static_meta( acm_static_key() );
	if ( $meta ) {
		$meta['url'] = is_404() ? '' : ( is_front_page() ? home_url( '/' ) : get_permalink() );
		return $meta;
	}
	$seo = array(
		'title'       => wp_get_document_title(),
		'description' => get_bloginfo( 'description' ),
		'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
		'ogType'      => 'website',
		'ogImage'     => ACM_URI . '/images/og-default.jpg',
		'url'         => '',
		'jsonld'      => array(),
	);
	if ( is_singular() ) {
		$id                 = get_queried_object_id();
		$seo['title']       = get_the_title( $id ) . ' | ' . $site;
		$seo['description'] = acm_post_description( $id );
		$seo['url']         = get_permalink( $id );
		if ( has_post_thumbnail( $id ) ) {
			$seo['ogImage'] = get_the_post_thumbnail_url( $id, 'acm-destaque' );
		}
		if ( is_singular( 'post' ) ) {
			$seo['ogType']   = 'article';
			$seo['jsonld'][] = array(
				'@context'      => 'https://schema.org',
				'@type'         => 'MedicalWebPage',
				'headline'      => get_the_title( $id ),
				'description'   => $seo['description'],
				'datePublished' => get_the_date( 'c', $id ),
				'dateModified'  => get_the_modified_date( 'c', $id ),
				'inLanguage'    => 'pt-BR',
				'url'           => $seo['url'],
				'image'         => $seo['ogImage'],
				'author'        => array(
					'@type' => 'Physician',
					'name'  => $site,
					'url'   => home_url( '/sobre/' ),
				),
				'reviewedBy'    => array(
					'@type' => 'Physician',
					'name'  => $site,
				),
			);
		}
	} elseif ( is_home() ) {
		$seo['title']       = 'Blog sobre Endocrinologia e Metabolismo | ' . $site;
		$seo['description'] = 'Artigos sobre obesidade, diabetes, tireoide, menopausa e colesterol escritos e revisados por médica endocrinologista.';
		$seo['url']         = acm_blog_url();
	} elseif ( is_category() ) {
		$term               = get_queried_object();
		$seo['title']       = 'Artigos sobre ' . $term->name . ' | ' . $site;
		$seo['description'] = $term->description ? $term->description : 'Confira artigos e orientações médicas sobre ' . mb_strtolower( $term->name ) . ' escritos pela Dra. Ana Carolina Mamede.';
		$seo['url']         = get_category_link( $term );
	}
	if ( is_search() || is_paged() ) {
		$seo['robots'] = 'noindex, follow';
	}
	return $seo;
}

/** Troca os marcadores do JSON-LD gerado pelos valores atuais, já escapados para JSON. */
function acm_jsonld_tokens( $json ) {
	$enc = function ( $v ) {
		return substr( wp_json_encode( (string) $v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), 1, -1 );
	};
	return strtr(
		$json,
		array(
			'{{acm:home}}'    => $enc( untrailingslashit( home_url() ) ),
			'{{acm:theme}}'   => $enc( ACM_URI ),
			'{{acm:address}}' => $enc( acm_opt( 'address' ) ),
		)
	);
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( acm_seo_plugin_active() ) {
			return $title;
		}
		$meta = acm_static_meta( acm_static_key() );
		if ( $meta && ! empty( $meta['title'] ) ) {
			return $meta['title'];
		}
		if ( is_singular( 'post' ) ) {
			return single_post_title( '', false ) . ' | Dra. Ana Carolina Mamede';
		}
		if ( is_home() ) {
			return 'Blog sobre Endocrinologia e Metabolismo | Dra. Ana Carolina Mamede';
		}
		if ( is_category() ) {
			return 'Artigos sobre ' . single_cat_title( '', false ) . ' | Dra. Ana Carolina Mamede';
		}
		if ( is_search() ) {
			return 'Busca: ' . get_search_query() . ' | Dra. Ana Carolina Mamede';
		}
		return $title;
	}
);

add_action(
	'wp_head',
	function () {
		if ( acm_seo_plugin_active() ) {
			return;
		}
		$seo = acm_current_seo();
		$t   = isset( $seo['title'] ) ? $seo['title'] : wp_get_document_title();
		$d   = isset( $seo['description'] ) ? $seo['description'] : '';
		$img = ! empty( $seo['ogImage'] ) ? $seo['ogImage'] : ACM_URI . '/images/og-default.jpg';
		if ( 0 === strpos( $img, '/' ) ) {
			$img = ACM_URI . $img;
		}
		echo '<meta name="description" content="' . esc_attr( $d ) . "\">\n";
		if ( '0' !== (string) get_option( 'blog_public' ) ) {
			echo '<meta name="robots" content="' . esc_attr( isset( $seo['robots'] ) ? $seo['robots'] : 'index, follow' ) . "\">\n";
		}
		if ( ! empty( $seo['url'] ) && ! is_singular() ) {
			echo '<link rel="canonical" href="' . esc_url( $seo['url'] ) . "\">\n";
		}
		$og = array(
			'og:type'        => isset( $seo['ogType'] ) ? $seo['ogType'] : 'website',
			'og:url'         => isset( $seo['url'] ) ? $seo['url'] : '',
			'og:title'       => $t,
			'og:description' => $d,
			'og:image'       => $img,
			'og:locale'      => 'pt_BR',
			'og:site_name'   => 'Dra. Ana Carolina Mamede',
		);
		foreach ( $og as $prop => $val ) {
			if ( $val ) {
				echo '<meta property="' . esc_attr( $prop ) . '" content="' . esc_attr( $val ) . "\">\n";
			}
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $t ) . "\">\n";
		echo '<meta name="twitter:description" content="' . esc_attr( $d ) . "\">\n";
		echo '<meta name="twitter:image" content="' . esc_attr( $img ) . "\">\n";
		if ( ! empty( $seo['jsonld'] ) ) {
			foreach ( $seo['jsonld'] as $data ) {
				$json = is_string( $data ) ? acm_jsonld_tokens( $data ) : wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
				echo '<script type="application/ld+json">' . str_replace( '</', '<\/', $json ) . "</script>\n"; // phpcs:ignore
			}
		}
	},
	3
);

/**
 * O tema escreve a própria meta robots. A do WordPress só fica quando há plugin
 * de SEO ou quando "Evitar que mecanismos de busca indexem este site" está marcado.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( acm_seo_plugin_active() || '0' === (string) get_option( 'blog_public' ) ) {
			return $robots;
		}
		return array();
	}
);
