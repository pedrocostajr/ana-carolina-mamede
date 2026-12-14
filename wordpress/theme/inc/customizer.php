<?php
/**
 * Dados editáveis em Aparência → Personalizar → Dados do consultório.
 */

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'acm_dados',
			array(
				'title'       => 'Dados do consultório',
				'priority'    => 30,
				'description' => 'Informações usadas no site inteiro: topo, rodapé, contato e botões de WhatsApp.',
			)
		);

		$fields = array(
			'phone_display' => array( 'WhatsApp (como aparece no site)', 'text', 'Ex.: (27) 99995-3553' ),
			'phone_raw'     => array( 'WhatsApp (só números, com 55 e DDD)', 'text', 'Ex.: 5527999953553' ),
			'address'       => array( 'Endereço completo do consultório', 'textarea', 'Rua, número, sala, bairro, Guarapari/ES' ),
			'hours'         => array( 'Horário de atendimento', 'text', 'Ex.: Segunda a sexta, das 8h às 18h' ),
			'maps_url'      => array( 'Link do Google Maps', 'url', 'Link do botão "Abrir no Google Maps"' ),
			'pdf_url'       => array( 'Link do PDF do guia gratuito', 'url', 'Envie o PDF em Mídia e cole aqui o endereço do arquivo' ),
			'lead_email'    => array( 'E-mail que recebe os cadastros do guia', 'email', 'Se vazio, usa o e-mail do administrador' ),
			'ga_id'         => array( 'Google Analytics 4 (ID de medição)', 'text', 'Ex.: G-XXXXXXXXXX. Só carrega após o aceite de cookies' ),
			'brevo_key'     => array( 'Brevo: chave de API (opcional)', 'text', 'Para enviar os leads também ao Brevo' ),
			'brevo_list'    => array( 'Brevo: ID da lista (opcional)', 'text', 'Número da lista no Brevo' ),
		);
		$defaults = acm_defaults();

		foreach ( $fields as $key => $field ) {
			$sanitize = 'sanitize_text_field';
			if ( 'url' === $field[1] ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'email' === $field[1] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'textarea' === $field[1] ) {
				$sanitize = 'sanitize_textarea_field';
			}
			$wp_customize->add_setting(
				'acm_' . $key,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => $sanitize,
				)
			);
			$wp_customize->add_control(
				'acm_' . $key,
				array(
					'label'       => $field[0],
					'description' => $field[2],
					'section'     => 'acm_dados',
					'type'        => $field[1],
				)
			);
		}
	}
);
