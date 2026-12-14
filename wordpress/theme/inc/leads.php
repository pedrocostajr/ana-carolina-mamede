<?php
/**
 * Captura de leads do guia gratuito.
 * Cada cadastro fica salvo no painel (menu "Leads do guia"), gera um e-mail
 * de aviso e, se configurado, também é enviado ao Brevo.
 */

add_action(
	'init',
	function () {
		register_post_type(
			'acm_lead',
			array(
				'labels'              => array(
					'name'          => 'Leads do guia',
					'singular_name' => 'Lead',
					'menu_name'     => 'Leads do guia',
					'all_items'     => 'Todos os leads',
					'edit_item'     => 'Ver lead',
					'search_items'  => 'Buscar leads',
					'not_found'     => 'Nenhum lead ainda.',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_icon'           => 'dashicons-email-alt',
				'menu_position'       => 26,
				'supports'            => array( 'title' ),
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
				'exclude_from_search' => true,
			)
		);
	}
);

function acm_lead_fields() {
	return array(
		'nome'         => 'Nome',
		'email'        => 'E-mail',
		'whatsapp'     => 'WhatsApp',
		'cidade'       => 'Cidade',
		'tema'         => 'Tema de interesse',
		'origem'       => 'Origem',
		'utm_source'   => 'utm_source',
		'utm_medium'   => 'utm_medium',
		'utm_campaign' => 'utm_campaign',
		'utm_content'  => 'utm_content',
		'consentimento' => 'Consentimento LGPD',
	);
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'acm/v1',
			'/lead',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'acm_handle_lead',
			)
		);
	}
);

function acm_handle_lead( WP_REST_Request $req ) {
	$p = $req->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $req->get_body_params();
	}
	// Campo isca contra robôs.
	if ( ! empty( $p['website'] ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	$data = array(
		'nome'         => sanitize_text_field( isset( $p['nome'] ) ? $p['nome'] : '' ),
		'email'        => sanitize_email( isset( $p['email'] ) ? $p['email'] : '' ),
		'whatsapp'     => sanitize_text_field( isset( $p['whatsapp'] ) ? $p['whatsapp'] : '' ),
		'cidade'       => sanitize_text_field( isset( $p['cidade'] ) ? $p['cidade'] : '' ),
		'tema'         => sanitize_text_field( isset( $p['tema'] ) ? $p['tema'] : '' ),
		'origem'       => sanitize_text_field( isset( $p['origem'] ) ? $p['origem'] : '' ),
		'utm_source'   => sanitize_text_field( isset( $p['utm_source'] ) ? $p['utm_source'] : '' ),
		'utm_medium'   => sanitize_text_field( isset( $p['utm_medium'] ) ? $p['utm_medium'] : '' ),
		'utm_campaign' => sanitize_text_field( isset( $p['utm_campaign'] ) ? $p['utm_campaign'] : '' ),
		'utm_content'  => sanitize_text_field( isset( $p['utm_content'] ) ? $p['utm_content'] : '' ),
	);
	$consent = ! empty( $p['consentimentoLGPD'] ) && 'false' !== $p['consentimentoLGPD'];

	if ( '' === $data['nome'] || ! is_email( $data['email'] ) || ! $consent ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Preencha nome, e-mail válido e aceite a política de privacidade.' ), 400 );
	}

	// Limite simples: 5 envios por IP a cada 10 minutos.
	$ip_key = 'acm_lead_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$hits   = (int) get_transient( $ip_key );
	if ( $hits >= 5 ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Muitas tentativas. Tente novamente em alguns minutos.' ), 429 );
	}
	set_transient( $ip_key, $hits + 1, 10 * MINUTE_IN_SECONDS );

	$data['consentimento'] = 'Sim, em ' . wp_date( 'd/m/Y H:i' );

	$id = wp_insert_post(
		array(
			'post_type'   => 'acm_lead',
			'post_status' => 'private',
			'post_title'  => $data['nome'] . ' (' . $data['email'] . ')',
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'Não foi possível salvar.' ), 500 );
	}
	foreach ( $data as $k => $v ) {
		update_post_meta( $id, 'acm_' . $k, $v );
	}

	// Aviso por e-mail.
	$to = acm_opt( 'lead_email' );
	$to = $to ? $to : get_option( 'admin_email' );
	$body = "Novo cadastro no guia \"Metabolismo em Equilíbrio\":\n\n";
	foreach ( acm_lead_fields() as $k => $label ) {
		if ( ! empty( $data[ $k ] ) ) {
			$body .= $label . ': ' . $data[ $k ] . "\n";
		}
	}
	$body .= "\nVeja todos em: " . admin_url( 'edit.php?post_type=acm_lead' );
	wp_mail( $to, 'Novo lead do guia: ' . $data['nome'], $body, array( 'Reply-To: ' . $data['nome'] . ' <' . $data['email'] . '>' ) );

	// Brevo (opcional).
	$key  = acm_opt( 'brevo_key' );
	$list = (int) acm_opt( 'brevo_list' );
	if ( $key ) {
		$payload = array(
			'email'         => $data['email'],
			'updateEnabled' => true,
			'attributes'    => array(
				'NOME'           => $data['nome'],
				'WHATSAPP'       => $data['whatsapp'],
				'CIDADE'         => $data['cidade'],
				'TEMA_INTERESSE' => $data['tema'],
				'UTM_SOURCE'     => $data['utm_source'],
				'UTM_CAMPAIGN'   => $data['utm_campaign'],
			),
		);
		if ( $list ) {
			$payload['listIds'] = array( $list );
		}
		$res = wp_remote_post(
			'https://api.brevo.com/v3/contacts',
			array(
				'timeout' => 8,
				'headers' => array(
					'api-key'      => $key,
					'content-type' => 'application/json',
					'accept'       => 'application/json',
				),
				'body'    => wp_json_encode( $payload ),
			)
		);
		update_post_meta( $id, 'acm_brevo', is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res ) );
	}

	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/* ---------- Painel: colunas, detalhes e exportação ---------- */

