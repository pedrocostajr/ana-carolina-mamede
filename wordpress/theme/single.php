<?php
/**
 * Artigo do blog.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$acm_cat      = acm_post_category();
	$acm_headings = acm_post_headings();
	$acm_crumbs   = array( array( 'label' => 'Blog', 'href' => acm_blog_url() ) );
	if ( $acm_cat ) {
		$acm_crumbs[] = array( 'label' => $acm_cat->name, 'href' => get_category_link( $acm_cat ) );
	}
	?>
	<section class="section" style="padding-top: 56px;">
		<div class="wrap article">
			<article>
				<?php acm_breadcrumb( $acm_crumbs ); ?>
				<?php if ( $acm_cat ) : ?>
					<span class="eyebrow" style="color: var(--terra); margin-top: 8px;"><?php echo esc_html( $acm_cat->name ); ?></span>
				<?php endif; ?>
				<h1 style="font-size: clamp(30px, 4vw, 42px); margin: 14px 0 16px;"><?php the_title(); ?></h1>
				<p class="lead" style="margin-bottom: 24px;"><?php echo esc_html( acm_post_description() ); ?></p>

				<div class="author">
					<div class="av"></div>
					<div>
						<b>Dra. Ana Carolina Mamede</b>
						<small>Endocrinologia e Metabologia · CRM-ES 22.237 · RQE 15.266 · Atualizado em <?php echo esc_html( get_the_modified_date( 'd/m/Y' ) ); ?> · <?php echo (int) acm_reading_time(); ?> min de leitura</small>
					</div>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="img-ph" style="height: 340px; margin-bottom: 34px; overflow: hidden;">
						<?php the_post_thumbnail( 'acm-destaque', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="prose">
					<?php the_content(); ?>

					<div class="inline-cta">
						<div class="mini"></div>
						<div>
							<b>Guia gratuito: Metabolismo em equilíbrio</b>
							<span class="muted" style="font-size: 15px;">Sinais de alerta, exames explicados e o que perguntar na sua consulta médica.</span>
							<br />
							<a class="btn" style="margin-top: 12px; padding: 11px 18px; font-size: 11.5px;" href="<?php echo esc_url( home_url( '/material-gratuito/' ) ); ?>">Receber o guia gratuito</a>
						</div>
					</div>
				</div>

				<p class="note">Este conteúdo tem caráter puramente educativo e informativo e não substitui a consulta, diagnóstico ou avaliação médica individualizada. Referências: Diretrizes da Sociedade Brasileira de Endocrinologia e Metabologia (SBEM) e Sociedade Brasileira de Diabetes (SBD).</p>
			</article>

			<aside>
				<?php if ( $acm_headings ) : ?>
					<div class="toc">
						<b>Neste artigo</b>
						<ol>
							<?php foreach ( $acm_headings as $h ) : ?>
								<li><a href="#<?php echo esc_attr( $h[0] ); ?>"><?php echo esc_html( $h[1] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endif; ?>
				<div class="side-card">
					<h3>Consulta presencial ou online</h3>
					<p>Atendimento em Guarapari/ES e telemedicina para todo o Brasil com acompanhamento personalizado.</p>
					<?php acm_wa_button( 'Agendar consulta', 'btn', 'artigo' ); ?>
				</div>
			</aside>
		</div>
	</section>

	<?php
	$acm_related = new WP_Query(
		array(
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'cat'                 => $acm_cat ? $acm_cat->term_id : 0,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $acm_related->have_posts() ) :
		?>
		<section class="section sand">
			<div class="wrap">
				<span class="eyebrow">Continue lendo</span>
				<h2 style="margin-top: 12px;">Artigos relacionados</h2>
				<div class="posts" style="margin-top: 36px;">
					<?php
					while ( $acm_related->have_posts() ) :
						$acm_related->the_post();
						get_template_part( 'template-parts/card-post' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
