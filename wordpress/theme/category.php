<?php
/**
 * Artigos de uma categoria (área).
 */
get_header();
$acm_term = get_queried_object();
?>
<section class="page-hero">
	<div class="wrap">
		<?php acm_breadcrumb( array( array( 'label' => 'Blog', 'href' => acm_blog_url() ), array( 'label' => $acm_term->name ) ) ); ?>
		<span class="eyebrow">Categoria</span>
		<h1 style="margin: 14px 0 14px; font-size: clamp(32px, 4.5vw, 44px);">Artigos sobre <?php echo esc_html( $acm_term->name ); ?></h1>
		<p class="lead" style="max-width: 700px;"><?php echo $acm_term->description ? esc_html( $acm_term->description ) : 'Conteúdos educativos com embasamento científico para esclarecer dúvidas e guiar seu cuidado de saúde.'; ?></p>
		<?php acm_blog_filters( $acm_term->slug ); ?>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="posts">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-post' );
				endwhile;
				?>
			</div>
			<?php acm_pagination(); ?>
		<?php else : ?>
			<div class="center" style="padding: 48px 0;">
				<p class="lead">Nenhum artigo encontrado nesta categoria no momento.</p>
				<a class="btn" href="<?php echo esc_url( acm_blog_url() ); ?>" style="margin-top: 20px;">Ver todos os artigos</a>
			</div>
		<?php endif; ?>
		<div style="margin-top: 64px;"><?php get_template_part( 'template-parts/banner-material' ); ?></div>
	</div>
</section>
<?php
get_footer();