add_filter(
	'manage_acm_lead_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox" />',
			'title'    => 'Nome e e-mail',
			'whatsapp' => 'WhatsApp',
			'cidade'   => 'Cidade',
			'tema'     => 'Tema',
			'date'     => 'Data',
		);
	}
);

add_action(
	'manage_acm_lead_posts_custom_column',
	function ( $col, $id ) {
		echo esc_html( get_post_meta( $id, 'acm_' . $col, true ) );
	},
	10,
	2
);

add_action(
	'add_meta_boxes_acm_lead',
	function () {
		add_meta_box(
			'acm_lead_dados',
			'Dados do cadastro',
			function ( $post ) {
				echo '<table class="widefat striped"><tbody>';
				foreach ( acm_lead_fields() as $k => $label ) {
					echo '<tr><th style="width:200px">' . esc_html( $label ) . '</th><td>' . esc_html( get_post_meta( $post->ID, 'acm_' . $k, true ) ) . '</td></tr>';
				}
				echo '</tbody></table>';
			},
			'acm_lead',
			'normal',
			'high'
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'edit.php?post_type=acm_lead',
			'Exportar leads',
			'Exportar CSV',
			'edit_posts',
			'acm-export-leads',
			function () {
				$url = wp_nonce_url( admin_url( 'admin-post.php?action=acm_export_leads' ), 'acm_export_leads' );
				echo '<div class="wrap"><h1>Exportar leads</h1><p>Baixe todos os cadastros do guia em uma planilha (CSV), que abre no Excel ou no Google Planilhas.</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">Baixar CSV</a></p></div>';
			}
		);
	}
);

add_action(
	'admin_post_acm_export_leads',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'acm_export_leads' ) ) {
			wp_die( 'Sem permissão.' );
		}
		$fields = acm_lead_fields();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=leads-guia-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore
		fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore -- BOM para o Excel abrir acentos.
		fputcsv( $out, array_merge( array( 'Data' ), array_values( $fields ) ), ';' );
		$ids = get_posts(
			array(
				'post_type'   => 'acm_lead',
				'post_status' => 'any',
				'numberposts' => -1,
				'fields'      => 'ids',
			)
		);
		foreach ( $ids as $id ) {
			$row = array( get_the_date( 'd/m/Y H:i', $id ) );
			foreach ( array_keys( $fields ) as $k ) {
				$row[] = get_post_meta( $id, 'acm_' . $k, true );
			}
			fputcsv( $out, $row, ';' );
		}
		exit;
	}
);
