<?php
/**
 * Ao ativar o tema: cria as páginas, as categorias do blog e a página do blog.
 * Nada é apagado. Páginas que já existem com o mesmo endereço são mantidas.
 */

function acm_starter_pages() {
	return array(
		'sobre'                   => 'A Dra. Ana Carolina Mamede',
		'areas'                   => 'Áreas de atuação',
		'obesidade'               => 'Obesidade',
		'diabetes'                => 'Diabetes',
		'tireoide'                => 'Tireoide',
		'menopausa'               => 'Menopausa',
		'colesterol'              => 'Colesterol',
		'consulta-online'         => 'Consulta online',
		'material-gratuito'       => 'Material gratuito',
		'obrigado'                => 'Obrigado',
		'contato'                 => 'Contato',
		'politica-de-privacidade' => 'Política de Privacidade',
	);
}

function acm_page_by_slug( $slug ) {
	$found = get_posts(
		array(
			'post_type'   => 'page',
			'name'        => $slug,
			'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ),
			'numberposts' => 1,
		)
	);
	return $found ? $found[0] : null;
}

function acm_run_starter() {
	$report = array();

	foreach ( acm_blog_categories() as $slug => $label ) {
		if ( ! get_category_by_slug( $slug ) ) {
			wp_insert_term( $label, 'category', array( 'slug' => $slug ) );
			$report[] = 'Categoria criada: ' . $label;
		}
	}

	foreach ( acm_starter_pages() as $slug => $title ) {
		if ( ! acm_page_by_slug( $slug ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => '',
				)
			);
			$report[] = 'Página criada: ' . $title;
		}
	}

	$blog = acm_page_by_slug( 'blog' );
	if ( ! $blog ) {
		$blog_id  = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Blog',
				'post_name'   => 'blog',
			)
		);
		$report[] = 'Página criada: Blog';
	} else {
		$blog_id = $blog->ID;
	}
	if ( ! (int) get_option( 'page_for_posts' ) && $blog_id ) {
		update_option( 'page_for_posts', $blog_id );
		if ( 'page' !== get_option( 'show_on_front' ) ) {
			// Sem página inicial definida: a página inicial do tema é usada mesmo assim.
			update_option( 'show_on_front', 'page' );
			$home = acm_page_by_slug( 'inicio' );
			$home_id = $home ? $home->ID : wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => 'Início',
					'post_name'   => 'inicio',
				)
			);
			update_option( 'page_on_front', $home_id );
		}
		$report[] = 'Página do blog definida em Configurações → Leitura';
	}

	// Endereços /blog/nome-do-artigo/ e /blog/categoria/area/, só com o blog ainda vazio.
	$count = (int) wp_count_posts( 'post' )->publish;
	if ( $count <= 1 && '/blog/%postname%/' !== get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/blog/%postname%/' );
		$wp_rewrite->set_category_base( 'blog/categoria' );
		$report[] = 'Links permanentes: /blog/nome-do-artigo/';
	}
	// As regras de endereço são refeitas no próximo carregamento, quando o
	// WordPress já leu a nova base de categorias.
	update_option( 'acm_flush_rewrite', 1 );
	$GLOBALS['acm_starter_ran'] = true;

	update_option( 'acm_starter_report', $report );
}
add_action( 'after_switch_theme', 'acm_run_starter' );

add_action(
	'init',
	function () {
		if ( empty( $GLOBALS['acm_starter_ran'] ) && get_option( 'acm_flush_rewrite' ) ) {
			delete_option( 'acm_flush_rewrite' );
			flush_rewrite_rules();
		}
	},
	999
);

/* ---------- Importação dos artigos iniciais (como rascunho) ---------- */

function acm_import_articles() {
	$file = ACM_DIR . '/content/artigos.json';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	$items = json_decode( file_get_contents( $file ), true ); // phpcs:ignore
	$n     = 0;
	foreach ( (array) $items as $a ) {
		$exists = get_posts(
			array(
				'post_type'   => 'post',
				'name'        => $a['slug'],
				'post_status' => 'any',
				'numberposts' => 1,
			)
		);
		if ( $exists ) {
			continue;
		}
		$cat = get_category_by_slug( $a['category'] );
		$id  = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'draft',
				'post_title'    => $a['title'],
				'post_name'     => $a['slug'],
				'post_excerpt'  => $a['description'],
				'post_content'  => $a['html'],
				'post_date'     => $a['date'],
				'post_category' => $cat ? array( $cat->term_id ) : array(),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'tempo_leitura', (int) $a['readingTime'] );
			$n++;
		}
	}
	update_option( 'acm_articles_imported', 1 );
	return $n;
}

add_action(
	'admin_post_acm_import_articles',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'acm_import_articles' ) ) {
			wp_die( 'Sem permissão.' );
		}
		$n = acm_import_articles();
		wp_safe_redirect( admin_url( 'edit.php?post_status=draft&post_type=post&acm_importados=' . $n ) );
		exit;
	}
);

add_action(
	'admin_post_acm_dismiss_import',
	function () {
		if ( current_user_can( 'edit_posts' ) && check_admin_referer( 'acm_dismiss_import' ) ) {
			update_option( 'acm_articles_imported', 1 );
		}
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$report = get_option( 'acm_starter_report' );
		if ( $report ) {
			echo '<div class="notice notice-success is-dismissible"><p><b>Tema Dra. Ana Carolina Mamede ativado.</b></p><ul style="list-style:disc;margin-left:20px">';
			foreach ( $report as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul><p>Preencha endereço, horário e demais dados em <a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=acm_dados' ) ) . '">Aparência → Personalizar → Dados do consultório</a>.</p></div>';
			delete_option( 'acm_starter_report' );
		}
		if ( isset( $_GET['acm_importados'] ) ) { // phpcs:ignore
			echo '<div class="notice notice-success is-dismissible"><p>' . (int) $_GET['acm_importados'] . ' artigos importados como <b>rascunho</b>. Revise cada um antes de publicar.</p></div>'; // phpcs:ignore
		}
		if ( ! get_option( 'acm_articles_imported' ) && file_exists( ACM_DIR . '/content/artigos.json' ) ) {
			$import  = wp_nonce_url( admin_url( 'admin-post.php?action=acm_import_articles' ), 'acm_import_articles' );
			$dismiss = wp_nonce_url( admin_url( 'admin-post.php?action=acm_dismiss_import' ), 'acm_dismiss_import' );
			echo '<div class="notice notice-info"><p><b>Artigos iniciais do blog:</b> o tema traz 12 artigos prontos (obesidade, diabetes, tireoide, menopausa, colesterol). Eles entram como <b>rascunho</b>, para revisão médica antes de publicar.</p><p><a class="button button-primary" href="' . esc_url( $import ) . '">Importar os 12 artigos como rascunho</a> <a class="button" href="' . esc_url( $dismiss ) . '">Agora não</a></p></div>';
		}
	}
);
