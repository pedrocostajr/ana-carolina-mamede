<?php
/**
 * Funções auxiliares usadas pelos templates.
 */

/** Valores padrão das opções editáveis em Aparência → Personalizar. */
function acm_defaults() {
	return array(
		'phone_display' => '(27) 99995-3553',
		'phone_raw'     => '5527999953553',
		'address'       => '[PREENCHER - Endereço completo do novo consultório em Guarapari/ES]',
		'hours'         => '[PREENCHER - Horário de atendimento]',
		'maps_url'      => 'https://maps.google.com/?q=Guarapari+ES',
		'ga_id'         => '',
		'pdf_url'       => '',
		'lead_email'    => '',
		'brevo_key'     => '',
		'brevo_list'    => '',
	);
}

function acm_opt( $key ) {
	$defaults = acm_defaults();
	$value    = get_theme_mod( 'acm_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
	return is_string( $value ) ? trim( $value ) : $value;
}

/** Mensagens do WhatsApp por origem (iguais às do site em Astro). */
function acm_wa_messages() {
	return array(
		'home'           => 'Olá, Dra. Ana Carolina! Vim pelo site e gostaria de agendar uma consulta.',
		'consultaOnline' => 'Olá! Vim pelo site e gostaria de agendar uma consulta online.',
		'obesidade'      => 'Olá! Vim pelo site (página de obesidade) e gostaria de agendar uma consulta.',
		'diabetes'       => 'Olá! Vim pelo site (página de diabetes) e gostaria de agendar uma consulta.',
		'tireoide'       => 'Olá! Vim pelo site (página de tireoide) e gostaria de agendar uma consulta.',
		'menopausa'      => 'Olá! Vim pelo site (página de menopausa) e gostaria de agendar uma consulta.',
		'colesterol'     => 'Olá! Vim pelo site (página de colesterol) e gostaria de agendar uma consulta.',
		'areas'          => 'Olá! Vim pelo site (áreas de atuação) e gostaria de agendar uma consulta.',
		'blog'           => 'Olá! Li um artigo no blog e gostaria de agendar uma consulta.',
		'artigo'         => 'Olá! Li um artigo no blog e gostaria de agendar uma consulta.',
		'obrigado'       => 'Olá! Baixei o guia e gostaria de agendar uma consulta.',
		'contato'        => 'Olá! Vim pela página de contato e gostaria de agendar uma consulta.',
		'sobre'          => 'Olá! Conheci a Dra. Ana Carolina pelo site e gostaria de agendar uma consulta.',
		'default'        => 'Olá, Dra. Ana Carolina! Vim pelo site e gostaria de agendar uma consulta.',
	);
}

/** Descobre a origem do clique conforme a página atual. */
function acm_wa_origin() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_singular( 'post' ) ) {
		return 'artigo';
	}
	if ( is_home() || is_category() || is_search() ) {
		return 'blog';
	}
	if ( is_page() ) {
		$map  = array( 'consulta-online' => 'consultaOnline' );
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$key  = isset( $map[ $slug ] ) ? $map[ $slug ] : $slug;
		$msgs = acm_wa_messages();
		return isset( $msgs[ $key ] ) ? $key : 'default';
	}
	return 'default';
}

function acm_wa_url( $origin = null, $custom = null ) {
	$msgs   = acm_wa_messages();
	$origin = $origin ? $origin : acm_wa_origin();
	$text   = $custom ? $custom : ( isset( $msgs[ $origin ] ) ? $msgs[ $origin ] : $msgs['default'] );
	$phone  = preg_replace( '/\D/', '', acm_opt( 'phone_raw' ) );
	return 'https://wa.me/' . $phone . '?text=' . rawurlencode( $text );
}

function acm_wa_icon( $size = 18 ) {
	return '<svg viewBox="0 0 24 24" fill="currentColor" width="' . (int) $size . '" height="' . (int) $size . '" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3a.4.4 0 0 0 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.7a2.8 2.8 0 0 0 1.8-1.3 2.3 2.3 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>';
}

/** Botão de WhatsApp (equivalente ao componente BotaoWhatsApp). */
function acm_wa_button( $text = 'Agendar consulta', $class = 'btn', $origin = null, $custom = null ) {
	$origin = $origin ? $origin : acm_wa_origin();
	printf(
		'<a href="%1$s" class="js-wa-trigger %2$s" target="_blank" rel="noopener noreferrer" data-origin="%3$s" aria-label="%4$s via WhatsApp">%5$s<span>%6$s</span></a>',
		esc_url( acm_wa_url( $origin, $custom ) ),
		esc_attr( $class ),
		esc_attr( $origin ),
		esc_attr( $text ),
		acm_wa_icon(), // SVG fixo.
		esc_html( $text )
	);
}

/** Categorias do blog: slug => rótulo. */
function acm_blog_categories() {
	return array(
		'obesidade'  => 'Obesidade',
		'diabetes'   => 'Diabetes',
		'tireoide'   => 'Tireoide',
		'menopausa'  => 'Menopausa',
		'colesterol' => 'Colesterol',
		'consulta'   => 'Consulta',
	);
}

/** Primeira categoria do post (objeto WP_Term ou null). */
function acm_post_category( $post_id = null ) {
	$cats = get_the_category( $post_id );
	if ( empty( $cats ) ) {
		return null;
	}
	$ours = array_keys( acm_blog_categories() );
	foreach ( $cats as $cat ) {
		if ( in_array( $cat->slug, $ours, true ) ) {
			return $cat;
		}
	}
	return $cats[0];
}

/** Tempo de leitura: campo personalizado "tempo_leitura" ou cálculo por palavras. */
function acm_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$manual  = (int) get_post_meta( $post_id, 'tempo_leitura', true );
	if ( $manual > 0 ) {
		return $manual;
	}
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function acm_post_description( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( has_excerpt( $post_id ) ) {
		return get_the_excerpt( $post_id );
	}
	return wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 26, '…' );
}

/** Breadcrumb com JSON-LD (equivalente ao componente Breadcrumb). */
function acm_breadcrumb( $items ) {
	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Início',
				'item'     => home_url( '/' ),
			),
		),
	);
	echo '<nav class="crumbs" aria-label="Navegação estrutural"><a href="' . esc_url( home_url( '/' ) ) . '">Início</a>';
	foreach ( $items as $i => $item ) {
		echo '<span aria-hidden="true"> › </span>';
		if ( ! empty( $item['href'] ) ) {
			echo '<a href="' . esc_url( $item['href'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		} else {
			echo '<span>' . esc_html( $item['label'] ) . '</span>';
		}
		$entry = array(
			'@type'    => 'ListItem',
			'position' => $i + 2,
			'name'     => $item['label'],
		);
		if ( ! empty( $item['href'] ) ) {
			$entry['item'] = $item['href'];
		}
		$schema['itemListElement'][] = $entry;
	}
	echo '</nav>';
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>';
}

/** URL da página do blog. */
function acm_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/blog/' );
}
